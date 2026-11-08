@extends('layouts.admin')
@section('title', 'پیام‌های فرم تماس')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="bi bi-envelope-paper text-primary me-2"></i>
        پیام‌های فرم تماس
    </h2>
    <span class="badge bg-primary fs-6">{{ $messages->total() }} پیام</span>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>نام</th>
                        <th>ایمیل</th>
                        <th>موضوع</th>
                        <th>تاریخ</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                        <tr class="{{ !$msg->is_read ? 'table-warning' : '' }}">
                            <td class="fw-bold">{{ $msg->name }}</td>
                            <td>
                                <a href="mailto:{{ $msg->email }}" class="text-decoration-none">
                                    {{ $msg->email }}
                                </a>
                            </td>
                            <td>{{ Str::limit($msg->subject, 40) }}</td>
                            <td class="small text-muted">
                                {{ verta($msg->created_at)->format('Y/m/d H:i') }}
                            </td>
                            <td>
                                @if($msg->is_read)
                                    <span class="badge bg-secondary">خوانده‌شده</span>
                                @else
                                    <span class="badge bg-warning text-dark">جدید</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.contacts.show', $msg->id) }}" 
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> مشاهده
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                هنوز پیامی دریافت نشده است.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($messages->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $messages->links() }}
    </div>
@endif
@endsection