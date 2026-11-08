<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'attributes',
        'price',
        'stock',
        'sku',
        'is_active',
    ];

    protected $casts = [
        'attributes' => 'array',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // قیمت نهایی (اگر قیمت واریانت null بود، قیمت محصول اصلی)
    public function getFinalPriceAttribute()
    {
        return $this->price ?? $this->product->price;
    }

    // موجودی واقعی
    public function getAvailableStockAttribute()
    {
        return $this->is_active ? $this->stock : 0;
    }
}