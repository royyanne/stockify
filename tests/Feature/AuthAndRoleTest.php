<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;

test('unauthenticated user is redirected to login page when accessing dashboard', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('login page renders properly with demo credentials hint', function () {
    $response = $this->get(route('login'));
    $response->assertStatus(200);
    $response->assertSee('STOCKIFY');
    $response->assertSee('admin@stockify.com');
    $response->assertSee('staff@stockify.com');
});

test('login page hides demo credentials in production environment', function () {
    app()->detectEnvironment(fn () => 'production');

    $response = $this->get(route('login'));
    $response->assertStatus(200);
    $response->assertSee('STOCKIFY');
    $response->assertDontSee('Akun Demo Siap Pakai');
    $response->assertDontSee('admin@stockify.com');
    $response->assertDontSee('staff@stockify.com');
});

test('admin can login with valid credentials and is redirected to admin dashboard', function () {
    $admin = User::factory()->admin()->create([
        'email' => 'admin_test@stockify.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->post(route('login.attempt'), [
        'email' => 'admin_test@stockify.com',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($admin);
});

test('staff can login with valid credentials and is redirected to staff dashboard', function () {
    $staff = User::factory()->staff()->create([
        'email' => 'staff_test@stockify.com',
        'password' => bcrypt('password'),
    ]);

    $response = $this->post(route('login.attempt'), [
        'email' => 'staff_test@stockify.com',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('staff.dashboard'));
    $this->assertAuthenticatedAs($staff);
});

test('staff logging in after visiting admin url is redirected to staff dashboard instead of intended admin url', function () {
    $staff = User::factory()->staff()->create([
        'email' => 'staff_intended@stockify.com',
        'password' => bcrypt('password'),
    ]);

    // Simulate unauthenticated visit to an admin-only route (/users) setting url.intended
    $this->get(route('users.index'))->assertRedirect(route('login'));

    $response = $this->post(route('login.attempt'), [
        'email' => 'staff_intended@stockify.com',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('staff.dashboard'));
    $this->assertAuthenticatedAs($staff);
});

test('admin cannot access staff dashboard and staff cannot access admin dashboard', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();

    $this->actingAs($admin)->get(route('admin.dashboard'))
        ->assertStatus(200)
        ->assertSee('Dashboard Eksekutif')
        ->assertSee('Manajemen User')
        ->assertSee('Grafik Perkembangan Inventaris');

    $this->actingAs($admin)->get(route('staff.dashboard'))
        ->assertStatus(403);

    $this->actingAs($staff)->get(route('staff.dashboard'))
        ->assertStatus(200)
        ->assertSee('Mode Operasional Gudang')
        ->assertSee('Lihat Inventaris')
        ->assertDontSee('Manajemen User');

    $this->actingAs($staff)->get(route('admin.dashboard'))
        ->assertStatus(403);
});

test('custom 403 error page displays back to dashboard button', function () {
    $staff = User::factory()->staff()->create();

    $response = $this->actingAs($staff)->get(route('users.index'));

    $response->assertStatus(403);
    $response->assertSee('Kembali ke Dashboard');
});

test('login fails with invalid credentials', function () {
    User::factory()->create([
        'email' => 'user_test@stockify.com',
        'password' => bcrypt('correct-password'),
    ]);

    $response = $this->post(route('login.attempt'), [
        'email' => 'user_test@stockify.com',
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('authenticated user can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});

test('staff can view dashboard, items, and transactions', function () {
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create(['name' => 'Elektronik']);
    Item::factory()->create(['category_id' => $category->id, 'name' => 'Keyboard Mechanical']);

    $response = $this->actingAs($staff)->get(route('dashboard'));
    $response->assertStatus(200);
    $response->assertSee('Staff Gudang');
    $response->assertSee('Total Jenis Barang');
    $response->assertSee('Total Stok Fisik');
    // Staff should not see the asset valuation card
    $response->assertDontSee('Estimasi Valuasi Aset');

    $itemsResponse = $this->actingAs($staff)->get(route('items.index'));
    $itemsResponse->assertStatus(200);
    $itemsResponse->assertSee('Keyboard Mechanical');
    // Staff should not see create item or edit/delete buttons
    $itemsResponse->assertDontSee('Tambah Barang');
});

test('staff is forbidden from accessing admin-only item routes', function () {
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create();
    $item = Item::factory()->create(['category_id' => $category->id]);

    // Create item
    $this->actingAs($staff)->get(route('items.create'))->assertStatus(403);
    $this->actingAs($staff)->post(route('items.store'), [
        'name' => 'Unauthorized Item',
        'category_id' => $category->id,
        'stock' => 10,
        'price' => 10000,
    ])->assertStatus(403);

    // Edit item
    $this->actingAs($staff)->get(route('items.edit', $item))->assertStatus(403);
    $this->actingAs($staff)->put(route('items.update', $item), [
        'name' => 'Updated Item',
        'category_id' => $category->id,
        'stock' => 10,
        'price' => 10000,
    ])->assertStatus(403);

    // Delete item
    $this->actingAs($staff)->delete(route('items.destroy', $item))->assertStatus(403);

    // Export items
    $this->actingAs($staff)->get(route('items.export'))->assertStatus(403);
});

test('staff is forbidden from accessing categories and users management', function () {
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create();

    // Category routes
    $this->actingAs($staff)->get(route('categories.index'))->assertStatus(403);
    $this->actingAs($staff)->post(route('categories.store'), ['name' => 'New Cat'])->assertStatus(403);
    $this->actingAs($staff)->delete(route('categories.destroy', $category))->assertStatus(403);

    // User management routes
    $this->actingAs($staff)->get(route('users.index'))->assertStatus(403);
    $this->actingAs($staff)->post(route('users.store'), [
        'name' => 'New Guy',
        'email' => 'guy@stockify.com',
        'role' => 'staff',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ])->assertStatus(403);
});

test('stock in transaction increases physical stock and creates audit log', function () {
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create();
    $item = Item::factory()->create([
        'category_id' => $category->id,
        'stock' => 10,
    ]);

    $response = $this->actingAs($staff)->post(route('transactions.store'), [
        'item_id' => $item->id,
        'type' => 'in',
        'quantity' => 15,
        'notes' => 'Penerimaan stok dari supplier vendor A',
    ]);

    $response->assertRedirect(route('transactions.index'));
    $response->assertSessionHas('success');

    // Check item stock updated
    $this->assertEquals(25, $item->fresh()->stock);

    // Check transaction created
    $this->assertDatabaseHas('stock_transactions', [
        'item_id' => $item->id,
        'user_id' => $staff->id,
        'type' => 'in',
        'quantity' => 15,
        'notes' => 'Penerimaan stok dari supplier vendor A',
    ]);
});

test('stock out transaction decreases physical stock and creates audit log', function () {
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create();
    $item = Item::factory()->create([
        'category_id' => $category->id,
        'stock' => 20,
    ]);

    $response = $this->actingAs($staff)->post(route('transactions.store'), [
        'item_id' => $item->id,
        'type' => 'out',
        'quantity' => 8,
        'notes' => 'Pengeluaran untuk display toko cabang',
    ]);

    $response->assertRedirect(route('transactions.index'));
    $response->assertSessionHas('success');

    // Check item stock updated
    $this->assertEquals(12, $item->fresh()->stock);

    // Check transaction created
    $this->assertDatabaseHas('stock_transactions', [
        'item_id' => $item->id,
        'user_id' => $staff->id,
        'type' => 'out',
        'quantity' => 8,
    ]);
});

test('stock out transaction fails when quantity exceeds current physical stock', function () {
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create();
    $item = Item::factory()->create([
        'category_id' => $category->id,
        'stock' => 5,
    ]);

    $response = $this->actingAs($staff)->post(route('transactions.store'), [
        'item_id' => $item->id,
        'type' => 'out',
        'quantity' => 10, // exceeds 5
        'notes' => 'Mencoba ambil lebih dari stok yang ada',
    ]);

    $response->assertSessionHas('error');
    // Stock remains unchanged
    $this->assertEquals(5, $item->fresh()->stock);
    $this->assertDatabaseMissing('stock_transactions', [
        'item_id' => $item->id,
        'quantity' => 10,
    ]);
});

test('transaction audit trail filters: staff only sees their own transactions while admin sees all', function () {
    $admin = User::factory()->admin()->create(['name' => 'Admin Boss']);
    $staff1 = User::factory()->staff()->create(['name' => 'Staff Ahmad']);
    $staff2 = User::factory()->staff()->create(['name' => 'Staff Budi']);

    $category = Category::factory()->create();
    $item = Item::factory()->create(['category_id' => $category->id]);

    $tx1 = StockTransaction::factory()->create([
        'item_id' => $item->id,
        'user_id' => $staff1->id,
        'type' => 'in',
        'quantity' => 100,
        'notes' => 'Transaksi Khusus Ahmad',
    ]);

    $tx2 = StockTransaction::factory()->create([
        'item_id' => $item->id,
        'user_id' => $staff2->id,
        'type' => 'out',
        'quantity' => 50,
        'notes' => 'Transaksi Khusus Budi',
    ]);

    // Staff 1 view
    $responseStaff1 = $this->actingAs($staff1)->get(route('transactions.index'));
    $responseStaff1->assertStatus(200);
    $responseStaff1->assertSee('Transaksi Khusus Ahmad');
    $responseStaff1->assertDontSee('Transaksi Khusus Budi');

    // Admin view
    $responseAdmin = $this->actingAs($admin)->get(route('transactions.index'));
    $responseAdmin->assertStatus(200);
    $responseAdmin->assertSee('Transaksi Khusus Ahmad');
    $responseAdmin->assertSee('Transaksi Khusus Budi');
});

test('admin can manage users: view, create, update, and delete other user', function () {
    $admin = User::factory()->admin()->create(['name' => 'Super Admin']);
    $otherUser = User::factory()->staff()->create(['name' => 'Target User', 'email' => 'target@stockify.com']);

    // Admin can view users list
    $response = $this->actingAs($admin)->get(route('users.index'));
    $response->assertStatus(200);
    $response->assertSee('Kelola User');
    $response->assertSee('Target User');

    // Admin can create a new user
    $createResponse = $this->actingAs($admin)->post(route('users.store'), [
        'name' => 'Staff Baru',
        'email' => 'staff.baru@stockify.com',
        'role' => 'staff',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ]);
    $createResponse->assertRedirect(route('users.index'));
    $this->assertDatabaseHas('users', ['email' => 'staff.baru@stockify.com', 'role' => 'staff']);

    // Admin can update a user
    $updateResponse = $this->actingAs($admin)->put(route('users.update', $otherUser), [
        'name' => 'Target User Promoted',
        'email' => 'target@stockify.com',
        'role' => 'admin',
    ]);
    $updateResponse->assertRedirect(route('users.index'));
    $this->assertDatabaseHas('users', ['id' => $otherUser->id, 'role' => 'admin', 'name' => 'Target User Promoted']);

    // Admin cannot delete self
    $selfDeleteResponse = $this->actingAs($admin)->delete(route('users.destroy', $admin));
    $selfDeleteResponse->assertRedirect(route('users.index'));
    $selfDeleteResponse->assertSessionHas('error');
    $this->assertDatabaseHas('users', ['id' => $admin->id]);

    // Admin can delete another user
    $deleteOtherResponse = $this->actingAs($admin)->delete(route('users.destroy', $otherUser));
    $deleteOtherResponse->assertRedirect(route('users.index'));
    $deleteOtherResponse->assertSessionHas('success');
    $this->assertDatabaseMissing('users', ['id' => $otherUser->id]);
});

test('admin can export inventory and transactions to CSV', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create(['name' => 'Elektronik']);
    $item = Item::factory()->create(['category_id' => $category->id, 'name' => 'Barang Export']);

    StockTransaction::factory()->create([
        'item_id' => $item->id,
        'user_id' => $admin->id,
        'type' => 'in',
        'quantity' => 20,
        'notes' => 'Catatan Export CSV',
    ]);

    // Export items CSV
    $itemExportResponse = $this->actingAs($admin)->get(route('items.export'));
    $itemExportResponse->assertStatus(200);
    $itemExportResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');
    $this->assertStringContainsString('Barang Export', $itemExportResponse->streamedContent());

    // Export transactions CSV
    $txExportResponse = $this->actingAs($admin)->get(route('transactions.export'));
    $txExportResponse->assertStatus(200);
    $txExportResponse->assertHeader('content-type', 'text/csv; charset=UTF-8');
    $this->assertStringContainsString('Catatan Export CSV', $txExportResponse->streamedContent());
});
