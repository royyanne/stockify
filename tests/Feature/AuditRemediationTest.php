<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\RestockOrder;
use App\Models\RestockOrderItem;
use App\Models\StockOpname;
use App\Models\StockTransaction;
use App\Models\User;
use App\Services\StockMutationService;

test('staff cannot see edit delete or price valuation on item detail and print views while admin can', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create();

    $item = Item::factory()->create([
        'category_id' => $category->id,
        'name' => 'Barcode Scanner Pro',
        'stock' => 7,
        'min_stock' => 10,
        'price' => 550000,
    ]);

    $this->actingAs($staff)->get(route('items.show', $item))
        ->assertStatus(200)
        ->assertSee('#'.$item->sku)
        ->assertSee('Status: Stok Kritis')
        ->assertSee('10 pcs')
        ->assertDontSee('Edit Data')
        ->assertDontSee('Update Stok Barang')
        ->assertDontSee('Harga Satuan')
        ->assertDontSee('Total Nilai Valuasi Aset');

    $this->actingAs($admin)->get(route('items.show', $item))
        ->assertStatus(200)
        ->assertSee('Edit Data')
        ->assertSee('Update Stok Barang')
        ->assertSee('Harga Satuan')
        ->assertSee('Total Nilai Valuasi Aset');

    $this->actingAs($staff)->get(route('items.print'))
        ->assertStatus(200)
        ->assertSee('Barcode Scanner Pro')
        ->assertDontSee('Total Valuasi Aset')
        ->assertDontSee('Harga Satuan');

    $this->actingAs($admin)->get(route('items.print'))
        ->assertStatus(200)
        ->assertSee('Total Valuasi Aset')
        ->assertSee('Harga Satuan');
});

test('soft deleting user or item preserves transaction history and blocks login for archived user', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create([
        'email' => 'archived_staff@stockify.com',
        'password' => bcrypt('password'),
    ]);
    $item = Item::factory()->create(['name' => 'Label Thermal 100mm', 'stock' => 25]);

    $tx = StockTransaction::factory()->create([
        'item_id' => $item->id,
        'user_id' => $staff->id,
        'type' => 'in',
        'quantity' => 10,
        'notes' => 'Histori penting',
    ]);

    $this->actingAs($admin)->delete(route('users.destroy', $staff))
        ->assertRedirect(route('users.index'));
    $this->assertSoftDeleted('users', ['id' => $staff->id]);

    $this->actingAs($admin)->delete(route('items.destroy', $item))
        ->assertRedirect(route('items.index'));
    $this->assertSoftDeleted('items', ['id' => $item->id]);

    $this->assertDatabaseHas('stock_transactions', ['id' => $tx->id]);

    // Archived user cannot log in
    auth()->logout();

    $this->post(route('login.attempt'), [
        'email' => 'archived_staff@stockify.com',
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    // Admin can still view transactions page safely
    $this->actingAs($admin)->get(route('transactions.index'))
        ->assertStatus(200)
        ->assertSee('Histori penting');
});

test('stock mutation service, opname approval, and PO receive keep item batches synchronized', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create(['stock' => 20]);

    $batch1 = ItemBatch::factory()->create([
        'item_id' => $item->id,
        'batch_number' => 'BATCH-A',
        'quantity' => 8,
        'expired_at' => now()->addDays(10)->toDateString(),
    ]);
    $batch2 = ItemBatch::factory()->create([
        'item_id' => $item->id,
        'batch_number' => 'BATCH-B',
        'quantity' => 12,
        'expired_at' => now()->addDays(60)->toDateString(),
    ]);

    $service = app(StockMutationService::class);
    $service->mutate(
        itemId: $item->id,
        type: 'out',
        quantity: 10,
        userId: $admin->id,
        reasonCode: 'return',
        notes: 'Mutasi via service',
    );

    expect($item->fresh()->stock)->toBe(10);
    expect($batch1->fresh()->quantity)->toBe(0);
    expect($batch2->fresh()->quantity)->toBe(10);

    // Opname approval reducing stock from 10 to 7 should also deduct 3 from active batch2
    $opname = StockOpname::factory()->create([
        'item_id' => $item->id,
        'user_id' => $admin->id,
        'system_stock' => 10,
        'physical_stock' => 7,
        'difference' => -3,
        'status' => 'pending',
    ]);

    $this->actingAs($admin)->post(route('opnames.approve', $opname))
        ->assertRedirect(route('opnames.index'));

    expect($item->fresh()->stock)->toBe(7);
    expect($batch2->fresh()->quantity)->toBe(7);

    // Receiving PO with optional batch_number & expired_at creates batch and increments stock
    $order = RestockOrder::create([
        'order_number' => 'PO-'.now()->format('Ymd').'-0099',
        'user_id' => $admin->id,
        'status' => 'ordered',
        'ordered_at' => now(),
    ]);
    $orderItem = RestockOrderItem::create([
        'restock_order_id' => $order->id,
        'item_id' => $item->id,
        'ordered_qty' => 5,
        'received_qty' => 0,
        'unit_cost' => $item->price,
    ]);

    $this->actingAs($admin)->post(route('restocks.receive', $order), [
        'receive_qty' => [$orderItem->id => 5],
        'batch_number' => [$orderItem->id => 'LOT-PO-01'],
        'expired_at' => [$orderItem->id => now()->addMonths(6)->toDateString()],
    ])->assertRedirect(route('restocks.show', $order));

    expect($item->fresh()->stock)->toBe(12);
    $this->assertDatabaseHas('item_batches', [
        'item_id' => $item->id,
        'batch_number' => 'LOT-PO-01',
        'quantity' => 5,
    ]);
});

