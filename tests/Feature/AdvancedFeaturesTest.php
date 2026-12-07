<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\RestockOrder;
use App\Models\StockOpname;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('staff can submit stock opname without changing master stock until admin approves', function () {
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create();
    $item = Item::factory()->create([
        'category_id' => $category->id,
        'name' => 'Mouse Wireless Pro',
        'stock' => 20,
    ]);

    $response = $this->actingAs($staff)->post(route('opnames.store'), [
        'item_id' => $item->id,
        'physical_stock' => 17,
        'reason_code' => 'damaged',
        'notes' => 'Selisih 3 unit rusak di gudang',
    ]);

    $response->assertRedirect(route('opnames.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('stock_opnames', [
        'item_id' => $item->id,
        'user_id' => $staff->id,
        'system_stock' => 20,
        'physical_stock' => 17,
        'difference' => -3,
        'reason_code' => 'damaged',
        'status' => 'pending',
    ]);

    // Master stock must remain 20 while pending
    expect($item->fresh()->stock)->toBe(20);
});

test('stock opname requires reason_code and audit notes', function () {
    $staff = User::factory()->staff()->create();
    $item = Item::factory()->create(['stock' => 10]);

    $response = $this->actingAs($staff)->post(route('opnames.store'), [
        'item_id' => $item->id,
        'physical_stock' => 8,
        'reason_code' => '',
        'notes' => '',
    ]);

    $response->assertSessionHasErrors(['reason_code', 'notes']);
});

test('admin can perform direct stock adjustment from opname and log reason_code to transaction history', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create(['name' => 'Kabel HDMI 2M', 'stock' => 25]);

    $response = $this->actingAs($admin)->post(route('opnames.store'), [
        'item_id' => $item->id,
        'physical_stock' => 22,
        'reason_code' => 'lost',
        'notes' => 'Audit rak B-02 ditemukan 3 unit hilang',
        'apply_adjustment' => '1',
    ]);

    $response->assertRedirect(route('opnames.index'));
    $response->assertSessionHas('success');

    expect($item->fresh()->stock)->toBe(22);

    $this->assertDatabaseHas('stock_opnames', [
        'item_id' => $item->id,
        'user_id' => $admin->id,
        'system_stock' => 25,
        'physical_stock' => 22,
        'difference' => -3,
        'reason_code' => 'lost',
        'status' => 'approved',
        'adjustment_type' => 'direct',
        'approved_by' => $admin->id,
    ]);

    $this->assertDatabaseHas('stock_transactions', [
        'item_id' => $item->id,
        'user_id' => $admin->id,
        'type' => 'out',
        'quantity' => 3,
        'reason_code' => 'lost',
    ]);

    $txResponse = $this->actingAs($admin)->get(route('transactions.index'));
    $txResponse->assertStatus(200);
    $txResponse->assertSee('Hilang');
});

test('staff cannot approve or reject stock opnames', function () {
    $staff = User::factory()->staff()->create();
    $opname = StockOpname::factory()->create(['status' => 'pending']);

    $this->actingAs($staff)->post(route('opnames.approve', $opname))->assertStatus(403);
    $this->actingAs($staff)->post(route('opnames.reject', $opname))->assertStatus(403);
});

test('admin approving stock opname updates master stock and records adjustment transaction', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create();
    $item = Item::factory()->create([
        'category_id' => $category->id,
        'name' => 'Monitor 24 Inch',
        'stock' => 15,
    ]);

    $opname = StockOpname::factory()->create([
        'item_id' => $item->id,
        'user_id' => $staff->id,
        'system_stock' => 15,
        'physical_stock' => 12,
        'difference' => -3,
        'notes' => 'Ditemukan 3 unit pecah layar',
        'status' => 'pending',
    ]);

    $response = $this->actingAs($admin)->post(route('opnames.approve', $opname));

    $response->assertRedirect(route('opnames.index'));
    $response->assertSessionHas('success');

    expect($item->fresh()->stock)->toBe(12);
    expect($opname->fresh()->status)->toBe('approved');
    expect($opname->fresh()->approved_by)->toBe($admin->id);

    $this->assertDatabaseHas('stock_transactions', [
        'item_id' => $item->id,
        'user_id' => $admin->id,
        'type' => 'out',
        'quantity' => 3,
    ]);
});

test('admin rejecting stock opname leaves master stock unchanged', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    $item = Item::factory()->create([
        'category_id' => $category->id,
        'stock' => 30,
    ]);

    $opname = StockOpname::factory()->create([
        'item_id' => $item->id,
        'system_stock' => 30,
        'physical_stock' => 25,
        'difference' => -5,
        'status' => 'pending',
    ]);

    $response = $this->actingAs($admin)->post(route('opnames.reject', $opname));

    $response->assertRedirect(route('opnames.index'));
    expect($item->fresh()->stock)->toBe(30);
    expect($opname->fresh()->status)->toBe('rejected');
    expect($opname->fresh()->approved_by)->toBe($admin->id);
});

test('admin dashboard shows 7-day analytics chart and top outgoing items', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    $item = Item::factory()->create(['category_id' => $category->id, 'name' => 'Kertas Struk']);

    StockTransaction::factory()->create([
        'item_id' => $item->id,
        'user_id' => $admin->id,
        'type' => 'out',
        'quantity' => 14,
    ]);

    $response = $this->actingAs($admin)->get(route('dashboard'));
    $response->assertStatus(200);
    $response->assertSee('Grafik Pergerakan Stok (7 Hari Terakhir)');
    $response->assertSee('Top 5 Barang Paling Sering Keluar');
    $response->assertSee('Kertas Struk');
});

test('staff dashboard shows priority restock list and hides admin analytics', function () {
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create();
    Item::factory()->create([
        'category_id' => $category->id,
        'name' => 'Tinta Printer Kritis',
        'stock' => 2,
        'min_stock' => 5,
    ]);

    $response = $this->actingAs($staff)->get(route('dashboard'));
    $response->assertStatus(200);
    $response->assertSee('Daftar Prioritas Restock (Stok Menipis)');
    $response->assertSee('Tinta Printer Kritis');
    $response->assertDontSee('Grafik Pergerakan Stok (7 Hari Terakhir)');
});

test('authenticated user can view profile, update name, and change password', function () {
    $staff = User::factory()->staff()->create([
        'name' => 'Nama Awal Staff',
        'password' => Hash::make('oldpassword123'),
    ]);

    $this->actingAs($staff)->get(route('profile.edit'))
        ->assertStatus(200)
        ->assertSee('Pengaturan Profil');

    // Update name
    $this->actingAs($staff)->put(route('profile.update'), [
        'name' => 'Nama Baru Staff',
    ])->assertRedirect(route('profile.edit'));

    expect($staff->fresh()->name)->toBe('Nama Baru Staff');

    // Wrong current password fails
    $this->actingAs($staff)->put(route('profile.password'), [
        'current_password' => 'wrong-pass',
        'password' => 'newpassword123',
        'password_confirmation' => 'newpassword123',
    ])->assertSessionHasErrors('current_password');

    // Correct current password updates password
    $this->actingAs($staff)->put(route('profile.password'), [
        'current_password' => 'oldpassword123',
        'password' => 'newpassword123',
        'password_confirmation' => 'newpassword123',
    ])->assertRedirect(route('profile.edit'))
        ->assertSessionHas('success');

    expect(Hash::check('newpassword123', $staff->fresh()->password))->toBeTrue();
});

test('dashboard supports instant search by name or SKU and quick filters by category and stock status', function () {
    $staff = User::factory()->staff()->create();
    $catElektronik = Category::factory()->create(['name' => 'Elektronik']);
    $catAtk = Category::factory()->create(['name' => 'ATK']);

    $itemCritical = Item::factory()->create([
        'category_id' => $catElektronik->id,
        'name' => 'Router WiFi 6',
        'stock' => 2,
        'min_stock' => 5,
    ]);

    $itemSafe = Item::factory()->create([
        'category_id' => $catAtk->id,
        'name' => 'Pulpen Gel',
        'stock' => 40,
        'min_stock' => 5,
    ]);

    // Dashboard renders quick filter UI
    $this->actingAs($staff)->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee('Pencarian Instan');

    // Quick search by SKU code
    $skuResponse = $this->actingAs($staff)->getJson(route('dashboard.quick-search', [
        'search' => $itemCritical->sku,
    ]));
    $skuResponse->assertStatus(200)
        ->assertJsonCount(1, 'items')
        ->assertJsonPath('items.0.name', 'Router WiFi 6');

    // Quick search by category and low_stock status
    $filterResponse = $this->actingAs($staff)->getJson(route('dashboard.quick-search', [
        'category_id' => $catElektronik->id,
        'status' => 'low_stock',
    ]));
    $filterResponse->assertStatus(200)
        ->assertJsonCount(1, 'items')
        ->assertJsonPath('items.0.stock_status', 'low_stock');

    // Verify safe item is excluded when filtering low_stock
    $atkLowResponse = $this->actingAs($staff)->getJson(route('dashboard.quick-search', [
        'category_id' => $catAtk->id,
        'status' => 'low_stock',
    ]));
    $atkLowResponse->assertStatus(200)
        ->assertJsonCount(0, 'items');
});

test('item calculates automatic restock recommendation based on min_stock and 30-day usage', function () {
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create([
        'name' => 'Kertas A4',
        'stock' => 2,
        'min_stock' => 5,
    ]);

    // Without outgoing history: target is 2 * min_stock = 10 -> recommend 8
    expect($item->recommendedRestockQty())->toBe(8);

    // With 60 outgoing units in last 30 days (2/day -> 14-day coverage = 28) -> target 28 -> recommend 26
    StockTransaction::factory()->create([
        'item_id' => $item->id,
        'user_id' => $admin->id,
        'type' => 'out',
        'quantity' => 60,
    ]);

    expect($item->recommendedRestockQty())->toBe(26);
});

test('procurement workflow supports draft, ordered, partial receiving, and completed status with atomic stock updates', function () {
    $staff = User::factory()->staff()->create();
    $item = Item::factory()->create([
        'name' => 'Tinta Epson 003',
        'stock' => 3,
        'min_stock' => 5,
    ]);

    // 1. Create Draft PO
    $createResponse = $this->actingAs($staff)->post(route('restocks.store'), [
        'item_id' => $item->id,
        'ordered_qty' => 20,
        'supplier_name' => 'PT Distribusi Nusantara',
        'status' => 'draft',
        'notes' => 'Pengadaan bulanan',
    ]);

    $order = RestockOrder::firstOrFail();
    $createResponse->assertRedirect(route('restocks.show', $order));
    expect($order->status)->toBe('draft');

    // 2. Mark Ordered
    $this->actingAs($staff)->post(route('restocks.mark-ordered', $order))
        ->assertRedirect(route('restocks.show', $order));
    expect($order->fresh()->status)->toBe('ordered');

    $lineItem = $order->items()->firstOrFail();

    // 3. Receive partial (8 out of 20)
    $this->actingAs($staff)->post(route('restocks.receive', $order), [
        'receive_qty' => [$lineItem->id => 8],
        'notes' => 'Tahap 1',
    ])->assertRedirect(route('restocks.show', $order))
        ->assertSessionHas('success');

    expect($order->fresh()->status)->toBe('partial');
    expect($lineItem->fresh()->received_qty)->toBe(8);
    expect($item->fresh()->stock)->toBe(11);

    // 4. Attempting to receive more than remaining (remaining = 12, try 15) fails
    $this->actingAs($staff)->post(route('restocks.receive', $order), [
        'receive_qty' => [$lineItem->id => 15],
    ])->assertSessionHas('error');
    expect($item->fresh()->stock)->toBe(11);

    // 5. Receive remaining 12 -> status becomes completed
    $this->actingAs($staff)->post(route('restocks.receive', $order), [
        'receive_qty' => [$lineItem->id => 12],
        'notes' => 'Tahap 2 Pelunasan',
    ])->assertRedirect(route('restocks.show', $order))
        ->assertSessionHas('success');

    expect($order->fresh()->status)->toBe('completed');
    expect($lineItem->fresh()->received_qty)->toBe(20);
    expect($item->fresh()->stock)->toBe(23);

    $this->assertDatabaseHas('stock_transactions', [
        'item_id' => $item->id,
        'type' => 'in',
        'quantity' => 12,
        'reason_code' => 'restock',
    ]);
});

test('admin can manage suppliers and staff is forbidden from supplier routes', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();

    // Staff forbidden
    $this->actingAs($staff)->get(route('suppliers.index'))->assertStatus(403);

    // Admin create supplier
    $this->actingAs($admin)->post(route('suppliers.store'), [
        'name' => 'PT Mitra Logistik',
        'contact_person' => 'Budi Santoso',
        'phone' => '08123456789',
        'email' => 'sales@mitralogistik.id',
        'lead_time_days' => 4,
    ])->assertRedirect(route('suppliers.index'))
        ->assertSessionHas('success');

    $supplier = Supplier::where('name', 'PT Mitra Logistik')->firstOrFail();

    // Admin update supplier
    $this->actingAs($admin)->put(route('suppliers.update', $supplier), [
        'name' => 'PT Mitra Logistik Utama',
        'lead_time_days' => 2,
    ])->assertRedirect(route('suppliers.index'));

    expect($supplier->fresh()->lead_time_days)->toBe(2);

    // Admin delete supplier
    $this->actingAs($admin)->delete(route('suppliers.destroy', $supplier))
        ->assertRedirect(route('suppliers.index'));

    $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
});

test('items store supplier and storage location and stock-in transactions link supplier', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    $supplier = Supplier::factory()->create(['name' => 'CV Jaya Abadi']);

    $this->actingAs($admin)->post(route('items.store'), [
        'name' => 'Scanner Barcode 2D',
        'category_id' => $category->id,
        'supplier_id' => $supplier->id,
        'stock' => 10,
        'min_stock' => 3,
        'storage_location' => 'Rak C-04 / Zona Elektronik',
        'price' => 450000,
    ])->assertRedirect(route('items.index'));

    $item = Item::where('name', 'Scanner Barcode 2D')->firstOrFail();
    expect($item->supplier_id)->toBe($supplier->id);
    expect($item->storage_location)->toBe('Rak C-04 / Zona Elektronik');

    $this->actingAs($admin)->get(route('items.index'))
        ->assertStatus(200)
        ->assertSee('Rak C-04 / Zona Elektronik')
        ->assertSee('CV Jaya Abadi');

    // Stock-in with supplier
    $this->actingAs($admin)->post(route('transactions.store'), [
        'item_id' => $item->id,
        'supplier_id' => $supplier->id,
        'type' => 'in',
        'quantity' => 5,
        'notes' => 'Pembelian rutin',
    ])->assertRedirect(route('transactions.index'));

    $this->assertDatabaseHas('stock_transactions', [
        'item_id' => $item->id,
        'supplier_id' => $supplier->id,
        'type' => 'in',
        'quantity' => 5,
    ]);

    $this->actingAs($admin)->get(route('transactions.index'))
        ->assertStatus(200)
        ->assertSee('Supplier: CV Jaya Abadi');
});

test('stock-in records batch and expiry date and dashboard alerts on expiring batches', function () {
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create(['name' => 'Makanan & Minuman', 'track_expiry' => true]);
    $item = Item::factory()->create(['category_id' => $category->id, 'name' => 'Kopi Arabika 250g', 'stock' => 0]);

    $soonDate = now()->addDays(10)->toDateString();

    $this->actingAs($staff)->post(route('transactions.store'), [
        'item_id' => $item->id,
        'type' => 'in',
        'quantity' => 15,
        'batch_number' => 'LOT-EXP-001',
        'expired_at' => $soonDate,
        'notes' => 'Stok masuk batch baru',
    ])->assertRedirect(route('transactions.index'));

    $this->assertDatabaseHas('item_batches', [
        'item_id' => $item->id,
        'batch_number' => 'LOT-EXP-001',
        'quantity' => 15,
    ]);

    // Item detail displays batch
    $this->actingAs($staff)->get(route('items.show', $item))
        ->assertStatus(200)
        ->assertSee('LOT-EXP-001')
        ->assertSee('Mendekati Expired');

    // Dashboard shows expiring batch alert
    $this->actingAs($staff)->get(route('dashboard'))
        ->assertStatus(200)
        ->assertSee('Peringatan Batch Mendekati / Melewati Kedaluwarsa')
        ->assertSee('LOT-EXP-001');
});

test('large discrepancy stock opname flags requires_admin_approval and displays Selisih Besar badge', function () {
    $staff = User::factory()->staff()->create();
    $admin = User::factory()->admin()->create();
    $item = Item::factory()->create(['name' => 'Unit Laptop Pro', 'stock' => 20]);

    $this->actingAs($staff)->post(route('opnames.store'), [
        'item_id' => $item->id,
        'physical_stock' => 10, // difference = -10 (>= 5)
        'reason_code' => 'lost',
        'notes' => 'Selisih besar 10 unit saat audit tahunan',
    ])->assertRedirect(route('opnames.index'));

    $this->assertDatabaseHas('stock_opnames', [
        'item_id' => $item->id,
        'difference' => -10,
        'requires_admin_approval' => true,
        'status' => 'pending',
    ]);

    $this->actingAs($admin)->get(route('opnames.index'))
        ->assertStatus(200)
        ->assertSee('Selisih Besar');
});

