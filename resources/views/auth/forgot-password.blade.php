@extends('layouts.app')

@section('title', 'فراموشی رمز عبور')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-lock text-primary" style="font-size: 3rem;"></i>
                        <h3 class="mt-2 fw-bold">فراموشی رمز عبور</h3>
                        <p class="text-muted">ایمیل خود را وارد کنید تا لینک بازیابی برایتان ارسال شود</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('password.email') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">ایمیل <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold">
                            <i class="bi bi-send me-1"></i>ارسال لینک بازیابی
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}" class="fw-bold text-decoration-none">بازگشت به ورود</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection