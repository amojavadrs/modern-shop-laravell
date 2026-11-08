    @extends('layouts.admin')
    @section('title', 'جزئیات سفارش ' . $order->order_number)
    @section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="mb-0">جزئیات سفارش: {{ $order->order_number }}</h2>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-printer me-1"></i>چاپ فاکتور
            </a>
            <div>
                @if($order->status == 'pending')
                    <span class="badge bg-warning text-dark fs-6">در انتظار بررسی</span>
                @elseif($order->status == 'processing')
                    <span class="badge bg-info text-dark fs-6">در حال پردازش</span>
                @elseif($order->status == 'shipped')
                    <span class="badge bg-primary fs-6">ارسال شده</span>
                @elseif($order->status == 'delivered')
                    <span class="badge bg-success fs-6">تحویل داده شده</span>
                @elseif($order->status == 'cancelled')
                    <span class="badge bg-danger fs-6">لغو شده</span>
                @endif
            </div>
        </div>
    </div>

    {{-- ✅ Timeline وضعیت سفارش (خط چندرنگ per-segment) --}}
    @php
        $statusSteps = [
            'pending'    => ['label' => 'ثبت سفارش',      'icon' => 'bi-bag-check',    'color' => 'warning'],
            'processing' => ['label' => 'در حال پردازش',  'icon' => 'bi-gear',         'color' => 'info'],
            'shipped'    => ['label' => 'ارسال شده',      'icon' => 'bi-truck',        'color' => 'primary'],
            'delivered'  => ['label' => 'تحویل داده شده', 'icon' => 'bi-check-circle', 'color' => 'success'],
        ];

        $isCancelled = ($order->status === 'cancelled');
        if ($isCancelled) {
            $statusSteps['cancelled'] = ['label' => 'لغو شده', 'icon' => 'bi-x-circle', 'color' => 'danger'];
        }

        $stepKeys   = array_keys($statusSteps);
        $currentKey = $isCancelled ? 'cancelled' : $order->status;
        $currentIndex = array_search($currentKey, $stepKeys);
        if ($currentIndex === false) { $currentIndex = 0; $currentKey = 'pending'; }

        $hexMap = [
            'warning' => '#ffc107',
            'info'    => '#0dcaf0',
            'primary' => '#0d6efd',
            'success' => '#198754',
            'danger'  => '#dc3545',
        ];
        $empty = 'var(--tl-empty, #dee2e6)';

        $colors   = array_column($statusSteps, 'color');
        $segCount = count($colors) - 1;

        // هر بازه رنگ دایرهٔ مبدأ (سمت راست) را می‌گیرد؛ بازهٔ طی‌نشده خاکستری.
        if ($isCancelled || $segCount < 1) {
            $lineGradient = $empty;
        } else {
            $stops = [];
            for ($s = 0; $s < $segCount; $s++) {
                $start  = round(($s / $segCount) * 100, 4);
                $end    = round((($s + 1) / $segCount) * 100, 4);
                $filled = ($s + 1) <= $currentIndex;
                $c      = $filled ? ($hexMap[$colors[$s]] ?? $empty) : $empty;
                $stops[] = "$c {$start}% {$end}%";
            }
            $lineGradient = 'linear-gradient(to left, ' . implode(', ', $stops) . ')';
        }
    @endphp

    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="order-timeline d-flex justify-content-between position-relative">
                <div class="timeline-line-filled" style="background: {{ $lineGradient }} !important;"></div>

                @foreach($statusSteps as $key => $step)
                    @php
                        $stepIndex = array_search($key, $stepKeys);
                        $isDone    = $isCancelled ? ($key === 'cancelled') : ($stepIndex <= $currentIndex);
                        $isCurrent = $key === $currentKey;
                    @endphp
                    <div class="timeline-step text-center position-relative step-{{ $key }} {{ $isDone ? 'done' : '' }} {{ $isCurrent ? 'current' : '' }}">
                        <div class="timeline-icon mx-auto d-flex align-items-center justify-content-center">
                            <i class="bi {{ $isDone ? $step['icon'] : 'bi-circle' }}"></i>
                        </div>
                        <div class="timeline-label mt-2 small {{ $isDone ? 'fw-bold' : 'text-muted' }} {{ $isCurrent ? 'label-current' : '' }}">
                            {{ $step['label'] }}
                        </div>
                        @if($isCurrent)
                            <div class="timeline-date small mt-1">
                                {{ verta($order->updated_at)->format('Y/m/d') }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if($isCancelled)
                <div class="text-center text-danger small mt-3">
                    <i class="bi bi-info-circle me-1"></i>
                    این سفارش لغو شده است؛ به هیچ مرحله‌ای از فرآیند ارسال نرسیده است.
                </div>
            @endif
        </div>
    </div>

    <div class="row g-4">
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
                    <h5 class="card-title mb-3">اطلاعات مشتری</h5>
                    <p class="mb-1"><strong>نام:</strong> {{ $order->user->name }}</p>
                    <p class="mb-1"><strong>ایمیل:</strong> {{ $order->user->email }}</p>
                    <p class="mb-1"><strong>تلفن:</strong> {{ $order->phone }}</p>
                    <p class="mb-0"><strong>آدرس:</strong> {{ $order->province }}، {{ $order->city }}، {{ $order->address }}</p>
                </div>
            </div>

            @if($order->notes)
                <div class="card shadow-sm mb-4 border-warning">
                    <div class="card-body">
                        <h5 class="card-title mb-3 text-warning">
                            <i class="bi bi-chat-square-text me-2"></i>توضیحات مشتری
                        </h5>
                        <div class="p-3 bg-light rounded" style="white-space: pre-wrap; line-height: 1.9;">
                            {{ $order->notes }}
                        </div>
                    </div>
                </div>
            @endif

            <div class="card shadow-sm mb-4">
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

            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">تغییر وضعیت سفارش</h5>
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">وضعیت فعلی:</label>
                            <select name="status" class="form-select">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>در انتظار بررسی</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>در حال پردازش</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>ارسال شده</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>تحویل داده شده</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>لغو شده</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-2"></i>به‌روزرسانی وضعیت
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endsection

    @push('styles')
    <style>
    /* ===== Order timeline: multi-color line + per-status icons ===== */
    .order-timeline { position: relative !important; }

    .order-timeline .timeline-line-filled {
        position: absolute !important;
        top: 24px !important;
        right: 12.5% !important;
        left: 12.5% !important;
        height: 4px !important;
        border-radius: 999px !important;
        background-image: none !important;
        transition: background .4s ease;
    }

    .order-timeline .timeline-step.current .timeline-icon { animation: none !important; }

    .order-timeline .step-pending.done .timeline-icon,
    .order-timeline .step-pending.current .timeline-icon { background:#ffc107; border-color:#ffc107; color:#212529; }
    .order-timeline .step-processing.done .timeline-icon,
    .order-timeline .step-processing.current .timeline-icon { background:#0dcaf0; border-color:#0dcaf0; color:#212529; }
    .order-timeline .step-shipped.done .timeline-icon,
    .order-timeline .step-shipped.current .timeline-icon { background:#0d6efd; border-color:#0d6efd; color:#fff; }
    .order-timeline .step-delivered.done .timeline-icon,
    .order-timeline .step-delivered.current .timeline-icon { background:#198754; border-color:#198754; color:#fff; }
    .order-timeline .step-cancelled.done .timeline-icon,
    .order-timeline .step-cancelled.current .timeline-icon { background:#dc3545; border-color:#dc3545; color:#fff; }

    .order-timeline .step-pending.current .timeline-icon { box-shadow:0 0 0 6px rgba(255,193,7,.25); }
    .order-timeline .step-processing.current .timeline-icon { box-shadow:0 0 0 6px rgba(13,202,240,.25); }
    .order-timeline .step-shipped.current .timeline-icon { box-shadow:0 0 0 6px rgba(13,110,253,.20); }
    .order-timeline .step-delivered.current .timeline-icon { box-shadow:0 0 0 6px rgba(25,135,84,.20); }
    .order-timeline .step-cancelled.current .timeline-icon { box-shadow:0 0 0 6px rgba(220,53,69,.20); }

    .order-timeline .step-pending    .label-current,
    .order-timeline .step-pending    .timeline-date { color:#997404 !important; }
    .order-timeline .step-processing .label-current,
    .order-timeline .step-processing .timeline-date { color:#087990 !important; }
    .order-timeline .step-shipped    .label-current,
    .order-timeline .step-shipped    .timeline-date { color:#0a58ca !important; }
    .order-timeline .step-delivered  .label-current,
    .order-timeline .step-delivered  .timeline-date { color:#0f5132 !important; }
    .order-timeline .step-cancelled  .label-current,
    .order-timeline .step-cancelled  .timeline-date { color:#a71d2a !important; }

    [data-bs-theme="dark"] .order-timeline { --tl-empty: #343a40; }
    [data-bs-theme="dark"] .order-timeline .step-pending    .label-current,
    [data-bs-theme="dark"] .order-timeline .step-pending    .timeline-date { color:#ffda6a !important; }
    [data-bs-theme="dark"] .order-timeline .step-processing .label-current,
    [data-bs-theme="dark"] .order-timeline .step-processing .timeline-date { color:#6edff6 !important; }
    [data-bs-theme="dark"] .order-timeline .step-shipped    .label-current,
    [data-bs-theme="dark"] .order-timeline .step-shipped    .timeline-date { color:#6ea8fe !important; }
    [data-bs-theme="dark"] .order-timeline .step-delivered  .label-current,
    [data-bs-theme="dark"] .order-timeline .step-delivered  .timeline-date { color:#75b798 !important; }
    [data-bs-theme="dark"] .order-timeline .step-cancelled  .label-current,
    [data-bs-theme="dark"] .order-timeline .step-cancelled  .timeline-date { color:#ea868f !important; }
    </style>
    @endpush