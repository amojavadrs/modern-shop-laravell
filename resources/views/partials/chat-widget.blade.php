<div id="chatWidget" class="position-fixed" style="bottom: 30px; right: 30px; z-index: 1050;">
    <button id="chatToggle" class="btn btn-primary rounded-circle shadow d-flex align-items-center justify-content-center position-relative" style="width: 60px; height: 60px;">
        <i class="bi bi-chat-dots-fill fs-4"></i>
        <span id="chatUnread" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display:none;">0</span>
    </button>

    <div id="chatBox" class="card shadow d-none" style="width: 340px; position: absolute; bottom: 70px; right: 0; border-radius: 15px; overflow: hidden;">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="bi bi-headset me-2"></i>پشتیبانی آنلاین</span>
            <button type="button" class="btn btn-sm btn-light" onclick="toggleChat()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div id="chatMessages" class="card-body overflow-auto p-3" style="height: 320px; background: #f8f9fa;">
            <div class="text-center text-muted small py-5">در حال بارگذاری...</div>
        </div>
        <div id="typingIndicator" class="px-3 py-1 text-muted small" style="display: none;">
            <i class="bi bi-three-dots"></i> پشتیبانی در حال پاسخ...
        </div>
        <div class="card-footer bg-white p-2">
            <form id="chatForm" class="d-flex gap-2">
                <input type="text" id="chatInput" class="form-control form-control-sm" placeholder="پیام خود را بنویسید..." required maxlength="1000">
                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-send"></i></button>
            </form>
            <small class="text-muted d-block text-center mt-1" style="font-size: 0.65rem;">پیام‌ها پس از ۴۸ ساعت خودکار حذف می‌شوند</small>
        </div>
    </div>
</div>

<audio id="notificationSound" preload="auto">
    <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdH2LkZaWlI+IhYJ9eHV1eICLk5qcm5iLh4F7dnV1dnyEj5ednpqYioaAe3Z1dXZ+hI+XnZ6amIqGgHt2dXV2foSPl52empmKhoB7dnV1dn6Ej5ednpqZioaAe3Z1dXZ+hI+XnZ6amYqGgHt2dXV2foSPl52empmKhoB7dnV1dn6Ej5ednpqZioaAe3Z1dXZ+hI+XnZ6amYqGgHt2dXV2foSPl52empmKhoA=" type="audio/wav">
</audio>

<script>
let chatOpen = false;
let chatPoll = null;
let lastMessageCount = 0;
let typingTimeout = null;

function toggleChat() {
    chatOpen = !chatOpen;
    document.getElementById('chatBox').classList.toggle('d-none', !chatOpen);
    if (chatOpen) {
        loadChat();
        chatPoll = setInterval(loadChat, 5000);
    } else {
        clearInterval(chatPoll);
    }
}

document.getElementById('chatToggle').addEventListener('click', toggleChat);

function renderChat(messages) {
    const box = document.getElementById('chatMessages');
    const newCount = messages.length;
    
    if (!messages.length) {
        box.innerHTML = '<div class="text-center text-muted small py-5">هنوز پیامی ندارید.<br>سوال خود را بپرسید!</div>';
        lastMessageCount = 0;
        return;
    }
    
    // اگر پیام جدیدی اضافه شده، صدا پخش کن
    if (newCount > lastMessageCount && lastMessageCount > 0) {
        const lastMsg = messages[messages.length - 1];
        if (lastMsg.sender_type === 'admin') {
            document.getElementById('notificationSound').play().catch(() => {});
        }
    }
    
    box.innerHTML = messages.map(m => `
        <div class="d-flex mb-2 ${m.sender_type === 'user' ? 'justify-content-end' : 'justify-content-start'}">
            <div class="p-2 rounded-3 shadow-sm" style="max-width: 80%; background: ${m.sender_type === 'user' ? '#0d6efd' : '#fff'}; color: ${m.sender_type === 'user' ? '#fff' : '#333'};">
                <div style="font-size: 0.85rem;">${m.message}</div>
                <div class="mt-1 ${m.sender_type === 'user' ? 'text-white-50' : 'text-muted'}" style="font-size: 0.65rem;">${m.time}</div>
            </div>
        </div>
    `).join('');
    
    box.scrollTop = box.scrollHeight;
    lastMessageCount = newCount;
}

function loadChat() {
    fetch('{{ route("support.index") }}', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => renderChat(data.messages))
        .catch(e => console.error(e));
}

function loadUnread() {
    fetch('{{ route("support.unread") }}', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => {
            const badge = document.getElementById('chatUnread');
            badge.textContent = data.unread;
            badge.style.display = data.unread > 0 ? 'inline-block' : 'none';
        })
        .catch(e => {});
}

// نمایش "در حال نوشتن" وقتی کاربر تایپ می‌کند
document.getElementById('chatInput').addEventListener('input', function() {
    clearTimeout(typingTimeout);
    typingTimeout = setTimeout(() => {
        // اینجا می‌توانیم به سرور اطلاع دهیم که کاربر در حال نوشتن است
    }, 1000);
});

document.getElementById('chatForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    if (!message) return;

    fetch('{{ route("support.store") }}', {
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
        loadChat();
    });
});

setInterval(loadUnread, 10000);
loadUnread();
</script>