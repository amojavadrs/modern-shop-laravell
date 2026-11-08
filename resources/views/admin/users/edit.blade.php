@extends('layouts.admin')

@section('title', 'ویرایش کاربر')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0"><i class="bi bi-person-gear me-2"></i>ویرایش کاربر</h2>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-right me-1"></i>بازگشت به لیست
            </a>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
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

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">نام و نام خانوادگی <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">ایمیل <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">شماره موبایل <span class="text-danger">*</span></label>
                        <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="09xxxxxxxxx" required>
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">نقش کاربری <span class="text-danger">*</span></label>
                        
                        {{-- ✅ اگر کاربر داشت خودش را ویرایش می‌کرد، نقش غیرفعال می‌شود --}}
                        @if($user->id === auth()->id())
                            <input type="text" class="form-control" value="{{ $user->role === 'admin' ? 'مدیر سیستم' : 'کاربر عادی' }}" disabled>
                            <input type="hidden" name="role" value="{{ $user->role }}">
                            <small class="text-muted">شما نمی‌توانید نقش کاربری خودتان را تغییر دهید.</small>
                        @else
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>کاربر عادی</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>مدیر سیستم</option>
                            </select>
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @endif
                    </div>
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-header bg-white fw-bold">
                            <i class="bi bi-geo-alt text-primary me-1"></i>
                            آدرس‌های ثبت‌شده کاربر
                            <span class="badge bg-secondary">{{ $user->addresses->count() }}</span>
                        </div>
                        <div class="card-body">
                            @forelse($user->addresses as $addr)
                                <div class="border rounded-3 p-3 mb-2 bg-white">
                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                        <div>
                                            <div class="fw-bold">
                                                {{ $addr->label ?: 'آدرس' }}
                                                @if($addr->is_default)
                                                    <span class="badge bg-success">پیش‌فرض</span>
                                                @endif
                                            </div>
                                            <div class="small text-muted">
                                                {{ $addr->full_name }} | <span dir="ltr">{{ $addr->phone }}</span>
                                            </div>
                                            <div class="small mt-1">
                                                {{ $addr->province }}، {{ $addr->city }}، {{ $addr->address }}
                                            </div>
                                            @if($addr->postal_code)
                                                <div class="small text-muted mt-1">
                                                    کد پستی: {{ $addr->postal_code }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-muted small">
                                    این کاربر هنوز آدرسی ثبت نکرده است.
                                </div>
                            @endforelse

                            <small class="text-muted d-block mt-3">
                                برای حفظ یکپارچگی داده‌ها، آدرس‌ها فقط توسط خود کاربر در بخش پروفایل مدیریت می‌شوند.
                            </small>
                        </div>
                    </div>
                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 text-muted"><i class="bi bi-key me-1"></i>تغییر رمز عبور (اختیاری)</h6>
                    <small class="text-muted d-block mb-3">اگر نمی‌خواهید رمز عبور تغییر کند، این بخش‌ها را خالی بگذارید.</small>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">رمز عبور جدید</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">تکرار رمز عبور جدید</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold">
                            <i class="bi bi-check-lg me-1"></i>ذخیره تغییرات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection