<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_sales' => Order::where('status', '!=', 'cancelled')->sum('total'),        ];

        // ✅ گزارش فروش ماهانه (با تقویم شمسی از verta)
        $now = verta();

        // شروع و پایان ماه جاری شمسی
        $thisMonthStart = $now->startMonth()->toCarbon();
        $thisMonthEnd = $now->endMonth()->toCarbon();

        // ماه قبل شمسی
        $lastMonth = verta()->subMonths(1);
        $lastMonthStart = $lastMonth->startMonth()->toCarbon();
        $lastMonthEnd = $lastMonth->endMonth()->toCarbon();

        // فروش ماه جاری (همه سفارش‌ها به جز لغو شده)
        $thisMonthSales = (int) Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$thisMonthStart, $thisMonthEnd])
            ->sum('total');

        $lastMonthSales = (int) Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->sum('total');

        $thisMonthOrders = Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$thisMonthStart, $thisMonthEnd])
            ->count();

        $lastMonthOrders = Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->count();

        $monthly = [
            'month_name' => $now->format('F Y'),
            'this_month_sales' => $thisMonthSales,
            'last_month_sales' => $lastMonthSales,
            'this_month_orders' => $thisMonthOrders,
            'last_month_orders' => $lastMonthOrders,
            'avg_order_value' => $thisMonthOrders > 0 ? (int) round($thisMonthSales / $thisMonthOrders) : 0,
            'sales_change' => $lastMonthSales > 0
                ? round((($thisMonthSales - $lastMonthSales) / $lastMonthSales) * 100)
                : ($thisMonthSales > 0 ? 100 : 0),
        ];

        // نمودار فروش ۷ روز اخیر (تعداد کالاهای فعال) — بدون تغییر
        $salesLabels = [];
        $salesData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $salesLabels[] = verta($date)->format('j F');

            $salesData[] = (int) DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->whereNotIn('orders.status', ['pending', 'cancelled'])
                ->whereDate('orders.updated_at', $date)
                ->sum('order_items.quantity');
        }

        // نمودار دایره‌ای وضعیت
        $statusLabels = ['در انتظار', 'در حال پردازش', 'ارسال شده', 'تحویل داده شده', 'لغو شده'];
        $statusData = [
            Order::where('status', 'pending')->count(),
            Order::where('status', 'processing')->count(),
            Order::where('status', 'shipped')->count(),
            Order::where('status', 'delivered')->count(),
            Order::where('status', 'cancelled')->count(),
        ];

        $recentOrders = Order::with('user')->latest()->limit(5)->get();
        $lowStockProducts = Product::where('stock', '<', 10)->where('is_active', true)->limit(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'monthly', 'recentOrders', 'lowStockProducts',
            'salesLabels', 'salesData', 'statusLabels', 'statusData'
        ));
    }
}