<?php

use App\Livewire\ItemsTable;
use App\Livewire\TransactionsTable;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Item;
use App\Models\RestockOrder;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('QR code features are completely removed from inventory, transactions, and opnames', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('items.index'))
        ->assertStatus(200)
        ->assertDontSee('openQrModal')
        ->assertDontSee('qrcode.min.js');

    $this->actingAs($admin)->get(route('transactions.create'))
        ->assertStatus(200)
        ->assertDontSee('Scan QR Code')
        ->assertDontSee('html5-qrcode');

    $this->actingAs($admin)->get(route('opnames.index'))
        ->assertStatus(200)
        ->assertDontSee('Scan QR / Barcode')
        ->assertDontSee('html5-qrcode');
});

test('login enforces rate limiting after 5 failed attempts', function () {
    User::factory()->create([
        'email' => 'ratelimit@stockify.com',
        'password' => Hash::make('correct-password'),
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('login.attempt'), [
            'email' => 'ratelimit@stockify.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    $blockedResponse = $this->post(route('login.attempt'), [
        'email' => 'ratelimit@stockify.com',
        'password' => 'correct-password',
    ]);

    $blockedResponse->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('forgot password and reset password flow works', function () {
    $user = User::factory()->create([
        'email' => 'forgot@stockify.com',
        'password' => Hash::make('oldpass123'),
    ]);

    $this->get(route('password.request'))
        ->assertStatus(200)
        ->assertSee('Reset Kata Sandi');

    $this->post(route('password.email'), ['email' => 'forgot@stockify.com'])
        ->assertSessionHas('success');

    $token = Password::createToken($user);

    $this->get(route('password.reset', ['token' => $token, 'email' => 'forgot@stockify.com']))
        ->assertStatus(200)
        ->assertSee('Atur Ulang Kata Sandi');

    $this->post(route('password.update'), [
        'token' => $token,
        'email' => 'forgot@stockify.com',
        'password' => 'newpass12345',
        'password_confirmation' => 'newpass12345',
    ])->assertRedirect(route('login'))
        ->assertSessionHas('success');

    expect(Hash::check('newpass12345', $user->fresh()->password))->toBeTrue();
});

test('admin can upload, update, and delete product photo and old image is cleaned up', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    $file1 = UploadedFile::fake()->image('produk1.jpg');

    $this->actingAs($admin)->post(route('items.store'), [
        'name' => 'Kamera Mirrorless',
        'category_id' => $category->id,
        'stock' => 5,
        'price' => 8500000,
        'image' => $file1,
    ])->assertRedirect(route('items.index'));

    $item = Item::where('name', 'Kamera Mirrorless')->firstOrFail();
    expect($item->image)->not->toBeNull();
    Storage::disk('public')->assertExists($item->image);

    $oldPath = $item->image;
    $file2 = UploadedFile::fake()->image('produk2.png');

    $this->actingAs($admin)->put(route('items.update', $item), [
        'name' => 'Kamera Mirrorless V2',
        'category_id' => $category->id,
        'stock' => 5,
        'price' => 9000000,
        'image' => $file2,
    ])->assertRedirect(route('items.index'));

    $newPath = $item->fresh()->image;
    expect($newPath)->not->toBe($oldPath);
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($newPath);

    $this->actingAs($admin)->delete(route('items.destroy', $item))
        ->assertRedirect(route('items.index'));

    Storage::disk('public')->assertMissing($newPath);
});

test('multi-item purchase order creates multiple line items and supports partial receiving', function () {
    $staff = User::factory()->staff()->create();
    $item1 = Item::factory()->create(['name' => 'Mouse A', 'stock' => 2]);
    $item2 = Item::factory()->create(['name' => 'Keyboard B', 'stock' => 1]);

    $this->actingAs($staff)->post(route('restocks.store'), [
        'status' => 'ordered',
        'notes' => 'PO Multi Item',
        'items' => [
            ['item_id' => $item1->id, 'ordered_qty' => 10],
            ['item_id' => $item2->id, 'ordered_qty' => 5],
        ],
    ])->assertRedirect();

    $order = RestockOrder::with('items')->latest('id')->firstOrFail();
    expect($order->items)->toHaveCount(2);

    $line1 = $order->items->firstWhere('item_id', $item1->id);
    $line2 = $order->items->firstWhere('item_id', $item2->id);

    $this->actingAs($staff)->post(route('restocks.receive', $order), [
        'receive_qty' => [
            $line1->id => 4,
            $line2->id => 5,
        ],
    ])->assertRedirect(route('restocks.show', $order));

    expect($order->fresh()->status)->toBe('partial');
    expect($item1->fresh()->stock)->toBe(6);
    expect($item2->fresh()->stock)->toBe(6);
});

test('master data changes create audit logs viewable only by admin', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();
    $category = Category::factory()->create();

    $this->actingAs($staff)->get(route('audit-logs.index'))->assertStatus(403);

    $this->actingAs($admin)->post(route('items.store'), [
        'name' => 'Monitor Audit',
        'category_id' => $category->id,
        'stock' => 10,
        'price' => 1500000,
    ]);

    $item = Item::where('name', 'Monitor Audit')->firstOrFail();

    $this->actingAs($admin)->put(route('items.update', $item), [
        'name' => 'Monitor Audit Pro',
        'category_id' => $category->id,
        'stock' => 10,
        'price' => 1750000,
    ]);

    $this->assertDatabaseHas('audit_logs', [
        'auditable_type' => Item::class,
        'auditable_id' => $item->id,
        'event' => 'updated',
        'user_id' => $admin->id,
    ]);

    $supplier = Supplier::factory()->create(['name' => 'PT Audit Supplier']);
    $this->actingAs($admin)->put(route('suppliers.update', $supplier), [
        'name' => 'PT Audit Supplier Baru',
        'lead_time_days' => 5,
    ]);

    expect(AuditLog::where('auditable_type', Supplier::class)->where('event', 'updated')->exists())->toBeTrue();

    $this->actingAs($admin)->get(route('audit-logs.index'))
        ->assertStatus(200)
        ->assertSee('Monitor Audit Pro');
});

test('livewire items table and transactions table filter reactively without page reload', function () {
    $admin = User::factory()->admin()->create();
    $cat = Category::factory()->create(['name' => 'Aksesoris']);
    $itemA = Item::factory()->create(['category_id' => $cat->id, 'name' => 'Webcam HD', 'stock' => 2, 'min_stock' => 5]);
    $itemB = Item::factory()->create(['category_id' => $cat->id, 'name' => 'Mousepad XL', 'stock' => 25, 'min_stock' => 5]);

    StockTransaction::factory()->create([
        'item_id' => $itemA->id,
        'user_id' => $admin->id,
        'type' => 'in',
        'quantity' => 10,
        'notes' => 'Masuk Webcam',
    ]);

    StockTransaction::factory()->create([
        'item_id' => $itemB->id,
        'user_id' => $admin->id,
        'type' => 'out',
        'quantity' => 3,
        'notes' => 'Keluar Mousepad',
    ]);

    Livewire::actingAs($admin)
        ->test(ItemsTable::class)
        ->set('search', 'Webcam')
        ->assertSee('Webcam HD')
        ->assertDontSee('Mousepad XL')
        ->call('resetFilters')
        ->set('status', 'low_stock')
        ->assertSee('Webcam HD')
        ->assertDontSee('Mousepad XL');

    Livewire::actingAs($admin)
        ->test(TransactionsTable::class)
        ->set('type', 'out')
        ->assertSee('Keluar Mousepad')
        ->assertDontSee('Masuk Webcam');
});
