<?php

use App\Livewire\DashboardQuickSearch;
use App\Livewire\PendingOpnameBadge;
use App\Livewire\QuickStockTransaction;
use App\Models\Category;
use App\Models\Item;
use App\Models\StockOpname;
use App\Models\User;
use Livewire\Livewire;

test('livewire dashboard quick search filters by name, SKU, category, and stock status', function () {
    $staff = User::factory()->staff()->create();
    $catElec = Category::factory()->create(['name' => 'Elektronik']);
    $catAtk = Category::factory()->create(['name' => 'ATK']);

    $router = Item::factory()->create([
        'category_id' => $catElec->id,
        'name' => 'Router MikroTik',
        'stock' => 2,
        'min_stock' => 5,
    ]);

    $paper = Item::factory()->create([
        'category_id' => $catAtk->id,
        'name' => 'Kertas Folio',
        'stock' => 30,
        'min_stock' => 5,
    ]);

    $this->actingAs($staff);

    // Search by SKU
    Livewire::test(DashboardQuickSearch::class)
        ->set('search', $router->sku)
        ->assertSee('Router MikroTik')
        ->assertDontSee('Kertas Folio')
        ->call('resetFilters')
        ->assertSee('Kertas Folio')
        ->call('setStatus', 'low_stock')
        ->assertSee('Router MikroTik')
        ->assertDontSee('Kertas Folio')
        ->set('categoryId', (string) $catAtk->id)
        ->assertSee('Tidak ada barang yang cocok');
});

test('livewire pending opname badge displays count for admin and hides for staff', function () {
    $admin = User::factory()->admin()->create();
    $staff = User::factory()->staff()->create();

    StockOpname::factory()->count(2)->create(['status' => 'pending']);
    StockOpname::factory()->create(['status' => 'approved']);

    Livewire::actingAs($admin)
        ->test(PendingOpnameBadge::class)
        ->assertViewHas('pendingCount', 2)
        ->assertSeeHtml('bg-rose-500')
        ->assertSee('2');

    Livewire::actingAs($staff)
        ->test(PendingOpnameBadge::class)
        ->assertViewHas('pendingCount', 0)
        ->assertDontSeeHtml('bg-rose-500');
});

test('livewire quick stock transaction modal validates and mutates stock atomically', function () {
    $staff = User::factory()->staff()->create();
    $item = Item::factory()->create(['name' => 'Mouse Optic', 'stock' => 10]);

    $this->actingAs($staff);

    // Attempt stock-out exceeding available stock
    Livewire::test(QuickStockTransaction::class)
        ->call('openModal', $item->id, 'out')
        ->assertSet('isOpen', true)
        ->set('quantity', 15)
        ->call('save')
        ->assertSee('tidak mencukupi');

    expect($item->fresh()->stock)->toBe(10);

    // Valid stock-in
    Livewire::test(QuickStockTransaction::class)
        ->call('openModal', $item->id, 'in')
        ->set('quantity', 5)
        ->set('reasonCode', 'restock')
        ->set('notes', 'Tambah via Livewire Modal')
        ->call('save')
        ->assertSet('isOpen', false)
        ->assertDispatched('stock-updated');

    expect($item->fresh()->stock)->toBe(15);

    $this->assertDatabaseHas('stock_transactions', [
        'item_id' => $item->id,
        'user_id' => $staff->id,
        'type' => 'in',
        'quantity' => 5,
        'reason_code' => 'restock',
        'notes' => 'Tambah via Livewire Modal',
    ]);
});
