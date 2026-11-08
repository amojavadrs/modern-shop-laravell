<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'variant_id', // ✅
        'quantity',
        'price',      // ✅ snapshot قیمت هر ردیف
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ✅ رابطه واریانت
    public function variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    // ✅ قیمت واحد: اول snapshot، بعد واریانت، بعد محصول
    public function getUnitPriceAttribute(): int
    {
        if ($this->price) {
            return (int) $this->price;
        }
        if ($this->variant && $this->variant->price) {
            return (int) $this->variant->price;
        }
        return (int) ($this->product->final_price ?? $this->product->price);
    }

    public function getSubtotalAttribute(): int
    {
        return $this->quantity * $this->getUnitPriceAttribute();
    }

    // ✅ نام نمایشی (مثلاً: "تیشرت - قرمز/L")
    public function getDisplayNameAttribute(): string
    {
        $name = $this->product->name ?? '';
        if ($this->variant) {
            $name .= ' (' . $this->variant->name . ')';
        }
        return $name;
    }
}