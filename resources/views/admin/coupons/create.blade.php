@extends('layouts.admin')
@section('title', 'افزودن کد تخفیف')
@section('content')
<h2 class="mb-4"><i class="bi bi-plus-circle me-2"></i>افزودن کد تخفیف جدید</h2>
<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.coupons.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">کد تخفیف <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" required>
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">نوع تخفیف <span class="text-danger">*</span></label>
                    <select name="discount_type" class="form-select" required>
                        <option value="percentage">درصدی (%)</option>
                        <option value="fixed">مبلغ ثابت (تومان)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">مقدار تخفیف <span class="text-danger">*</span></label>
                    <input type="number" name="discount_value" class="form-control @error('discount_value') is-invalid @enderror" value="{{ old('discount_value') }}" required>
                    @error('discount_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">حداقل مبلغ سفارش (تومان)</label>
                    <input type="number" name="min_order_amount" class="form-control" value="{{ old('min_order_amount', 0) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">حداکثر تخفیف (تومان) - فقط برای درصدی</label>
                    <input type="number" name="max_discount" class="form-control" value="{{ old('max_discount') }}">
                </div>

                {{-- ✅ تاریخ شروع --}}
{{-- ✅ تاریخ شروع --}}
<div class="col-md-6">
    <label class="form-label fw-bold">تاریخ شروع</label>
    <div class="input-group date persian-date-wrapper">
        <input type="text" name="starts_at" class="form-control persian-date @error('starts_at') is-invalid @enderror" 
               value="{{ old('starts_at') }}" placeholder="انتخاب تاریخ" readonly>
        <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
        @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

{{-- ✅ تاریخ پایان --}}
<div class="col-md-6">
    <label class="form-label fw-bold">تاریخ پایان</label>
    <div class="input-group date persian-date-wrapper">
        <input type="text" name="expires_at" class="form-control persian-date @error('expires_at') is-invalid @enderror" 
               value="{{ old('expires_at') }}" placeholder="خالی = نامحدود" readonly>
        <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
        @error('expires_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">محدودیت تعداد استفاده</label>
                    <input type="number" name="usage_limit" class="form-control" value="{{ old('usage_limit') }}" placeholder="خالی = نامحدود">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                        <label class="form-check-label" for="is_active">فعال باشد</label>
                    </div>
                </div>
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>ذخیره</button>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-right me-1"></i>انصراف</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection