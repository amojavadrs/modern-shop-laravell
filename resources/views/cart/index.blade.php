@extends('layouts.app')

@section('title', 'سبد خرید - فروشگاه مدرن')

@push('styles')
<style>
.cart-thumb {
    width: 64px;
    height: 64px;
    flex: 0 0 64px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: .75rem;
    overflow: hidden;
}

.cart-thumb img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.cart-thumb-fallback {
    display: none;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    font-size: 1.5rem;
    color: #adb5bd;
}

.cart-thumb-link {
    flex: 0 0 auto;
    text-decoration: none;
}

[data-bs-theme="dark"] .cart-thumb {
    background: #fff;
    border-color: #343a40;
}
</style>
@endpush

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold">سبد خرید شما</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $partnerItems = session('partner_cart_display', []);
        $hasPartnerItems = session('show_partner_cart') && count($partnerItems) > 0;
        $hasOwnItems = $cart->items->count() > 0;
        $ownSubtotal = $hasOwnItems ? $cart->items->sum('subtotal') : 0;
    @endphp

    @if($hasOwnItems || $hasPartnerItems)
        <div class="row g-4">
            <div class="col-lg-8">

                {{-- محصولات فروشگاه‌های همکار --}}
                @if($hasPartnerItems)
                <div class="card shadow-sm border-warning mb-4">
                    <div class="card-header bg-warning text-dark fw-bold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-shop-window me-2"></i>محصولات فروشگاه‌های همکار</span>
                        <span class="badge bg-dark">{{ count($partnerItems) }} نوع</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-warning">
                                    <tr>
                                        <th style="width: 40%;">محصول</th>
                                        <th class="text-center" style="width: 20%;">قیمت (تومان)</th>
                                        <th class="text-center" style="width: 15%;">تعداد</th>
                                        <th class="text-center" style="width: 15%;">جمع</th>
                                        <th class="text-center" style="width: 10%;">حذف</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($partnerItems as $item)
                                        @php
                                            $image = $item['image'] ?? '';
                                            $fallback = $item['image_fallback'] ?? '';
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <a href="{{ route('partner-products.show', $item['id']) }}" class="cart-thumb-link">
                                                        <div class="cart-thumb">
                                                            @if($image)
                                                                <img src="{{ $image }}"
                                                                     alt="{{ $item['title'] }}"
                                                                     data-f="{{ $fallback }}"
                                                                     onerror="if(!this.dataset.t&&this.dataset.f){this.dataset.t='1';this.src=this.dataset.f;}else{this.style.display='none';this.nextElementSibling.style.display='flex';}">
                                                                <i class="bi bi-image cart-thumb-fallback"></i>
                                                            @else
                                                                <i class="bi bi-image" style="display:flex;align-items:center;justify-content:center;width:100%;height:100%;font-size:1.5rem;color:#adb5bd;"></i>
                                                            @endif
                                                        </div>
                                                    </a>

                                                    <div class="min-w-0">
                                                        <a href="{{ route('partner-products.show', $item['id']) }}" class="text-decoration-none text-body">
                                                            <h6 class="mb-0 text-truncate" style="max-width: 220px;" title="{{ $item['title'] }}">
                                                                {{ $item['title'] }}
                                                            </h6>
                                                        </a>
                                                        <small class="text-muted">
                                                            <i class="bi bi-shop-window"></i> تامین توسط همکار
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center">{{ number_format($item['price_toman']) }}</td>

                                            <td class="text-center">
                                                <form action="{{ route('cart.updatePartner', $item['id']) }}" method="POST"
                                                      class="d-inline-flex align-items-center justify-content-center"
                                                      onsubmit="updatePartnerQtyInStorage({{ $item['id'] }}, this.querySelector('input').value)">
                                                    @csrf
                                                    @method('POST')
                                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                                           class="form-control form-control-sm text-center" style="width: 60px;"
                                                           onchange="this.form.submit()">
                                                </form>
                                            </td>

                                            <td class="text-center fw-bold">{{ number_format($item['price_toman'] * $item['quantity']) }}</td>

                                            <td class="text-center">
                                                <form action="{{ route('cart.removePartner', $item['id']) }}" method="POST"
                                                      onsubmit="removePartnerFromStorage({{ $item['id'] }})">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-warning bg-opacity-10">
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i>
                            محصولات همکار پس از ثبت سفارش، از طریق لینک اختصاصی در اختیار شما قرار می‌گیرند.
                        </small>
                    </div>
                </div>
                @endif

                {{-- محصولات فروشگاه ما --}}
                @if($hasOwnItems)
                <div class="card shadow-sm border-primary">
                    <div class="card-header bg-primary text-white fw-bold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-box-seam me-2"></i>محصولات فروشگاه ما</span>
                        <span class="badge bg-light text-primary">{{ $cart->items->count() }} مورد</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th style="width: 40%;">محصول</th>
                                        <th class="text-center" style="width: 20%;">قیمت واحد</th>
                                        <th class="text-center" style="width: 15%;">تعداد</th>
                                        <th class="text-center" style="width: 15%;">قیمت کل</th>
                                        <th class="text-center" style="width: 10%;">حذف</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cart->items as $item)
                                        @php
                                            $maxStock = $item->variant ? (int) $item->variant->stock : (int) $item->product->stock;
                                            $image = $item->product->main_image_url ?? '';
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <a href="{{ route('products.show', $item->product->slug) }}" class="cart-thumb-link">
                                                        <div class="cart-thumb">
                                                            @if($image)
                                                                <img src="{{ $image }}"
                                                                     alt="{{ $item->product->name }}"
                                                                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                                                <i class="bi bi-image cart-thumb-fallback"></i>
                                                            @else
                                                                <i class="bi bi-image" style="display:flex;align-items:center;justify-content:center;width:100%;height:100%;font-size:1.5rem;color:#adb5bd;"></i>
                                                            @endif
                                                        </div>
                                                    </a>

                                                    <div class="min-w-0">
                                                        <a href="{{ route('products.show', $item->product->slug) }}" class="text-decoration-none text-body">
                                                            <h6 class="mb-0 text-truncate" style="max-width: 220px;" title="{{ $item->product->name }}">
                                                                {{ $item->product->name }}
                                                            </h6>
                                                        </a>

                                                        @if($item->variant)
                                                            <div class="small text-primary fw-bold">
                                                                <i class="bi bi-palette me-1"></i>{{ $item->variant->name }}
                                                            </div>
                                                        @endif

                                                        <small class="text-muted">{{ $item->product->category->name ?? 'بدون دسته' }}</small>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                @if(!$item->variant && $item->product->discount_price)
                                                    <div class="text-decoration-line-through text-muted small">{{ number_format($item->product->price) }}</div>
                                                @endif
                                                {{ number_format($item->unit_price) }}
                                            </td>

                                            <td class="text-center">
                                                <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                                      class="d-inline-flex align-items-center justify-content-center">
                                                    @csrf
                                                    @method('POST')
                                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $maxStock }}"
                                                           class="form-control form-control-sm text-center" style="width: 60px;"
                                                           onchange="this.form.submit()">
                                                </form>
                                            </td>

                                            <td class="text-center fw-bold text-primary">
                                                {{ number_format($item->subtotal) }}
                                            </td>

                                            <td class="text-center">
                                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('POST')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 sticky-top" style="top: 20px; z-index: 100;">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4 border-bottom pb-2">خلاصه سفارش</h5>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">جمع محصولات ما:</span>
                            <span class="fw-bold">{{ number_format($ownSubtotal) }} تومان</span>
                        </div>

                        @if($hasPartnerItems)
                        <div class="d-flex justify-content-between mb-3 text-warning-emphasis">
                            <span>محصولات همکار:</span>
                            <span class="fw-bold">پرداخت در سایت همکار</span>
                        </div>
                        @endif

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">هزینه ارسال:</span>
                            <span class="fw-bold text-success">رایگان</span>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex justify-content-between mb-4">
                            <span class="fs-5 fw-bold">مبلغ قابل پرداخت:</span>
                            <span class="fs-5 fw-bold text-primary">{{ number_format($ownSubtotal) }} تومان</span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 btn-lg fw-bold shadow-sm">
                            <i class="bi bi-credit-card me-2"></i>ادامه فرآیند خرید
                        </a>

                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-3">
                            <i class="bi bi-arrow-right me-2"></i>بازگشت به فروشگاه
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h4 class="mt-3 text-muted">سبد خرید شما خالی است</h4>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-3 px-4">مشاهده محصولات</a>
        </div>
    @endif
</div>

@push('scripts')
<script>
function updatePartnerQtyInStorage(id, newQty) {
    let cart = JSON.parse(sessionStorage.getItem('partner_cart') || '[]');
    let item = cart.find(i => i.id == id);
    if (item) {
        item.quantity = parseInt(newQty);
        sessionStorage.setItem('partner_cart', JSON.stringify(cart));
    }
}

function removePartnerFromStorage(id) {
    let cart = JSON.parse(sessionStorage.getItem('partner_cart') || '[]');
    cart = cart.filter(item => item.id != id);
    sessionStorage.setItem('partner_cart', JSON.stringify(cart));
}

document.addEventListener('DOMContentLoaded', function () {
    const partnerCart = JSON.parse(sessionStorage.getItem('partner_cart') || '[]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    if (!csrfToken || !Array.isArray(partnerCart) || partnerCart.length === 0) return;

    fetch('/cart/partner/sync', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ items: partnerCart })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && typeof window.setCartBadge === 'function') {
            window.setCartBadge(data.totalCartCount);
        }
    })
    .catch(() => {});
});
</script>
@endpush
@endsection