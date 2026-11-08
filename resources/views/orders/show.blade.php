@extends('layouts.app')
@section('title', 'جزئیات سفارش ' . $order->order_number)
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0">جزئیات سفارش: {{ $order->order_number }}</h2>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="btn btn-outline-primary">
                <i class="bi bi-printer me-1"></i>چاپ فاکتور
            </a>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">بازگشت به لیست</a>
        </div>
    </div>

    {{-- ✅ Timeline وضعیت سفارش --}}
    @php
        $statusSteps = [
            'pending' => ['label' => 'ثبت سفارش', 'icon' => 'bi-bag-check'],
            'processing' => ['label' => 'در حال پردازش', 'icon' => 'bi-gear'],
            'shipped' => ['label' => 'ارسال شده', 'icon' => 'bi-truck'],
            'delivered' => ['label' => 'تحویل داده شده', 'icon' => 'bi-check-circle'],
        ];
        $currentStatus = $order->status;
        $isCancelled = ($currentStatus === 'cancelled');
        $currentIndex = array_search($currentStatus, array_keys($statusSteps));
    @endphp

    @if($isCancelled)
        <div class="alert alert-danger d-flex align-items-center gap-3 mb-4">
            <div class="bg-white text-danger rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;">
                <i class="bi bi-x-circle-fill fs-3"></i>
            </div>
            <div>
                <div class="fw-bold">سفارش لغو شده است</div>
                <small>در صورت نیاز به اطلاعات بیشتر، با پشتیبانی تماس بگیرید.</small>
            </div>
        </div>
    @else
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="order-timeline d-flex justify-content-between position-relative">
                    <div class="timeline-line"></div>
                    <div class="timeline-line-filled" style="width: {{ ($currentIndex / (count($statusSteps) - 1)) * 100 }}%;"></div>

                    @foreach($statusSteps as $key => $step)
                        @php
                            $stepIndex = array_search($key, array_keys($statusSteps));
                            $isDone = $stepIndex <= $currentIndex;
                            $isCurrent = $key === $currentStatus;
                        @endphp
                        <div class="timeline-step text-center position-relative {{ $isDone ? 'done' : '' }} {{ $isCurrent ? 'current' : '' }}">
                            <div class="timeline-icon mx-auto d-flex align-items-center justify-content-center">
                                <i class="bi {{ $isDone ? $step['icon'] : 'bi-circle' }}"></i>
                            </div>
                            <div class="timeline-label mt-2 small {{ $isDone ? 'fw-bold text-dark' : 'text-muted' }}">
                                {{ $step['label'] }}
                            </div>
                            @if($isCurrent)
                                <div class="timeline-date small text-primary mt-1">
                                    {{ verta($order->updated_at)->format('Y/m/d') }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-bold">اقلام سفارش</div>
                <div class="card-body p-0">
                    <div class="order-items-list">
                        @foreach($order->items as $item)
                            <div class="order-item">
                                <div class="order-item-media">
                                    @if($item->product && $item->product->main_image_url)
                                        <img src="{{ $item->product->main_image_url }}" alt="{{ $item->product_name }}" loading="lazy">
                                    @else
                                        <div class="order-item-noimg"><i class="bi bi-box-seam"></i></div>
                                    @endif
                                </div>
                                <div class="order-item-info">
                                    <div class="order-item-name">{{ $item->product_name }}</div>
                                    @if($item->variant_name)
                                        <div class="order-item-variant"><i class="bi bi-palette me-1"></i>{{ $item->variant_name }}</div>
                                    @endif
                                    @if($item->product && $item->product->category)
                                        <div class="order-item-cat">{{ $item->product->category->name }}</div>
                                    @endif
                                </div>
                                <div class="order-item-meta">
                                    <div class="order-item-cell">
                                        <span class="label">تعداد</span>
                                        <span class="value">{{ $item->quantity }}</span>
                                    </div>
                                    <div class="order-item-cell">
                                        <span class="label">قیمت واحد</span>
                                        <span class="value">{{ number_format($item->price) }}</span>
                                    </div>
                                    <div class="order-item-cell total">
                                        <span class="label">جمع (تومان)</span>
                                        <span class="value">{{ number_format($item->subtotal) }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">اطلاعات ارسال</h5>
                    <p class="mb-1"><strong>گیرنده:</strong> {{ $order->full_name }}</p>
                    <p class="mb-1"><strong>تلفن:</strong> {{ $order->phone }}</p>
                    <p class="mb-1"><strong>آدرس:</strong> {{ $order->province }}، {{ $order->city }}، {{ $order->address }}</p>
                    @if($order->postal_code)
                        <p class="mb-0"><strong>کد پستی:</strong> {{ $order->postal_code }}</p>
                    @endif
                </div>
            </div>

            @if($order->notes)
                <div class="card shadow-sm mb-4 border-warning">
                    <div class="card-body">
                        <h5 class="card-title mb-3 text-warning">
                            <i class="bi bi-chat-square-text me-2"></i>توضیحات شما
                        </h5>
                        <div class="p-3 bg-light rounded" style="white-space: pre-wrap; line-height: 1.9;">
                            {{ $order->notes }}
                        </div>
                    </div>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">خلاصه مالی</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>جمع جزء:</span>
                        <span>{{ number_format($order->subtotal) }} تومان</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>تخفیف:</span>
                            <span>{{ number_format($order->discount_amount) }} تومان</span>
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>مبلغ نهایی:</span>
                        <span class="text-primary">{{ number_format($order->total) }} تومان</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection