@extends('layouts.admin')
@section('title', 'جزئیات پیام')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-envelope-open text-primary me-2"></i>
        جزئیات پیام
    </h2>
    <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-right me-1"></i>بازگشت به لیست
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0">اطلاعات فرستنده</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">نام و نام خانوادگی</label>
                    <p class="fw-bold mb-0">{{ $contact->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">ایمیل</label>
                    <p class="mb-0">
                        <a href="mailto:{{ $contact->email }}" class="text-decoration-none">
                            {{ $contact->email }}
                        </a>
                    </p>
                </div>
                @if($contact->phone)
                <div class="mb-3">
                    <label class="text-muted small">شماره تماس</label>
                    <p class="mb-0" dir="ltr">{{ $contact->phone }}</p>
                </div>
                @endif
                <div class="mb-3">
                    <label class="text-muted small">تاریخ ارسال</label>
                    <p class="mb-0">{{ verta($contact->created_at)->format('Y/m/d - H:i') }}</p>
                </div>
                <div>
                    <label class="text-muted small">وضعیت</label>
                    <p class="mb-0">
                        @if($contact->is_read)
                            <span class="badge bg-secondary">خوانده‌شده</span>
                        @else
                            <span class="badge bg-warning text-dark">جدید</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0">محتوای پیام</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">موضوع</label>
                    <h6 class="fw-bold mb-0">{{ $contact->subject }}</h6>
                </div>
                <div>
                    <label class="text-muted small">متن پیام</label>
                    <div class="p-3 bg-light rounded-3" style="white-space: pre-wrap; line-height: 1.8;">
                        {{ $contact->message }}
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pb-3">
                <div class="d-flex gap-2">
                    <a href="mailto:{{ $contact->email }}?subject=پاسخ: {{ $contact->subject }}" 
                       class="btn btn-primary">
                        <i class="bi bi-reply me-1"></i>پاسخ از طریق ایمیل
                    </a>
                    <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" 
                          onsubmit="return confirm('آیا از حذف این پیام اطمینان دارید؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash me-1"></i>حذف
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection