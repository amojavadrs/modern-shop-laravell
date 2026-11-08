<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
        public function index(Request $request)
    {
        // ✅ اولین ورود بدون هیچ فیلتری: redirect شفاف به «در انتظار»
        // تا URL همیشه وضعیت را صریح همراه داشته باشد و پیجینیشن/سلکت/CSV هماهنگ بمانند
        if (!$request->has('status') && !$request->has('search') && !$request->has('page')) {
            return redirect()->route('admin.orders.index', ['status' => 'pending']);
        }

        $status = (string) $request->get('status', '');
        $search = trim((string) $request->get('search', ''));

        $query = Order::with('user');

        // جستجو: شماره سفارش، نام گیرنده، یا شماره تماس
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // فیلتر وضعیت فقط وقتی صریح انتخاب شده باشد (خالی = همه)
        if ($status !== '') {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // هیچ بررسی user_id در اینجا وجود ندارد. مدیر به همه سفارش‌ها دسترسی دارد.
        $order->load(['user', 'items', 'coupon']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $orderId)
    {
        $order = \App\Models\Order::findOrFail($orderId);

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $newStatus = $validated['status'];
        $oldStatus = $order->status;

        if ($oldStatus === $newStatus) {
            return back()->with('error', 'وضعیت سفارش تغییری نکرد.');
        }

        DB::transaction(function () use ($order, $oldStatus, $newStatus) {
            // اگر سفارش لغو شد و قبلاً لغو نبود، موجودی برگردد
            if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    $qty = (int) $item->quantity;

                    if ($qty <= 0) {
                        continue;
                    }

                    $product = Product::lockForUpdate()->find($item->product_id);
                    if ($product) {
                        $product->increment('stock', $qty);
                    }

                    if ($item->variant_id) {
                        $variant = ProductVariant::lockForUpdate()->find($item->variant_id);
                        if ($variant) {
                            $variant->increment('stock', $qty);
                        }
                    }
                }
            }

            // اگر سفارش لغوشده دوباره فعال شد، موجودی دوباره کسر شود
            if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    $qty = (int) $item->quantity;

                    $product = Product::lockForUpdate()->find($item->product_id);
                    $variant = $item->variant_id
                        ? ProductVariant::lockForUpdate()->find($item->variant_id)
                        : null;

                    $available = $variant
                        ? (int) $variant->stock
                        : ($product ? (int) $product->stock : 0);

                    if ($available < $qty) {
                        throw new \Exception("موجودی برای فعال‌سازی مجدد سفارش کافی نیست.");
                    }

                    if ($variant) {
                        $variant->decrement('stock', $qty);
                    }

                    if ($product) {
                        $product->decrement('stock', $qty);
                    }
                }
            }

            $order->update(['status' => $newStatus]);
        });

        $labels = [
            'pending' => 'در انتظار بررسی',
            'processing' => 'در حال پردازش',
            'shipped' => 'ارسال شده',
            'delivered' => 'تحویل داده شده',
            'cancelled' => 'لغو شده',
        ];

        $statusLabel = $labels[$newStatus] ?? $newStatus;

        if ($order->user && $order->user->email) {
            try {
                \Illuminate\Support\Facades\Mail::to($order->user->email)->send(
                    new \App\Mail\OrderStatusMail($order, $statusLabel)
                );
            } catch (\Throwable $e) {
                // اگر ایمیل ارسال نشد، روند تغییر وضعیت خراب نشود
            }
        }

        return back()->with('success', 'وضعیت سفارش با موفقیت به‌روزرسانی شد.');
    }

    public function newOrdersCount(Request $request)
    {
        $lastSeen = session('admin_last_orders_seen_at');

        $query = \App\Models\Order::where('status', 'pending');

        if ($lastSeen) {
            $query->where('created_at', '>', $lastSeen);
        }

        $count = $query->count();

        return response()->json(['count' => $count]);
    }

    public function markOrdersSeen()
    {
        session(['admin_last_orders_seen_at' => now()]);

        return response()->json(['success' => true]);
    }

    public function export(Request $request)
    {
        $query = Order::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('order_number', 'like', "%{$s}%")
                  ->orWhere('full_name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        $orders = $query->latest()->get();

        $filename = 'orders-' . now()->format('Y-m-d-H-i') . '.csv';

        $statusFa = [
            'pending' => 'در انتظار بررسی',
            'processing' => 'در حال پردازش',
            'shipped' => 'ارسال شده',
            'delivered' => 'تحویل داده شده',
            'cancelled' => 'لغو شده',
        ];

        $paymentFa = [
            'online' => 'آنلاین',
            'cod' => 'پرداخت در محل',
        ];

        $paymentStatusFa = [
            'pending' => 'در انتظار پرداخت',
            'paid' => 'پرداخت شده',
            'failed' => 'ناموفق',
            'refunded' => 'مرجوع شده',
        ];

        return response()->streamDownload(function () use ($orders, $statusFa, $paymentFa, $paymentStatusFa) {
            $out = fopen('php://output', 'w');

            // BOM تا اکسل فارسی را درست نشان دهد
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'شماره سفارش',
                'تاریخ ثبت',
                'نام گیرنده',
                'تلفن',
                'استان',
                'شهر',
                'آدرس کامل',
                'کد پستی',
                'وضعیت سفارش',
                'وضعیت پرداخت',
                'روش پرداخت',
                'توضیحات',
                'مبلغ (تومان)',
            ]);

            foreach ($orders as $o) {
                $notes = preg_replace('/\s+/u', ' ', (string) ($o->notes ?? ''));

                fputcsv($out, [
                    $o->order_number,
                    verta($o->created_at)->format('Y/m/d H:i'),
                    $o->full_name ?? '',
                    $o->phone ?? '',
                    $o->province ?? '',
                    $o->city ?? '',
                    $o->address ?? '',
                    $o->postal_code ?? '',
                    $statusFa[$o->status] ?? $o->status,
                    $paymentStatusFa[$o->payment_status] ?? ($o->payment_status ?? ''),
                    $paymentFa[$o->payment_method] ?? ($o->payment_method ?? ''),
                    $notes,
                    $o->total,
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}