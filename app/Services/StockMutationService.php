<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StockMutationService
{
    /**
     * Atomically mutate item stock, synchronize FEFO batches, and record a stock transaction.
     *
     * @return array{item: Item, transaction: StockTransaction}
     */
    public function mutate(
        int $itemId,
        string $type,
        int $quantity,
        int $userId,
        ?int $supplierId = null,
        ?string $reasonCode = null,
        ?string $notes = null,
        ?string $batchNumber = null,
        ?string $expiredAt = null,
    ): array {
        if (! in_array($type, ['in', 'out'], true)) {
            throw new InvalidArgumentException("Jenis transaksi '{$type}' tidak valid.");
        }

        if ($quantity < 1) {
            throw new InvalidArgumentException('Jumlah mutasi stok minimal 1 unit.');
        }

        return DB::transaction(function () use (
            $itemId,
            $type,
            $quantity,
            $userId,
            $supplierId,
            $reasonCode,
            $notes,
            $batchNumber,
            $expiredAt,
        ): array {
            /** @var Item $item */
            $item = Item::lockForUpdate()->findOrFail($itemId);

            if ($type === 'out' && $item->stock < $quantity) {
                throw new InvalidArgumentException(
                    "Stok fisik untuk barang '{$item->name}' tidak mencukupi! Stok saat ini: {$item->stock} unit, sedangkan permintaan keluar: {$quantity} unit."
                );
            }

            if ($type === 'in') {
                $item->stock += $quantity;
            } else {
                $item->stock -= $quantity;
                $this->deductBatchesFefo($item->id, $quantity);
            }

            $item->save();

            if ($type === 'in' && ! blank($batchNumber)) {
                $this->addOrIncrementBatch($item->id, trim($batchNumber), $quantity, $expiredAt);
            }

            $transaction = StockTransaction::create([
                'item_id' => $item->id,
                'user_id' => $userId,
                'supplier_id' => $type === 'in' ? $supplierId : null,
                'type' => $type,
                'quantity' => $quantity,
                'reason_code' => ! blank($reasonCode) ? $reasonCode : null,
                'notes' => ! blank($notes) ? $notes : null,
            ]);

            return [
                'item' => $item,
                'transaction' => $transaction,
            ];
        });
    }

    /**
     * Synchronize item batches when stock is adjusted via Stock Opname.
     */
    public function syncBatchesForAdjustment(Item $item, int $difference): void
    {
        if ($difference < 0) {
            $this->deductBatchesFefo($item->id, abs($difference));

            return;
        }

        if ($difference > 0 && ItemBatch::where('item_id', $item->id)->exists()) {
            $targetBatch = ItemBatch::where('item_id', $item->id)
                ->orderByRaw('CASE WHEN expired_at IS NULL THEN 1 ELSE 0 END, expired_at DESC')
                ->lockForUpdate()
                ->first();

            if ($targetBatch) {
                $targetBatch->quantity += $difference;
                $targetBatch->save();
            }
        }
    }

    /**
     * Deduct active batches in FEFO (First Expired, First Out) order.
     */
    public function deductBatchesFefo(int $itemId, int $quantity): void
    {
        $remainingToDeduct = $quantity;

        $activeBatches = ItemBatch::where('item_id', $itemId)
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

    /**
     * Create or increment a batch record for incoming stock.
     */
    private function addOrIncrementBatch(int $itemId, string $batchNumber, int $quantity, ?string $expiredAt): void
    {
        $batch = ItemBatch::where('item_id', $itemId)
            ->where('batch_number', $batchNumber)
            ->lockForUpdate()
            ->first();

        if (! $batch) {
            $batch = new ItemBatch([
                'item_id' => $itemId,
                'batch_number' => $batchNumber,
                'quantity' => 0,
            ]);
        }

        $batch->quantity = (int) ($batch->quantity ?? 0) + $quantity;
        if (! blank($expiredAt)) {
            $batch->expired_at = $expiredAt;
        }
        $batch->save();
    }
}
