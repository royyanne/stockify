<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\RestockOrder;
use App\Models\RestockOrderItem;
use App\Models\User;

test('admin can create and update item unit of measure and it renders across views', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    $this->actingAs($admin)->post(route('items.store'), [
        'name' => 'Gula Pasir Premium',
        'category_id' => $category->id,
        'stock' => 25,
        'min_stock' => 5,
        'unit' => 'kg',
        'price' => 18000,
    ])->assertRedirect(route('items.index'));

    $item = Item::where('name', 'Gula Pasir Premium')->firstOrFail();
    expect($item->unit)->toBe('kg');

    $this->actingAs($admin)->get(route('items.index'))
        ->assertStatus(200)
        ->assertSee('25 kg');

    $this->actingAs($admin)->get(route('items.show', $item))
        ->assertStatus(200)
        ->assertSee('25')
        ->assertSee('kg');

    $this->actingAs($admin)->get(route('transactions.create', ['item_id' => $item->id]))
        ->assertStatus(200)
        ->assertSee('25 kg');

    $this->actingAs($admin)->get(route('opnames.index'))
        ->assertStatus(200)
        ->assertSee('25 kg');

    $order = RestockOrder::create([
        'order_number' => 'PO-'.now()->format('Ymd').'-8888',
        'user_id' => $admin->id,
        'status' => 'ordered',
        'ordered_at' => now(),
    ]);
    RestockOrderItem::create([
        'restock_order_id' => $order->id,
        'item_id' => $item->id,
        'ordered_qty' => 10,
        'received_qty' => 0,
        'unit_cost' => $item->price,
    ]);

    $this->actingAs($admin)->get(route('restocks.show', $order))
        ->assertStatus(200)
        ->assertSee('10 kg');

    // Update unit to box
    $this->actingAs($admin)->put(route('items.update', $item), [
        'name' => 'Gula Pasir Premium',
        'category_id' => $category->id,
        'stock' => 25,
        'min_stock' => 5,
        'unit' => 'box',
        'price' => 18000,
    ])->assertRedirect(route('items.index'));

    expect($item->fresh()->unit)->toBe('box');

    // Invalid unit fails validation
    $this->actingAs($admin)->post(route('items.store'), [
        'name' => 'Barang Satuan Invalid',
        'category_id' => $category->id,
        'stock' => 5,
        'unit' => 'karung',
        'price' => 10000,
    ])->assertSessionHasErrors('unit');
});

test('expired batch write-off empties batch quantity, reduces master stock, and records expired transaction', function () {
    $staff = User::factory()->staff()->create();
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create([
        'name' => 'Susu UHT 1L',
        'stock' => 30,
        'unit' => 'liter',
    ]);

    $expiredBatch = ItemBatch::factory()->create([
        'item_id' => $item->id,
        'batch_number' => 'LOT-EXP-99',
        'quantity' => 12,
        'expired_at' => now()->subDays(3)->toDateString(),
    ]);

    $activeBatch = ItemBatch::factory()->create([
        'item_id' => $item->id,
        'batch_number' => 'LOT-SAFE-01',
        'quantity' => 18,
        'expired_at' => now()->addDays(20)->toDateString(),
    ]);

    // Dashboard and item detail display Write-Off button for expired batch
    $this->actingAs($staff)->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee('LOT-EXP-99')
        ->assertSee('Write-Off Expired');

    $this->actingAs($admin)->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee('LOT-EXP-99')
        ->assertSee('Write-Off');

    $this->actingAs($staff)->get(route('items.show', $item))
        ->assertStatus(200)
        ->assertSee('Write-Off Expired');

    // Non-expired batch cannot be written off
    $this->actingAs($staff)->from(route('items.show', $item))
        ->post(route('batches.write-off', $activeBatch))
        ->assertRedirect(route('items.show', $item))
        ->assertSessionHas('error');

    expect($activeBatch->fresh()->quantity)->toBe(18);
    expect($item->fresh()->stock)->toBe(30);

    // Expired batch write-off succeeds atomically
    $this->actingAs($staff)->from(route('items.show', $item))
        ->post(route('batches.write-off', $expiredBatch))
        ->assertRedirect(route('items.show', $item))
        ->assertSessionHas('success');

    expect($expiredBatch->fresh()->quantity)->toBe(0);
    expect($item->fresh()->stock)->toBe(18);

    $this->assertDatabaseHas('stock_transactions', [
        'item_id' => $item->id,
        'user_id' => $staff->id,
        'type' => 'out',
        'quantity' => 12,
        'reason_code' => 'expired',
    ]);

    // Repeating write-off on already emptied batch fails cleanly
    $this->actingAs($staff)->from(route('items.show', $item))
        ->post(route('batches.write-off', $expiredBatch))
        ->assertSessionHas('error');
});

test('item detail displays running balance stock card accurately across sequential mutations', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create([
        'name' => 'Kertas Thermal 80mm',
        'stock' => 10,
        'unit' => 'pack',
    ]);

    // Simulate +15 in (10 -> 25), then -7 out (25 -> 18)
    $this->actingAs($admin)->post(route('transactions.store'), [
        'item_id' => $item->id,
        'type' => 'in',
        'quantity' => 15,
        'reason_code' => 'restock',
        'notes' => 'Masuk Tahap Pertama',
    ])->assertRedirect(route('transactions.index'));

    $this->actingAs($admin)->post(route('transactions.store'), [
        'item_id' => $item->id,
        'type' => 'out',
        'quantity' => 7,
        'reason_code' => 'return',
        'notes' => 'Keluar Cabang',
    ])->assertRedirect(route('transactions.index'));

    expect($item->fresh()->stock)->toBe(18);

    $response = $this->actingAs($admin)->get(route('items.show', $item));
    $response->assertStatus(200)
        ->assertSee('Kartu Stok')
        ->assertSee('Masuk Tahap Pertama')
        ->assertSee('Keluar Cabang');

    $entries = $response->viewData('stockCardEntries');
    expect($entries)->toHaveCount(2);

    // Newest entry (-7: 25 -> 18)
    expect($entries[0]['balance_before'])->toBe(25);
    expect($entries[0]['delta'])->toBe(-7);
    expect($entries[0]['balance_after'])->toBe(18);

    // Older entry (+15: 10 -> 25)
    expect($entries[1]['balance_before'])->toBe(10);
    expect($entries[1]['delta'])->toBe(15);
    expect($entries[1]['balance_after'])->toBe(25);
});
