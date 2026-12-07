<?php

namespace App\Livewire;

use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\StockOpname;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

    public function save(): void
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
            $itemName = DB::transaction(function () use ($validated): string {
                /** @var Item $item */
                $item = Item::lockForUpdate()->findOrFail($validated['itemId']);
                $qty = (int) $validated['quantity'];

                if ($validated['type'] === 'out' && $item->stock < $qty) {
                    throw new InvalidArgumentException(
                        "Stok '{$item->name}' tidak mencukupi (tersedia: {$item->stock} unit)."
                    );
                }

                if ($validated['type'] === 'in') {
                    $item->stock += $qty;
                } else {
                    $item->stock -= $qty;

                    $remainingToDeduct = $qty;
                    $activeBatches = ItemBatch::where('item_id', $item->id)
                        ->where('quantity', '>', 0)
                        ->orderByRaw('CASE WHEN expired_at IS NULL THEN 1 ELSE 0 END, expired_at ASC')
                        ->lockForUpdate()
                        ->get();

                    foreach ($activeBatches as $activeBatch) {
                        if ($remainingToDeduct <= 0) {
                            break;
                        }
                        $deduct = min($remainingToDeduct, (int) $activeBatch->quantity);
                        $activeBatch->quantity -= $deduct;
                        $activeBatch->save();
                        $remainingToDeduct -= $deduct;
                    }
                }

                $item->save();

                StockTransaction::create([
                    'item_id' => $item->id,
                    'user_id' => Auth::id(),
                    'type' => $validated['type'],
                    'quantity' => $qty,
                    'reason_code' => $validated['reasonCode'] !== '' ? $validated['reasonCode'] : null,
                    'notes' => $validated['notes'] !== '' ? $validated['notes'] : 'Mutasi cepat via Livewire',
                ]);

                return $item->name;
            });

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
