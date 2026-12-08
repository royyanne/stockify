<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RestockOrder extends Model
{
    use HasFactory;

    public const STATUS_LABELS = [
        'draft' => 'Draft',
        'ordered' => 'Dipesan',
        'partial' => 'Diterima Sebagian',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_number',
        'user_id',
        'supplier_id',
        'supplier_name',
        'status',
        'notes',
        'ordered_at',
        'completed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ordered_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the user who created this restock order.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get the supplier for this restock order.
     *
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the line items in this restock order.
     *
     * @return HasMany<RestockOrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(RestockOrderItem::class);
    }

    /**
     * Get the human-readable Indonesian label for the order status.
     */
    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Total ordered quantity across all line items.
     */
    public function totalOrderedQty(): int
    {
        return (int) $this->items->sum('ordered_qty');
    }

    /**
     * Total received quantity across all line items.
     */
    public function totalReceivedQty(): int
    {
        return (int) $this->items->sum('received_qty');
    }
}