test('admin can export opnames and low-stock items to CSV and view opname print report', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();
    $item = Item::factory()->create(['name' => 'Barcode Item', 'stock' => 2, 'min_stock' => 5]);

    StockOpname::factory()->create([
        'item_id' => $item->id,
        'user_id' => $staff->id,
        'reason_code' => 'miscount',
        'notes' => 'Audit Export Test',
    ]);

    // Staff forbidden from opnames.export
    $this->actingAs($staff)->get(route('opnames.export'))->assertStatus(403);

    // Admin export opnames CSV
    $exportRes = $this->actingAs($admin)->get(route('opnames.export'));
    $exportRes->assertStatus(200);
    $exportRes->assertHeader('content-type', 'text/csv; charset=UTF-8');
    $this->assertStringContainsString('Audit Export Test', $exportRes->streamedContent());

    // Admin export low-stock items CSV
    $lowExport = $this->actingAs($admin)->get(route('items.export', ['status' => 'low_stock']));
    $lowExport->assertStatus(200);
    $this->assertStringContainsString('Barcode Item', $lowExport->streamedContent());

    // Print report on opnames page
    $this->actingAs($admin)->get(route('opnames.print'))
        ->assertStatus(200)
        ->assertSee('Audit Export Test');
});

test('admin dashboard classifies fast moving, slow moving, and dead stock items', function () {
    $admin = User::factory()->admin()->create();
    $cat = Category::factory()->create();

    $fastItem = Item::factory()->create(['category_id' => $cat->id, 'name' => 'Barang Fast', 'stock' => 50]);
    $slowItem = Item::factory()->create(['category_id' => $cat->id, 'name' => 'Barang Slow', 'stock' => 20]);
    $deadItem = Item::factory()->create(['category_id' => $cat->id, 'name' => 'Barang Dead', 'stock' => 15]);

    StockTransaction::factory()->create(['item_id' => $fastItem->id, 'user_id' => $admin->id, 'type' => 'out', 'quantity' => 25]);
    StockTransaction::factory()->create(['item_id' => $slowItem->id, 'user_id' => $admin->id, 'type' => 'out', 'quantity' => 3]);

    $response = $this->actingAs($admin)->get(route('dashboard'));
    $response->assertStatus(200)
        ->assertSee('Fast Moving (30 Hari)')
        ->assertSee('Slow Moving (30 Hari)')
        ->assertSee('Dead Stock (30 Hari)')
        ->assertSee('Barang Fast')
        ->assertSee('Barang Slow')
        ->assertSee('Barang Dead');
});

test('stock-out automatically deducts active item batches in FEFO order and categories can toggle expiry tracking', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('categories.store'), [
        'name' => 'Obat & Suplemen',
        'description' => 'Produk kesehatan dengan tanggal kedaluwarsa',
        'track_expiry' => '1',
    ])->assertRedirect(route('categories.index'));

    $cat = Category::where('name', 'Obat & Suplemen')->firstOrFail();
    expect($cat->track_expiry)->toBeTrue();

    $item = Item::factory()->create(['category_id' => $cat->id, 'stock' => 20]);

    $earlierBatch = ItemBatch::factory()->create([
        'item_id' => $item->id,
        'batch_number' => 'LOT-EARLY',
        'quantity' => 5,
        'expired_at' => now()->addDays(15)->toDateString(),
    ]);

    $laterBatch = ItemBatch::factory()->create([
        'item_id' => $item->id,
        'batch_number' => 'LOT-LATE',
        'quantity' => 15,
        'expired_at' => now()->addMonths(4)->toDateString(),
    ]);

    // Stock-out 8 units -> should consume all 5 from LOT-EARLY and 3 from LOT-LATE
    $this->actingAs($admin)->post(route('transactions.store'), [
        'item_id' => $item->id,
        'type' => 'out',
        'quantity' => 8,
        'reason_code' => 'return',
        'notes' => 'Pengeluaran FEFO',
    ])->assertRedirect(route('transactions.index'));

    expect($item->fresh()->stock)->toBe(12);
    expect($earlierBatch->fresh()->quantity)->toBe(0);
    expect($laterBatch->fresh()->quantity)->toBe(12);
});
