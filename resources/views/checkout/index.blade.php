@extends('layouts.app')

@section('title', 'تسویه حساب - فروشگاه مدرن')

@section('content')
<div class="container py-5">
    {{-- هدر صفحه --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-credit-card-2-front text-primary me-2"></i>
            تسویه حساب
        </h2>
        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-right me-1"></i>بازگشت به سبد خرید
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="row g-4">
            {{-- ستون اصلی (فرم‌ها) --}}
            <div class="col-lg-8">
                {{-- اطلاعات گیرنده --}}
                {{-- انتخاب آدرس ذخیره‌شده --}}
@php
    $forceNew = old('address_id') === '';
    $defaultAddress = $addresses->firstWhere('is_default', true) ?? $addresses->first();
    $selectedAddressId = $forceNew ? null : old('address_id', $defaultAddress?->id);
@endphp

@if($addresses->count() > 0)
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold">
                <i class="bi bi-geo-alt text-primary me-2"></i>
                انتخاب آدرس تحویل
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                @foreach($addresses as $addr)
                    <div class="col-md-6">
                        <label class="address-option d-block p-3 border rounded-3 cursor-pointer w-100 h-100">
                            <input class="form-check-input address-radio me-2" type="radio" name="address_id"
                                   value="{{ $addr->id }}"
                                   {{ !is_null($selectedAddressId) && $selectedAddressId == $addr->id ? 'checked' : '' }}>
                            <span class="fw-bold">{{ $addr->label ?: 'آدرس' }}</span>
                            @if($addr->is_default)
                                <span class="badge bg-success me-1">پیش‌فرض</span>
                            @endif
                            <div class="small text-muted mt-2">
                                {{ $addr->full_name }} | <span dir="ltr">{{ $addr->phone }}</span>
                            </div>
                            <div class="small mt-1">
                                {{ $addr->province }}، {{ $addr->city }}، {{ $addr->address }}
                            </div>
                        </label>
                    </div>
                @endforeach

                <div class="col-md-6">
                    <label class="address-option d-block p-3 border rounded-3 cursor-pointer w-100 h-100">
                        <input class="form-check-input address-radio me-2" type="radio" name="address_id" value=""
                               {{ is_null($selectedAddressId) ? 'checked' : '' }}>
                        <span class="fw-bold"><i class="bi bi-plus-circle me-1"></i>آدرس جدید</span>
                        <div class="small text-muted mt-2">
                            فرم آدرس جدید باز می‌شود و می‌توانید آدرس دیگری وارد کنید.
                        </div>
                    </label>
                </div>
            </div>
        </div>
    </div>
@endif

{{-- اطلاعات گیرنده / آدرس جدید --}}
<div id="newAddressFields" class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="card-title mb-0 fw-bold">
            <i class="bi bi-person-vcard text-primary me-2"></i>
            اطلاعات گیرنده
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">نام و نام خانوادگی <span class="text-danger">*</span></label>
                <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                       value="{{ old('full_name', auth()->user()->name) }}" required>
                @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">شماره موبایل <span class="text-danger">*</span></label>
                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone', auth()->user()->phone ?? '') }}" placeholder="09xxxxxxxxx" required>
                @error('phone')<div class="invalid-feedback">{!! $message !!}</div>@enderror
                <small class="text-muted">برای هماهنگی ارسال استفاده می‌شود</small>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">استان <span class="text-danger">*</span></label>
                <input type="text" name="province" class="form-control @error('province') is-invalid @enderror"
                       value="{{ old('province') }}" required>
                @error('province')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">شهر <span class="text-danger">*</span></label>
                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                       value="{{ old('city') }}" required>
                @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label fw-bold">آدرس دقیق <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                          rows="3" placeholder="خیابان، کوچه، پلاک، واحد..." required>{{ old('address') }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">کد پستی</label>
                <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror"
                       value="{{ old('postal_code') }}" placeholder="کد پستی ۱۰ رقمی" maxlength="10">
                @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12" id="saveAddressWrapper">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="save_address" value="1" id="saveAddress"
                           {{ old('save_address', true) ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold" for="saveAddress">
                        ذخیره این آدرس در حساب کاربری من
                    </label>
                    <small class="text-muted d-block">
                        در دفعات بعد می‌توانید سریع‌تر از این آدرس استفاده کنید.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

                {{-- روش پرداخت --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="bi bi-wallet2 text-primary me-2"></i>
                            روش پرداخت
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="payment-option d-block p-3 border rounded-3 cursor-pointer text-center w-100" for="pay_online">
                                    <input class="form-check-input d-none" type="radio" name="payment_method" id="pay_online" value="online" checked>
                                    <i class="bi bi-credit-card fs-2 text-primary d-block mb-2"></i>
                                    <div class="fw-bold">پرداخت آنلاین</div>
                                    <small class="text-muted">از طریق درگاه بانکی</small>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="payment-option d-block p-3 border rounded-3 cursor-pointer text-center w-100" for="pay_cod">
                                    <input class="form-check-input d-none" type="radio" name="payment_method" id="pay_cod" value="cod">
                                    <i class="bi bi-cash-coin fs-2 text-success d-block mb-2"></i>
                                    <div class="fw-bold">پرداخت در محل</div>
                                    <small class="text-muted">هنگام تحویل سفارش</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- توضیحات سفارش (اختیاری) --}}
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="card-title mb-0 fw-bold">
                            <i class="bi bi-chat-square-text text-primary me-2"></i>
                            توضیحات (اختیاری)
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <textarea name="notes" class="form-control" rows="2"
                                  placeholder="اگر توضیح خاصی برای سفارش دارید، اینجا بنویسید...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ستون کناری (خلاصه سفارش - چسبان) --}}
            <div class="col-lg-4">
                @php
                    $checkoutSubtotal = $cart->items->sum('subtotal');
                    $partnerItems = session('partner_cart_display', []);
                    $hasPartnerItems = session('show_partner_cart') && count($partnerItems) > 0;
                @endphp

                <div class="position-sticky" style="top: 90px;">
                    {{-- محصولات خودمان --}}
                    @if($cart->items->count() > 0)
                        <div class="card shadow-sm border-0 mb-3">
                            <div class="card-header bg-white border-bottom py-3">
                                <h6 class="card-title mb-0 fw-bold">
                                    <i class="bi bi-shop text-primary me-2"></i>
                                    محصولات فروشگاه ما
                                    <span class="badge bg-primary">{{ $cart->items->count() }}</span>
                                </h6>
                            </div>
                            <div class="card-body p-3">
                                @foreach($cart->items as $item)
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2 small">
                                        <span class="min-w-0 text-truncate" title="{{ $item->product->name }}">
                                            {{ $item->product->name }}
                                            @if($item->variant)
                                                <span class="text-primary fw-bold">({{ $item->variant->name }})</span>
                                            @endif
                                            <span class="text-muted">({{ $item->quantity }}x)</span>
                                        </span>
                                        <span class="fw-bold flex-shrink-0">{{ number_format($item->subtotal) }} تومان</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- محصولات همکار --}}
                    @if($hasPartnerItems)
                        <div class="card shadow-sm border-warning mb-3">
                            <div class="card-header bg-warning bg-opacity-10 border-warning py-3">
                                <h6 class="card-title mb-0 fw-bold text-warning-emphasis">
                                    <i class="bi bi-shop-window me-2"></i>
                                    محصولات همکار
                                    <span class="badge bg-warning text-dark">{{ count($partnerItems) }}</span>
                                </h6>
                            </div>
                            <div class="card-body p-3">
                                <div class="alert alert-info small py-2 mb-3 border-0 bg-info bg-opacity-10">
                                    <i class="bi bi-info-circle me-1"></i>
                                    پس از ثبت سفارش، لینک خرید مستقیم از فروشگاه همکار برای شما ارسال می‌شود.
                                </div>

                                @foreach($partnerItems as $item)
                                    @php
                                        $image = $item['image'] ?? '';
                                        $fallback = $item['image_fallback'] ?? '';
                                    @endphp
                                    <div class="checkout-partner-row d-flex align-items-center gap-2 mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                        <div class="checkout-thumb flex-shrink-0">
                                            @if($image)
                                                <img src="{{ $image }}"
                                                     alt="{{ $item['title'] }}"
                                                     data-f="{{ $fallback }}"
                                                     onerror="if(!this.dataset.t&&this.dataset.f){this.dataset.t='1';this.src=this.dataset.f;}else{this.style.display='none';this.nextElementSibling.style.display='flex';}">
                                                <i class="bi bi-image checkout-thumb-fallback"></i>
                                            @else
                                                <i class="bi bi-image" style="display:flex;align-items:center;justify-content:center;width:100%;height:100%;font-size:1.25rem;color:#adb5bd;"></i>
                                            @endif
                                        </div>

                                        <div class="flex-grow-1 min-w-0">
                                            <div class="small fw-bold text-truncate" title="{{ $item['title'] }}">
                                                {{ $item['title'] }}
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center small text-muted mt-1">
                                                <span class="flex-shrink-0">{{ $item['quantity'] }} عدد</span>
                                                <span class="fw-bold text-body flex-shrink-0">{{ number_format($item['price_toman'] * $item['quantity']) }} تومان</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- کد تخفیف و محاسبه نهایی --}}
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            {{-- کد تخفیف --}}
                            <div class="mb-3">
                                <label class="form-label small fw-bold">کد تخفیف (اختیاری)</label>
                                <div class="input-group">
                                    <input type="text" name="coupon_code" class="form-control"
                                           placeholder="مثلاً: OFF20" value="{{ old('coupon_code') }}">
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-ticket-perforated text-muted"></i>
                                    </span>
                                </div>
                            </div>

                            <hr class="my-3">

                            {{-- محاسبه مبالغ --}}
                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted">جمع محصولات:</span>
                                <span class="fw-bold">{{ number_format($checkoutSubtotal) }} تومان</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted">هزینه ارسال:</span>
                                <span class="fw-bold text-success">رایگان</span>
                            </div>

                            <hr class="my-3">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold fs-5">مبلغ قابل پرداخت:</span>
                                <span class="fw-bold fs-4 text-primary">{{ number_format($checkoutSubtotal) }} تومان</span>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold shadow-sm">
                                <i class="bi bi-check2-circle me-2"></i>ثبت نهایی سفارش
                            </button>

                            <div class="text-center mt-3 small text-muted">
                                <i class="bi bi-shield-check text-success me-1"></i>
                                پرداخت شما کاملاً امن و رمزنگاری شده است
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('styles')
<style>
    .payment-option {
        transition: all 0.2s ease;
        cursor: pointer;
        border: 2px solid #dee2e6 !important;
    }
    .payment-option:hover {
        border-color: #0d6efd !important;
        background: #f8f9ff;
    }
    .payment-option:has(input:checked) {
        border-color: #0d6efd !important;
        background: #eff6ff;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }
    .address-option {
        transition: all 0.2s ease;
        cursor: pointer;
        border: 2px solid #dee2e6 !important;
    }
    .address-option:hover {
        border-color: #0d6efd !important;
        background: #f8f9ff;
    }
    .address-option:has(input:checked) {
        border-color: #0d6efd !important;
        background: #eff6ff;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }

    /* ===== ردیف محصولات همکار در checkout ===== */
    .checkout-partner-row {
        overflow: hidden;
    }

    .checkout-thumb {
        width: 56px;
        height: 56px;
        flex: 0 0 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: .6rem;
        overflow: hidden;
    }

    .checkout-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .checkout-thumb-fallback {
        display: none;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        font-size: 1.25rem;
        color: #adb5bd;
    }

    .min-w-0 {
        min-width: 0;
    }

    [data-bs-theme="dark"] .checkout-thumb {
        background: #fff;
        border-color: #343a40;
    }

    [data-bs-theme="dark"] .checkout-partner-row.border-bottom {
        border-color: #343a40 !important;
    }
</style>
@endpush

@push('scripts')
<script>
function toggleCheckoutAddressFields() {
    const savedRadio = document.querySelector('input[name="address_id"]:checked:not([value=""])');
    const isNewAddress = !savedRadio;

    const newFields = document.getElementById('newAddressFields');
    const saveWrapper = document.getElementById('saveAddressWrapper');

    if (!newFields) return;

    newFields.style.display = isNewAddress ? '' : 'none';

    newFields.querySelectorAll('input, textarea, select').forEach(function (el) {
        el.disabled = !isNewAddress;
    });

    if (saveWrapper) {
        saveWrapper.style.display = isNewAddress ? '' : 'none';
    }
}

document.addEventListener('DOMContentLoaded', toggleCheckoutAddressFields);

document.querySelectorAll('input[name="address_id"]').forEach(function (radio) {
    radio.addEventListener('change', toggleCheckoutAddressFields);
});
</script>
@endpush
@endsection