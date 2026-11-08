<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportMessage extends Model
{
    protected $fillable = ['user_id', 'sender_type', 'message', 'is_read'];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // فقط پیام‌های کمتر از ۴۸ ساعت
    public function scopeFresh($query)
    {
        return $query->where('created_at', '>=', now()->subHours(48));
    }
}