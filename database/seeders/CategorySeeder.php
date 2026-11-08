<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'موبایل', 'description' => 'گوشی‌های هوشمند و موبایل'],
            ['name' => 'لپ‌تاپ', 'description' => 'لپ‌تاپ و کامپیوتر همراه'],
            ['name' => 'هدفون', 'description' => 'هدفون و هندزفری'],
            ['name' => 'ساعت هوشمند', 'description' => 'ساعت‌های هوشمند و مچ‌بند'],
            ['name' => 'لوازم جانبی', 'description' => 'لوازم جانبی موبایل و لپ‌تاپ'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name'], '-'),
                'description' => $category['description'],
                'is_active' => true,
            ]);
        }
    }
}