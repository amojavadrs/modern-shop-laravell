@extends('layouts.admin')
@section('title', 'مدیریت کدهای تخفیف')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-ticket-perforated me-2"></i>مدیریت کدهای تخفیف</h2>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> افزودن کد تخفیف
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>کد</th>
                        <th>نوع تخفیف</th>
                        <th>مقدار</th>
                        <th>تاریخ شروع</th>
                        <th>تاریخ پایان</th>
                        <th>استفاده شده</th>
                        <th>وضعیت</th>
                        <th class="text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                        <tr>
                            <td class="fw-bold">{{ $coupon->code }}</td>
                            <td>
                                @if($coupon->discount_type == 'percentage')
                                    <span class="badge bg-info">درصدی</span>
                                @else
                                    <span class="badge bg-secondary">مبلغ ثابت</span>
                                @endif
                            </td>
                            <td>
                                @if($coupon->discount_type == 'percentage')
                                    {{ $coupon->discount_value }}%
                                @else
                                    {{ number_format($coupon->discount_value) }} تومان
                                @endif
                            </td>
                            {{-- ✅ تاریخ شروع شمسی --}}
                            <td>
                                @if($coupon->starts_at)
                                    {{ verta($coupon->starts_at)->format('Y/m/d') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            {{-- ✅ تاریخ پایان شمسی --}}
                            <td>
                                @if($coupon->expires_at)
                                    {{ verta($coupon->expires_at)->format('Y/m/d') }}
                                @else
                                    <span class="text-muted">نامحدود</span>
                                @endif
                            </td>
                            <td>
                                @if($coupon->usage_limit)
                                    {{ $coupon->used_count }} / {{ $coupon->usage_limit }}
                                @else
                                    {{ $coupon->used_count }} / ∞
                                @endif
                            </td>
                            <td>
                                @if($coupon->is_active && (!$coupon->expires_at || $coupon->expires_at->isFuture()))
                                    <span class="badge bg-success">فعال</span>
                                @else
                                    <span class="badge bg-secondary">غیرفعال</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="d-inline" onsubmit="return confirm('آیا مطمئن هستید؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">کد تخفیفی یافت نشد.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($coupons->hasPages())
        <div class="card-footer bg-white d-flex justify-content-center">
            {{ $coupons->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection