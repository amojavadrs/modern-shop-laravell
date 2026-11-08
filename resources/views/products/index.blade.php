@extends('layouts.app')

@section('title', 'محصولات - فروشگاه مدرن')

@section('content')
@php
    $wishlistIds = auth()->check() ? auth()->user()->wishlist()->pluck('products.id')->toArray() : [];
    $activeTab = $tab ?? 'internal';
    $isPartnerTab = $activeTab === 'partner';
    $internalTotal = $internalTotal ?? 0;
    $partnerTotal = $partnerTotal ?? 0;
    $allCount = $internalTotal + $partnerTotal;
    $baseTabQuery = request()->except(['tab', 'page', 'category']);
    $displayTotal = $isPartnerTab ? $partnerTotal : ($activeTab === 'all' ? $allCount : $internalTotal);
@endphp

{{-- نوار چسبان موبایل (فقط دکمه فیلترها) --}}
<div class="mobile-filter-bar">
    <button class="btn btn-outline-primary btn-sm w-100" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas">
        <i class="bi bi-funnel me-1"></i>فیلترها
    </button>
</div>

{{-- Offcanvas فیلتر موبایل --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="filterOffcanvas" style="width: 300px;">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold">
            <i class="bi bi-funnel me-2"></i>فیلترها
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">

        @if(!$isPartnerTab)
            <label class="form-label fw-bold small mb-2">دسته‌بندی فروشگاه</label>
            <div class="list-group filter-sidebar mb-4">
                <a href="{{ route('products.index', array_merge($baseTabQuery, ['tab' => $activeTab])) }}"
                   class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                    همه محصولات
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('products.index', array_merge(request()->except(['page', 'category']), ['tab' => $activeTab, 'category' => $cat->id])) }}"
                       class="list-group-item list-group-item-action {{ request('category') == $cat->id ? 'active' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        @endif

        @if($partnerTabEnabled && $activeTab !== 'internal')
            <label class="form-label fw-bold small mb-2">دسته‌بندی همکار</label>
            <div class="list-group filter-sidebar mb-4">
                <a href="{{ route('products.index', array_merge($baseTabQuery, ['tab' => 'partner'])) }}"
                   class="list-group-item list-group-item-action {{ $isPartnerTab && !request('category') ? 'active' : '' }}">
                    همه محصولات همکار
                </a>
                @foreach($partnerCategories as $cat)
                    <a href="{{ route('products.index', array_merge(request()->except(['page', 'category']), ['tab' => 'partner', 'category' => $cat['value']])) }}"
                       class="list-group-item list-group-item-action {{ $isPartnerTab && request('category') === $cat['value'] ? 'active' : '' }}">
                        {{ $cat['label'] }}
                    </a>
                @endforeach
            </div>
        @endif

        @if(!$isPartnerTab)
            <form action="{{ route('products.index') }}" method="GET">
                <input type="hidden" name="tab" value="{{ $activeTab }}">
                @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="in_stock" id="in_stock_mobile"
                           value="1" {{ request('in_stock') ? 'checked' : '' }}
                           onchange="this.form.submit()">
                    <label class="form-check-label" for="in_stock_mobile">فقط موجودها</label>
                </div>
            </form>
        @endif
    </div>
</div>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-1">
                @if(request('search'))
                    <i class="bi bi-search me-2 text-primary"></i>نتایج جستجو برای: «{{ request('search') }}»
                @elseif($isPartnerTab)
                    <i class="bi bi-shop-window me-2 text-warning"></i>محصولات همکار
                @else
                    <i class="bi bi-grid me-2 text-primary"></i>همه محصولات
                @endif
            </h2>
            <p class="text-muted small mb-0">{{ number_format($displayTotal) }} محصول</p>
        </div>
    </div>

    <div class="mb-4">
        <div class="source-tabs" role="tablist" aria-label="منبع محصولات">
            <a class="source-tab {{ $activeTab === 'all' ? 'active' : '' }}"
               href="{{ route('products.index', array_merge($baseTabQuery, ['tab' => 'all'])) }}">
                <i class="bi bi-collection"></i>
                <span>همه محصولات</span>
                <span class="tab-count" data-count="all">{{ number_format($allCount) }}</span>
            </a>

            <a class="source-tab {{ $activeTab === 'internal' ? 'active' : '' }}"
               href="{{ route('products.index', array_merge($baseTabQuery, ['tab' => 'internal'])) }}">
                <i class="bi bi-shop"></i>
                <span>این فروشگاه</span>
                <span class="tab-count" data-count="internal">{{ number_format($internalTotal) }}</span>
            </a>

            @if($partnerTabEnabled)
                <a class="source-tab {{ $activeTab === 'partner' ? 'active' : '' }}"
                   href="{{ route('products.index', array_merge($baseTabQuery, ['tab' => 'partner'])) }}">
                    <i class="bi bi-shop-window"></i>
                    <span>همکار</span>
                    <span class="tab-count" data-count="partner">{{ number_format($partnerTotal) }}</span>
                </a>
            @endif
        </div>
    </div>

    <div class="row">
        <aside class="col-lg-3 filter-sidebar-desktop d-none d-lg-block">
            <div class="card shadow-sm border-0 sticky-top" style="top: 90px;">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="bi bi-funnel me-2"></i>فیلترها</h5>

                    @if(!$isPartnerTab)
                        <label class="form-label fw-bold small mb-2">دسته‌بندی فروشگاه</label>
                        <div class="list-group filter-sidebar mb-4">
                            <a href="{{ route('products.index', array_merge($baseTabQuery, ['tab' => $activeTab])) }}"
                               class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                                همه محصولات
                            </a>
                            @foreach($categories as $cat)
                                <a href="{{ route('products.index', array_merge(request()->except(['page', 'category']), ['tab' => $activeTab, 'category' => $cat->id])) }}"
                                   class="list-group-item list-group-item-action {{ request('category') == $cat->id ? 'active' : '' }}">
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if($partnerTabEnabled && $activeTab !== 'internal')
                        <label class="form-label fw-bold small mb-2">دسته‌بندی همکار</label>
                        <div class="list-group filter-sidebar mb-4">
                            <a href="{{ route('products.index', array_merge($baseTabQuery, ['tab' => 'partner'])) }}"
                               class="list-group-item list-group-item-action {{ $isPartnerTab && !request('category') ? 'active' : '' }}">
                                همه محصولات همکار
                            </a>
                            @foreach($partnerCategories as $cat)
                                <a href="{{ route('products.index', array_merge(request()->except(['page', 'category']), ['tab' => 'partner', 'category' => $cat['value']])) }}"
                                   class="list-group-item list-group-item-action {{ $isPartnerTab && request('category') === $cat['value'] ? 'active' : '' }}">
                                    {{ $cat['label'] }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if(!$isPartnerTab)
                        <form action="{{ route('products.index') }}" method="GET">
                            <input type="hidden" name="tab" value="{{ $activeTab }}">
                            @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                            @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="in_stock" id="in_stock_desktop"
                                       value="1" {{ request('in_stock') ? 'checked' : '' }}
                                       onchange="this.form.submit()">
                                <label class="form-check-label" for="in_stock_desktop">فقط موجودها</label>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </aside>

        <div class="col-lg-9">
            <div class="sort-bar d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-muted small" id="resultCountLabel">
                    <i class="bi bi-list-ul me-1"></i>
                    @if($isPartnerTab)
                        {{ number_format($partnerTotal) }} محصول
                    @else
                        {{ $products->count() }} محصول از {{ $products->total() }}
                    @endif
                </div>

                <form action="{{ route('products.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                    @foreach(request()->except(['sort', 'page', 'tab']) as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach

                    <label class="form-label mb-0 small text-muted">مرتب‌سازی:</label>
                    <select name="sort" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                        @if($isPartnerTab)
                            <option value="default" {{ request('sort') === 'default' || !request('sort') ? 'selected' : '' }}>پیش‌فرض</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>ارزان‌ترین</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>گران‌ترین</option>
                            <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>نام (الف-ی)</option>
                        @else
                            <option value="newest" {{ request('sort') === 'newest' || !request('sort') ? 'selected' : '' }}>جدیدترین</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>ارزان‌ترین</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>گران‌ترین</option>
                            <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>نام (الف-ی)</option>
                        @endif
                    </select>
                </form>
            </div>

            @if($isPartnerTab)
                <div id="partnerLoader" class="text-center py-5">
                    <div class="spinner-border text-warning" role="status">
                        <span class="visually-hidden">در حال بارگذاری...</span>
                    </div>
                    <p class="text-muted mt-3 fw-bold mb-0">در حال دریافت محصولات از فروشگاه همکار...</p>
                </div>

                <div class="products-grid" id="partnerGrid"></div>
            @else
                @if($products->count() > 0)
                    <div class="products-grid">
                        @foreach($products as $product)
                            <div class="card product-card shadow-sm border-0 position-relative">
                                @if($product->stock <= 0)
                                    <span class="badge bg-dark position-absolute top-0 end-0 m-2 z-3">ناموجود</span>
                                @elseif($product->discount_price)
                                    <span class="badge bg-danger position-absolute top-0 end-0 m-2 z-3">
                                        {{ max(1, round((($product->price - $product->discount_price) / $product->price) * 100)) }}٪ تخفیف
                                    </span>
                                @endif

                                @auth
                                    <button type="button"
                                            class="btn btn-sm btn-light rounded-circle shadow position-absolute top-0 start-0 m-2 wishlist-btn"
                                            style="z-index:3;"
                                            data-product="{{ $product->id }}"
                                            title="علاقه‌مندی">
                                        <i class="bi {{ in_array($product->id, $wishlistIds) ? 'bi-heart-fill text-danger' : 'bi-heart text-muted' }}"></i>
                                    </button>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="btn btn-sm btn-light rounded-circle shadow position-absolute top-0 start-0 m-2"
                                       style="z-index:3;"
                                       title="برای علاقه‌مندی وارد شوید">
                                        <i class="bi bi-heart text-muted"></i>
                                    </a>
                                @endauth

                                <a href="{{ route('products.show', $product->slug) }}">
                                    <img src="{{ $product->main_image_url }}" loading="lazy" class="card-img-top" alt="{{ $product->name }}">
                                </a>

                                <div class="card-body">
                                    <h6 class="card-title text-truncate mb-1">
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none fw-bold text-dark">
                                            {{ $product->name }}
                                        </a>
                                    </h6>
                                    <small class="text-muted text-truncate d-block">
                                        <i class="bi bi-folder me-1"></i>{{ $product->category->name ?? 'بدون دسته' }}
                                    </small>
                                </div>

                                <div class="card-footer">
                                    @if($product->stock > 0)
                                        @if($product->discount_price)
                                            <div class="text-decoration-line-through text-muted small">
                                                {{ number_format($product->price) }}
                                            </div>
                                        @endif
                                        <div class="fw-bold text-primary fs-5 mb-2">
                                            {{ number_format($product->final_price) }}
                                            <small class="text-muted" style="font-size:.7rem">تومان</small>
                                        </div>
                                        <button type="button"
                                                class="btn btn-primary w-100 btn-sm fw-bold"
                                                data-add-to-cart="{{ $product->id }}"
                                                data-product-name="{{ $product->name }}">
                                            <i class="bi bi-cart-plus me-1"></i>افزودن به سبد
                                        </button>
                                    @else
                                        <div class="text-center py-2 text-muted small">
                                            <i class="bi bi-x-circle-fill me-1"></i>ناموجود
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5 d-flex justify-content-center">
                        {{ $products->links() }}
                    </div>
                @else
                    @if($activeTab === 'all' && $partnerTabEnabled)
                        <div class="alert alert-light border">
                            <i class="bi bi-info-circle me-1"></i>
                            محصولی از این فروشگاه یافت نشد؛ نتایج فروشگاه همکار در ادامه بررسی می‌شود.
                        </div>
                    @else
                        <div class="text-center py-5 bg-light rounded-3">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <h4 class="mt-3 text-muted fw-bold">محصولی یافت نشد</h4>
                            <p class="text-muted mb-4">با فیلترهای دیگری جستجو کنید</p>
                            <a href="{{ route('products.index', ['tab' => 'internal']) }}" class="btn btn-primary px-4">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>نمایش همه محصولات
                            </a>
                        </div>
                    @endif
                @endif

                @if($activeTab === 'all' && $partnerTabEnabled)
                    <div class="mt-5 pt-4 border-top" id="partnerAllSection" style="display:none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0 fw-bold">
                                <i class="bi bi-shop-window me-2 text-warning"></i>محصولات همکار
                            </h4>
                            <a href="{{ route('products.index', ['tab' => 'partner']) }}" class="btn btn-outline-warning btn-sm">
                                مشاهده همه
                            </a>
                        </div>

                        <div class="products-grid" id="partnerAllGrid"></div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.PARTNER_SETTINGS = @json($partnerSettings);
</script>
@endpush