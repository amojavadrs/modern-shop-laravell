<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'stock',
        'image',
        'is_active',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }
    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function mainImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_main', true);
    }

    // Helper method برای دریافت URL عکس اصلی
   public function getMainImageUrlAttribute()
    {
        $mainImage = $this->images()->where('is_main', true)->first();
        if ($mainImage) {
            return asset('storage/' . $mainImage->image);
        }
        
        // اگر عکسی آپلود نشده بود، یک تصویر پیش‌فرض زیبا نشان بده
        return 'https://placehold.co/600x600/e2e8f0/1e293b?text=Modern+Shop';
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
{
    return $this->hasMany(Review::class);
}


// واریانت‌های فعال
public function variants()
{
    return $this->hasMany(ProductVariant::class)->where('is_active', true);
}

// همه واریانت‌ها (برای ادمین)
    public function allVariants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    // آیا محصول واریانت دارد؟
   public function getHasVariantsAttribute()
{
    return $this->variants()->count() > 0;
}

    // کمترین قیمت بین واریانت‌ها
    public function getMinPriceAttribute()
    {
        if (!$this->has_variants) {
            return $this->price;
        }
        return $this->variants()->min('price') ?? $this->price;
    }

    // بیشترین قیمت بین واریانت‌ها
    public function getMaxPriceAttribute()
    {
        if (!$this->has_variants) {
            return $this->price;
        }
        return $this->variants()->max('price') ?? $this->price;
    }

    public function averageRating()
    {
        return $this->approvedReviews()->avg('rating') ?? 0;
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function getFinalPriceAttribute(): int
    {
        return $this->discount_price ?? $this->price;
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->discount_price && $this->price > 0) {
            return round((($this->price - $this->discount_price) / $this->price) * 100);
        }
        return null;
    }

    public function isAvailable(): bool
    {
        return $this->is_active && $this->stock > 0;
    }
}