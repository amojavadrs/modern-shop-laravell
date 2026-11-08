@extends('layouts.admin')
@section('title', 'ویرایش کد تخفیف')
@section('content')
<h2 class="mb-4"><i class="bi bi-pencil-square me-2"></i>ویرایش کد تخفیف: {{ $coupon->code }}</h2>
<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">کد تخفیف <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $coupon->code) }}" required>
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">نوع تخفیف <span class="text-danger">*</span></label>
                    <select name="discount_type" class="form-select" required>
                        <option value="percentage" {{ old('discount_type', $coupon->discount_type) == 'percentage' ? 'selected' : '' }}>درصدی (%)</option>
                        <option value="fixed" {{ old('discount_type', $coupon->discount_type) == 'fixed' ? 'selected' : '' }}>مبلغ ثابت (تومان)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">مقدار تخفیف <span class="text-danger">*</span></label>
                    <input type="number" name="discount_value" class="form-control @error('discount_value') is-invalid @enderror" value="{{ old('discount_value', $coupon->discount_value) }}" required>
                    @error('discount_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">حداقل مبلغ سفارش (تومان)</label>
                    <input type="number" name="min_order_amount" class="form-control" value="{{ old('min_order_amount', $coupon->min_order_amount) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">حداکثر تخفیف (تومان)</label>
                    <input type="number" name="max_discount" class="form-control" value="{{ old('max_discount', $coupon->max_discount) }}">
                </div>

                {{-- ✅ تاریخ شروع --}}
{{-- ✅ تاریخ شروع --}}
<div class="col-md-6">
    <label class="form-label fw-bold">تاریخ شروع</label>
    <div class="input-group date persian-date-wrapper">
        {{-- اگر تاریخ دارد، شمسی نمایش بده؛ اگر ندارد، خالی --}}
        <input type="text" name="starts_at" class="form-control persian-date @error('starts_at') is-invalid @enderror" 
               value="{{ old('starts_at', $coupon->starts_at ? verta($coupon->starts_at)->format('Y/m/d') : '') }}" 
               placeholder="انتخاب تاریخ" readonly>
        <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
        @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

{{-- ✅ تاریخ پایان --}}
<div class="col-md-6">
    <label class="form-label fw-bold">تاریخ پایان</label>
    <div class="input-group date persian-date-wrapper">
        <input type="text" name="expires_at" class="form-control persian-date @error('expires_at') is-invalid @enderror" 
               value="{{ old('expires_at', $coupon->expires_at ? verta($coupon->expires_at)->format('Y/m/d') : '') }}" 
               placeholder="خالی = نامحدود" readonly>
        <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
        @error('expires_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">محدودیت تعداد استفاده</label>
                    <input type="number" name="usage_limit" class="form-control" value="{{ old('usage_limit', $coupon->usage_limit) }}" placeholder="خالی = نامحدود">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">فعال باشد</label>
                    </div>
                </div>
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>به‌روزرسانی</button>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-right me-1"></i>انصراف</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection