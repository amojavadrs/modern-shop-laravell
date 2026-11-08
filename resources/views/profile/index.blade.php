@extends('layouts.app')

@section('title', 'پروفایل من - فروشگاه مدرن')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <h2 class="fw-bold mb-4 d-flex align-items-center gap-3">
                <img src="{{ \App\Helpers\UserHelper::avatar($user, 48) }}"
                     alt="{{ $user->name }}"
                     class="rounded-circle shadow-sm"
                     style="width: 48px; height: 48px; object-fit: cover;">
                <span>پروفایل من</span>
            </h2>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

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

            {{-- اطلاعات حساب --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white fw-bold">
                    <i class="bi bi-person-gear me-1"></i>اطلاعات حساب کاربری
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                <img id="avatarPreview"
                                     src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=4F46E5&color=fff&size=128' }}"
                                     alt="عکس پروفایل"
                                     class="rounded-circle shadow-sm"
                                     style="width: 120px; height: 120px; object-fit: cover; border: 4px solid white;">

                                <label for="avatarInput"
                                       class="position-absolute bottom-0 end-0 btn btn-sm btn-primary rounded-circle shadow"
                                       style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                                    <i class="bi bi-camera-fill"></i>
                                </label>

                                <input type="file" id="avatarInput" name="avatar" class="d-none" accept="image/*" onchange="previewImage(this)">
                            </div>
                            <p class="text-muted small mt-2 mb-0">فرمت‌های مجاز: JPG, PNG, GIF (حداکثر ۶ مگابایت)</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">نام و نام خانوادگی <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ایمیل</label>
                            <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                            <small class="text-muted">ایمیل قابل تغییر نیست</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">شماره موبایل <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $user->phone) }}" placeholder="09xxxxxxxxx" required>
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="text-muted">مثال: 09123456789</small>
                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold mb-3"><i class="bi bi-key me-1"></i>تغییر رمز عبور (اختیاری)</h6>
                        <small class="text-muted d-block mb-3">اگر نمی‌خواهید رمز را تغییر دهید، این بخش را خالی بگذارید.</small>

                        <div class="mb-3">
                            <label class="form-label">رمز عبور فعلی</label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">رمز عبور جدید</label>
                                <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror">
                                @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">تکرار رمز جدید</label>
                                <input type="password" name="new_password_confirmation" class="form-control">
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary fw-bold px-4">
                                <i class="bi bi-check-lg me-1"></i>ذخیره تغییرات
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- آدرس‌ها --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-geo-alt text-primary me-1"></i>آدرس‌های من</span>
                    <span class="badge bg-primary">{{ $user->addresses->count() }} آدرس</span>
                </div>
                <div class="card-body">

                    @forelse($user->addresses as $addr)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                                    <div>
                                        <div class="fw-bold mb-1">
                                            {{ $addr->label ?: 'آدرس' }}
                                            @if($addr->is_default)
                                                <span class="badge bg-success me-1">پیش‌فرض</span>
                                            @endif
                                        </div>
                                        <div class="small text-muted mb-1">
                                            {{ $addr->full_name }}
                                            <span class="mx-1">|</span>
                                            <span dir="ltr">{{ $addr->phone }}</span>
                                        </div>
                                        <div class="small">
                                            {{ $addr->province }}، {{ $addr->city }}، {{ $addr->address }}
                                        </div>
                                        @if($addr->postal_code)
                                            <div class="small text-muted mt-1">
                                                کد پستی: {{ $addr->postal_code }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="d-flex gap-2 flex-wrap">
                                        @if(!$addr->is_default)
                                            <form action="{{ route('profile.addresses.default', $addr->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-star me-1"></i>پیش‌فرض
                                                </button>
                                            </form>
                                        @endif

                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                                data-bs-toggle="modal" data-bs-target="#editAddress{{ $addr->id }}">
                                            <i class="bi bi-pencil me-1"></i>ویرایش
                                        </button>

                                        <form action="{{ route('profile.addresses.destroy', $addr->id) }}" method="POST"
                                              onsubmit="return confirm('آیا از حذف این آدرس مطمئن هستید؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i>حذف
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- مودال ویرایش آدرس --}}
                        <div class="modal fade" id="editAddress{{ $addr->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <form action="{{ route('profile.addresses.update', $addr->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">ویرایش آدرس</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">برچسب آدرس</label>
                                                    <input type="text" name="label" class="form-control"
                                                           value="{{ $addr->label }}" placeholder="مثلاً: خانه، محل کار">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">نام گیرنده <span class="text-danger">*</span></label>
                                                    <input type="text" name="full_name" class="form-control"
                                                           value="{{ $addr->full_name }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">تلفن گیرنده <span class="text-danger">*</span></label>
                                                    <input type="tel" name="phone" class="form-control"
                                                           value="{{ $addr->phone }}" placeholder="09xxxxxxxxx" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">استان <span class="text-danger">*</span></label>
                                                    <input type="text" name="province" class="form-control"
                                                           value="{{ $addr->province }}" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">شهر <span class="text-danger">*</span></label>
                                                    <input type="text" name="city" class="form-control"
                                                           value="{{ $addr->city }}" required>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label">آدرس دقیق <span class="text-danger">*</span></label>
                                                    <textarea name="address" class="form-control" rows="3" required>{{ $addr->address }}</textarea>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">کد پستی</label>
                                                    <input type="text" name="postal_code" class="form-control"
                                                           value="{{ $addr->postal_code }}" maxlength="10">
                                                </div>
                                                <div class="col-md-6 d-flex align-items-end">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="is_default"
                                                               id="defaultEdit{{ $addr->id }}" value="1"
                                                               {{ $addr->is_default ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="defaultEdit{{ $addr->id }}">
                                                            این آدرس پیش‌فرض باشد
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                                            <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    @empty
                        <div class="alert alert-light border text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            هنوز آدرسی ثبت نکرده‌اید. اولین آدرس را اضافه کنید تا در تسویه حساب سریع‌تر خرید کنید.
                        </div>
                    @endforelse

                    <hr class="my-4">

                    <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle text-primary me-1"></i>افزودن آدرس جدید</h6>

                    <form action="{{ route('profile.addresses.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">برچسب آدرس</label>
                                <input type="text" name="label" class="form-control"
                                       value="{{ old('label') }}" placeholder="مثلاً: خانه، محل کار">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">نام گیرنده <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control"
                                       value="{{ old('full_name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">تلفن گیرنده <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control"
                                       value="{{ old('phone', $user->phone) }}" placeholder="09xxxxxxxxx" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">استان <span class="text-danger">*</span></label>
                                <input type="text" name="province" class="form-control"
                                       value="{{ old('province') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">شهر <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control"
                                       value="{{ old('city') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">آدرس دقیق <span class="text-danger">*</span></label>
                                <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">کد پستی</label>
                                <input type="text" name="postal_code" class="form-control"
                                       value="{{ old('postal_code') }}" maxlength="10">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_default"
                                           id="defaultNewAddress" value="1"
                                           {{ $user->addresses->count() === 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="defaultNewAddress">
                                        این آدرس پیش‌فرض باشد
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary fw-bold">
                                    <i class="bi bi-plus-lg me-1"></i>افزودن آدرس
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- اطلاعات کلی --}}
            <div class="card shadow-sm">
                <div class="card-header bg-light fw-bold">
                    <i class="bi bi-info-circle me-1"></i>اطلاعات حساب
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 mb-2">
                            <small class="text-muted">تاریخ عضویت:</small>
                            <div class="fw-bold">{{ verta($user->created_at)->format('Y/m/d') }}</div>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <small class="text-muted">تعداد سفارش‌ها:</small>
                            <div class="fw-bold">{{ $user->orders->count() ?? 0 }} سفارش</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection