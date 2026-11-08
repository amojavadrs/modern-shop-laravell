@extends('layouts.admin')

@section('title', 'پیام‌های پشتیبانی')

@section('content')
<h2 class="fw-bold mb-4"><i class="bi bi-chat-dots me-2"></i>پیام‌های پشتیبانی</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@forelse($conversations as $conv)
    {{-- ✅ بررسی وجود کاربر برای جلوگیری از خطای null --}}
    @if($conv['user'])
        <div class="card shadow-sm mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ \App\Helpers\UserHelper::avatar($conv['user'], 48) }}" 
                        alt="{{ $conv['user']->name }}"
                        class="rounded-circle"
                        style="width: 48px; height: 48px; object-fit: cover;">
                    <div>
                        <h6 class="mb-1 fw-bold">{{ $conv['user']->name }}</h6>
                        <small class="text-muted d-block">{{ $conv['user']->email }}</small>
                        <small class="text-muted d-block"><i class="bi bi-telephone me-1"></i>{{ $conv['user']->phone ?? 'ثبت نشده' }}</small>
                    </div>
                </div>
                <div class="text-end">
                    <div class="mb-2" style="max-width: 300px;">
                        <small class="text-muted">{{ $conv['last_message']->message }}</small>
                    </div>
                    <small class="text-muted d-block mb-2">{{ $conv['last_message']->created_at->diffForHumans() }}</small>
                    <a href="{{ route('admin.support.show', $conv['user']->id) }}" class="btn btn-primary btn-sm">
                        مشاهده و پاسخ
                        @if($conv['unread'] > 0)
                            <span class="badge bg-danger">{{ $conv['unread'] }} جدید</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    @endif
@empty
    <div class="alert alert-info">پیامی وجود ندارد.</div>
@endforelse

@if($conversations->isNotEmpty())
@push('scripts')
<script>
function renderConversations(list) {
    const container = document.getElementById('conversationsList');
    if (!list || !list.length) {
        container.innerHTML = '<div class="alert alert-info">پیامی وجود ندارد.</div>';
        return;
    }
    const urlTemplate = '{{ route("admin.support.show", "__ID__") }}';
    container.innerHTML = list.map(c => `
        <div class="card shadow-sm mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ \App\Helpers\UserHelper::avatar($conv['user'], 48) }}" 
                        alt="{{ $conv['user']->name }}"
                        class="rounded-circle"
                        style="width: 48px; height: 48px; object-fit: cover;">
                         <div>
                        <h6 class="mb-1 fw-bold">${c.user.name}</h6>
                        <small class="text-muted d-block">${c.user.email}</small>
                        <small class="text-muted d-block"><i class="bi bi-telephone me-1"></i>${c.user.phone || 'ثبت نشده'}</small>
                    </div>
                </div>
                <div class="text-end">
                    <div class="mb-2" style="max-width: 300px;"><small class="text-muted">${c.last_message}</small></div>
                    <small class="text-muted d-block mb-2">${c.last_time}</small>
                    <a href="${urlTemplate.replace('__ID__', c.user.id)}" class="btn btn-primary btn-sm">
                        مشاهده و پاسخ
                        ${c.unread > 0 ? `<span class="badge bg-danger">${c.unread} جدید</span>` : ''}
                    </a>
                </div>
            </div>
        </div>
    `).join('');
}

// رفرش خودکار لیست گفتگوها هر ۸ ثانیه
setInterval(() => {
    fetch('{{ route("admin.support.index") }}', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => renderConversations(data.conversations))
        .catch(() => {});
}, 8000);
</script>
@endpush
@endif
@endsection