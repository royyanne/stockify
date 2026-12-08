<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\StockTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ItemBatchController extends Controller
{
    /**
     * Write off an expired batch with remaining stock atomically.
     */
    public function writeOff(ItemBatch $batch): RedirectResponse
    {
        try {
            $result = DB::transaction(function () use ($batch): array {
                /** @var ItemBatch $lockedBatch */
                $lockedBatch = ItemBatch::lockForUpdate()->findOrFail($batch->id);

                /** @var Item $item */
                $item = Item::lockForUpdate()->findOrFail($lockedBatch->item_id);

                if ($lockedBatch->quantity <= 0) {
                    throw new InvalidArgumentException("Batch '{$lockedBatch->batch_number}' sudah kosong dan tidak dapat di-write-off.");
                }

                if (! $lockedBatch->isExpired()) {
                    throw new InvalidArgumentException("Batch '{$lockedBatch->batch_number}' belum melewati tanggal kedaluwarsa.");
                }

                $writeOffQty = (int) $lockedBatch->quantity;

                if ($item->stock < $writeOffQty) {
                    throw new InvalidArgumentException(
                        "Stok master '{$item->name}' ({$item->stock} {$item->unitLabel()}) lebih kecil dari kuantitas batch ({$writeOffQty} {$item->unitLabel()})."
                    );
                }

                $item->stock -= $writeOffQty;
                $item->save();

                $lockedBatch->quantity = 0;
                $lockedBatch->save();

                StockTransaction::create([
                    'item_id' => $item->id,
                    'user_id' => Auth::id(),
                    'type' => 'out',
                    'quantity' => $writeOffQty,
                    'reason_code' => 'expired',
                    'notes' => "Write-off batch kedaluwarsa #{$lockedBatch->batch_number} (Exp: {$lockedBatch->expired_at?->format('d M Y')})",
                ]);

                return [
                    'batch_number' => $lockedBatch->batch_number,
                    'item_name' => $item->name,
                    'qty' => $writeOffQty,
                    'unit' => $item->unitLabel(),
                ];
            });

            return back()->with(
                'success',
                "Batch kedaluwarsa #{$result['batch_number']} ({$result['qty']} {$result['unit']} {$result['item_name']}) berhasil di-write-off dan dicatat ke Riwayat Stok."
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
