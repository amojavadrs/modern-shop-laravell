<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * نمایش لیست سفارشات کاربر
     */
    public function index()
    {
        // فقط سفارش‌های متعلق به کاربر لاگین‌شده
        $orders = Order::where('user_id', Auth::id())
                       ->latest()
                       ->paginate(10);
        
        // ✅ نکته حیاتی: باید به views/orders/index.blade.php اشاره کند، نه admin
        return view('orders.index', compact('orders'));
    }

    /**
     * نمایش جزئیات یک سفارش
     */
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'دسترسی غیرمجاز');
        }
        
        return view('orders.show', compact('order'));
    }

    /**
     * صفحه موفقیت پس از ثبت سفارش
     */
    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'دسترسی غیرمجاز');
        }
        
        return view('orders.success', compact('order'));
    }
}