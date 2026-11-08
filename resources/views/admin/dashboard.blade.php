@extends('layouts.admin')

@section('title', 'داشبورد مدیریت')

@section('content')
<h2 class="mb-4">داشبورد</h2>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-box-seam display-4 text-primary mb-2"></i>
                <h6 class="text-muted">کل محصولات</h6>
                <h3 class="mb-0">{{ $stats['total_products'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-people display-4 text-success mb-2"></i>
                <h6 class="text-muted">کل کاربران</h6>
                <h3 class="mb-0">{{ $stats['total_users'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-receipt display-4 text-info mb-2"></i>
                <h6 class="text-muted">کل سفارش‌ها</h6>
                <h3 class="mb-0">{{ $stats['total_orders'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack display-4 text-warning mb-2"></i>
                <h6 class="text-muted">فروش کل</h6>
                <h3 class="mb-0">{{ number_format($stats['total_sales']) }}</h3>
                <small class="text-muted">تومان</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card stat-card shadow-sm border-0 text-white" style="background: linear-gradient(135deg,#0d6efd 0%,#6610f2 100%);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="mb-1" style="color:rgba(255,255,255,.85)">فروش {{ $monthly['month_name'] }}</h6>
                        <h3 class="mb-0">{{ number_format($monthly['this_month_sales']) }} <small class="fs-6">تومان</small></h3>
                    </div>
                    <i class="bi bi-cash-coin fs-1" style="color:rgba(255,255,255,.35)"></i>
                </div>
                <div class="mt-3 small">
                    @if($monthly['sales_change'] > 0)
                        <span class="badge bg-success">+{{ $monthly['sales_change'] }}٪</span> رشد نسبت به ماه قبل
                    @elseif($monthly['sales_change'] < 0)
                        <span class="badge bg-danger">{{ $monthly['sales_change'] }}٪</span> کاهش نسبت به ماه قبل
                    @else
                        <span class="badge bg-secondary">۰٪</span> بدون تغییر نسبت به ماه قبل
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-bag-check display-4 text-info mb-2"></i>
                <h6 class="text-muted">سفارش‌های {{ $monthly['month_name'] }}</h6>
                <h3 class="mb-0">{{ number_format($monthly['this_month_orders']) }}</h3>
                <small class="text-muted">ماه قبل: {{ number_format($monthly['last_month_orders']) }} سفارش</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-calculator display-4 text-success mb-2"></i>
                <h6 class="text-muted">میانگین ارزش هر سفارش</h6>
                <h3 class="mb-0">{{ number_format($monthly['avg_order_value']) }}</h3>
                <small class="text-muted">تومان</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-clock-history me-2"></i>
                جدیدترین سفارش‌ها
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>شماره سفارش</th>
                                <th>مشتری</th>
                                <th>مبلغ</th>
                                <th>وضعیت</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ number_format($order->total) }} تومان</td>
                                    <td>
                                        @if($order->status == 'pending')
                                            <span class="badge bg-warning text-dark">در انتظار</span>
                                        @elseif($order->status == 'processing')
                                            <span class="badge bg-info text-dark">در حال پردازش</span>
                                        @elseif($order->status == 'shipped')
                                            <span class="badge bg-primary">ارسال شده</span>
                                        @elseif($order->status == 'delivered')
                                            <span class="badge bg-success">تحویل داده شده</span>
                                        @elseif($order->status == 'cancelled')
                                            <span class="badge bg-danger">لغو شده</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $order->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">هنوز سفارشی ثبت نشده است.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-exclamation-triangle me-2"></i>
                محصولات کم‌موجود
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>محصول</th>
                                <th class="text-center">موجودی</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockProducts as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-danger">{{ $product->stock }} عدد</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-4">همه محصولات موجودی کافی دارند.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="fw-bold">
                        <i class="bi bi-truck me-2"></i>
                        کالاهای فعال ۷ روز اخیر (عدد)
                    </span>
                    <small class="text-muted">سفارش‌های غیرلغو و غیردرانتظار</small>
                </div>
            </div>
            <div class="card-body" style="height: 350px; position: relative;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-pie-chart me-2"></i>
                وضعیت سفارش‌ها
            </div>
            <div class="card-body" style="height: 350px; position: relative;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.DASHBOARD_DATA = {
        salesLabels: @json($salesLabels),
        salesData: @json($salesData),
        statusLabels: @json($statusLabels),
        statusData: @json($statusData)
    };
</script>
@endpush
@endsection