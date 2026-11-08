@extends('layouts.app')

@section('title', 'تاریخچه سفارش‌ها')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold border-bottom pb-2">
        <i class="bi bi-bag-check me-2 text-primary"></i>تاریخچه سفارش‌های من
    </h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($orders->count() > 0)
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>شماره سفارش</th>
                                <th>تاریخ ثبت</th>
                                <th>مبلغ کل</th>
                                <th>وضعیت سفارش</th>
                                <th>وضعیت پرداخت</th>
                                <th class="text-center">عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td class="fw-bold text-primary">#{{ $order->order_number }}</td>
                                    
                                    {{-- ✅ تاریخ کاملاً شمسی --}}
                                    <td>{{ verta($order->created_at)->format('Y/m/d H:i') }}</td>
                                    
                                    <td class="fw-bold">{{ number_format($order->total) }} تومان</td>
                                    
                                    {{-- ✅ وضعیت‌های کاملاً فارسی --}}
                                    <td>
                                        @if($order->status == 'pending')
                                            <span class="badge bg-warning text-dark">در انتظار بررسی</span>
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

                                    <td>
                                        @if($order->payment_status == 'paid')
                                            <span class="badge bg-success">پرداخت شده</span>
                                        @elseif($order->payment_status == 'failed')
                                            <span class="badge bg-danger">ناموفق</span>
                                        @else
                                            <span class="badge bg-warning text-dark">در انتظار پرداخت</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>مشاهده جزئیات
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ✅ صفحه‌بندی استاندارد و تمیز --}}
        @if($orders->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif

    @else
        <div class="text-center py-5">
            <i class="bi bi-inbox display-1 text-muted"></i>
            <h4 class="mt-3 text-muted">شما هنوز هیچ سفارشی ثبت نکرده‌اید.</h4>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-3 px-4">
                <i class="bi bi-shop me-1"></i>مشاهده محصولات و ثبت اولین سفارش
            </a>
        </div>
    @endif
</div>
@endsection