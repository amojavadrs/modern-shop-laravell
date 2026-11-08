@extends('layouts.app')
@section('title', 'علاقه‌مندی‌های من - فروشگاه مدرن')
@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-heart-fill text-danger me-2"></i>علاقه‌مندی‌های من</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @if($products->count() > 0)
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm border-0 position-relative product-card">
                        <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="position-absolute top-0 start-0 m-2 z-3">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-light rounded-circle shadow" title="حذف از علاقه‌مندی">
                                <i class="bi bi-heart-fill text-danger"></i>
                            </button>
                        </form>
                        <a href="{{ route('products.show', $product->slug) }}">
                            <img src="{{ $product->main_image_url }}" class="card-img-top" style="aspect-ratio:1/1;object-fit:cover;" alt="{{ $product->name }}">
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title text-truncate mb-1">
                                <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none fw-bold text-dark">{{ $product->name }}</a>
                            </h6>
                            <small class="text-muted mb-2">{{ $product->category->name ?? '' }}</small>
                            <div class="mt-auto">
                                <div class="fw-bold text-primary fs-5 mb-2">{{ number_format($product->final_price) }} تومان</div>
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary w-100 btn-sm fw-bold">
                                    <i class="bi bi-bag me-1"></i>مشاهده و خرید
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $products->links() }}</div>
    @else
        <div class="text-center py-5 bg-light rounded-3">
            <i class="bi bi-heart display-1 text-muted"></i>
            <h4 class="mt-3 text-muted">هنوز محصولی به علاقه‌مندی‌ها اضافه نکرده‌اید</h4>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">مشاهده محصولات</a>
        </div>
    @endif
</div>
@endsection