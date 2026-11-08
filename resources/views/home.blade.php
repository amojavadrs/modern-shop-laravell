@extends('layouts.app')

@section('title', 'صفحه اصلی - فروشگاه مدرن')

@section('content')
<div class="bg-primary text-white py-5 mb-5">
    <div class="container text-center">
        <h1 class="display-5 fw-bold mb-3" style="font-size: clamp(1.6rem, 4vw, 2.8rem);">
            به فروشگاه مدرن خوش آمدید
        </h1>
        <p class="lead mb-4" style="font-size: clamp(1rem, 2vw, 1.2rem);">
            بهترین محصولات دیجیتال با ضمانت اصالت و ارسال سریع
        </p>
        <a href="{{ route('products.index') }}" class="btn btn-light btn-lg px-4 fw-bold">
            <i class="bi bi-grid me-1"></i>مشاهده همه محصولات
        </a>
    </div>
</div>

<div class="container mb-5">
    {{-- محصولات ویژه --}}
    @if($featuredProducts->count() > 0)
        <h3 class="mb-4 border-bottom pb-2 fw-bold">محصولات ویژه</h3>
        <div class="carousel-container mb-5" id="featured-carousel">
            <button class="carousel-btn prev" type="button" data-carousel="featured" data-dir="-1" title="قبلی">
                <i class="bi bi-chevron-right fs-4"></i>
            </button>
            <div class="carousel-viewport">
                <div class="carousel-track" id="featured-products-track">
                    @foreach($featuredProducts as $product)
                        <div class="carousel-slide">
                            <div class="card h-100 shadow-sm product-card border-0">
                                <a href="{{ route('products.show', $product->slug) }}">
                                    <img src="{{ $product->main_image_url }}" loading="lazy" class="card-img-top" alt="{{ $product->name }}">
                                </a>
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title text-truncate mb-2">
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-dark fw-bold">{{ $product->name }}</a>
                                    </h6>
                                </div>
                                <div class="card-footer bg-white border-0 pb-3 pt-0">
                                    @if($product->stock > 0)
                                        @if($product->discount_price)
                                            <div class="text-decoration-line-through text-muted small mb-1">{{ number_format($product->price) }} تومان</div>
                                        @endif
                                        <div class="fw-bold text-primary fs-5 mb-2">{{ number_format($product->final_price) }} تومان</div>
                                        <button type="button"
                                                class="btn btn-primary w-100 btn-sm fw-bold"
                                                data-add-to-cart="{{ $product->id }}"
                                                data-product-name="{{ $product->name }}">
                                            <i class="bi bi-cart-plus me-1"></i>افزودن به سبد
                                        </button>
                                    @else
                                        <div class="fw-bold text-danger fs-5 mb-2">
                                            <i class="bi bi-x-circle-fill me-1"></i>ناموجود
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <button class="carousel-btn next" type="button" data-carousel="featured" data-dir="1" title="بعدی">
                <i class="bi bi-chevron-left fs-4"></i>
            </button>
        </div>
    @endif

    {{-- جدیدترین محصولات --}}
    <h3 class="mb-4 border-bottom pb-2 fw-bold">جدیدترین محصولات</h3>
    <div class="carousel-container mb-5" id="new-carousel">
        <button class="carousel-btn prev" type="button" data-carousel="new" data-dir="-1" title="قبلی">
            <i class="bi bi-chevron-right fs-4"></i>
        </button>
        <div class="carousel-viewport">
            <div class="carousel-track" id="new-products-track">
                @foreach($newProducts as $product)
                    <div class="carousel-slide">
                        <div class="card h-100 shadow-sm product-card border-0">
                            <a href="{{ route('products.show', $product->slug) }}">
                                <img src="{{ $product->main_image_url }}" loading="lazy" class="card-img-top" alt="{{ $product->name }}">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title text-truncate mb-2">
                                    <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-dark fw-bold">{{ $product->name }}</a>
                                </h6>
                            </div>
                            <div class="card-footer bg-white border-0 pb-3 pt-0">
                                @if($product->stock > 0)
                                    @if($product->discount_price)
                                        <div class="text-decoration-line-through text-muted small mb-1">{{ number_format($product->price) }} تومان</div>
                                    @endif
                                    <div class="fw-bold text-primary fs-5 mb-2">{{ number_format($product->final_price) }} تومان</div>
                                    <button type="button"
                                            class="btn btn-primary w-100 btn-sm fw-bold"
                                            data-add-to-cart="{{ $product->id }}"
                                            data-product-name="{{ $product->name }}">
                                        <i class="bi bi-cart-plus me-1"></i>افزودن به سبد
                                    </button>
                                @else
                                    <div class="fw-bold text-danger fs-5 mb-2">
                                        <i class="bi bi-x-circle-fill me-1"></i>ناموجود
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <button class="carousel-btn next" type="button" data-carousel="new" data-dir="1" title="بعدی">
            <i class="bi bi-chevron-left fs-4"></i>
        </button>
    </div>
    {{-- محصولات همکار --}}
    @if($partnerEnabled)
        <div class="bg-light p-4 rounded-3" id="partnerHomeSection">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                <h3 class="mb-0 text-secondary fw-bold">
                    <i class="bi bi-shop-window me-2"></i>{{ $partnerSettings['home_title'] ?? 'پیشنهادات ویژه فروشگاه‌های همکار' }}
                </h3>
                <span class="badge bg-warning text-dark fs-6">تامین توسط API خارجی</span>
            </div>

            <div id="partnerHomeMessage" class="text-center py-4">
                <div class="spinner-border text-warning" role="status">
                    <span class="visually-hidden">در حال بارگذاری...</span>
                </div>
                <p class="text-muted mt-3 fw-bold mb-0">در حال دریافت محصولات از فروشگاه همکار...</p>
            </div>

            <div class="carousel-container" id="partner-carousel" style="display:none;">
                <button class="carousel-btn prev" type="button" data-carousel="partner" data-dir="-1" title="قبلی">
                    <i class="bi bi-chevron-right fs-4"></i>
                </button>
                <div class="carousel-viewport">
                    <div class="carousel-track" id="partner-products-track"></div>
                </div>
                <button class="carousel-btn next" type="button" data-carousel="partner" data-dir="1" title="بعدی">
                    <i class="bi bi-chevron-left fs-4"></i>
                </button>
            </div>
        </div>
    @endif
</div>
@push('scripts')
<script>
    window.PARTNER_SETTINGS = @json($partnerSettings);
</script>
@endpush
@endsection