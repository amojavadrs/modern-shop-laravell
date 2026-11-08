@extends('layouts.app')

@section('title', 'ثبت سفارش - فروشگاه مدرن')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5 text-center">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                    </div>
                    <h2 class="fw-bold mb-3">سفارش شما با موفقیت ثبت شد!</h2>
                    <p class="text-muted mb-4">
                        کد سفارش: <strong class="text-primary">{{ $order->order_number }}</strong>
                    </p>
                    
                    <div class="alert alert-light border mb-4 text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">مبلغ کل:</span>
                            <span class="fw-bold">{{ number_format($order->total) }} تومان</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">روش پرداخت:</span>
                            <span class="fw-bold">
                                @if($order->payment_method == 'online')
                                    پرداخت آنلاین
                                @else
                                    پرداخت در محل
                                @endif
                            </span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">وضعیت:</span>
                            <span class="badge bg-warning text-dark">در انتظار پردازش</span>
                        </div>
                    </div>
                    
                    {{-- لینک‌های خرید محصولات همکار --}}
                    @if($order->partner_items && count($order->partner_items) > 0)
                    <div class="alert alert-warning text-start mb-4">
                        <h5 class="alert-heading fw-bold">
                            <i class="bi bi-shop-window me-2"></i>
                            محصولات همکار سفارش شما
                        </h5>
                        <p class="mb-3 small">برای تکمیل خرید این محصولات، روی لینک‌های زیر کلیک کنید:</p>
                        <ul class="mb-0">
                            @foreach($order->partner_items as $item)
                                <li class="mb-2">
                                    <a href="{{ $item['external_link'] ?? '#' }}" target="_blank" class="text-decoration-none fw-bold">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>
                                        {{ $item['title'] }} - {{ number_format($item['price_toman']) }} تومان
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-eye me-2"></i>مشاهده جزئیات سفارش
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-right me-2"></i>ادامه خرید
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // پاک کردن سبد همکار از حافظه مرورگر پس از ثبت موفق سفارش
    sessionStorage.removeItem('partner_cart');
    
    // مخفی کردن و صفر کردن بج
    const badge = document.getElementById('main-cart-badge');
    if (badge) {
        badge.style.display = 'none';
        badge.textContent = '0';
    }
</script>
@endpush