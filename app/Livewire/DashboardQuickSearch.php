<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Item;
use Livewire\Attributes\On;
use Livewire\Component;

class DashboardQuickSearch extends Component
{
    public ?string $search = '';

    public ?string $categoryId = '';

    public ?string $status = '';

    public function mount(?string $search = '', int|string|null $categoryId = '', ?string $status = ''): void
    {
        $this->search = $search ?? '';
        $this->categoryId = $categoryId !== null && $categoryId !== '' ? (string) $categoryId : '';
        $this->status = $status ?? '';
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->categoryId = '';
        $this->status = '';
    }

    #[On('stock-updated')]
    public function refreshResults(): void
    {
        // Re-renders automatically when stock is mutated via Livewire
    }

    public function render()
    {
        $search = $this->search ?? '';
        $categoryId = ($this->categoryId ?? '') !== '' ? (int) $this->categoryId : null;
        $status = ($this->status ?? '') !== '' ? $this->status : null;

        $query = Item::query()
            ->with('category')
            ->search($search)
            ->category($categoryId)
            ->stockStatus($status)
            ->orderBy('stock', 'asc')
            ->latest('id');

        $totalMatches = (clone $query)->count();
        $items = $query->take(8)->get();
        $categories = Category::orderBy('name')->get();

        return view('livewire.dashboard-quick-search', [
            'items' => $items,
            'totalMatches' => $totalMatches,
            'categories' => $categories,
        ]);
    }
}
