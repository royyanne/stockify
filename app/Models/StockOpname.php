<?php

namespace App\Models;

use Database\Factories\StockOpnameFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpname extends Model
{
    /** @use HasFactory<StockOpnameFactory> */
    use HasFactory;

    /**
     * Standard audit reason codes for stock opname & adjustments.
     *
     * @var array<string, string>
     */
    public const REASON_CODES = [
        'damaged' => 'Barang Rusak',
        'lost' => 'Hilang',
        'return' => 'Retur',
        'miscount' => 'Salah Input',
        'expired' => 'Kedaluwarsa',
        'restock' => 'Pengadaan / Restok',
        'other' => 'Lainnya',
    ];

    public const LARGE_DISCREPANCY_THRESHOLD = 5;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'item_id',
        'user_id',
        'system_stock',
        'physical_stock',
        'difference',
        'reason_code',
        'notes',
        'status',
        'adjustment_type',
        'requires_admin_approval',
        'approved_by',
    ];

    /**
     * Check if the discrepancy is considered large and requires strict Admin approval.
     */
    public function isLargeDiscrepancy(): bool
    {
        return abs($this->difference) >= self::LARGE_DISCREPANCY_THRESHOLD;
    }

    /**
     * Get the human-readable Indonesian label for a reason code.
     */
    public static function reasonLabel(?string $code): ?string
    {
        if (! $code) {
            return null;
        }

        return self::REASON_CODES[$code] ?? ucfirst($code);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'system_stock' => 'integer',
            'physical_stock' => 'integer',
            'difference' => 'integer',
        ];
    }

    /**
     * Get the item being audited.
     *
     * @return BelongsTo<Item, $this>
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    /**
     * Get the staff/user who submitted the stock opname.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get the admin who approved or rejected the stock opname.
     *
     * @return BelongsTo<User, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }
}
