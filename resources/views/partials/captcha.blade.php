@php $captcha = app(\App\Services\CaptchaService::class); @endphp

@if($captcha->isActive())
<div class="mb-3 captcha-wrapper" data-mode="{{ $captcha->mode() }}" data-refresh-url="{{ route('captcha.refresh') }}">
    <label class="form-label fw-bold">کد امنیتی <span class="text-danger">*</span></label>

    @if($captcha->shouldUseRecaptcha())
        <div class="recaptcha-container mb-2">
            <div class="g-recaptcha" data-sitekey="{{ $captcha->siteKey() }}"></div>
            <div class="small text-muted mt-1 recaptcha-loading">
                <i class="bi bi-arrow-repeat"></i> در حال بارگذاری کپچا...
            </div>
        </div>
    @endif

    @if($captcha->shouldUseLocal())
        <div class="local-captcha" {{ $captcha->mode() === 'auto' ? 'style="display:none;"' : '' }}>
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="captcha-image-box border rounded" style="width:160px;height:50px;overflow:hidden;background:#f3f4f6;"></div>
                <button type="button" class="btn btn-sm btn-outline-secondary captcha-refresh" title="کد جدید">
                    <i class="bi bi-arrow-repeat"></i>
                </button>
            </div>
            <input type="hidden" name="captcha_id" class="captcha-id-field">
            <input type="text" name="captcha_code" class="form-control @error('captcha') is-invalid @enderror"
                   placeholder="کد داخل تصویر را وارد کنید" required autocomplete="off" maxlength="4" inputmode="numeric">
            @error('captcha') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            <small class="text-muted">اگر تصویر خوانا نیست، روی دکمه 🔄 کلیک کنید.</small>
        </div>
    @endif
</div>
@endif

@once
@if($captcha->shouldUseRecaptcha())
<script src="https://www.google.com/recaptcha/api.js?hl=fa" async defer></script>
@endif
<script>
(function(){
    function loadLocal(wrapper) {
        var url = wrapper.dataset.refreshUrl;
        if (!url) return;
        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(function(r){ return r.json(); })
            .then(function(data){
                var box = wrapper.querySelector('.captcha-image-box');
                var idField = wrapper.querySelector('.captcha-id-field');
                if (box) box.innerHTML = data.svg;
                if (idField) idField.value = data.id;
            })
            .catch(function(){});
    }

    function init(wrapper) {
        if (wrapper.dataset.captchaInit) return;
        wrapper.dataset.captchaInit = '1';

        var mode = wrapper.dataset.mode;
        var recaptchaBox = wrapper.querySelector('.recaptcha-container');
        var localBox = wrapper.querySelector('.local-captcha');
        var loadingEl = wrapper.querySelector('.recaptcha-loading');
        var refreshBtn = wrapper.querySelector('.captcha-refresh');

        if (refreshBtn) refreshBtn.addEventListener('click', function(){ loadLocal(wrapper); });

        if (mode === 'local') {
            if (recaptchaBox) recaptchaBox.style.display = 'none';
            loadLocal(wrapper);
            return;
        }

        if (mode === 'recaptcha') {
            if (localBox) localBox.style.display = 'none';
            if (loadingEl) setTimeout(function(){ loadingEl.style.display = 'none'; }, 3000);
            return;
        }

        if (mode === 'auto') {
            var shown = false;
            function showLocal() {
                if (shown) return;
                shown = true;
                if (localBox) localBox.style.display = '';
                if (recaptchaBox) recaptchaBox.style.display = 'none';
                if (loadingEl) loadingEl.style.display = 'none';
                loadLocal(wrapper);
            }

            var checkInterval = setInterval(function(){
                var hasFrame = recaptchaBox && recaptchaBox.querySelector('iframe');
                if (hasFrame && loadingEl) {
                    loadingEl.style.display = 'none';
                    clearInterval(checkInterval);
                }
            }, 300);

            setTimeout(function(){
                clearInterval(checkInterval);
                var hasFrame = recaptchaBox && recaptchaBox.querySelector('iframe');
                if (!hasFrame) showLocal();
                else if (loadingEl) loadingEl.style.display = 'none';
            }, 3000);
        }
    }

    function initAll() {
        document.querySelectorAll('.captcha-wrapper').forEach(init);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
})();
</script>
@endonce