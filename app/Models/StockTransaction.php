<?php

namespace App\Models;

use Database\Factories\StockTransactionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransaction extends Model
{
    /** @use HasFactory<StockTransactionFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'item_id',
        'user_id',
        'supplier_id',
        'type',
        'quantity',
        'notes',
        'reason_code',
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
            'user_id' => 'integer',
            'quantity' => 'integer',
        ];
    }

    /**
     * Get the item associated with the transaction.
     *
     * @return BelongsTo<Item, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    /**
     * Get the user who recorded the transaction.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get the supplier associated with this stock transaction (if any).
     *
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Scope a query by transaction type (in/out).
     *
     * @param  Builder<StockTransaction>  $query
     * @return Builder<StockTransaction>
     */
    public function scopeType(Builder $query, ?string $type): Builder
    {
        if (blank($type) || ! in_array($type, ['in', 'out'], true)) {
            return $query;
        }

        return $query->where('type', $type);
    }
}
