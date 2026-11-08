<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'rating',
        'comment',
        'is_approved',
        'admin_reply',
        'admin_reply_at',
        'admin_reply_user_id',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'admin_reply_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function adminReplier()
    {
        return $this->belongsTo(User::class, 'admin_reply_user_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }
}