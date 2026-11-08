/* ===== دکمه بازگشت به بالا ===== */
window.addEventListener('scroll', function () {
    const btn = document.getElementById('scrollTopBtn');
    if (btn) {
        btn.style.display = window.scrollY > 300 ? 'flex' : 'none';
    }
});

document.getElementById('scrollTopBtn')?.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
});

/* ===== نوار اطلاعیه ===== */
document.addEventListener('DOMContentLoaded', function () {
    const bar = document.querySelector('.announcement-bar');
    const track = document.getElementById('announcementTrack');
    if (!bar || !track) return;

    function setup() {
        const single = track.querySelector('.announcement-item');
        if (!single) return;

        track.classList.remove('scroll');
        while (track.children.length > 1) track.removeChild(track.lastChild);

        const itemW = single.offsetWidth;
        const barW = bar.offsetWidth;

        if (itemW <= barW) {
            track.classList.add('centered');
        } else {
            track.classList.remove('centered');
            const clone = single.cloneNode(true);
            track.appendChild(clone);
            track.classList.add('scroll');
        }
    }

    setup();
    window.addEventListener('resize', setup);
});

/* ===== همگام‌سازی بج‌های سبد خرید ===== */
(function () {
    function setAllCartBadges(count) {
        document.querySelectorAll('.cart-badge').forEach(function (b) {
            b.textContent = count;
            b.style.display = count > 0 ? 'flex' : 'none';
        });
    }

    window.updateCartBadge = function (count) {
        setAllCartBadges(count);
    };

    window.setCartBadge = setAllCartBadges;
})();

/* ===== Dark Mode Toggle ===== */
function applyTheme(t) {
    document.documentElement.setAttribute('data-bs-theme', t);
    localStorage.setItem('theme', t);

    document.querySelectorAll('.theme-toggle i').forEach(function (i) {
        i.className = 'bi ' + (t === 'dark' ? 'bi-sun-fill' : 'bi-moon-stars-fill');
    });
}

function toggleTheme() {
    applyTheme(document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
}

document.addEventListener('DOMContentLoaded', function () {
    const t = document.documentElement.getAttribute('data-bs-theme') || 'light';

    document.querySelectorAll('.theme-toggle i').forEach(function (i) {
        i.className = 'bi ' + (t === 'dark' ? 'bi-sun-fill' : 'bi-moon-stars-fill');
    });
});

/* ===== Autocomplete Search ===== */
(function () {
    const input = document.getElementById('searchInput');
    const box = document.getElementById('searchSuggestions');
    if (!input || !box) return;

    let debounceTimer = null;
    let activeIndex = -1;

    function esc(value) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        };

        return String(value ?? '').replace(/[&<>"']/g, ch => map[ch]);
    }

    function hideSuggestions() {
        box.style.display = 'none';
        activeIndex = -1;
    }

    function renderSuggestions(items) {
        if (!items.length) {
            box.innerHTML = '<div class="suggestion-empty"><i class="bi bi-search me-1"></i>محصولی با این نام یافت نشد</div>';
            box.style.display = 'block';
            return;
        }

        box.innerHTML = items.map(item => {
            const isPartner = item.type === 'partner';
            const href = isPartner ? item.link : `/products/${item.slug}`;
            const badge = isPartner
                ? '<span class="badge bg-warning text-dark me-1">همکار</span>'
                : '';
            const stockText = isPartner
                ? ''
                : (Number(item.stock) <= 0 ? '<span class="text-danger small fw-normal">(ناموجود)</span>' : '');

            const primary = esc(item.image || '');
            const fb1 = esc(item.imageFallback || '');
            const fb2 = esc(item.imageSecondFallback || '');

            const media = primary
                ? `<img src="${primary}" alt="${esc(item.name)}" data-fallback="${fb1}" data-fallback2="${fb2}" onerror="if(!this.dataset.fb1&&this.dataset.fallback){this.dataset.fb1='1';this.src=this.dataset.fallback;}else if(!this.dataset.fb2&&this.dataset.fallback2){this.dataset.fb2='1';this.src=this.dataset.fallback2;}else{this.style.visibility='hidden';}">`
                : `<span style="width:40px;height:40px;flex:0 0 40px;display:inline-flex;align-items:center;justify-content:center;border-radius:.5rem;background:#e9ecef;color:#adb5bd;"><i class="bi bi-image"></i></span>`;

            return `
                <a href="${esc(href)}" class="suggestion-item">
                    ${media}
                    <div class="suggestion-info">
                        <div class="suggestion-name">${badge}${esc(item.name)}</div>
                        <div class="suggestion-price">
                            ${Number(item.price).toLocaleString('fa-IR')} تومان ${stockText}
                        </div>
                    </div>
                    <i class="bi bi-chevron-left text-muted"></i>
                </a>
            `;
        }).join('');

        box.style.display = 'block';
    }

    function fetchSuggestions() {
        const q = input.value.trim();
        if (q.length < 2) {
            hideSuggestions();
            return;
        }

        fetch(`/products/search/suggestions?q=${encodeURIComponent(q)}`, {
            headers: { 'Accept': 'application/json' }
        })
            .then(r => r.json())
            .then(data => {
                let items = data.suggestions || [];

                if (typeof window.getPartnerSuggestions === 'function') {
                    items = items.concat(window.getPartnerSuggestions(q));
                }

                renderSuggestions(items.slice(0, 8));
            })
            .catch(() => hideSuggestions());
    }

    input.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchSuggestions, 250);
    });

    input.addEventListener('focus', function () {
        if (input.value.trim().length >= 2) fetchSuggestions();
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('#searchForm')) hideSuggestions();
    });

    input.addEventListener('keydown', function (e) {
        const items = box.querySelectorAll('.suggestion-item');
        if (!items.length) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            activeIndex = Math.min(activeIndex + 1, items.length - 1);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            activeIndex = Math.max(activeIndex - 1, 0);
        } else if (e.key === 'Escape') {
            hideSuggestions();
            return;
        } else {
            return;
        }

        items.forEach((el, i) => el.classList.toggle('active', i === activeIndex));
        if (activeIndex >= 0) items[activeIndex].scrollIntoView({ block: 'nearest' });
    });
})();

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} shadow`;
    toast.style.cssText = 'position: fixed; top: 80px; right: 20px; z-index: 9999; min-width: 280px;';

    const icon = type === 'success'
        ? 'check-circle'
        : (type === 'danger' ? 'exclamation-circle' : 'info-circle');

    toast.innerHTML = `
        <i class="bi bi-${icon} me-2"></i>${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;

    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

window.showToast = showToast;

/* ===== افزودن به سبد خرید اصلی ===== */
function addToCart(productId, productName) {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (!csrfMeta) return;

    fetch(`/cart/add/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfMeta.content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ quantity: 1 })
    })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast('محصول به سبد اضافه شد');
                if (typeof window.setCartBadge === 'function') {
                    window.setCartBadge(data.totalCartCount);
                }
            } else {
                showToast(data.message || 'خطا', 'warning');
            }
        })
        .catch(() => showToast('خطا در ارتباط با سرور', 'danger'));
}

window.addToCart = addToCart;

document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-add-to-cart]');
    if (!btn) return;

    e.preventDefault();
    addToCart(btn.dataset.addToCart, btn.dataset.productName || '');
});

/* ===== علاقه‌مندی ===== */
document.addEventListener('click', function (e) {
    const btn = e.target.closest('.wishlist-btn');
    if (!btn) return;

    e.preventDefault();

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (!csrfMeta) return;

    const productId = btn.dataset.product;

    fetch(`/wishlist/${productId}/toggle`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfMeta.content,
            'Accept': 'application/json'
        }
    })
        .then(r => r.json())
        .then(data => {
            const icon = btn.querySelector('i');
            icon.className = data.in_wishlist
                ? 'bi bi-heart-fill text-danger'
                : 'bi bi-heart text-muted';

            showToast(data.in_wishlist ? 'به علاقه‌مندی اضافه شد' : 'از علاقه‌مندی حذف شد');
        })
        .catch(() => showToast('خطا در ثبت علاقه‌مندی', 'danger'));
});

/* ===== تغییر تصویر اصلی ===== */
document.addEventListener('click', function (e) {
    const thumb = e.target.closest('.thumbnail-image');
    if (!thumb) return;

    const main = document.getElementById('mainProductImage');
    if (!main) return;

    main.src = thumb.dataset.full || thumb.src;

    document.querySelectorAll('.thumbnail-image').forEach(el => {
        el.classList.remove('active');
    });

    thumb.classList.add('active');
});

/* ===== Chip واریانت ===== */
document.addEventListener('click', function (e) {
    const chip = e.target.closest('.variant-chip');
    if (!chip) return;

    const chips = document.querySelectorAll('.variant-chip');
    chips.forEach(c => c.classList.remove('active'));
    chip.classList.add('active');

    const selectedVariantId = document.getElementById('selectedVariantId');
    const quantityInput = document.getElementById('quantityInput');
    const addToCartBtn = document.getElementById('addToCartBtn');
    const btnText = document.getElementById('btnText');
    const stockMessage = document.getElementById('stockMessage');
    const infoBox = document.getElementById('variantInfoBox');
    const selName = document.getElementById('variantSelectedName');
    const selPrice = document.getElementById('variantSelectedPrice');
    const selStock = document.getElementById('variantSelectedStock');

    const stock = parseInt(chip.dataset.stock || 0, 10);
    const price = chip.dataset.price;
    const name = chip.dataset.name;

    if (selectedVariantId) selectedVariantId.value = chip.dataset.id;
    if (quantityInput) {
        quantityInput.max = stock;
        quantityInput.value = 1;
    }

    if (selName) selName.textContent = name;
    if (selPrice) selPrice.textContent = Number(price).toLocaleString('fa-IR') + ' تومان';
    if (selStock) {
        selStock.innerHTML = stock > 0
            ? '<span class="text-success">' + stock + ' عدد</span>'
            : '<span class="text-danger">ناموجود</span>';
    }
    if (infoBox) infoBox.style.display = 'block';

    if (addToCartBtn && btnText && stockMessage) {
        if (stock > 0) {
            addToCartBtn.disabled = false;
            addToCartBtn.classList.remove('btn-secondary');
            addToCartBtn.classList.add('btn-primary');
            btnText.textContent = 'افزودن به سبد خرید';
            stockMessage.className = 'mt-2 small fw-bold text-success';
            stockMessage.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>' + name + ' — موجود (' + stock + ' عدد)';
        } else {
            addToCartBtn.disabled = true;
            addToCartBtn.classList.remove('btn-primary');
            addToCartBtn.classList.add('btn-secondary');
            btnText.textContent = 'ناموجود';
            stockMessage.className = 'mt-2 small fw-bold text-danger';
            stockMessage.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>' + name + ' — ناموجود';
        }
    }
});

/* ===== پیش‌نمایش عکس پروفایل ===== */
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const preview = document.getElementById('avatarPreview');
            if (preview) preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

window.previewImage = previewImage;

/* ===== Carousel ===== */
const carouselState = {};

function getCarouselState(type) {
    if (!carouselState[type]) {
        carouselState[type] = {
            position: 0,
            autoPlay: null,
            isTransitioning: false
        };
    }
    return carouselState[type];
}

function getVisibleSlides() {
    if (window.innerWidth < 576) return 1;
    if (window.innerWidth < 768) return 2;
    if (window.innerWidth < 992) return 3;
    return 4;
}

function moveCarousel(type, direction) {
    const track = document.getElementById(`${type}-products-track`);
    if (!track) return;

    const state = getCarouselState(type);
    const slides = track.children;
    const totalSlides = slides.length;
    const visibleSlides = getVisibleSlides();
    const maxPosition = totalSlides - visibleSlides;

    if (maxPosition <= 0 || state.isTransitioning) return;

    state.isTransitioning = true;
    state.position += direction;

    if (state.position > maxPosition) state.position = 0;
    else if (state.position < 0) state.position = maxPosition;

    const slideWidth = 100 / visibleSlides;
    track.style.transform = `translateX(${state.position * slideWidth}%)`;

    setTimeout(() => {
        state.isTransitioning = false;
    }, 600);

    resetAutoPlay(type);
}

function startAutoPlay(type) {
    const state = getCarouselState(type);
    clearInterval(state.autoPlay);
    state.autoPlay = setInterval(() => moveCarousel(type, 1), 4000);
}

function resetAutoPlay(type) {
    clearInterval(getCarouselState(type).autoPlay);
    startAutoPlay(type);
}

document.addEventListener('click', function (e) {
    const btn = e.target.closest('.carousel-btn');
    if (!btn) return;

    e.preventDefault();
    moveCarousel(btn.dataset.carousel, parseInt(btn.dataset.dir, 10));
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.carousel-container').forEach(function (container) {
        const track = container.querySelector('.carousel-track');
        if (!track) return;

        const type = track.id.replace('-products-track', '');
        if (track.children.length > getVisibleSlides()) {
            startAutoPlay(type);
        }

        container.addEventListener('mouseenter', function () {
            clearInterval(getCarouselState(type).autoPlay);
        });

        container.addEventListener('mouseleave', function () {
            if (track.children.length > getVisibleSlides()) {
                startAutoPlay(type);
            }
        });
    });
});

/* ===== سبد محصولات همکار ===== */
function getPartnerCart() {
    try {
        const data = JSON.parse(sessionStorage.getItem('partner_cart') || '[]');
        return Array.isArray(data) ? data : [];
    } catch (e) {
        return [];
    }
}

function savePartnerCart(cart) {
    sessionStorage.setItem('partner_cart', JSON.stringify(cart));
}

function syncPartnerCartWithServer() {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (!csrfMeta) return Promise.resolve(null);

    const partnerCart = getPartnerCart();

    return fetch('/cart/partner/sync', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfMeta.content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ items: partnerCart })
    })
        .then(r => r.json())
        .then(data => {
            if (data.success && typeof window.setCartBadge === 'function') {
                window.setCartBadge(data.totalCartCount);
            }
            return data;
        })
        .catch(error => {
            console.error('خطا در sync:', error);
            return null;
        });
}

document.addEventListener('click', function (e) {
    const btn = e.target.closest('.add-partner-btn');
    if (!btn) return;

    e.preventDefault();

    const id = parseInt(btn.dataset.id, 10);
    if (!id) return;

    const partnerCart = getPartnerCart();
    const existingIndex = partnerCart.findIndex(item => Number(item.id) === id);

    const itemData = {
        id: id,
        title: btn.dataset.title || '',
        image: btn.dataset.image || '',
        price: parseFloat(btn.dataset.price || 0),
        price_toman: parseInt(btn.dataset.priceToman || 0, 10),
        category: btn.dataset.category || '',
        quantity: 1,
        external_link: btn.dataset.link || ''
    };

    if (existingIndex !== -1) {
        partnerCart[existingIndex].quantity += 1;
    } else {
        partnerCart.push(itemData);
    }

    savePartnerCart(partnerCart);
    showToast('محصول همکار به سبد اضافه شد');
    syncPartnerCartWithServer();
});