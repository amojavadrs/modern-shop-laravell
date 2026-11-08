@extends('layouts.admin')

@section('title', 'ویرایش محصول: ' . $product->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil-square me-2"></i>ویرایش محصول: {{ $product->name }}</h2>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-right me-1"></i>بازگشت به لیست
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row g-3">
                {{-- بخش اصلی: نام و توضیحات --}}
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold">نام محصول <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">توضیحات</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $product->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- بخش کناری: دسته‌بندی و قیمت --}}
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">دسته‌بندی <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">انتخاب کنید...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">قیمت اصلی (تومان) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">قیمت با تخفیف (تومان)</label>
                        <input type="number" name="discount_price" class="form-control @error('discount_price') is-invalid @enderror" value="{{ old('discount_price', $product->discount_price) }}">
                        @error('discount_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    @php
                        $editHasVariants = $product->allVariants->count() > 0;
                        $editVariantStock = $product->allVariants->sum('stock');
                    @endphp

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            موجودی انبار
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                            name="stock"
                            id="mainStockInput"
                            class="form-control @error('stock') is-invalid @enderror {{ $editHasVariants ? 'bg-light' : '' }}"
                            value="{{ old('stock', $editHasVariants ? $editVariantStock : $product->stock) }}"
                            min="0"
                            required
                            {{ $editHasVariants ? 'readonly' : '' }}>

                        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror

                        <small id="stockHelpText" class="text-muted d-block mt-1">
                            @if($editHasVariants)
                                <span class="text-primary fw-bold">حالت واریانت فعال است.</span>
                                موجودی اصلی = مجموع موجودی واریانت‌ها. برای تغییر موجودی، مقادیر واریانت‌ها را ویرایش کنید.
                            @else
                                موجودی انبار را دستی وارد کنید.
                            @endif
                        </small>
                    </div>
                </div>

                {{-- ✅ بخش گالری تصاویر فعلی --}}
                <div class="col-12">
                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="form-label fw-bold">گالری تصاویر فعلی</label>
                        <div class="row g-3">
                            @forelse($product->images as $img)
                                <div class="col-md-3 col-6">
                                    <div class="card h-100">
                                        <img src="{{ asset('storage/' . $img->image) }}" class="card-img-top" style="height: 150px; object-fit: cover;" alt="تصویر">
                                        <div class="card-body p-2 text-center">
                                            
                                            {{-- ✅ انتخاب بصری عکس اصلی --}}
                                            <div class="form-check form-check-inline mb-2">
                                                <input class="form-check-input" type="radio" name="set_main_image_id" value="{{ $img->id }}" {{ $img->is_main ? 'checked' : '' }}>
                                                <label class="form-check-label small fw-bold text-primary">انتخاب به عنوان اصلی</label>
                                            </div>

                                            <label class="d-block mt-2">
                                                <input type="checkbox" name="delete_images[]" value="{{ $img->id }}"> 
                                                <span class="text-danger small">حذف این عکس</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12"><p class="text-muted">تصویری وجود ندارد.</p></div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- ✅ بخش افزودن تصاویر جدید --}}
                <div class="col-12">
                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="form-label fw-bold">افزودن تصاویر جدید (اختیاری)</label>
                                              @php
                            $imageErrors = collect($errors->getMessages())
                                ->filter(fn ($messages, $key) => str_starts_with($key, 'images'))
                                ->flatten()
                                ->unique();
                        @endphp

                        <input type="file"
                               name="images[]"
                               class="form-control {{ $imageErrors->isNotEmpty() ? 'is-invalid' : '' }}"
                               multiple
                               accept="image/jpeg,image/png,image/webp,image/gif">

                        @if($imageErrors->isNotEmpty())
                            <div class="invalid-feedback d-block">
                                @foreach($imageErrors as $msg)
                                    <div>{{ $msg }}</div>
                                @endforeach
                            </div>
                        @endif

                        <small class="text-muted d-block mt-1">
                            فرمت‌های مجاز: JPG, PNG, WEBP, GIF — حداکثر ۶ مگابایت برای هر عکس.
                            اگر عکس موبایل سنگین است، قبل از آپلود حجم آن را کم کنید.
                        </small>
                    </div>
                </div>
                {{-- ✅ بخش مدیریت واریانت‌ها (ویرایش) --}}
                <div class="col-12">
                    <div class="mb-4 p-3 bg-light rounded border">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label class="form-label fw-bold mb-0">ویژگی‌ها و واریانت‌ها</label>
                            <button type="button" class="btn btn-sm btn-success" onclick="addVariantRow()">
                                <i class="bi bi-plus-lg"></i> افزودن واریانت جدید
                            </button>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered bg-white mb-0" id="variantsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 25%">نام واریانت <span class="text-danger">*</span></th>
                                        <th style="width: 15%">رنگ</th>
                                        <th style="width: 15%">سایز</th>
                                        <th style="width: 15%">قیمت (تومان)</th>
                                        <th style="width: 15%">موجودی <span class="text-danger">*</span></th>
                                        <th style="width: 10%">SKU</th>
                                        <th style="width: 5%"></th>
                                    </tr>
                                </thead>
                                <tbody id="variantsBody">
                                    @forelse($product->allVariants as $index => $variant)
                                        <tr>
                                            <td>
                                                <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                                                <input type="text" name="variants[{{ $index }}][name]" class="form-control form-control-sm" value="{{ $variant->name }}" required>
                                            </td>
                                            <td><input type="text" name="variants[{{ $index }}][color]" class="form-control form-control-sm" value="{{ $variant->attributes['color'] ?? '' }}"></td>
                                            <td><input type="text" name="variants[{{ $index }}][size]" class="form-control form-control-sm" value="{{ $variant->attributes['size'] ?? '' }}"></td>
                                            <td><input type="number" name="variants[{{ $index }}][price]" class="form-control form-control-sm" value="{{ $variant->price }}" placeholder="خالی = قیمت اصلی"></td>
                                            <td><input type="number" name="variants[{{ $index }}][stock]" class="form-control form-control-sm" value="{{ $variant->stock }}" min="0" required></td>
                                            <td><input type="text" name="variants[{{ $index }}][sku]" class="form-control form-control-sm" value="{{ $variant->sku }}"></td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('tr').remove()">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <!-- اگر واریانتی نبود، خالی می‌ماند تا کاربر اضافه کند -->
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{-- چک‌باکس‌های وضعیت --}}
                <div class="col-12">
                    <div class="form-check form-switch me-3 d-inline-block">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">محصول فعال باشد</label>
                    </div>
                    <div class="form-check form-switch d-inline-block">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_featured">نمایش در بخش ویژه صفحه اصلی</label>
                    </div>
                </div>

                {{-- دکمه ذخیره --}}
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i>به‌روزرسانی محصول
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection