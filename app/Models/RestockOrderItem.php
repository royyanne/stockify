<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestockOrderItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'restock_order_id',
        'item_id',
        'ordered_qty',
        'received_qty',
        'unit_cost',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'restock_order_id' => 'integer',
            'item_id' => 'integer',
            'ordered_qty' => 'integer',
            'received_qty' => 'integer',
            'unit_cost' => 'decimal:2',
        ];
    }

    /**
     * Get the parent restock order.
     *
     * @return BelongsTo<RestockOrder, $this>
     */
    public function restockOrder(): BelongsTo
    {
        return $this->belongsTo(RestockOrder::class);
    }

    /**
     * Get the inventory item.
     *
     * @return BelongsTo<Item, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    /**
     * Remaining quantity yet to be received.
     */
    public function remainingQty(): int
    {
        return max(0, $this->ordered_qty - $this->received_qty);
    }
}
