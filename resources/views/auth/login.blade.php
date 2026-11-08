@extends('layouts.app')

@section('title', 'ورود به حساب کاربری - فروشگاه مدرن')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-box-arrow-in-right text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <h3 class="fw-bold mb-1">ورود به حساب کاربری</h3>
                        <p class="text-muted small">خوش برگشتید! لطفاً اطلاعات خود را وارد کنید</p>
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

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">ایمیل <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required autofocus autocomplete="email">
                            @error('email') <div class="invalid-feedback">{!! $message !!}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">رمز عبور <span class="text-danger">*</span></label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                   required autocomplete="current-password">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        @include('partials.captcha')

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label small" for="remember">مرا به خاطر بسپار</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="small text-decoration-none text-primary fw-bold">
                                فراموشی رمز عبور؟
                            </a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold mb-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i>ورود به حساب
                        </button>
                    </form>

                    <div class="text-center pt-3 border-top">
                        <span class="text-muted small">حساب کاربری ندارید؟</span>
                        <a href="{{ route('register') }}" class="fw-bold text-decoration-none text-primary">ثبت‌نام کنید</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection