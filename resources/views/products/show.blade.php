@extends('layouts.app')

@section('title', $product->name . ' - فروشگاه مدرن')

@section('content')
@php
    $variants = $product->variants;
    $hasVariants = $variants->count() > 0;
    $basePrice = $product->discount_price ?: $product->price;
    $totalStock = $hasVariants ? $variants->sum('stock') : $product->stock;
    $prices = $hasVariants ? $variants->map(fn($v) => $v->price ?: $basePrice) : collect([$basePrice]);
    $minPrice = $prices->min();
    $maxPrice = $prices->max();
    $inWishlist = auth()->check() && auth()->user()->wishlist()->wherePivot('product_id', $product->id)->exists();
@endphp

<div class="container py-5">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">خانه</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">محصولات</a></li>
            @if($product->category)
                <li class="breadcrumb-item"><a href="{{ route('categories.show', $product->category->slug) }}">{{ $product->category->name }}</a></li>
            @endif
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        {{-- گالری --}}
        <div class="col-md-6">
            <div id="mainImageContainer" class="card border-0 shadow-sm mb-3 bg-light d-flex align-items-center justify-content-center" style="height: 500px; overflow: hidden;">
                <img src="{{ $product->main_image_url }}" id="mainProductImage" class="img-fluid" alt="{{ $product->name }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
            </div>
            @if($product->images->count() > 1)
                <div class="thumbnail-row">
                    @foreach($product->images as $image)
                        <img src="{{ asset('storage/' . $image->image) }}"
                             data-full="{{ asset('storage/' . $image->image) }}"
                             class="thumbnail-image {{ $image->is_main ? 'active' : '' }}"
                             alt="تصویر {{ $loop->iteration }}">
                    @endforeach
                </div>
            @endif
        </div>

        {{-- اطلاعات --}}
        <div class="col-md-6">
            <h1 class="fw-bold mb-3">{{ $product->name }}</h1>

            @if($product->category)
                <p class="text-muted mb-3">
                    <i class="bi bi-folder me-1"></i>
                    دسته‌بندی: <a href="{{ route('categories.show', $product->category->slug) }}" class="text-decoration-none">{{ $product->category->name }}</a>
                </p>
            @endif

            {{-- قیمت و موجودی هوشمند --}}
            <div class="mb-4 p-3 bg-light rounded">
                @if($totalStock > 0)
                    @if($product->discount_price && !$hasVariants)
                        <div class="text-decoration-line-through text-muted mb-1">{{ number_format($product->price) }} تومان</div>
                        <div class="text-danger fw-bold mb-1"><i class="bi bi-tag-fill"></i> {{ number_format($product->price - $product->discount_price) }} تومان تخفیف</div>
                    @endif
                    <h2 class="text-primary fw-bold mb-1">
                        @if($hasVariants && $minPrice != $maxPrice)
                            از <span id="productPrice">{{ number_format($minPrice) }}</span><span id="priceRangeHint"> تا {{ number_format($maxPrice) }}</span> تومان
                        @else
                            <span id="productPrice">{{ number_format($minPrice) }}</span> تومان
                        @endif
                    </h2>
                    <small class="text-success"><i class="bi bi-check-circle-fill"></i> موجود در انبار ({{ $totalStock }} عدد)</small>
                @else
                    <div class="alert alert-danger fw-bold fs-5 mb-0"><i class="bi bi-x-circle-fill me-2"></i>این محصول در حال حاضر ناموجود است</div>
                @endif
            </div>

            {{-- توضیحات --}}
            <div class="mb-4">
                <h5 class="mb-3">توضیحات محصول:</h5>
                <p class="text-muted lh-lg">{{ $product->description }}</p>
            </div>

            {{-- انتخاب واریانت (Chip) --}}
            @if($hasVariants)
                <div class="mb-4 p-3 bg-light rounded border-start border-4 border-primary">
                    <label class="form-label fw-bold mb-3 d-block">انتخاب ویژگی:</label>

                    <div class="variant-chips">
                        @foreach($variants as $variant)
                            @php
                                $variantColor = $variant->attributes['color'] ?? null;
                                $variantSize  = $variant->attributes['size'] ?? null;
                                $parts = collect([$variantColor, $variantSize])->filter()->implode(' / ');
                                $chipLabel = $parts ?: ($variant->name ?: 'گزینه');
                                $variantColorHex = \App\Support\ColorMapper::toHex($variantColor);
                            @endphp
                            <button type="button"
                                    class="variant-chip"
                                    data-id="{{ $variant->id }}"
                                    data-price="{{ $variant->price ?: $basePrice }}"
                                    data-stock="{{ $variant->stock }}"
                                    data-name="{{ $chipLabel }}">
                                @if($variantColorHex)
                                    <span class="chip-dot" style="background: {{ $variantColorHex }};"></span>
                                @endif
                                <span>{{ $chipLabel }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="variant-info-box mt-3" id="variantInfoBox" style="display:none;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <div class="small text-muted">انتخاب شما</div>
                                <div class="fw-bold" id="variantSelectedName">—</div>
                            </div>
                            <div class="text-start">
                                <div class="small text-muted">قیمت</div>
                                <div class="fw-bold text-primary fs-5" id="variantSelectedPrice">—</div>
                            </div>
                            <div class="text-start">
                                <div class="small text-muted">موجودی</div>
                                <div class="fw-bold" id="variantSelectedStock">—</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- فرم سبد --}}
            <form id="addToCartForm" action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex gap-2">
                @csrf
                <input type="hidden" name="variant_id" id="selectedVariantId" value="">
                <div>
                    <label class="form-label small text-muted">تعداد:</label>
                    <input type="number" name="quantity" id="quantityInput" value="1" min="1"
                           max="{{ $hasVariants ? 0 : $totalStock }}" class="form-control" style="width: 80px;"
                           {{ $totalStock > 0 ? '' : 'disabled' }}>
                </div>
                <div class="flex-grow-1">
                    <label class="form-label small text-muted d-block">&nbsp;</label>
                    <button type="submit" id="addToCartBtn" class="btn btn-primary btn-lg w-100"
                            {{ ($totalStock > 0 && !$hasVariants) ? '' : 'disabled' }}>
                        <i class="bi bi-cart-plus me-2"></i><span id="btnText">افزودن به سبد خرید</span>
                    </button>
                </div>
            </form>

            @auth
                <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="mt-2 d-inline-block">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi {{ $inWishlist ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>
                        {{ $inWishlist ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی‌ها' }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-danger btn-sm mt-2 d-inline-block">
                    <i class="bi bi-heart me-1"></i>
                    افزودن به علاقه‌مندی‌ها (نیاز به ورود)
                </a>
            @endauth

            {{-- پیام وضعیت --}}
            <div id="stockMessage" class="mt-2 small fw-bold {{ $hasVariants ? 'text-info' : ($totalStock > 0 ? 'text-success' : 'text-danger') }}">
                @if($hasVariants)
                    <i class="bi bi-info-circle me-1"></i>برای مشاهده قیمت دقیق و افزودن به سبد، ابتدا یک گزینه را انتخاب کنید.
                @elseif($totalStock > 0)
                    <i class="bi bi-check-circle-fill me-1"></i>موجود در انبار ({{ $totalStock }} عدد)
                @else
                    <i class="bi bi-x-circle-fill me-1"></i>این محصول در حال حاضر ناموجود است
                @endif
            </div>

            {{-- مزایا --}}
            <div class="mt-4 p-3 bg-light rounded">
                <div class="d-flex align-items-center mb-2"><i class="bi bi-truck text-primary me-2 fs-5"></i><span>ارسال سریع به سراسر کشور</span></div>
                <div class="d-flex align-items-center mb-2"><i class="bi bi-shield-check text-primary me-2 fs-5"></i><span>ضمانت اصالت کالا</span></div>
                <div class="d-flex align-items-center"><i class="bi bi-arrow-repeat text-primary me-2 fs-5"></i><span>۷ روز ضمانت بازگشت</span></div>
            </div>
        </div>
    </div>

    {{-- محصولات مرتبط --}}
    @if($relatedProducts->count() > 0)
        <div class="mt-5">
            <h3 class="mb-4 border-bottom pb-2 fw-bold">محصولات مرتبط</h3>
            <div class="row g-4">
                @foreach($relatedProducts as $related)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card h-100 shadow-sm product-card border-0">
                            <a href="{{ route('products.show', $related->slug) }}">
                                <img src="{{ $related->main_image_url }}" loading="lazy" class="card-img-top" alt="{{ $related->name }}" style="height: 200px; object-fit: cover;">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title text-truncate mb-2">
                                    <a href="{{ route('products.show', $related->slug) }}" class="text-decoration-none text-dark fw-bold">{{ $related->name }}</a>
                                </h6>
                            </div>
                            <div class="card-footer bg-white border-0 pb-3 pt-0">
                                @if($related->stock > 0)
                                    <div class="fw-bold text-primary fs-5 mb-2">{{ number_format($related->final_price) }} تومان</div>
                                @else
                                    <div class="fw-bold text-danger fs-5 mb-2"><i class="bi bi-x-circle-fill me-1"></i>ناموجود</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- نظرات --}}
    @php
        $myReview = auth()->check()
            ? \App\Models\Review::where('product_id', $product->id)
                ->where('user_id', auth()->id())
                ->first()
            : null;
        $avg = (float) $product->averageRating();
        $reviewCount = $product->approvedReviews->count();
    @endphp

    <div class="mt-5">
        <h3 class="mb-4 border-bottom pb-2 fw-bold">
            نظرات کاربران
            @if($reviewCount > 0)
                <span class="badge bg-primary">{{ $reviewCount }} نظر</span>
            @endif
        </h3>

        @if($reviewCount > 0)
            <div class="mb-4 d-flex align-items-center gap-2">
                <span class="fs-4 fw-bold text-warning">{{ number_format($avg, 1, '.', '') }}</span>
                <div>
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= round($avg) ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                    @endfor
                </div>
                <span class="text-muted small">از {{ $reviewCount }} نظر</span>
            </div>
        @endif

        @auth
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-1">
                        @if($myReview)
                            <i class="bi bi-pencil-square text-primary me-1"></i>ویرایش نظر شما
                        @else
                            <i class="bi bi-chat-left-text text-primary me-1"></i>نظر خود را بنویسید
                        @endif
                    </h5>

                    @if($myReview)
                        <p class="small mb-3 {{ $myReview->is_approved ? 'text-success' : 'text-warning' }}">
                            @if($myReview->is_approved)
                                <i class="bi bi-check-circle-fill me-1"></i>نظر شما تأیید شده است. با ویرایش، دوباره برای بازبینی ارسال می‌شود.
                            @else
                                <i class="bi bi-hourglass-split me-1"></i>نظر شما هنوز در انتظار تأیید مدیر است.
                            @endif
                        </p>
                    @endif

                    <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">امتیاز شما:</label>
                            <div class="star-rating d-inline-flex flex-row-reverse border rounded p-2">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}"
                                           @if($myReview && (int) $myReview->rating === $i) checked @elseif(!$myReview && $i === 5) @endif
                                           required>
                                    <label for="star{{ $i }}" title="{{ $i }} ستاره"><i class="bi bi-star-fill"></i></label>
                                @endfor
                            </div>
                        </div>
                        <div class="mb-3">
                            <textarea name="comment" class="form-control" rows="3"
                                      placeholder="تجربه خود را از این محصول بنویسید...">{{ $myReview->comment ?? '' }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            @if($myReview)
                                <i class="bi bi-arrow-repeat me-1"></i>ویرایش نظر
                            @else
                                <i class="bi bi-send me-1"></i>ثبت نظر
                            @endif
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-info">برای ثبت نظر، ابتدا <a href="{{ route('login') }}" class="fw-bold">وارد حساب خود شوید</a>.</div>
        @endauth

        @forelse($product->approvedReviews as $review)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ \App\Helpers\UserHelper::avatar($review->user, 40) }}" alt="{{ $review->user->name ?? '' }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                            <div>
                                <strong>{{ $review->user->name ?? 'کاربر' }}</strong>
                                <div class="small text-muted">{{ verta($review->created_at)->format('Y/m/d') }}</div>
                            </div>
                        </div>
                        <div>
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                            @endfor
                        </div>
                    </div>
                    @if($review->comment)
                        <p class="text-muted mb-0 mt-2">{{ $review->comment }}</p>
                    @endif

                    @if($review->admin_reply)
                        <div class="mt-3 p-3 rounded-3 border-start border-4 border-primary" style="background: rgba(13,110,253,.06);">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi bi-shop text-primary"></i>
                                <strong class="small text-primary">پاسخ فروشگاه</strong>
                                @if($review->admin_reply_at)
                                    <small class="text-muted">— {{ verta($review->admin_reply_at)->format('Y/m/d') }}</small>
                                @endif
                            </div>
                            <p class="mb-0 small" style="white-space: pre-wrap;">{{ $review->admin_reply }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-muted">هنوز نظری ثبت نشده است. اولین نفر باشید!</p>
        @endforelse

        {{-- نظر در انتظار تأییدِ خود کاربر (تا حس «پاک شدن» ندهد) --}}
        @if($myReview && !$myReview->is_approved)
            <div class="card shadow-sm mb-3 border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ \App\Helpers\UserHelper::avatar(auth()->user(), 40) }}" alt="{{ auth()->user()->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                            <div>
                                <strong>{{ auth()->user()->name }}</strong>
                                <span class="badge bg-warning text-dark me-1">نظر شما — در انتظار تأیید</span>
                                <div class="small text-muted">{{ verta($myReview->created_at)->format('Y/m/d') }}</div>
                            </div>
                        </div>
                        <div>
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= $myReview->rating ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                            @endfor
                        </div>
                    </div>
                    @if($myReview->comment)
                        <p class="text-muted mb-0 mt-2">{{ $myReview->comment }}</p>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection