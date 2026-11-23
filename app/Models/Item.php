<?php

namespace App\Models;

use Database\Factories\ItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    /** @use HasFactory<ItemFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'stock',
        'price',
        'description',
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
     * Scope a query to search items by name.
     *
     * @param  Builder<Item>  $query
     * @return Builder<Item>
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where('name', 'like', '%'.trim($term).'%');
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
            'low_stock' => $query->where('stock', '>', 0)->where('stock', '<=', 5),
            'in_stock' => $query->where('stock', '>', 5),
            default => $query,
        };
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
