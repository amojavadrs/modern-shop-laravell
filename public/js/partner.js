(function () {
    const S = window.PARTNER_SETTINGS;
    if (!S || !S.enabled) return;

    const API = 'https://fakestoreapi.com/products';
    const RATE = Math.max(1, parseInt(S.price_rate || 50000, 10));
    const STORAGE_KEY = 'partner_products_v5';

    const CAT_MAP = {
        'electronics': 'الکترونیک',
        'jewelery': 'جواهرات',
        'jewelry': 'جواهرات',
        "men's clothing": 'پوشاک مردانه',
        "women's clothing": 'پوشاک زنانه'
    };

    let products = null;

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

    function fmt(n) {
        return Number(n || 0).toLocaleString('fa-IR');
    }

    function catLabel(category) {
        return CAT_MAP[category] || (category ? String(category).charAt(0).toUpperCase() + String(category).slice(1) : 'متفرقه');
    }

    function amazonUrls(rawImage) {
        const url = String(rawImage || '').trim();

        if (url.includes('m.media-amazon.com/images/I/')) {
            return { exact: url, base: '' };
        }

        const file = url.split('/').pop() || '';
        if (!file) return { exact: '', base: '' };

        const base = file.replace(/\.[^.]*$/, '');

        return {
            exact: 'https://m.media-amazon.com/images/I/' + file,
            base: 'https://m.media-amazon.com/images/I/' + base + '.jpg'
        };
    }

    function normalize(p) {
        const id = Number(p.id || 0);
        const price = Number(p.price || 0);
        const category = String(p.category || 'متفرقه').trim() || 'متفرقه';
        const rawImage = String(p.image || '').trim();
        const amz = amazonUrls(rawImage);

        return {
            id: id,
            title: String(p.title || '').trim(),
            description: String(p.description || '').trim(),
            category: category,
            category_label: catLabel(category),
            image: rawImage,
            imageFallback: amz.exact && amz.exact !== rawImage ? amz.exact : '',
            imageSecondFallback: amz.base && amz.base !== rawImage ? amz.base : '',
            safeImage: amz.exact || rawImage,
            price: price,
            price_toman: Math.round(price * RATE),
            external_link: 'https://fakestoreapi.com/products/' + id
        };
    }

    function isValidPartnerProduct(p) {
        return Boolean(
            p &&
            p.id &&
            p.image &&
            (p.imageFallback || p.safeImage)
        );
    }

    function readCache() {
        try {
            const raw = sessionStorage.getItem(STORAGE_KEY);
            if (!raw) return null;

            const parsed = JSON.parse(raw);
            const ttl = Math.max(1, parseInt(S.cache_minutes || 60, 10)) * 60 * 1000;

            if (!parsed || !Array.isArray(parsed.items) || !parsed.time) return null;
            if (Date.now() - Number(parsed.time) > ttl) return null;
            if (!parsed.items.every(isValidPartnerProduct)) return null;

            return parsed.items;
        } catch (e) {
            return null;
        }
    }

    function writeCache(items) {
        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify({
                time: Date.now(),
                items: items
            }));
        } catch (e) {}
    }

    function load() {
        if (products) return Promise.resolve(products);

        const cached = readCache();
        if (cached) {
            products = cached;
            return Promise.resolve(products);
        }

        return fetch(API, {
            headers: { 'Accept': 'application/json' },
            cache: 'no-store'
        })
            .then(r => {
                if (!r.ok) throw new Error('HTTP error');
                return r.json();
            })
            .then(arr => {
                products = Array.isArray(arr) ? arr.map(normalize) : [];
                writeCache(products);
                return products;
            })
            .catch(() => {
                products = [];
                return products;
            });
    }

    function applySettings(list) {
        let out = (list || []).filter(p => p && p.id && p.image);

        if (Array.isArray(S.hidden_products) && S.hidden_products.length) {
            out = out.filter(p => !S.hidden_products.includes(p.id));
        }

        if (S.display_mode === 'selected_categories' && Array.isArray(S.selected_categories) && S.selected_categories.length) {
            out = out.filter(p => S.selected_categories.includes(p.category));
        }

        if (S.display_mode === 'selected_products' && Array.isArray(S.selected_products) && S.selected_products.length) {
            out = out.filter(p => S.selected_products.includes(p.id));
        }

        return out;
    }

    function urlParams() {
        const u = new URLSearchParams(location.search);
        return {
            tab: u.get('tab') || 'internal',
            search: (u.get('search') || '').trim(),
            sort: u.get('sort') || '',
            category: u.get('category') || ''
        };
    }

    function filterList(list, params, useCategory) {
        let out = list.slice();

        const search = params.search ? params.search.toLowerCase() : '';
        if (search) {
            out = out.filter(p =>
                String(p.title || '').toLowerCase().includes(search) ||
                String(p.description || '').toLowerCase().includes(search) ||
                String(p.category_label || '').toLowerCase().includes(search)
            );
        }

        if (useCategory && params.category && !/^\d+$/.test(params.category)) {
            out = out.filter(p => p.category === params.category);
        }

        const sort = params.sort || S.sort || 'default';

        if (sort === 'price_asc') {
            out.sort((a, b) => a.price_toman - b.price_toman);
        } else if (sort === 'price_desc') {
            out.sort((a, b) => b.price_toman - a.price_toman);
        } else if (sort === 'name_asc') {
            out.sort((a, b) => String(a.title).localeCompare(String(b.title), 'fa'));
        } else if (S.display_mode === 'selected_products' && Array.isArray(S.selected_products) && S.selected_products.length) {
            out.sort((a, b) => S.selected_products.indexOf(a.id) - S.selected_products.indexOf(b.id));
        }

        return out;
    }

    function message(text, type = 'warning') {
        return `
            <div class="alert alert-${type} text-center mb-0">
                <i class="bi bi-exclamation-triangle me-1"></i>
                ${esc(text)}
            </div>
        `;
    }

    function partnerImg(p, className, extra = '') {
        const attrs = [];

        if (p.imageFallback) {
            attrs.push(`data-fallback="${esc(p.imageFallback)}"`);
        }

        if (p.imageSecondFallback) {
            attrs.push(`data-fallback2="${esc(p.imageSecondFallback)}"`);
        }

        if (p.imageFallback || p.imageSecondFallback) {
            attrs.push(`onerror="if (!this.dataset.fb1 && this.dataset.fallback) { this.dataset.fb1 = '1'; this.src = this.dataset.fallback; } else if (!this.dataset.fb2 && this.dataset.fallback2) { this.dataset.fb2 = '1'; this.src = this.dataset.fallback2; } else { this.style.visibility = 'hidden'; }"`);
        }

        return `
            <img
                src="${esc(p.image)}"
                class="${className}"
                alt="${esc(p.title)}"
                loading="lazy"
                ${extra}
                ${attrs.join(' ')}
            >
        `;
    }

    function addBtn(p, large = false) {
        const cls = large ? 'btn btn-warning btn-lg fw-bold add-partner-btn' : 'btn btn-warning w-100 btn-sm fw-bold add-partner-btn';
        const icon = large ? '<i class="bi bi-cart-plus me-2"></i>افزودن به سبد خرید' : '<i class="bi bi-cart-plus me-1"></i>افزودن به سبد';
        const imageForCart = p.safeImage || p.imageFallback || p.image;

        return `
            <button type="button" class="${cls}"
                data-id="${p.id}"
                data-title="${esc(p.title)}"
                data-image="${esc(imageForCart)}"
                data-price="${p.price}"
                data-price-toman="${p.price_toman}"
                data-category="${esc(p.category)}"
                data-link="${esc(p.external_link)}">
                ${icon}
            </button>
        `;
    }

    function gridCard(p) {
        return `
            <div class="card product-card partner-product-card shadow-sm border-warning border-2 position-relative">
                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2 z-3">
                    <i class="bi bi-shop-window me-1"></i>همکار
                </span>

                <a href="/partner-products/${p.id}" style="text-decoration:none;">
                    ${partnerImg(p, 'card-img-top')}
                    <div class="card-body">
                        <h6 class="card-title text-truncate mb-1 partner-title">
                            <span class="text-decoration-none fw-bold">${esc(p.title)}</span>
                        </h6>
                        <small class="text-muted text-truncate d-block">
                            <i class="bi bi-folder me-1"></i>${esc(p.category_label)}
                        </small>
                    </div>
                </a>

                <div class="card-footer">
                    <div class="fw-bold text-primary fs-5 mb-2">
                        ${fmt(p.price_toman)}
                        <small class="text-muted" style="font-size:.7rem">تومان</small>
                    </div>
                    ${addBtn(p)}
                </div>
            </div>
        `;
    }

    function slideCard(p) {
        return `
            <div class="carousel-slide">
                <div class="card h-100 shadow-sm product-card partner-product-card border-warning border-2 position-relative">
                    <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2 z-3">
                        <i class="bi bi-hand-thumbs-up me-1"></i>همکار
                    </span>

                    <a href="/partner-products/${p.id}" style="text-decoration:none;">
                        ${partnerImg(p, 'card-img-top')}
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title text-truncate partner-title fw-bold mb-2">${esc(p.title)}</h6>
                            <p class="text-muted small mb-0 text-truncate">دسته: ${esc(p.category_label)}</p>
                        </div>
                    </a>

                    <div class="card-footer bg-white border-0 pb-3 pt-0">
                        <div class="fw-bold text-primary fs-5 mb-2">${fmt(p.price_toman)} تومان</div>
                        ${addBtn(p)}
                    </div>
                </div>
            </div>
        `;
    }

    function detailHtml(p) {
        return `
            <div class="row g-5">
                <div class="col-md-6">
                    <div class="card border-warning shadow-sm position-relative">
                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 z-3">
                            <i class="bi bi-shop-window me-1"></i>فروشگاه همکار
                        </span>
                        ${partnerImg(p, 'card-img-top p-4', 'style="height:400px; object-fit:contain; background:#fff;"')}
                    </div>
                </div>

                <div class="col-md-6">
                    <h1 class="fw-bold mb-3">${esc(p.title)}</h1>

                    <p class="text-muted mb-3">
                        دسته‌بندی: <span class="badge bg-secondary">${esc(p.category_label)}</span>
                    </p>

                    <div class="mb-4 p-3 bg-light rounded">
                        <h2 class="text-primary fw-bold mb-1">${fmt(p.price_toman)} تومان</h2>
                        <small class="text-muted">قیمت با توجه به نرخ دلار امروز</small>
                    </div>

                    <div class="mb-4">
                        <h5 class="mb-3">توضیحات محصول:</h5>
                        <p class="text-muted lh-lg">${esc(p.description)}</p>
                    </div>

                    <div class="d-grid gap-3">
                        ${addBtn(p, true)}
                        <a href="${esc(p.external_link)}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-box-arrow-up-right me-2"></i>مشاهده در سایت اصلی همکار
                        </a>
                    </div>
                </div>
            </div>
        `;
    }

    function setCount(name, value) {
        const el = document.querySelector(`.tab-count[data-count="${name}"]`);
        if (el) el.textContent = fmt(value);
    }

    function renderHome(list) {
        const track = document.getElementById('partner-products-track');
        const msg = document.getElementById('partnerHomeMessage');
        const carousel = document.getElementById('partner-carousel');
        if (!track) return;

        const items = applySettings(list).slice(0, Math.max(1, parseInt(S.home_limit || 12, 10)));

        if (!items.length) {
            if (msg) msg.innerHTML = message('در حال حاضر محصولات همکار از API دریافت نشد. اتصال اینترنت مرورگر را بررسی کنید.');
            if (carousel) carousel.style.display = 'none';
            return;
        }

        track.innerHTML = items.map(slideCard).join('');

        if (msg) msg.style.display = 'none';
        if (carousel) carousel.style.display = '';

        if (typeof startAutoPlay === 'function' && typeof getVisibleSlides === 'function') {
            if (track.children.length > getVisibleSlides()) {
                startAutoPlay('partner');
            }
        }
    }

    function renderProducts(list) {
        const params = urlParams();
        const visible = applySettings(list);

        setCount('partner', visible.length);

        const internalEl = document.querySelector('.tab-count[data-count="internal"]');
        const internal = internalEl ? (parseInt(String(internalEl.textContent).replace(/[^\d]/g, ''), 10) || 0) : 0;
        setCount('all', internal + visible.length);

        const partnerGrid = document.getElementById('partnerGrid');
        if (partnerGrid) {
            const items = filterList(visible, params, true);
            const loader = document.getElementById('partnerLoader');
            const countLabel = document.getElementById('resultCountLabel');

            if (loader) loader.style.display = 'none';
            if (countLabel) countLabel.innerHTML = `<i class="bi bi-list-ul me-1"></i>${fmt(items.length)} محصول`;

            partnerGrid.innerHTML = items.length
                ? items.map(gridCard).join('')
                : message('محصول همکاری با این فیلترها یافت نشد.');
        }

        const allGrid = document.getElementById('partnerAllGrid');
        const allSection = document.getElementById('partnerAllSection');

        if (allGrid && allSection) {
            const categoryIsInternal = /^\d+$/.test(params.category);

            if (params.tab === 'all' && !categoryIsInternal) {
                const items = filterList(visible, params, false);

                if (items.length) {
                    allGrid.innerHTML = items.map(gridCard).join('');
                    allSection.style.display = '';
                } else {
                    allSection.style.display = 'none';
                    allGrid.innerHTML = '';
                }
            } else {
                allSection.style.display = 'none';
                allGrid.innerHTML = '';
            }
        }
    }

    function renderDetail(list) {
        const box = document.getElementById('partnerDetail');
        if (!box) return;

        const id = Number(window.PARTNER_ID || 0);
        const product = applySettings(list).find(p => p.id === id);

        if (!product) {
            box.innerHTML = message('محصول همکار در دسترس نیست یا توسط مدیر مخفی شده است.');
            return;
        }

        box.innerHTML = detailHtml(product);
    }

    window.getPartnerSuggestions = function (term) {
        if (!products) return [];

        const t = String(term || '').trim().toLowerCase();
        if (t.length < 2) return [];

        return applySettings(products)
            .filter(p =>
                String(p.title || '').toLowerCase().includes(t) ||
                String(p.description || '').toLowerCase().includes(t) ||
                String(p.category_label || '').toLowerCase().includes(t)
            )
            .slice(0, 4)
            .map(p => ({
                type: 'partner',
                id: p.id,
                name: p.title,
                link: '/partner-products/' + p.id,
                price: p.price_toman,
                image: p.safeImage || p.imageFallback || p.image,
                imageFallback: p.imageSecondFallback || '',
                imageSecondFallback: '',
                category: p.category_label
            }));
    };

    document.addEventListener('DOMContentLoaded', function () {
        load().then(list => {
            renderHome(list);
            renderProducts(list);
            renderDetail(list);

            const searchInput = document.getElementById('searchInput');
            if (searchInput && searchInput.value.trim().length >= 2) {
                searchInput.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });
    });
})();