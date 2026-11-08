<?php

namespace App\Helpers;

use App\Models\User;

class UserHelper
{
    /**
     * دریافت URL آواتار کاربر
     * اگر عکسی آپلود نشده باشد، از سرویس ui-avatars استفاده می‌کند
     */
    public static function avatar(User $user, int $size = 40): string
    {
        if ($user->avatar) {
            return asset('storage/' . $user->avatar);
        }
        
        return 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=4F46E5&color=fff&size=' . $size;
    }
}