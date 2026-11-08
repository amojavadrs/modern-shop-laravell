{{-- دکمه چت برای کاربر مهمان: کلیک = مودال ورود/ثبت‌نام --}}
<button type="button" id="guestChatToggle"
        class="btn btn-primary rounded-circle shadow position-fixed"
        style="bottom: 30px; right: 30px; width: 60px; height: 60px; z-index: 1040; display: flex; align-items: center; justify-content: center; border: none;"
        aria-label="چت پشتیبانی">
    <i class="bi bi-chat-dots-fill fs-4"></i>
</button>

{{-- مودال ورود --}}
<div class="modal fade" id="guestChatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-5">
                <div class="mb-3">
                    <div class="bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle" 
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-headset text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-2">چت پشتیبانی</h4>
                <p class="text-muted mb-4">برای گفتگوی زنده با تیم پشتیبانی، لطفاً وارد حساب کاربری شوید یا یک حساب جدید بسازید.</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg fw-bold py-2">
                        <i class="bi bi-box-arrow-in-right me-2"></i>ورود به حساب
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary fw-bold py-2">
                        <i class="bi bi-person-plus me-2"></i>ساخت حساب جدید
                    </a>
                </div>
                <button type="button" class="btn btn-link text-muted small mt-3" data-bs-dismiss="modal">بعداً</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('guestChatToggle')?.addEventListener('click', function () {
        new bootstrap.Modal(document.getElementById('guestChatModal')).show();
    });
});
</script>