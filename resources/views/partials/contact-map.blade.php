@php
    $mapSrc = 'https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d470.29954107655084!2d59.50855875627412!3d36.28928022654962!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2suk!4v1793389847759!5m2!1sen!2suk';
    $dirUrl = 'https://www.google.com/maps/dir/?api=1&destination=36.28928022654962,59.50855875627412';
    $mapAddress = trim((string) (\App\Models\Setting::get('site_address') ?? ''));
@endphp

<section class="contact-map-wrap">
    <div class="contact-map-card">
        <div class="contact-map-head">
            <div class="contact-map-title">
                <i class="bi bi-geo-alt-fill"></i>
                <div class="min-w-0">
                    <div class="fw-bold text-truncate">نقشه محل فروشگاه</div>
                    @if($mapAddress !== '')
                        <div class="small text-muted text-truncate">{{ $mapAddress }}</div>
                    @endif
                </div>
            </div>
            <a href="{{ $dirUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary flex-shrink-0">
                <i class="bi bi-signpost-2 me-1"></i>مسیریابی
            </a>
        </div>

        <div class="contact-map-frame">
            <iframe src="{{ $mapSrc }}"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                    title="نقشه محل فروشگاه"></iframe>
        </div>
    </div>
</section>

<style>
.contact-map-wrap { margin: 3rem 0; direction: rtl; }

.contact-map-card {
    border: 1px solid #e9ecef;
    border-radius: 1.25rem;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 10px 30px rgba(0,0,0,.06);
}

.contact-map-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #eef0f2;
    background: #fbfcfd;
}

.contact-map-title { display: flex; align-items: center; gap: .75rem; min-width: 0; }
.contact-map-title > i {
    width: 40px; height: 40px; flex: 0 0 40px;
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: 50%; background: rgba(13,110,253,.1); color: #0d6efd; font-size: 1.1rem;
}
.contact-map-title .fw-bold { line-height: 1.25; }

.contact-map-frame {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    min-height: 320px;
    max-height: 520px;
    background: #e9ecef;
}
.contact-map-frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; display: block; }

@media (max-width: 575.98px) {
    .contact-map-head { flex-direction: column; align-items: stretch; }
    .contact-map-head .btn { align-self: flex-start; }
    .contact-map-frame { aspect-ratio: 4 / 3; min-height: 280px; }
}

[data-bs-theme="dark"] .contact-map-card { background: #212529; border-color: #343a40; box-shadow: 0 10px 30px rgba(0,0,0,.35); }
[data-bs-theme="dark"] .contact-map-head { background: #1b1f23; border-color: #343a40; }
[data-bs-theme="dark"] .contact-map-title > i { background: rgba(13,110,253,.18); }
[data-bs-theme="dark"] .contact-map-frame { background: #2b3035; }
</style>