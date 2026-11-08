<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    

    
    protected $fillable = [
        'user_id', 'address_id', 'order_number', 'subtotal', 'discount_amount', 
        'shipping_cost', 'total', 'status', 'payment_status', 'payment_method', 
        'notes', 'full_name', 'phone', 'province', 'city', 'address', 'postal_code', 
        'coupon_id', 'partner_items', 'notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    // <--- این متد casts است که اضافه کردیم
    protected function casts(): array
    {
        return [
            'partner_items' => 'array', // تبدیل خودکار JSON به آرایه
        ];
    }
    
}
