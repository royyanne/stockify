<?php

namespace App\Models;

use Database\Factories\ItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Item extends Model
{
    /** @use HasFactory<ItemFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Standard units of measure for inventory items.
     *
     * @var array<string, string>
     */
    public const UNITS = [
        'pcs' => 'pcs',
        'box' => 'box',
        'pack' => 'pack',
        'kg' => 'kg',
        'liter' => 'liter',
        'unit' => 'unit',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'supplier_id',
        'name',
        'stock',
        'min_stock',
        'unit',
        'storage_location',
        'price',
        'description',
        'image',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'stock' => 'integer',
            'min_stock' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    /**
     * Get the category that owns the item.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the primary supplier for this item.
     *
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get all stock transactions for this item.
     *
     * @return HasMany<StockTransaction, $this>
     */
    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }

    /**
     * Get all stock opname records for this item.
     *
     * @return HasMany<StockOpname, $this>
     */
    public function stockOpnames(): HasMany
    {
        return $this->hasMany(StockOpname::class);
    }

    /**
     * Get all batch/lot records for this item.
     *
     * @return HasMany<ItemBatch, $this>
     */
    public function batches(): HasMany
    {
        return $this->hasMany(ItemBatch::class)->orderBy('expired_at', 'asc');
    }

    /**
     * Get the formatted SKU code (e.g. ITM-0001).
     */
    protected function sku(): Attribute
    {
        return Attribute::make(
            get: fn (): string => 'ITM-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT)
        );
    }

    /**
     * Get the public URL for the product image if present.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->image ? Storage::disk('public')->url($this->image) : null
        );
    }

    /**
     * Calculate recommended restock quantity based on min_stock and 30-day outgoing usage.
     */
    public function recommendedRestockQty(?int $outgoingLast30Days = null): int
    {
        $minStock = max(1, (int) ($this->min_stock ?? 5));

        if ($outgoingLast30Days === null) {
            $outgoingLast30Days = (int) $this->stockTransactions()
                ->where('type', 'out')
                ->where('created_at', '>=', now()->subDays(30))
                ->sum('quantity');
        }

        // Target stock: at least 2x min_stock or 14-day demand coverage, whichever is greater
        $demandTarget = (int) ceil(($outgoingLast30Days / 30) * 14);
        $targetStock = max($minStock * 2, $demandTarget);

        return max(0, $targetStock - $this->stock);
    }

    /**
     * Check if stock is low (below or equal to min_stock and above 0).
     */
    public function isLowStock(): bool
    {
        return $this->stock > 0 && $this->stock <= ($this->min_stock ?? 5);
    }

    /**
     * Check if stock is depleted (0 or negative).
     */
    public function isOutOfStock(): bool
    {
        return $this->stock <= 0;
    }

    /**
     * Scope a query to search items by name or SKU code (e.g. ITM-0001).
     *
     * @param  Builder<Item>  $query
     * @return Builder<Item>
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $trimmed = trim($term);
        $cleanSku = ltrim($trimmed, '#');
        $matchedId = null;

        if (preg_match('/^ITM-0*(\d+)$/i', $cleanSku, $matches)) {
            $matchedId = (int) $matches[1];
        } elseif (ctype_digit($cleanSku)) {
            $matchedId = (int) $cleanSku;
        }

        return $query->where(function (Builder $q) use ($trimmed, $matchedId): void {
            $q->where('name', 'like', '%'.$trimmed.'%');

            if ($matchedId !== null) {
                $q->orWhere('id', $matchedId);
            }
        });
    }

    /**
     * Scope a query to filter items by category.
     *
     * @param  Builder<Item>  $query
     * @return Builder<Item>
     */
    public function scopeCategory(Builder $query, ?int $categoryId): Builder
    {
        if (blank($categoryId)) {
            return $query;
        }

        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope a query to filter items by stock level status.
     *
     * @param  Builder<Item>  $query
     * @return Builder<Item>
     */
    public function scopeStockStatus(Builder $query, ?string $status): Builder
    {
        return match ($status) {
            'out_of_stock' => $query->where('stock', '<=', 0),
            'low_stock' => $query->where('stock', '>', 0)->whereRaw('stock <= COALESCE(min_stock, 5)'),
            'in_stock' => $query->whereRaw('stock > COALESCE(min_stock, 5)'),
            default => $query,
        };
    }

    /**
     * Get the display unit of measure with safe fallback.
     */
    public function unitLabel(): string
    {
        return filled($this->unit) ? $this->unit : 'pcs';
    }

    /**
     * Formatted price in Indonesian Rupiah (e.g. Rp 150.000).
     */
    protected function formattedPrice(): Attribute
    {
        return Attribute::make(
            get: fn (): string => 'Rp '.number_format((float) $this->price, 0, ',', '.')
        );
    }

    /**
     * Calculate total inventory value (stock * price).
     */
    protected function totalValue(): Attribute
    {
        return Attribute::make(
            get: fn (): float => (float) ($this->stock * (float) $this->price)
        );
    }

    /**
     * Formatted total value in Indonesian Rupiah.
     */
    protected function formattedTotalValue(): Attribute
    {
        return Attribute::make(
            get: fn (): string => 'Rp '.number_format((float) $this->total_value, 0, ',', '.')
        );
    }
}
