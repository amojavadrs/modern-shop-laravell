@extends('layouts.admin')
@section('title', 'مدیریت سفارشات')

@section('content')
@php
    $statusParam = request('status', '');
    $searchParam = request('search', '');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="mb-0 fw-bold"><i class="bi bi-receipt me-2"></i>مدیریت سفارشات</h2>

    @if($orders->total() > 0)
        <a href="{{ route('admin.orders.export', request()->query()) }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel me-1"></i>
            خروجی اکسل (CSV)
        </a>
    @endif
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="جستجو با شماره سفارش، نام یا شماره تماس..." value="{{ $searchParam }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="" {{ $statusParam === '' ? 'selected' : '' }}>همه وضعیت‌ها</option>
                    <option value="pending" {{ $statusParam === 'pending' ? 'selected' : '' }}>در انتظار</option>
                    <option value="processing" {{ $statusParam === 'processing' ? 'selected' : '' }}>در حال پردازش</option>
                    <option value="shipped" {{ $statusParam === 'shipped' ? 'selected' : '' }}>ارسال شده</option>
                    <option value="delivered" {{ $statusParam === 'delivered' ? 'selected' : '' }}>تحویل داده شده</option>
                    <option value="cancelled" {{ $statusParam === 'cancelled' ? 'selected' : '' }}>لغو شده</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">اعمال فیلتر</button>
            </div>
        </form>
    </div>
</div>

@if($orders->count() > 0)
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>شماره سفارش</th>
                            <th>تاریخ ثبت</th>
                            <th>مشتری</th>
                            <th>مبلغ کل</th>
                            <th>وضعیت سفارش</th>
                            <th>وضعیت پرداخت</th>
                            <th class="text-center">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="fw-bold">#{{ $order->order_number }}</td>
                                <td>{{ verta($order->created_at)->format('Y/m/d H:i') }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($order->user)
                                            <img src="{{ \App\Helpers\UserHelper::avatar($order->user, 32) }}"
                                                alt="{{ $order->user->name }}"
                                                class="rounded-circle"
                                                style="width: 32px; height: 32px; object-fit: cover;">
                                            <span>{{ $order->user->name }}</span>
                                        @else
                                            <i class="bi bi-person-circle text-muted"></i>
                                            <span class="text-muted">حذف شده</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="fw-bold text-primary">{{ number_format($order->total) }} تومان</td>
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
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> مشاهده
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="alert alert-info text-center py-5">
        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
        هیچ سفارشی با این فیلترها یافت نشد.
        @if($statusParam !== '' || $searchParam !== '' || request('page'))
            <div class="mt-3">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>حذف فیلترها و نمایش همه
                </a>
            </div>
        @endif
    </div>
@endif

@if($orders->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection