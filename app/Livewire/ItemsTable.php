<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Item;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ItemsTable extends Component
{
    use WithPagination;

    #[Url]
    public ?string $search = '';

    #[Url(as: 'category_id')]
    public ?string $categoryId = '';

    #[Url]
    public ?string $status = '';

    #[Url]
    public ?string $sort = 'latest';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryId(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function updatedSort(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->categoryId = '';
        $this->status = '';
        $this->sort = 'latest';
        $this->resetPage();
    }

    #[On('stock-updated')]
    public function refreshItems(): void
    {
        // Re-render when quick stock modal updates stock
    }

    public function render()
    {
        $searchTerm = $this->search ?? '';
        $catId = ($this->categoryId ?? '') !== '' ? (int) $this->categoryId : null;
        $statusFilter = $this->status ?? '';
        $sortBy = $this->sort ?? 'latest';

        $query = Item::query()->with(['category', 'supplier']);

        if (! blank($searchTerm)) {
            $query->search($searchTerm);
        }

        if ($catId !== null) {
            $query->category($catId);
        }

        if (! blank($statusFilter)) {
            $query->stockStatus($statusFilter);
        }

        match ($sortBy) {
            'name_asc' => $query->orderBy('name', 'asc'),
            'name_desc' => $query->orderBy('name', 'desc'),
            'stock_asc' => $query->orderBy('stock', 'asc'),
            'stock_desc' => $query->orderBy('stock', 'desc'),
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest('id'),
        };

        $items = $query->paginate(10);
        $categories = Category::orderBy('name')->get();

        return view('livewire.items-table', [
            'items' => $items,
            'categories' => $categories,
        ]);
    }
}
