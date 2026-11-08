<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $mobileCategory = Category::where('name', 'موبایل')->first();
        $laptopCategory = Category::where('name', 'لپ‌تاپ')->first();
        $headphoneCategory = Category::where('name', 'هدفون')->first();
        $watchCategory = Category::where('name', 'ساعت هوشمند')->first();
        $accessoryCategory = Category::where('name', 'لوازم جانبی')->first();

        $products = [
            [
                'category_id' => $mobileCategory->id,
                'name' => 'گوشی موبایل سامسونگ Galaxy S24',
                'description' => 'گوشی هوشمند سامسونگ با دوربین پیشرفته و عملکرد بالا',
                'price' => 45000000,
                'discount_price' => 42000000,
                'stock' => 15,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $mobileCategory->id,
                'name' => 'گوشی موبایل اپل iPhone 15',
                'description' => 'آیفون ۱۵ با طراحی جدید و دوربین حرفه‌ای',
                'price' => 65000000,
                'stock' => 10,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $laptopCategory->id,
                'name' => 'لپ‌تاپ ایسوس VivoBook 15',
                'description' => 'لپ‌تاپ مناسب کار و تحصیل با عملکرد خوب',
                'price' => 35000000,
                'discount_price' => 32000000,
                'stock' => 8,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $laptopCategory->id,
                'name' => 'لپ‌تاپ لنوو IdeaPad 3',
                'description' => 'لپ‌تاپ اقتصادی با مشخصات مناسب',
                'price' => 28000000,
                'stock' => 12,
                'is_active' => true,
            ],
            [
                'category_id' => $headphoneCategory->id,
                'name' => 'هدفون بی‌سیم سونی WH-1000XM5',
                'description' => 'هدفون با کیفیت صدای عالی و نویز کنسلینگ',
                'price' => 12000000,
                'discount_price' => 10500000,
                'stock' => 20,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $headphoneCategory->id,
                'name' => 'ایرپاد اپل AirPods Pro',
                'description' => 'هندزفری بی‌سیم اپل با کیفیت صدای بالا',
                'price' => 8500000,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'category_id' => $watchCategory->id,
                'name' => 'ساعت هوشمند اپل Watch Series 9',
                'description' => 'ساعت هوشمند اپل با قابلیت‌های پیشرفته',
                'price' => 18000000,
                'discount_price' => 16500000,
                'stock' => 10,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $watchCategory->id,
                'name' => 'ساعت هوشمند سامسونگ Galaxy Watch 6',
                'description' => 'ساعت هوشمند سامسونگ با طراحی زیبا',
                'price' => 12000000,
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => $accessoryCategory->id,
                'name' => 'شارژر سریع ۶۵ واتی',
                'description' => 'شارژر سریع مناسب برای گوشی و لپ‌تاپ',
                'price' => 850000,
                'stock' => 50,
                'is_active' => true,
            ],
            [
                'category_id' => $accessoryCategory->id,
                'name' => 'کاور محافظ گوشی',
                'description' => 'کاور مقاوم برای محافظت از گوشی',
                'price' => 250000,
                'discount_price' => 200000,
                'stock' => 100,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create([
                'slug' => Str::slug($product['name'], '-'),
                'image' => 'images/products/default.jpg',
                ...$product,
            ]);
        }
    }
}