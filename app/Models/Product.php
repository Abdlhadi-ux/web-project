<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'model_name',
        'category_id',
        'cpu',
        'gpu',
        'ram',
        'storage',
        'price',
        'old_price',
        'image_url',
        'stock_quantity',
        'is_featured',
    ];

    protected $casts = [
        'price'          => 'decimal:2',
        'old_price'      => 'decimal:2',
        'is_featured'    => 'boolean',
        'stock_quantity' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Discount percentage compared to old_price, or null if no discount. */
    public function getDiscountPctAttribute(): ?float
    {
        if (!$this->old_price || (float)$this->old_price === 0.0) {
            return null;
        }
        return round(100 - ((float)$this->price / (float)$this->old_price * 100), 1);
    }

    /** Is stock critically low (≤ 5 units)? */
    public function isLowStock(): bool
    {
        return $this->stock_quantity > 0 && $this->stock_quantity <= 5;
    }

    /** Is this product out of stock? */
    public function isOutOfStock(): bool
    {
        return $this->stock_quantity === 0;
    }
}
