@extends('layouts.admin')

@section('title', 'تنظیمات سایت')

@section('content')
<h2 class="mb-4"><i class="bi bi-sliders me-2"></i>تنظیمات سایت</h2>

@php
    $partnerMode = old('partner_display_mode', $partnerSettings['display_mode'] ?? 'all');

    $selectedCategories = (array) old(
        'partner_selected_categories',
        $partnerSettings['selected_categories'] ?? []
    );

    $selectedProducts = (array) old(
        'partner_selected_products',
        $partnerSettings['selected_products'] ?? []
    );

    $hiddenProducts = (array) old(
        'partner_hidden_products',
        $partnerSettings['hidden_products'] ?? []
    );
@endphp

<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">تلفن تماس</label>
                    <input type="text" name="site_phone" class="form-control"
                           value="{{ old('site_phone', $settings['site_phone'] ?? '021-12345678') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">ایمیل</label>
                    <input type="email" name="site_email" class="form-control"
                           value="{{ old('site_email', $settings['site_email'] ?? 'info@modernshop.com') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">ساعت کاری</label>
                    <input type="text" name="site_hours" class="form-control"
                           value="{{ old('site_hours', $settings['site_hours'] ?? 'شنبه تا چهارشنبه ۹ تا ۱۸') }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold">آدرس</label>
                    <input type="text" name="site_address" class="form-control"
                           value="{{ old('site_address', $settings['site_address'] ?? 'تهران، خیابان آزادی') }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold">متن اطلاعیه بالای هدر (اختیاری)</label>
                    <textarea name="announcement" class="form-control" rows="2"
                              placeholder="اگر خالی باشد، نوار اطلاعیه نمایش داده نمی‌شود">{{ old('announcement', $settings['announcement'] ?? '') }}</textarea>
                    <small class="text-muted">اگر متن بلند باشد، به صورت نوار متحرک نمایش داده می‌شود.</small>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold">متن درباره فروشگاه (فوتر)</label>
                    <textarea name="footer_about" class="form-control" rows="2"
                            placeholder="این متن در ستون اول فوتر نمایش داده می‌شود">{{ old('footer_about', $settings['footer_about'] ?? '') }}</textarea>
                    <small class="text-muted">اگر خالی باشد، متن پیش‌فرض نمایش داده می‌شود.</small>
                </div>
                 <div class="col-12">
                    <hr class="my-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2 text-primary"></i>کپچا (کد امنیتی)</h5>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">حالت کپچا</label>
                    <select name="captcha_mode" class="form-select">
                        <option value="auto" {{ ($settings['captcha_mode'] ?? 'auto') === 'auto' ? 'selected' : '' }}>
                            خودکار (اول گوگل، اگر نشد بومی)
                        </option>
                        <option value="local" {{ ($settings['captcha_mode'] ?? '') === 'local' ? 'selected' : '' }}>
                            فقط کپچای بومی (بدون نیاز به اینترنت)
                        </option>
                        <option value="recaptcha" {{ ($settings['captcha_mode'] ?? '') === 'recaptcha' ? 'selected' : '' }}>
                            فقط reCAPTCHA گوگل
                        </option>
                        <option value="off" {{ ($settings['captcha_mode'] ?? '') === 'off' ? 'selected' : '' }}>
                            خاموش (بدون کپچا)
                        </option>
                    </select>
                    <small class="text-muted">«خودکار» امن‌ترین و بهترین حالت برای جلسه دفاع است.</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">کلید سایت reCAPTCHA (اختیاری)</label>
                    <input type="text" name="recaptcha_site_key" class="form-control"
                        value="{{ old('recaptcha_site_key', $settings['recaptcha_site_key'] ?? '') }}"
                        placeholder="کلید عمومی از console.recaptcha.com">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">کلید مخفی reCAPTCHA (اختیاری)</label>
                    <input type="text" name="recaptcha_secret_key" class="form-control"
                        value="{{ old('recaptcha_secret_key', $settings['recaptcha_secret_key'] ?? '') }}"
                        placeholder="کلید خصوصی از console.recaptcha.com">
                    <small class="text-muted">اگر کلیدها خالی باشد، در حالت «خودکار» کپچا به بومی می‌افتد.</small>
                </div>
            </div>

            <hr class="my-5">

            <h4 class="fw-bold mb-4">
                <i class="bi bi-shop-window me-2 text-warning"></i>
                تنظیمات فروشگاه همکار
            </h4>

                        <div class="alert alert-light border">
                <div class="small text-muted mb-0">
                    محصولات همکار توسط مرورگر از FakeStoreAPI دریافت می‌شوند. اگر اینترنت مرورگر قطع باشد،
                    پیام خطا نمایش داده می‌شود. placeholder یا داده جعلی داخلی استفاده نمی‌شود.
                </div>
            </div>

            <div class="row g-3 mt-1">
                <div class="col-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="partner_enabled"
                               id="partnerEnabled" value="1"
                               {{ old('partner_enabled', $partnerSettings['enabled'] ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="partnerEnabled">
                            فعال‌سازی کل فروشگاه همکار
                        </label>
                        <small class="d-block text-muted">اگر خاموش باشد، هیچ محصول همکاری نمایش داده نمی‌شود.</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="partner_show_on_home"
                               id="partnerShowOnHome" value="1"
                               {{ old('partner_show_on_home', $partnerSettings['show_on_home'] ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="partnerShowOnHome">
                            نمایش بخش همکار در صفحه اصلی
                        </label>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="partner_show_products_tab"
                               id="partnerShowProductsTab" value="1"
                               {{ old('partner_show_products_tab', $partnerSettings['show_products_tab'] ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="partnerShowProductsTab">
                            نمایش تب همکار در صفحه محصولات
                        </label>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">عنوان بخش همکار در صفحه اصلی</label>
                    <input type="text" name="partner_home_title" class="form-control"
                           value="{{ old('partner_home_title', $partnerSettings['home_title'] ?? 'پیشنهادات ویژه فروشگاه‌های همکار') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">تعداد محصولات همکار در صفحه اصلی</label>
                    <input type="number" name="partner_home_limit" class="form-control" min="1" max="50"
                           value="{{ old('partner_home_limit', $partnerSettings['home_limit'] ?? 12) }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">مرتب‌سازی پیش‌فرض</label>
                    <select name="partner_sort" class="form-select">
                        <option value="default" {{ ($partnerSettings['sort'] ?? 'default') === 'default' ? 'selected' : '' }}>پیش‌فرض API</option>
                        <option value="price_asc" {{ ($partnerSettings['sort'] ?? '') === 'price_asc' ? 'selected' : '' }}>ارزان‌ترین</option>
                        <option value="price_desc" {{ ($partnerSettings['sort'] ?? '') === 'price_desc' ? 'selected' : '' }}>گران‌ترین</option>
                        <option value="name_asc" {{ ($partnerSettings['sort'] ?? '') === 'name_asc' ? 'selected' : '' }}>نام (الف-ی)</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">نوع نمایش محصولات همکار</label>
                    <select name="partner_display_mode" id="partnerDisplayMode" class="form-select">
                        <option value="all" {{ $partnerMode === 'all' ? 'selected' : '' }}>همه محصولات همکار</option>
                        <option value="selected_categories" {{ $partnerMode === 'selected_categories' ? 'selected' : '' }}>فقط دسته‌بندی‌های انتخابی</option>
                        <option value="selected_products" {{ $partnerMode === 'selected_products' ? 'selected' : '' }}>فقط محصولات انتخابی</option>
                    </select>
                </div>

                                <div class="col-md-4">
                    <label class="form-label fw-bold">نرخ دلار امروز</label>
                    <input type="number" name="partner_price_rate" class="form-control" min="1000" max="1000000"
                           value="{{ old('partner_price_rate', $partnerSettings['price_rate'] ?? 50000) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">مدت نگهداری محصولات همکار (دقیقه)</label>
                    <input type="number" name="partner_cache_minutes" class="form-control" min="1" max="10080"
                           value="{{ old('partner_cache_minutes', $partnerSettings['cache_minutes'] ?? 60) }}">
                       <small class="text-muted">
                        مدت زمانی که لیست محصولات همکار در حافظه مرورگر نگه داشته می‌شود. تا این مدت، برای هر بازدید دوباره از API پرسیده نمی‌شود و صفحه سریع‌تر باز می‌شود. اگر تنظیمات را عوض کردید، با ذخیره فرم و رفرش صفحه، حافظه مرورگر هم به‌روز می‌شود. پیشنهاد: ۳۰ تا ۰ دقیقه.
                        </small>
                </div>
            </div>

            <div class="partner-selection mt-4 {{ $partnerMode === 'selected_categories' ? '' : 'd-none' }}"
                 data-mode="selected_categories">
                <label class="form-label fw-bold">دسته‌بندی‌های مجاز همکار</label>

                @if($partnerCategories->isEmpty())
                    <div class="alert alert-warning">در حال حاضر دسته‌بندی از API دریافت نشد.</div>
                @else
                    <div class="border rounded p-3 bg-white" style="max-height: 220px; overflow-y: auto;">
                        <div class="row g-2">
                            @foreach($partnerCategories as $category)
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                               name="partner_selected_categories[]"
                                               id="cat_{{ md5($category['value']) }}"
                                               value="{{ $category['value'] }}"
                                               {{ in_array($category['value'], $selectedCategories, true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="cat_{{ md5($category['value']) }}">
                                            {{ $category['label'] }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="partner-selection mt-4 {{ $partnerMode === 'selected_products' ? '' : 'd-none' }}"
                 data-mode="selected_products">
                <label class="form-label fw-bold">محصولات مجاز همکار</label>

                @if($partnerProducts->isEmpty())
                    <div class="alert alert-warning">در حال حاضر محصولی از API همکار دریافت نشد.</div>
                @else
                    <div class="border rounded p-3 bg-white" style="max-height: 360px; overflow-y: auto;">
                        <div class="row g-2">
                            @foreach($partnerProducts as $product)
                                <div class="col-md-6">
                                    <div class="media-choice">
                                        <input class="form-check-input" type="checkbox"
                                               name="partner_selected_products[]"
                                               id="prod_{{ $product['id'] }}"
                                               value="{{ $product['id'] }}"
                                               {{ in_array($product['id'], $selectedProducts, true) ? 'checked' : '' }}>

                                        @php
                                            $imageFile = basename($product['image'] ?? '');
                                            $amazonImage = 'https://m.media-amazon.com/images/I/' . $imageFile;
                                            $amazonBase = 'https://m.media-amazon.com/images/I/' . preg_replace('/\..*$/', '', $imageFile) . '.jpg';
                                        @endphp

                                        <img src="{{ $amazonImage }}"
                                            alt="{{ $product['title'] }}"
                                            loading="eager"
                                            width="48"
                                            height="48"
                                            data-fallback="{{ $amazonBase }}"
                                            onerror="if (!this.dataset.tried) { this.dataset.tried = '1'; this.src = this.dataset.fallback; } else { this.style.visibility = 'hidden'; }">
                                        <label for="prod_{{ $product['id'] }}">
                                            <div class="media-choice-title">{{ $product['title'] }}</div>
                                            <div class="media-choice-meta">
                                                <span class="badge bg-secondary me-1">#{{ $product['id'] }}</span>
                                                {{ $product['category_label'] }}
                                                <span class="text-primary fw-bold">— {{ number_format($product['price_toman']) }} تومان</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <details class="mt-4">
                <summary class="fw-bold text-danger">
                    <i class="bi bi-eye-slash me-1"></i>
                    مخفی کردن محصولات خاص همکار
                </summary>

                <div class="border rounded p-3 bg-white mt-3" style="max-height: 320px; overflow-y: auto;">
                    @if($partnerProducts->isEmpty())
                        <div class="text-muted small">محصولی برای مخفی کردن وجود ندارد.</div>
                    @else
                        <div class="row g-2">
                            @foreach($partnerProducts as $product)
                                <div class="col-md-6">
                                    <div class="media-choice">
                                        <input class="form-check-input" type="checkbox"
                                               name="partner_hidden_products[]"
                                               id="hide_{{ $product['id'] }}"
                                               value="{{ $product['id'] }}"
                                               {{ in_array($product['id'], $hiddenProducts, true) ? 'checked' : '' }}>

                                        @php
                                            $imageFile = basename($product['image'] ?? '');
                                            $amazonImage = 'https://m.media-amazon.com/images/I/' . $imageFile;
                                            $amazonBase = 'https://m.media-amazon.com/images/I/' . preg_replace('/\..*$/', '', $imageFile) . '.jpg';
                                        @endphp

                                        <img src="{{ $amazonImage }}"
                                            alt="{{ $product['title'] }}"
                                            loading="eager"
                                            width="48"
                                            height="48"
                                            data-fallback="{{ $amazonBase }}"
                                            onerror="if (!this.dataset.tried) { this.dataset.tried = '1'; this.src = this.dataset.fallback; } else { this.style.visibility = 'hidden'; }">
                                        <label for="hide_{{ $product['id'] }}">
                                            <div class="media-choice-title">{{ $product['title'] }}</div>
                                            <div class="media-choice-meta">
                                                <span class="badge bg-dark me-1">#{{ $product['id'] }}</span>
                                                {{ $product['category_label'] }}
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <small class="text-muted d-block mt-2">
                    محصولات تیک‌خورده در این بخش، حتی اگر در حالت «همه محصولات» باشند، نمایش داده نمی‌شوند.
                </small>
            </details>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i>ذخیره تنظیمات
                </button>
            </div>
        </form>
    </div>
</div>
@endsection