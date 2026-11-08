<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ChartSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@modernshop.com')->first();
        $products = Product::where('is_active', true)->get();
        $statuses = ['pending', 'processing', 'shipped', 'delivered'];

        for ($i = 0; $i < 20; $i++) {
            $daysAgo = rand(0, 6);
            $date = now()->subDays($daysAgo);
            
            $subtotal = 0;
            $itemsData = [];
            
            // انتخاب ۱ تا  محصول تصادفی
            $selectedProducts = $products->random(rand(1, 3));
            foreach ($selectedProducts as $product) {
                $qty = rand(1, 2);
                $price = $product->final_price;
                $subtotal += $price * $qty;
                $itemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $qty,
                    'subtotal' => $price * $qty,
                    'created_at' => $date,
                    'updated_at' => $date,
                ];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . time() . '-' . rand(1000, 9999),
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'shipping_cost' => 0,
                'total' => $subtotal,
                'status' => $statuses[array_rand($statuses)],
                'payment_status' => 'paid', // برای نمایش در نمودار فروش
                'payment_method' => 'online',
                'full_name' => $user->name,
                'phone' => $user->phone,
                'province' => 'تهران',
                'city' => 'تهران',
                'address' => 'آدرس تستی برای نمودار',
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            // ثبت آیتم‌ها با تاریخ درست
            foreach ($itemsData as $item) {
                $item['order_id'] = $order->id;
                DB::table('order_items')->insert($item);
            }
        }
    }
}