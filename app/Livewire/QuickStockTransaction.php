<?php

namespace App\Livewire;

use App\Models\Item;
use App\Models\StockOpname;
use App\Services\StockMutationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use Livewire\Attributes\On;
use Livewire\Component;

class QuickStockTransaction extends Component
{
    public bool $isOpen = false;

    public string $itemId = '';

    public string $type = 'in';

    public int $quantity = 1;

    public string $reasonCode = '';

    public string $notes = '';

    public ?string $errorMessage = null;

    #[On('open-quick-stock')]
    public function openModal(?int $itemId = null, string $type = 'in'): void
    {
        $this->resetValidation();
        $this->errorMessage = null;
        $this->itemId = $itemId ? (string) $itemId : '';
        $this->type = in_array($type, ['in', 'out'], true) ? $type : 'in';
        $this->quantity = 1;
        $this->reasonCode = '';
        $this->notes = '';
        $this->isOpen = true;
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
        $this->errorMessage = null;
    }

    public function save(StockMutationService $stockMutationService): void
    {
        if (! Auth::check()) {
            abort(403);
        }

        $validated = $this->validate([
            'itemId' => ['required', 'integer', 'exists:items,id'],
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reasonCode' => ['nullable', 'string', Rule::in(array_keys(StockOpname::REASON_CODES))],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'itemId.required' => 'Silakan pilih barang inventaris.',
            'quantity.min' => 'Jumlah minimal 1 unit.',
        ]);

        try {
            $result = $stockMutationService->mutate(
                itemId: (int) $validated['itemId'],
                type: $validated['type'],
                quantity: (int) $validated['quantity'],
                userId: (int) Auth::id(),
                reasonCode: $validated['reasonCode'] !== '' ? $validated['reasonCode'] : null,
                notes: $validated['notes'] !== '' ? $validated['notes'] : 'Mutasi cepat via Livewire',
            );

            $itemName = $result['item']->name;

            $this->isOpen = false;
            $this->dispatch('stock-updated');
            $this->dispatch('toast-notify', message: "Mutasi stok '{$itemName}' berhasil disimpan!");
        } catch (InvalidArgumentException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render()
    {
        $items = Item::with('category')->orderBy('name')->get();
        $selectedItem = $this->itemId !== '' ? $items->firstWhere('id', (int) $this->itemId) : null;

        return view('livewire.quick-stock-transaction', [
            'items' => $items,
            'selectedItem' => $selectedItem,
        ]);
    }
}