test('PO order number increments sequentially without duplicate collision and export filters work', function () {
    $admin = User::factory()->admin()->create();
    $cat = Category::factory()->create();
    $itemA = Item::factory()->create(['category_id' => $cat->id, 'name' => 'Kertas Label', 'stock' => 10]);
    $itemB = Item::factory()->create(['category_id' => $cat->id, 'name' => 'Printer Kasir', 'stock' => 2]);

    $this->actingAs($admin)->post(route('restocks.store'), [
        'items' => [['item_id' => $itemA->id, 'ordered_qty' => 5]],
        'status' => 'draft',
    ])->assertRedirect();

    $this->actingAs($admin)->post(route('restocks.store'), [
        'items' => [['item_id' => $itemB->id, 'ordered_qty' => 3]],
        'status' => 'draft',
    ])->assertRedirect();

    $prefix = 'PO-'.now()->format('Ymd').'-';
    $this->assertDatabaseHas('restock_orders', ['order_number' => $prefix.'0001']);
    $this->assertDatabaseHas('restock_orders', ['order_number' => $prefix.'0002']);

    // Item export & print respect search filter
    $exportItems = $this->actingAs($admin)->get(route('items.export', ['search' => 'Printer Kasir']));
    $exportItems->assertStatus(200);
    expect($exportItems->streamedContent())->toContain('Printer Kasir')->not->toContain('Kertas Label');

    $this->actingAs($admin)->get(route('items.print', ['search' => 'Kertas Label']))
        ->assertStatus(200)
        ->assertSee('Kertas Label')
        ->assertDontSee('Printer Kasir');

    // Transaction export & print respect search & date filters
    StockTransaction::factory()->create([
        'item_id' => $itemA->id,
        'user_id' => $admin->id,
        'type' => 'in',
        'quantity' => 4,
        'notes' => 'Batch Pagi',
    ]);
    StockTransaction::factory()->create([
        'item_id' => $itemB->id,
        'user_id' => $admin->id,
        'type' => 'out',
        'quantity' => 1,
        'notes' => 'Kirim Malam',
    ]);

    $exportTx = $this->actingAs($admin)->get(route('transactions.export', ['search' => 'Batch Pagi']));
    $exportTx->assertStatus(200);
    expect($exportTx->streamedContent())->toContain('Batch Pagi')->not->toContain('Kirim Malam');

    $this->actingAs($admin)->get(route('transactions.print', ['search' => 'Kirim Malam']))
        ->assertStatus(200)
        ->assertSee('Kirim Malam')
        ->assertDontSee('Batch Pagi');
});
