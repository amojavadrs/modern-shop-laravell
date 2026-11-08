<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'مدیر فروشگاه',
            'email' => 'admin@modernshop.com',
            'password' => Hash::make('Admin@12345'),
            'phone' => '09123456789',
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'کاربر تست',
            'email' => 'user@modernshop.com',
            'password' => Hash::make('User@12345'),
            'phone' => '09123456788',
            'role' => 'user',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }
}