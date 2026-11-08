@extends('layouts.app')

@section('title', 'ثبت‌نام - فروشگاه مدرن')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-person-plus-fill text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <h3 class="fw-bold mb-1">ایجاد حساب کاربری</h3>
                        <p class="text-muted small">برای تجربه خریدی آسان‌تر، ثبت‌نام کنید</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <ul class="mb-0 small">
                                @foreach($errors->all() as $error)
                                    <li>{!! $error !!}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">نام و نام خانوادگی <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" required autocomplete="name">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">ایمیل <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required autocomplete="email">
                            @error('email') <div class="invalid-feedback">{!! $message !!}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-bold">شماره موبایل <span class="text-danger">*</span></label>
                            <input type="tel" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone') }}" placeholder="09xxxxxxxxx" required autocomplete="tel">
                            @error('phone') <div class="invalid-feedback">{!! $message !!}</div> @enderror
                            <small class="text-muted">مثال: 09123456789</small>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">رمز عبور <span class="text-danger">*</span></label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                   required autocomplete="new-password">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-bold">تکرار رمز عبور <span class="text-danger">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                                   required autocomplete="new-password">
                        </div>

                        @include('partials.captcha')

                        <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold mb-3">
                            <i class="bi bi-person-plus me-1"></i>ثبت‌نام
                        </button>
                    </form>

                    <div class="text-center pt-3 border-top">
                        <span class="text-muted small">قبلاً ثبت‌نام کرده‌اید؟</span>
                        <a href="{{ route('login') }}" class="fw-bold text-decoration-none text-primary">وارد شوید</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection