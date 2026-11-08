<footer class="site-footer mt-auto pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4 footer-col">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-bag-heart-fill me-2"></i>فروشگاه مدرن
                </h5>
                @php
                    $footerAbout = trim((string) \App\Models\Setting::get('footer_about'));
                    if ($footerAbout === '') {
                        $footerAbout = 'ارائه‌دهنده بهترین محصولات دیجیتال با ضمانت اصالت و بهترین قیمت بازار.';
                    }
                @endphp
                <p class="text-white-50 mb-0">{{ $footerAbout }}</p>
            </div>
            <div class="col-md-4 footer-col">
                <h5 class="fw-bold mb-3">دسترسی سریع</h5>
                <ul class="list-unstyled text-white-50 mb-0">
                    <li class="mb-2"><a href="{{ url('/') }}"><i class="bi bi-house-door me-2"></i>صفحه اصلی</a></li>
                    <li class="mb-2"><a href="{{ route('products.index') }}"><i class="bi bi-grid me-2"></i>محصولات</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}"><i class="bi bi-headset me-2"></i>تماس با ما</a></li>
                </ul>
            </div>
            <div class="col-md-4 footer-col">
                <h5 class="fw-bold mb-3">تماس با ما</h5>
                <ul class="list-unstyled text-white-50 mb-0">
                    <li class="mb-2">
                        <i class="bi bi-telephone me-2"></i>
                        <span dir="ltr">{{ \App\Models\Setting::get('site_phone', '021-12345678') }}</span>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-envelope me-2"></i>{{ \App\Models\Setting::get('site_email', 'info@modernshop.com') }}
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-geo-alt me-2"></i>{{ \App\Models\Setting::get('site_address', 'تهران، خیابان آزادی') }}
                    </li>
                    <li>
                        <i class="bi bi-clock me-2"></i>{{ \App\Models\Setting::get('site_hours', 'شنبه تا چهارشنبه ۹ تا ۱۸') }}
                    </li>
                </ul>
            </div>
        </div>

        <hr class="my-4 border-secondary">
        <div class="trust-row">
            <a href="https://www.enamad.ir/" target="_blank" rel="noopener" class="trust-item" title="نماد اعتماد الکترونیکی">
                <img src="{{ asset('images/enamad.png') }}" alt="نماد اعتماد الکترونیکی"
                     onerror="this.outerHTML='<div class=\'trust-fallback\'><i class=\'bi bi-shield-check text-success\'></i>نماد اعتماد الکترونیکی</div>'">
            </a>
            <a href="https://logo.samandehi.ir/" target="_blank" rel="noopener" class="trust-item" title="ساماندهی">
                <img src="{{ asset('images/samandehi.png') }}" alt="نشان ساماندهی"
                     onerror="this.outerHTML='<div class=\'trust-fallback\'><i class=\'bi bi-patch-check text-primary\'></i>نشان ساماندهی</div>'">
            </a>
            <a href="https://www.zarinpal.com/" target="_blank" rel="noopener" class="trust-item" title="پرداخت امن زرین‌پال">
                <img src="{{ asset('images/zarinpal.png') }}" alt="پرداخت امن زرین‌پال"
                     onerror="this.outerHTML='<div class=\'trust-fallback\'><i class=\'bi bi-credit-card-2-front text-warning\'></i>پرداخت امن زرین‌پال</div>'">
            </a>
        </div>

        <hr class="my-4 border-secondary">
        <div class="text-center text-white-50">
            <small>تمامی حقوق برای فروشگاه مدرن محفوظ است © {{ date('Y') }}</small>
        </div>
    </div>
</footer>