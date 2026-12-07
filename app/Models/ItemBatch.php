<?php

namespace App\Models;

use Database\Factories\ItemBatchFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemBatch extends Model
{
    /** @use HasFactory<ItemBatchFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'item_id',
        'batch_number',
        'quantity',
        'expired_at',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'item_id' => 'integer',
            'quantity' => 'integer',
            'expired_at' => 'date',
        ];
    }

    /**
     * Get the inventory item owning this batch.
     *
     * @return BelongsTo<Item, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Scope batches that are already expired and still have stock.
     *
     * @param  Builder<ItemBatch>  $query
     * @return Builder<ItemBatch>
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query->whereNotNull('expired_at')
            ->where('quantity', '>', 0)
            ->whereDate('expired_at', '<', now()->toDateString());
    }

    /**
     * Scope batches expiring within the next N days (default 30 days).
     *
     * @param  Builder<ItemBatch>  $query
     * @return Builder<ItemBatch>
     */
    public function scopeExpiringSoon(Builder $query, int $days = 30): Builder
    {
        return $query->whereNotNull('expired_at')
            ->where('quantity', '>', 0)
            ->whereDate('expired_at', '>=', now()->toDateString())
            ->whereDate('expired_at', '<=', now()->addDays($days)->toDateString());
    }

    /**
     * Check if batch is already expired.
     */
    public function isExpired(): bool
    {
        return $this->expired_at !== null && $this->expired_at->lt(now()->startOfDay());
    }

    /**
     * Check if batch is expiring within 30 days.
     */
    public function isExpiringSoon(int $days = 30): bool
    {
        if ($this->expired_at === null || $this->isExpired()) {
            return false;
        }

        return $this->expired_at->lte(now()->addDays($days)->endOfDay());
    }
}
