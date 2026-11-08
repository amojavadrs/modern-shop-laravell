@extends('layouts.admin')

@section('title', 'مدیریت محصولات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="mb-0">مدیریت محصولات</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> افزودن محصول جدید
    </a>
</div>

{{-- ✅ نوار فیلتر و مرتب‌سازی --}}
<div class="card shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="btn-group flex-wrap" role="group" aria-label="فیلتر محصولات">
                <a href="{{ route('admin.products.index', ['filter' => 'all', 'sort' => $sort]) }}"
                   class="btn btn-sm {{ $filter === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="bi bi-collection me-1"></i>همه ({{ $counts['all'] }})
                </a>
                <a href="{{ route('admin.products.index', ['filter' => 'active', 'sort' => $sort]) }}"
                   class="btn btn-sm {{ $filter === 'active' ? 'btn-success' : 'btn-outline-success' }}">
                    <i class="bi bi-check-circle me-1"></i>فعال ({{ $counts['active'] }})
                </a>
                <a href="{{ route('admin.products.index', ['filter' => 'inactive', 'sort' => $sort]) }}"
                   class="btn btn-sm {{ $filter === 'inactive' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                    <i class="bi bi-x-circle me-1"></i>غیرفعال ({{ $counts['inactive'] }})
                </a>
                <a href="{{ route('admin.products.index', ['filter' => 'featured', 'sort' => $sort]) }}"
                   class="btn btn-sm {{ $filter === 'featured' ? 'btn-warning' : 'btn-outline-warning' }}">
                    <i class="bi bi-star-fill me-1"></i>ویژه ({{ $counts['featured'] }})
                </a>
                <a href="{{ route('admin.products.index', ['filter' => 'not_featured', 'sort' => $sort]) }}"
                   class="btn btn-sm {{ $filter === 'not_featured' ? 'btn-info' : 'btn-outline-info' }}">
                    <i class="bi bi-star me-1"></i>غیرویژه ({{ $counts['not_featured'] }})
                </a>
                <a href="{{ route('admin.products.index', ['filter' => 'low_stock', 'sort' => $sort]) }}"
                   class="btn btn-sm {{ $filter === 'low_stock' ? 'btn-danger' : 'btn-outline-danger' }}">
                    <i class="bi bi-exclamation-triangle me-1"></i>کم‌موجود ({{ $counts['low_stock'] }})
                </a>
            </div>

            <form method="GET" action="{{ route('admin.products.index') }}" class="d-flex align-items-center gap-2">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <label class="form-label mb-0 small text-muted">مرتب‌سازی:</label>
                <select name="sort" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>جدیدترین</option>
                    <option value="featured_first" {{ $sort === 'featured_first' ? 'selected' : '' }}>ویژه‌ها اول</option>
                    <option value="active_first" {{ $sort === 'active_first' ? 'selected' : '' }}>فعال‌ها اول</option>
                    <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>ارزان‌ترین</option>
                    <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>گران‌ترین</option>
                    <option value="stock_asc" {{ $sort === 'stock_asc' ? 'selected' : '' }}>کم‌موجودترین</option>
                    <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>نام (الف-ی)</option>
                </select>
            </form>
        </div>
        <div class="mt-2 small text-muted">
            <i class="bi bi-info-circle me-1"></i>
            در جدول: کلید سبز = فعال/غیرفعال کردن محصول · ستاره = افزودن/حذف از بخش ویژه صفحه اصلی
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>تصویر</th>
                        <th>نام محصول</th>
                        <th>دسته‌بندی</th>
                        <th>قیمت (تومان)</th>
                        <th>موجودی</th>
                        <th>وضعیت</th>
                        <th class="text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <img src="{{ $product->main_image_url }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                            </td>
                            <td class="fw-bold">{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>
                                @if($product->discount_price)
                                    <span class="text-decoration-line-through text-muted small">{{ number_format($product->price) }}</span><br>
                                    <span class="text-danger fw-bold">{{ number_format($product->discount_price) }}</span>
                                @else
                                    {{ number_format($product->price) }}
                                @endif
                            </td>
                            <td>
                                @if($product->stock < 10)
                                    <span class="badge bg-danger">{{ $product->stock }}</span>
                                @else
                                    <span class="badge bg-success">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td>
                                @if($product->is_active)
                                    <span class="badge bg-success">فعال</span>
                                @else
                                    <span class="badge bg-secondary">غیرفعال</span>
                                @endif
                                @if($product->is_featured)
                                    <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>ویژه</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1 flex-wrap">
                                    <form action="{{ route('admin.products.toggleActive', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-sm {{ $product->is_active ? 'btn-success' : 'btn-outline-secondary' }}"
                                                title="{{ $product->is_active ? 'غیرفعال کردن محصول' : 'فعال کردن محصول' }}">
                                            <i class="bi {{ $product->is_active ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.products.toggleFeatured', $product->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-sm {{ $product->is_featured ? 'btn-warning' : 'btn-outline-secondary' }}"
                                                title="{{ $product->is_featured ? 'حذف از بخش ویژه' : 'افزودن به بخش ویژه صفحه اصلی' }}">
                                            <i class="bi {{ $product->is_featured ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary" title="ویرایش">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('آیا از حذف این محصول مطمئن هستید؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">هیچ محصولی با این فیلتر یافت نشد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
        <div class="card-footer">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection