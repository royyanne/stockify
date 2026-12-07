<?php

namespace App\Livewire;

use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class TransactionsTable extends Component
{
    use WithPagination;

    #[Url]
    public ?string $search = '';

    #[Url]
    public ?string $type = '';

    #[Url(as: 'item_id')]
    public ?string $itemId = '';

    #[Url(as: 'start_date')]
    public ?string $startDate = '';

    #[Url(as: 'end_date')]
    public ?string $endDate = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedType(): void
    {
        $this->resetPage();
    }

    public function updatedItemId(): void
    {
        $this->resetPage();
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->type = '';
        $this->itemId = '';
        $this->startDate = '';
        $this->endDate = '';
        $this->resetPage();
    }

    #[On('stock-updated')]
    public function refreshTransactions(): void
    {
        // Re-render when quick stock modal saves a transaction
    }

    public function render()
    {
        $user = Auth::user();

        $query = StockTransaction::with(['item.category', 'user', 'supplier'])
            ->latest('id');

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if (! blank($this->type)) {
            $query->type($this->type);
        }

        if (($this->itemId ?? '') !== '') {
            $query->where('item_id', (int) $this->itemId);
        }

        if (! blank($this->search)) {
            $term = trim($this->search);
            $query->where(function ($q) use ($term): void {
                $q->where('notes', 'like', "%{$term}%")
                    ->orWhereHas('item', fn ($iq) => $iq->where('name', 'like', "%{$term}%"))
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$term}%"));
            });
        }

        if (! blank($this->startDate)) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }

        if (! blank($this->endDate)) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        $totalInQty = (int) (clone $query)->where('type', 'in')->sum('quantity');
        $totalOutQty = (int) (clone $query)->where('type', 'out')->sum('quantity');

        $transactions = $query->paginate(15);
        $items = Item::with('category')->orderBy('name')->get();

        return view('livewire.transactions-table', [
            'transactions' => $transactions,
            'items' => $items,
            'totalInQty' => $totalInQty,
            'totalOutQty' => $totalOutQty,
        ]);
    }
}
