<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->actingAs($this->admin);
});

test('dashboard page renders successfully with statistics', function () {
    $category = Category::factory()->create(['name' => 'Elektronik']);

    Item::factory()->create([
        'category_id' => $category->id,
        'name' => 'Laptop ROG',
        'stock' => 10,
        'price' => 15000000,
    ]);

    Item::factory()->create([
        'category_id' => $category->id,
        'name' => 'Mouse Gaming',
        'stock' => 2,
        'price' => 250000,
    ]);

    $response = $this->get(route('dashboard'));

    $response->assertStatus(200);
    $response->assertSee('STOCKIFY');
    $response->assertSee('Total Jenis Barang');
    $response->assertSee('Total Stok Fisik');
    $response->assertSee('Estimasi Valuasi Aset');
    $response->assertSee('Laptop ROG');
    $response->assertSee('Mouse Gaming');
    $response->assertSee('Elektronik');
});

test('items index page renders and displays items in table with rupiah format', function () {
    $category = Category::factory()->create(['name' => 'Alat Tulis Kantor (ATK)']);

    $item = Item::factory()->create([
        'category_id' => $category->id,
        'name' => 'Kertas HVS A4 80 GSM',
        'stock' => 50,
        'price' => 55000,
    ]);

    $response = $this->get(route('items.index'));

    $response->assertStatus(200);
    $response->assertSee('Data Barang Inventaris');
    $response->assertSee('Kertas HVS A4 80 GSM');
    $response->assertSee('Alat Tulis Kantor (ATK)');
    $response->assertSee('50 Unit');
    $response->assertSee('Rp 55.000');
    $response->assertSee('Rp 2.750.000'); // total value
});

test('items can be searched by name', function () {
    $category = Category::factory()->create(['name' => 'Elektronik']);

    $item1 = Item::factory()->create([
        'category_id' => $category->id,
        'name' => 'Keyboard Mechanical RGB',
    ]);

    $item2 = Item::factory()->create([
        'category_id' => $category->id,
        'name' => 'Monitor Ultrawide',
    ]);

    $response = $this->get(route('items.index', ['search' => 'Keyboard']));

    $response->assertStatus(200);
    $response->assertSee('Keyboard Mechanical RGB');
    $response->assertDontSee('Monitor Ultrawide');
});

test('items can be filtered by category', function () {
    $catElektronik = Category::factory()->create(['name' => 'Elektronik']);
    $catAtk = Category::factory()->create(['name' => 'ATK']);

    $item1 = Item::factory()->create([
        'category_id' => $catElektronik->id,
        'name' => 'Proyektor Mini',
    ]);

    $item2 = Item::factory()->create([
        'category_id' => $catAtk->id,
        'name' => 'Buku Agenda',
    ]);

    $response = $this->get(route('items.index', ['category_id' => $catElektronik->id]));

    $response->assertStatus(200);
    $response->assertSee('Proyektor Mini');
    $response->assertDontSee('Buku Agenda');
});

test('items can be filtered by stock status', function () {
    $cat = Category::factory()->create();

    $itemHabis = Item::factory()->create([
        'category_id' => $cat->id,
        'name' => 'Barang Stok Habis',
        'stock' => 0,
    ]);

    $itemMenipis = Item::factory()->create([
        'category_id' => $cat->id,
        'name' => 'Barang Stok Kritis',
        'stock' => 3,
    ]);

    $itemAman = Item::factory()->create([
        'category_id' => $cat->id,
        'name' => 'Barang Stok Aman',
        'stock' => 20,
    ]);

    // Test out of stock
    $response = $this->get(route('items.index', ['status' => 'out_of_stock']));
    $response->assertStatus(200);
    $response->assertSee('Barang Stok Habis');
    $response->assertDontSee('Barang Stok Kritis');
    $response->assertDontSee('Barang Stok Aman');

    // Test low stock
    $response2 = $this->get(route('items.index', ['status' => 'low_stock']));
    $response2->assertStatus(200);
    $response2->assertSee('Barang Stok Kritis');
    $response2->assertDontSee('Barang Stok Habis');
    $response2->assertDontSee('Barang Stok Aman');
});

test('create item page displays form with categories', function () {
    $cat = Category::factory()->create(['name' => 'Peralatan & Perkakas']);

    $response = $this->get(route('items.create'));

    $response->assertStatus(200);
    $response->assertSee('Tambah Barang Baru');
    $response->assertSee('Peralatan & Perkakas');
    $response->assertSee('Jumlah Stok Awal');
    $response->assertSee('Harga Satuan');
});

test('store item successfully creates item and redirects with flash message', function () {
    $cat = Category::factory()->create();

    $response = $this->post(route('items.store'), [
        'name' => 'Tang Potong Baja',
        'category_id' => $cat->id,
        'stock' => 15,
        'price' => 45000,
        'description' => 'Tang potong presisi untuk kabel.',
    ]);

    $response->assertRedirect(route('items.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('items', [
        'name' => 'Tang Potong Baja',
        'category_id' => $cat->id,
        'stock' => 15,
        'price' => 45000,
    ]);
});

test('validation prevents empty fields and negative stock or price', function () {
    $response = $this->post(route('items.store'), [
        'name' => '',
        'category_id' => '',
        'stock' => -5,
        'price' => -10000,
    ]);

    $response->assertSessionHasErrors(['name', 'category_id', 'stock', 'price']);
});

test('item detail page displays item information', function () {
    $cat = Category::factory()->create(['name' => 'Elektronik']);
    $item = Item::factory()->create([
        'category_id' => $cat->id,
        'name' => 'Webcam Full HD 1080p',
        'stock' => 8,
        'price' => 350000,
        'description' => 'Kamera dengan mikrofon built-in noise cancelling.',
    ]);

    $response = $this->get(route('items.show', $item));

    $response->assertStatus(200);
    $response->assertSee('Webcam Full HD 1080p');
    $response->assertSee('Elektronik');
    $response->assertSee('Rp 350.000');
    $response->assertSee('Kamera dengan mikrofon');
});

test('edit item page displays current item information', function () {
    $cat = Category::factory()->create();
    $item = Item::factory()->create([
        'category_id' => $cat->id,
        'name' => 'Spidol Permanen Hitam',
        'stock' => 20,
        'price' => 12000,
    ]);

    $response = $this->get(route('items.edit', $item));

    $response->assertStatus(200);
    $response->assertSee('Edit / Update Barang');
    $response->assertSee('Spidol Permanen Hitam');
    $response->assertSee('value="20"', false);
});

test('update item updates database and redirects with success flash message', function () {
    $cat = Category::factory()->create();
    $item = Item::factory()->create([
        'category_id' => $cat->id,
        'name' => 'Nama Lama',
        'stock' => 10,
        'price' => 50000,
    ]);

    $response = $this->put(route('items.update', $item), [
        'name' => 'Nama Baru Diperbarui',
        'category_id' => $cat->id,
        'stock' => 25,
        'price' => 60000,
        'description' => 'Keterangan diperbarui',
    ]);

    $response->assertRedirect(route('items.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('items', [
        'id' => $item->id,
        'name' => 'Nama Baru Diperbarui',
        'stock' => 25,
        'price' => 60000,
    ]);
});

test('destroy item deletes item from database and redirects with success message', function () {
    $cat = Category::factory()->create();
    $item = Item::factory()->create([
        'category_id' => $cat->id,
        'name' => 'Barang Untuk Dihapus',
    ]);

    $response = $this->delete(route('items.destroy', $item));

    $response->assertRedirect(route('items.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseMissing('items', [
        'id' => $item->id,
    ]);
});

test('categories management page lists categories and allows creating new category', function () {
    $response = $this->get(route('categories.index'));
    $response->assertStatus(200);
    $response->assertSee('Manajemen Kategori');

    // Create category
    $createResponse = $this->post(route('categories.store'), [
        'name' => 'Perlengkapan Medis & P3K',
        'description' => 'Obat-obatan dan perban kantor',
    ]);

    $createResponse->assertRedirect(route('categories.index'));
    $createResponse->assertSessionHas('success');

    $this->assertDatabaseHas('categories', [
        'name' => 'Perlengkapan Medis & P3K',
    ]);
});

test('category cannot be deleted if it has associated items', function () {
    $cat = Category::factory()->create(['name' => 'Kategori Terisi']);
    Item::factory()->create([
        'category_id' => $cat->id,
        'name' => 'Barang Terkait',
    ]);

    $response = $this->delete(route('categories.destroy', $cat));

    $response->assertRedirect(route('categories.index'));
    $response->assertSessionHas('error');

    $this->assertDatabaseHas('categories', [
        'id' => $cat->id,
    ]);
});
