@extends('layouts.admin')

@section('title', 'گفتگو با ' . $user->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ \App\Helpers\UserHelper::avatar($user, 48) }}"
                    alt="{{ $user->name }}"
                    class="rounded-circle"
                    style="width: 48px; height: 48px; object-fit: cover;">
                <div>
                        <h5 class="mb-1 fw-bold">{{ $user->name }}</h5>
                        <small class="text-muted d-block">{{ $user->email }}</small>
                        <small class="text-muted d-block"><i class="bi bi-telephone me-1"></i>{{ $user->phone ?? 'ثبت نشده' }}</small>
                    </div>
                </div>
                <a href="{{ route('admin.support.index') }}" class="btn btn-outline-secondary btn-sm">بازگشت</a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div id="adminChatMessages" class="card-body overflow-auto chat-box" style="height: 400px;">
                @forelse($messages as $m)
                    <div class="d-flex mb-2 {{ $m->sender_type === 'user' ? 'justify-content-start' : 'justify-content-end' }}">
                        <div class="p-2 rounded-3 shadow-sm chat-bubble {{ $m->sender_type === 'user' ? 'chat-bubble-user' : 'chat-bubble-admin' }}">
                            <div>{{ $m->message }}</div>
                            <small class="d-block mt-1" style="font-size: 0.65rem;">{{ $m->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">پیامی وجود ندارد.</p>
                @endforelse
            </div>
            <div class="card-footer chat-footer">
                <form id="adminReplyForm" class="d-flex gap-2">
                    @csrf
                    <input type="text" id="adminReplyInput" name="message" class="form-control" placeholder="پاسخ خود را بنویسید..." required maxlength="1000">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>ارسال</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
/* ===== چت پشتیبانی ادمین: هماهنگ با هر دو تم ===== */
.chat-box { background: #f8f9fa; }
.chat-footer { background: #fff; }

.chat-bubble { max-width: 75%; }
.chat-bubble small { opacity: .75; }
.chat-bubble-user { background: #fff; color: #333; }
.chat-bubble-admin { background: #0d6efd; color: #fff; }

[data-bs-theme="dark"] .chat-box { background: #1a1d21; }
[data-bs-theme="dark"] .chat-footer { background: #212529; }
[data-bs-theme="dark"] .chat-bubble-user { background: #2b3035; color: #e9ecef; }
[data-bs-theme="dark"] .chat-bubble-admin { background: #0a58ca; color: #fff; }
</style>
@endpush

@push('scripts')
<script>
let lastMessageCount = {{ $messages->count() }};
let adminPoll = null;

function loadAdminChat() {
    fetch('{{ route("admin.support.show", $user->id) }}', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => {
            const box = document.getElementById('adminChatMessages');
            if (data.messages.length > lastMessageCount) {
                lastMessageCount = data.messages.length;
                renderAdminChat(data.messages);
            }
        })
        .catch(e => console.error(e));
}

function renderAdminChat(messages) {
    const box = document.getElementById('adminChatMessages');
    box.innerHTML = messages.map(m => `
        <div class="d-flex mb-2 ${m.sender_type === 'user' ? 'justify-content-start' : 'justify-content-end'}">
            <div class="p-2 rounded-3 shadow-sm chat-bubble ${m.sender_type === 'user' ? 'chat-bubble-user' : 'chat-bubble-admin'}">
                <div>${m.message}</div>
                <small class="d-block mt-1" style="font-size: 0.65rem;">${m.time}</small>
            </div>
        </div>
    `).join('');
    box.scrollTop = box.scrollHeight;
}

document.getElementById('adminReplyForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const input = document.getElementById('adminReplyInput');
    const message = input.value.trim();
    if (!message) return;

    fetch('{{ route("admin.support.reply", $user->id) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ message })
    })
    .then(r => r.json())
    .then(() => {
        input.value = '';
        loadAdminChat();
    });
});

adminPoll = setInterval(loadAdminChat, 5000);

document.getElementById('adminChatMessages').scrollTop = document.getElementById('adminChatMessages').scrollHeight;
</script>
@endpush
@endsection