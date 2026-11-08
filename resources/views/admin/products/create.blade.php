@extends('layouts.admin')

@section('title', 'افزودن محصول جدید')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-plus-circle me-2"></i>افزودن محصول جدید</h2>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-right me-1"></i>بازگشت به لیست
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row g-3">
                {{-- بخش اصلی: نام و توضیحات --}}
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold">نام محصول <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">توضیحات</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description') }}</textarea>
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
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">قیمت اصلی (تومان) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" required>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">قیمت با تخفیف (تومان)</label>
                        <input type="number" name="discount_price" class="form-control @error('discount_price') is-invalid @enderror" value="{{ old('discount_price') }}">
                        @error('discount_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                   <div class="mb-3">
                        <label class="form-label fw-bold">
                            موجودی انبار
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                            name="stock"
                            id="mainStockInput"
                            class="form-control @error('stock') is-invalid @enderror"
                            value="{{ old('stock', 0) }}"
                            min="0"
                            required>

                        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror

                        <small id="stockHelpText" class="text-muted d-block mt-1">
                            اگر برای محصول واریانت تعریف کنید، این عدد به‌صورت خودکار برابر مجموع موجودی واریانت‌ها می‌شود و قابل ویرایش دستی نخواهد بود.
                        </small>
                    </div>
                </div>

                {{-- ✅ بخش گالری تصاویر (چندتایی با انتخاب بصری) --}}
                <div class="col-12">
                    <div class="mb-4 p-3 bg-light rounded border">
                        <label class="form-label fw-bold">تصاویر محصول <span class="text-danger">*</span></label>

                        @php
                            $imageErrors = collect($errors->getMessages())
                                ->filter(fn ($messages, $key) => str_starts_with($key, 'images'))
                                ->flatten()
                                ->unique();
                        @endphp

                        <input type="file"
                               name="images[]"
                               id="productImages"
                               class="form-control {{ $imageErrors->isNotEmpty() ? 'is-invalid' : '' }}"
                               multiple
                               accept="image/jpeg,image/png,image/webp,image/gif"
                               required>

                        @if($imageErrors->isNotEmpty())
                            <div class="invalid-feedback d-block">
                                @foreach($imageErrors as $msg)
                                    <div>{{ $msg }}</div>
                                @endforeach
                            </div>
                        @endif

                        <small class="text-muted d-block mt-1 mb-3">
                            فرمت‌های مجاز: JPG, PNG, WEBP, GIF — حداکثر ۶ مگابایت برای هر عکس.
                            می‌توانید چندین تصویر انتخاب کنید. روی دایره کنار هر عکس کلیک کنید تا به عنوان "عکس اصلی" انتخاب شود.
                        </small>
                        
                        {{-- فیلد مخفی برای ارسال شماره عکس اصلی --}}
                        <input type="hidden" name="main_image_index" id="mainImageIndex" value="0">

                        {{-- محل نمایش پیش‌نمایش عکس‌ها --}}
                        <div id="imagePreviewContainer" class="row g-3 mt-2"></div>
                    </div>
                </div>

                {{-- ✅ بخش مدیریت واریانت‌ها (رنگ، سایز و...) --}}
                <div class="col-12">
                    <div class="mb-4 p-3 bg-light rounded border">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label class="form-label fw-bold mb-0">ویژگی‌ها و واریانت‌ها (اختیاری)</label>
                            <button type="button" class="btn btn-sm btn-success" onclick="addVariantRow()">
                                <i class="bi bi-plus-lg"></i> افزودن واریانت
                            </button>
                        </div>
                        <small class="text-muted d-block mb-3">
                            اگر محصول شما دارای رنگ، سایز یا مدل‌های مختلف با قیمت/موجودی متفاوت است، آن‌ها را اینجا اضافه کنید. 
                            در غیر این صورت، قیمت و موجودی اصلی محصول در بالای فرم استفاده می‌شود.
                        </small>
                        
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
                                    <!-- ردیف‌ها اینجا اضافه می‌شوند -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- چک‌باکس‌های وضعیت --}}
                <div class="col-12">
                    <div class="form-check form-switch me-3 d-inline-block">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">محصول فعال باشد</label>
                    </div>
                    <div class="form-check form-switch d-inline-block">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_featured">نمایش در بخش ویژه صفحه اصلی</label>
                    </div>
                </div>

                {{-- دکمه ذخیره --}}
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i>ذخیره محصول
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection