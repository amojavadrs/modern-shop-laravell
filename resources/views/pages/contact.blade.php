@extends('layouts.app')
@section('title', 'ارتباط با ما - فروشگاه مدرن')
@section('content')
<style>
    .contact-card {
        transition: transform .25s;
        border: 0;
        border-radius: 1rem;
        height: 100%;
    }
    .contact-card:hover { transform: translateY(-4px); }
    .contact-card .card-body {
        min-height: 220px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .contact-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin: 0 auto 1rem;
        flex-shrink: 0;
    }
    .contact-card .contact-text {
        word-break: break-word;
        text-align: center;
        width: 100%;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    /* ===== نقشه ===== */
    .map-card {
        border: 0;
        border-radius: 1rem;
        overflow: hidden;
    }
    .map-card .card-header {
        background: #fff;
        border-bottom: 1px solid #eef0f2;
    }
    .map-frame {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        min-height: 320px;
        max-height: 520px;
        background: #e9ecef;
    }
    .map-frame iframe {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
    }
    @media (max-width: 575.98px) {
        .contact-card .card-body { min-height: 180px; padding: 1rem !important; }
        .contact-card .contact-text { font-size: .85rem; }
        .map-frame { aspect-ratio: 4 / 3; min-height: 280px; }
    }
    [data-bs-theme="dark"] .map-card .card-header {
        background: #1b1f23;
        border-color: #343a40;
    }
    [data-bs-theme="dark"] .map-frame { background: #2b3035; }
</style>

@php
    $sitePhone   = \App\Models\Setting::get('site_phone',   '021-12345678');
    $siteEmail   = \App\Models\Setting::get('site_email',   'info@modernshop.com');
    $siteAddress = \App\Models\Setting::get('site_address', 'تهران، خیابان آزادی، پلاک ۱۲۳');
    $siteHours   = \App\Models\Setting::get('site_hours',   'شنبه تا چهارشنبه ۹ تا ۸');

    // ✅ اگر کاربر لاگین است، اطلاعاتش را از قبل پر کن
    $user = auth()->user();

    // ✅ نقشه (لینک عیناً بدون تغییر)
    $mapSrc = 'https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d470.29954107655084!2d59.50855875627412!3d36.28928022654962!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2suk!4v1793389847759!5m2!1sen!2suk';
    $dirUrl = 'https://www.google.com/maps/dir/?api=1&destination=36.28928022654962,59.50855875627412';
@endphp

<div class="container py-5">
    {{-- Hero --}}
    <div class="text-center mb-5">
        <h1 class="fw-bold mb-3">
            <i class="bi bi-headset text-primary me-2"></i>
            با ما در ارتباط باشید
        </h1>
        <p class="lead text-muted">ما آماده پاسخگویی به سوالات شما هستیم</p>
    </div>

    {{-- پیام موفقیت --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- نمایش خطاها --}}
    @if($errors->any())
        <div class="alert alert-danger shadow-sm mb-4">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ۴ کارت اطلاعات تماس --}}
    <div class="row g-4 mb-5">
        <div class="col-sm-6 col-lg-3">
            <div class="card contact-card shadow-sm text-center">
                <div class="card-body p-4">
                    <div class="contact-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-telephone-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">تلفن تماس</h5>
                    <p class="contact-text text-muted mb-0" dir="ltr">{{ $sitePhone }}</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card contact-card shadow-sm text-center">
                <div class="card-body p-4">
                    <div class="contact-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">ایمیل</h5>
                    <p class="contact-text text-muted mb-0">{{ $siteEmail }}</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card contact-card shadow-sm text-center">
                <div class="card-body p-4">
                    <div class="contact-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">آدرس</h5>
                    <p class="contact-text text-muted mb-0">{{ $siteAddress }}</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card contact-card shadow-sm text-center">
                <div class="card-body p-4">
                    <div class="contact-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">ساعت کاری</h5>
                    <p class="contact-text text-muted mb-0">{{ $siteHours }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- فرم تماس + کارت چرا ما --}}
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h4 class="fw-bold mb-1">پیام خود را بنویسید</h4>
                    <p class="text-muted small mb-0">ما در اسرع وقت پاسخگوی شما خواهیم بود</p>
                </div>
                <div class="card-body px-4 pb-4">
                    {{-- ✅ فرم با action صحیح و name برای همه فیلدها --}}
                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">نام و نام خانوادگی <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $user->name ?? '') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">شماره تماس</label>
                                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone', $user->phone ?? '') }}" placeholder="09xxxxxxxxx">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">ایمیل <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $user->email ?? '') }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">موضوع <span class="text-danger">*</span></label>
                                <select name="subject" class="form-select @error('subject') is-invalid @enderror" required>
                                    <option value="سوال درباره محصول" {{ old('subject') == 'سوال درباره محصول' ? 'selected' : '' }}>سوال درباره محصول</option>
                                    <option value="پیگیری سفارش" {{ old('subject') == 'پیگیری سفارش' ? 'selected' : '' }}>پیگیری سفارش</option>
                                    <option value="پیشنهاد / انتقاد" {{ old('subject') == 'پیشنهاد / انتقاد' ? 'selected' : '' }}>پیشنهاد / انتقاد</option>
                                    <option value="سایر موارد" {{ old('subject') == 'سایر موارد' ? 'selected' : '' }}>سایر موارد</option>
                                </select>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small">پیام شما <span class="text-danger">*</span></label>
                                <textarea name="message" class="form-control @error('message') is-invalid @enderror" 
                                          rows="5" required placeholder="پیام خود را بنویسید...">{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                                    <i class="bi bi-send me-2"></i>ارسال پیام
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100 bg-primary bg-opacity-10">
                <div class="card-body p-4 d-flex flex-column">
                    <h4 class="fw-bold mb-3 text-primary">چرا ما؟</h4>
                    <ul class="list-unstyled flex-grow-1">
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                            <div><strong>پشتیبانی سریع</strong><br><small class="text-muted">پاسخگویی در کمتر از ۲۴ ساعت</small></div>
                        </li>
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                            <div><strong>ضمانت اصالت کالا</strong><br><small class="text-muted">تمامی محصولات اصل هستند</small></div>
                        </li>
                        <li class="mb-3 d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                            <div><strong>ارسال سریع</strong><br><small class="text-muted">به سراسر ایران در کوتاه‌ترین زمان</small></div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                            <div><strong>۷ روز ضمانت بازگشت</strong><br><small class="text-muted">در صورت نارضایتی، کالا را برگردانید</small></div>
                        </li>
                    </ul>
                    <div class="mt-4 p-3 bg-white rounded-3">
                        <h6 class="fw-bold mb-2">
                            <i class="bi bi-chat-dots-fill text-primary me-2"></i>
                            پشتیبانی آنلاین
                        </h6>
                        <p class="text-muted small mb-0">برای چت زنده با تیم پشتیبانی، از دکمه گوشه پایین صفحه استفاده کنید.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- نقشه: زیر همه --}}
    <div class="card map-card shadow-sm mt-5">
        <div class="card-header d-flex justify-content-between align-items-center gap-2 py-3 px-4 flex-wrap">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <i class="bi bi-geo-alt-fill text-primary fs-5 flex-shrink-0"></i>
                <div class="min-w-0">
                    <h6 class="fw-bold mb-0 text-truncate">نقشه محل فروشگاه</h6>
                    <small class="text-muted d-block text-truncate">{{ $siteAddress }}</small>
                </div>
            </div>
            <a href="{{ $dirUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary flex-shrink-0">
                <i class="bi bi-signpost-2 me-1"></i>مسیریابی
            </a>
        </div>
        <div class="map-frame">
            <iframe src="{{ $mapSrc }}"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                    title="نقشه محل فروشگاه"></iframe>
        </div>
    </div>
</div>
@endsection