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
    var t = document.documentElement.getAttribute('data-bs-theme') || 'light';
    document.querySelectorAll('.theme-toggle i').forEach(function (i) {
        i.className = 'bi ' + (t === 'dark' ? 'bi-sun-fill' : 'bi-moon-stars-fill');
    });
});

/* ===== نوتیفیکیشن‌های امن پنل ===== */
(function () {
    let lastAdminUnread = 0;
    let lastOrdersCount = 0;
    let supportFailures = 0;
    let orderFailures = 0;
    let pollingStarted = false;
    let intervalId = null;

    function routesReady() {
        return window.ADMIN_ROUTES &&
            window.ADMIN_ROUTES.supportUnreadCount &&
            window.ADMIN_ROUTES.ordersNewCount;
    }

    function showAdminToast(msg) {
        const toast = document.createElement('div');
        toast.className = 'alert alert-info shadow position-fixed';
        toast.style.cssText = 'top: 20px; left: 20px; z-index: 2000; min-width: 260px;';
        toast.innerHTML = '<i class="bi bi-chat-dots-fill me-2"></i>' + msg;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    }

    function playAdminSound() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.value = 880;
            gain.gain.setValueAtTime(0.1, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.5);
            osc.start();
            osc.stop(ctx.currentTime + 0.5);
        } catch (e) {}
    }

    function showOrderToast(count) {
        const toast = document.createElement('div');
        toast.className = 'alert alert-success shadow position-fixed';
        toast.style.cssText = 'top: 70px; left: 20px; z-index: 2000; min-width: 280px; animation: slideInLeft .3s ease;';
        toast.innerHTML = `
            <div class="d-flex align-items-center gap-2">
                <div class="bg-white text-success rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                    <i class="bi bi-bag-check-fill fs-4"></i>
                </div>
                <div>
                    <div class="fw-bold">سفارش جدید!</div>
                    <div class="small">${count} سفارش جدید منتظر بررسی است</div>
                </div>
            </div>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 6000);
    }

    function playOrderSound() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.setValueAtTime(659, ctx.currentTime);
            osc.frequency.setValueAtTime(880, ctx.currentTime + 0.15);
            gain.gain.setValueAtTime(0.12, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.6);
            osc.start();
            osc.stop(ctx.currentTime + 0.6);
        } catch (e) {}
    }

    function stopPolling() {
        if (intervalId) {
            clearInterval(intervalId);
            intervalId = null;
        }
        pollingStarted = false;
    }

    function checkFailures() {
        if (supportFailures >= 3 || orderFailures >= 3) {
            stopPolling();
        }
    }

    function updateAdminBadge() {
        if (!routesReady()) return;

        fetch(window.ADMIN_ROUTES.supportUnreadCount, { headers: { 'Accept': 'application/json' } })
            .then(r => {
                if (!r.ok) throw new Error('HTTP error');
                return r.json();
            })
            .then(data => {
                supportFailures = 0;

                const badge = document.getElementById('adminSupportBadge');
                if (badge) {
                    badge.textContent = data.unread;
                    badge.style.display = data.unread > 0 ? 'inline-block' : 'none';
                }

                if (data.unread > lastAdminUnread) {
                    showAdminToast('پیام پشتیبانی جدید دریافت شد');
                    playAdminSound();
                }

                lastAdminUnread = data.unread;
            })
            .catch(() => {
                supportFailures++;
                checkFailures();
            });
    }

    function updateOrdersBadge() {
        if (!routesReady()) return;

        fetch(window.ADMIN_ROUTES.ordersNewCount, { headers: { 'Accept': 'application/json' } })
            .then(r => {
                if (!r.ok) throw new Error('HTTP error');
                return r.json();
            })
            .then(data => {
                orderFailures = 0;

                const badge = document.getElementById('adminOrdersBadge');
                if (!badge) return;

                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }

                if (data.count > lastOrdersCount && lastOrdersCount !== 0) {
                    showOrderToast(data.count - lastOrdersCount);
                    playOrderSound();
                }

                lastOrdersCount = data.count;
            })
            .catch(() => {
                orderFailures++;
                checkFailures();
            });
    }

    function poll() {
        if (document.hidden) return;
        updateAdminBadge();
        updateOrdersBadge();
    }

    function startPolling() {
        if (!routesReady() || pollingStarted) return;

        pollingStarted = true;
        supportFailures = 0;
        orderFailures = 0;

        poll();
        intervalId = setInterval(poll, 8000);
    }

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) startPolling();
    });

    window.addEventListener('focus', function () {
        startPolling();
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startPolling);
    } else {
        startPolling();
    }
})();

/* ===== تقویم شمسی ===== */
(function () {
    function toJalali(gy, gm, gd) {
        var g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        var jy, jm, jd, gy2, days;
        gy2 = (gm > 2) ? (gy + 1) : gy;
        days = 355666 + (365 * gy2) + ~~((gy2 + 3) / 4) - ~~((gy2 + 99) / 100) + ~~((gy2 + 399) / 400) + gd + g_d_m[gm - 1];
        jy = -1595 + (33 * ~~(days / 12053));
        days %= 12053;
        jy += 4 * ~~(days / 1461);
        days %= 1461;
        if (days > 365) {
            jy += ~~((days - 1) / 365);
            days = (days - 1) % 365;
        }
        if (days < 186) {
            jm = 1 + ~~(days / 31);
            jd = 1 + (days % 31);
        } else {
            jm = 7 + ~~((days - 186) / 30);
            jd = 1 + ((days - 186) % 30);
        }
        return [jy, jm, jd];
    }

    function toGregorian(jy, jm, jd) {
        var breaks = [-61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210, 1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178];
        var bl = breaks.length, gy = jy + 621, leap = -14, jp = breaks[0], jump, i, n, l;
        for (i = 1; i < bl; i++) {
            var jm_b = breaks[i];
            jump = jm_b - jp;
            if (jy < jm_b) break;
            leap += ~~(jump / 33) * 8 + ~~((jump % 33) / 4);
            jp = jm_b;
        }
        n = jy - jp;
        leap += ~~(n / 33) * 8 + ~~(((n % 33) + 3) / 4);
        if (((jump % 33) === 4) && ((jump - n) === 4)) leap += 1;
        var leap_g = ~~(gy / 4) - ~~((~~(gy / 100) + 1) * 3 / 4) - 150;
        var march = 20 + leap - leap_g;
        if ((jump - n) < 6) n = n - jump + ~~((jump + 4) / 33) * 33;
        l = ((((n + 1) % 33) - 1) % 4);
        if (l === -1) l = 4;
        var jdn = march + jd + (jm <= 7 ? (jm - 1) * 31 : (jm <= 12 ? 186 + (jm - 8) * 30 : 0));
        var k = 4 * jdn + 139361631;
        k = k + ~~(~~(4 * jdn + 83977) / 146097) * 3 / 4 * 4 - 3908;
        var i2 = ~~(k % 1461 / 4) * 5 + 308;
        return [~~(k / 1461) - 100100 + ~~(8 - ~~(i2 / 153) / 12) / 6, ~~(i2 / 153) % 12 + 1, ~~(i2 % 153 / 5) + 1];
    }

    function jalDaysInMonth(jy, jm) {
        if (jm <= 6) return 31;
        if (jm <= 11) return 30;
        var breaks = [-61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210, 1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178];
        var bl = breaks.length, gy = jy + 621, leap = -14, jp = breaks[0], jump, i, n, l;
        for (i = 1; i < bl; i++) {
            var jm_b = breaks[i];
            jump = jm_b - jp;
            if (jy < jm_b) break;
            leap += ~~(jump / 33) * 8 + ~~((jump % 33) / 4);
            jp = jm_b;
        }
        n = jy - jp;
        leap += ~~(n / 33) * 8 + ~~(((n % 33) + 3) / 4);
        if (((jump % 33) === 4) && ((jump - n) === 4)) leap += 1;
        var leap_g = ~~(gy / 4) - ~~((~~(gy / 100) + 1) * 3 / 4) - 150;
        var march = 20 + leap - leap_g;
        if ((jump - n) < 6) n = n - jump + ~~((jump + 4) / 33) * 33;
        l = ((((n + 1) % 33) - 1) % 4);
        if (l === -1) l = 4;
        return (l === 0) ? 30 : 29;
    }

    var FA_M = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];
    var FA_W = ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'];

        function fa(n) {
        return String(n).replace(/[0-9]/g, function (d) {
            return '۰۱۲۳۴۵۶۷۸۹'[+d];
        });
    }

    function pad(n) {
        n = String(n);
        return n.length < 2 ? '0' + n : n;
    }

    function parseVal(v) {
        if (!v) return null;
        var m = String(v).trim().match(/^(\d{4})\/(\d{1,2})\/(\d{1,2})(?:\s+(\d{1,2}):(\d{1,2}))?$/);
        if (!m) return null;
        return { jy: +m[1], jm: +m[2], jd: +m[3], hh: +(m[4] || 0), mm: +(m[5] || 0) };
    }

    function fmtVal(v) {
        return v.jy + '/' + pad(v.jm) + '/' + pad(v.jd) + ' ' + pad(v.hh) + ':' + pad(v.mm);
    }

    function todayJ() {
        var d = new Date();
        try {
            var parts = new Intl.DateTimeFormat('en-US-u-ca-persian', {
                year: 'numeric', month: 'numeric', day: 'numeric'
            }).formatToParts(d);
            var y = 0, m = 1, day = 1;
            parts.forEach(function (p) {
                if (p.type === 'year') y = parseInt(p.value.replace(/[^0-9]/g, ''));
                if (p.type === 'month') m = parseInt(p.value);
                if (p.type === 'day') day = parseInt(p.value);
            });
            return { jy: y, jm: m, jd: day, hh: d.getHours(), mm: d.getMinutes() };
        } catch (e) {
            var j = toJalali(d.getFullYear(), d.getMonth() + 1, d.getDate());
            return { jy: j[0], jm: j[1], jd: j[2], hh: d.getHours(), mm: d.getMinutes() };
        }
    }

    function PDP(input) {
        this.input = input;
        this.value = parseVal(input.value) || todayJ();
        this.view = { jy: this.value.jy, jm: this.value.jm, mode: 'days' };
        this.build();
        this.bind();
    }

    PDP.prototype.build = function () {
        this.popup = document.createElement('div');
        this.popup.className = 'pdp-popup';
        this.popup.innerHTML = '<div class="pdp-header"><button type="button" data-nav="-1">&#8249;</button><span class="pdp-title"></span><button type="button" data-nav="1">&#8250;</button></div><div class="pdp-body"></div><div class="pdp-footer"><div class="pdp-time"><label>ساعت</label><input type="number" min="0" max="23" class="pdp-hh"><span>:</span><label>دقیقه</label><input type="number" min="0" max="59" class="pdp-mm"></div><div class="pdp-actions"><button type="button" class="pdp-btn-clear">حذف تاریخ</button><button type="button" class="pdp-btn-today">امروز</button><button type="button" class="pdp-btn-ok">تأیید</button></div></div>';
        document.body.appendChild(this.popup);
        this.overlay = document.createElement('div');
        this.overlay.className = 'pdp-overlay';
        document.body.appendChild(this.overlay);
    };

    PDP.prototype.bind = function () {
        var s = this;
        this.input.addEventListener('click', function () { s.open(); });
        var tg = this.input.closest('.input-group') ? this.input.closest('.input-group').querySelector('.persian-date-toggle') : null;
        if (tg) tg.addEventListener('click', function () { s.open(); });
        this.overlay.addEventListener('click', function () { s.close(); });
        this.popup.querySelector('[data-nav="-1"]').addEventListener('click', function () { s.nav(-1); });
        this.popup.querySelector('[data-nav="1"]').addEventListener('click', function () { s.nav(1); });
        this.popup.querySelector('.pdp-title').addEventListener('click', function () {
            s.view.mode = s.view.mode === 'days' ? 'months' : (s.view.mode === 'months' ? 'years' : 'days');
            s.render();
        });
        this.popup.querySelector('.pdp-btn-ok').addEventListener('click', function () { s.input.value = fmtVal(s.value); s.close(); });
        this.popup.querySelector('.pdp-btn-today').addEventListener('click', function () {
            s.value = todayJ();
            s.view = { jy: s.value.jy, jm: s.value.jm, mode: 'days' };
            s.render();
        });
        this.popup.querySelector('.pdp-btn-clear').addEventListener('click', function () { s.input.value = ''; s.close(); });
        this.popup.querySelector('.pdp-hh').addEventListener('change', function (e) { s.value.hh = Math.min(23, Math.max(0, +e.target.value || 0)); });
        this.popup.querySelector('.pdp-mm').addEventListener('change', function (e) { s.value.mm = Math.min(59, Math.max(0, +e.target.value || 0)); });
    };

    PDP.prototype.open = function () {
        this.value = parseVal(this.input.value) || this.value || todayJ();
        this.view = { jy: this.value.jy, jm: this.value.jm, mode: 'days' };
        this.render();
        var r = this.input.getBoundingClientRect();
        this.popup.style.display = 'block';
        this.overlay.style.display = 'block';
        var top = r.bottom + window.scrollY + 6;
        var left = r.left + window.scrollX;
        if (left + 300 > window.innerWidth) left = window.innerWidth - 310;
        this.popup.style.top = top + 'px';
        this.popup.style.left = Math.max(6, left) + 'px';
    };

    PDP.prototype.close = function () {
        this.popup.style.display = 'none';
        this.overlay.style.display = 'none';
    };

    PDP.prototype.nav = function (d) {
        if (this.view.mode === 'days') {
            this.view.jm += d;
            if (this.view.jm > 12) { this.view.jm = 1; this.view.jy++; }
            if (this.view.jm < 1) { this.view.jm = 12; this.view.jy--; }
        } else if (this.view.mode === 'months') {
            this.view.jy += d;
        } else {
            this.view.jy += d * 12;
        }
        this.render();
    };

    PDP.prototype.render = function () {
        var s = this, title = this.popup.querySelector('.pdp-title'), body = this.popup.querySelector('.pdp-body');
        this.popup.querySelector('.pdp-hh').value = pad(this.value.hh);
        this.popup.querySelector('.pdp-mm').value = pad(this.value.mm);

        if (this.view.mode === 'days') {
            title.textContent = FA_M[this.view.jm - 1] + ' ' + fa(this.view.jy);
            body.innerHTML = '<div class="pdp-weekdays">' + FA_W.map(function (w) { return '<span>' + w + '</span>'; }).join('') + '</div><div class="pdp-days"></div>';
            var grid = body.querySelector('.pdp-days');

            var g = toGregorian(this.view.jy, this.view.jm, 1);
            var dow = (new Date(g[0], g[1] - 1, g[2]).getDay() + 1) % 7;

            var days = jalDaysInMonth(this.view.jy, this.view.jm);
            var t = todayJ();

            for (var i = 0; i < dow; i++) grid.insertAdjacentHTML('beforeend', '<button class="empty" tabindex="-1"></button>');

            for (var d = 1; d <= days; d++) {
                var sel = (this.value.jy === this.view.jy && this.value.jm === this.view.jm && this.value.jd === d) ? 'selected ' : '';
                var td = (t.jy === this.view.jy && t.jm === this.view.jm && t.jd === d) ? 'today' : '';
                grid.insertAdjacentHTML('beforeend', '<button type="button" data-day="' + d + '" class="' + sel + td + '">' + fa(d) + '</button>');
            }

            grid.querySelectorAll('button[data-day]').forEach(function (b) {
                b.addEventListener('click', function () {
                    s.value.jd = +b.dataset.day;
                    s.value.jy = s.view.jy;
                    s.value.jm = s.view.jm;
                    s.render();
                });
            });
        } else if (this.view.mode === 'months') {
            title.textContent = fa(this.view.jy);
            body.innerHTML = '<div class="pdp-view-months">' + FA_M.map(function (m, idx) {
                return '<button type="button" data-m="' + (idx + 1) + '" class="' + ((s.value.jm === idx + 1 && s.value.jy === s.view.jy) ? 'selected' : '') + '">' + m + '</button>';
            }).join('') + '</div>';
            body.querySelectorAll('button[data-m]').forEach(function (b) {
                b.addEventListener('click', function () { s.view.jm = +b.dataset.m; s.view.mode = 'days'; s.render(); });
            });
        } else {
            var st = this.view.jy - 6;
            body.innerHTML = '<div class="pdp-view-years">' + Array.from({ length: 12 }, function (_, i) { return st + i; }).map(function (y) {
                return '<button type="button" data-y="' + y + '" class="' + (s.value.jy === y ? 'selected' : '') + '">' + fa(y) + '</button>';
            }).join('') + '</div>';
            body.querySelectorAll('button[data-y]').forEach(function (b) {
                b.addEventListener('click', function () { s.view.jy = +b.dataset.y; s.view.mode = 'months'; s.render(); });
            });
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.persian-date').forEach(function (el) {
            if (!el._pdp) el._pdp = new PDP(el);
        });
    });
})();

/* ===== نمودارهای داشبورد ===== */
(function () {
    let initialized = false;

    function initDashboardCharts() {
        if (initialized) return;
        if (typeof Chart === 'undefined') return;
        if (typeof window.DASHBOARD_DATA === 'undefined') return;

        const salesEl = document.getElementById('salesChart');
        const statusEl = document.getElementById('statusChart');

        if (!salesEl && !statusEl) return;

        initialized = true;

        const data = window.DASHBOARD_DATA;
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const textColor = isDark ? '#dee2e6' : '#212529';
        const gridColor = isDark ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.05)';
        const borderColor = isDark ? '#343a40' : '#fff';

        Chart.defaults.font.family = 'Vazirmatn';
        Chart.defaults.color = textColor;

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: { family: 'Vazirmatn', size: 12 },
                        padding: 15,
                        color: textColor
                    }
                }
            }
        };

        if (salesEl) {
            const oldSales = Chart.getChart(salesEl);
            if (oldSales) oldSales.destroy();

            new Chart(salesEl.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: data.salesLabels || [],
                    datasets: [{
                        label: 'کالای فعال (عدد)',
                        data: data.salesData || [],
                        backgroundColor: 'rgba(25, 135, 84, 0.7)',
                        borderColor: 'rgba(25, 135, 84, 1)',
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false
                    }]
                },
                options: {
                    ...commonOptions,
                    plugins: {
                        ...commonOptions.plugins,
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                stepSize: 1,
                                color: textColor,
                                font: { family: 'Vazirmatn' },
                                callback: function (value) {
                                    return Number(value).toLocaleString('fa-IR');
                                }
                            },
                            grid: { color: gridColor }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: textColor, font: { family: 'Vazirmatn' } }
                        }
                    }
                }
            });
        }

        if (statusEl) {
            const oldStatus = Chart.getChart(statusEl);
            if (oldStatus) oldStatus.destroy();

            new Chart(statusEl.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: data.statusLabels || [],
                    datasets: [{
                        data: data.statusData || [],
                        backgroundColor: [
                            'rgba(255, 193, 7, 0.8)',
                            'rgba(13, 202, 240, 0.8)',
                            'rgba(13, 110, 253, 0.8)',
                            'rgba(25, 135, 84, 0.8)',
                            'rgba(220, 53, 69, 0.8)'
                        ],
                        borderColor: borderColor,
                        borderWidth: 3,
                        hoverOffset: 10
                    }]
                },
                options: {
                    ...commonOptions,
                    cutout: '60%',
                    plugins: {
                        ...commonOptions.plugins,
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { family: 'Vazirmatn', size: 11 },
                                padding: 10,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                color: textColor
                            }
                        }
                    }
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDashboardCharts);
    } else {
        initDashboardCharts();
    }
})();

/* ===== مدیریت واریانت‌های محصول ===== */
(function () {
    if (!document.getElementById('variantsTable')) return;

    let variantIndex = 0;

    const existingRows = document.querySelectorAll('#variantsBody tr');
    if (existingRows.length > 0) {
        variantIndex = existingRows.length;
    }

    function syncMainStock() {
        const stockInput = document.getElementById('mainStockInput');
        const helpText = document.getElementById('stockHelpText');
        if (!stockInput) return;

        const rows = Array.from(document.querySelectorAll('#variantsBody tr')).filter(tr => {
            const nameInput = tr.querySelector('input[name$="[name]"]');
            return nameInput && nameInput.value.trim() !== '';
        });

        if (rows.length === 0) {
            stockInput.readOnly = false;
            stockInput.classList.remove('bg-light', 'text-muted');
            if (helpText) {
                helpText.textContent = 'موجودی انبار را دستی وارد کنید.';
            }
            return;
        }

        let total = 0;
        rows.forEach(tr => {
            const stockInputRow = tr.querySelector('input[name$="[stock]"]');
            if (stockInputRow) {
                total += parseInt(stockInputRow.value || 0, 10);
            }
        });

        stockInput.value = total;
        stockInput.readOnly = true;
        stockInput.classList.add('bg-light');

        if (helpText) {
            helpText.innerHTML = '<span class="text-primary fw-bold">حالت واریانت فعال است.</span> موجودی اصلی = مجموع موجودی واریانت‌ها. برای تغییر موجودی، مقادیر واریانت‌ها را ویرایش کنید.';
        }
    }

    window.addVariantRow = function () {
        const tbody = document.getElementById('variantsBody');
        if (!tbody) return;

        const row = document.createElement('tr');
        row.innerHTML = `
            <td><input type="text" name="variants[${variantIndex}][name]" class="form-control form-control-sm" placeholder="مثال: قرمز - سایز L" required></td>
            <td><input type="text" name="variants[${variantIndex}][color]" class="form-control form-control-sm" placeholder="قرمز"></td>
            <td><input type="text" name="variants[${variantIndex}][size]" class="form-control form-control-sm" placeholder="L"></td>
            <td><input type="number" name="variants[${variantIndex}][price]" class="form-control form-control-sm" placeholder="خالی = قیمت اصلی"></td>
            <td><input type="number" name="variants[${variantIndex}][stock]" class="form-control form-control-sm" value="0" min="0" required></td>
            <td><input type="text" name="variants[${variantIndex}][sku]" class="form-control form-control-sm" placeholder="اختیاری"></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('tr').remove(); syncMainStock();">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        tbody.appendChild(row);
        variantIndex++;
        syncMainStock();
    };

    window.syncMainStock = syncMainStock;

    document.addEventListener('input', function (e) {
        if (e.target.closest('#variantsBody')) {
            syncMainStock();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        syncMainStock();
    });
})();

/* ===== تنظیمات فروشگاه همکار در پنل ادمین ===== */
(function () {
    const modeSelect = document.getElementById('partnerDisplayMode');
    if (!modeSelect) return;

    function syncPartnerMode() {
        document.querySelectorAll('.partner-selection').forEach(function (el) {
            el.classList.toggle('d-none', el.dataset.mode !== modeSelect.value);
        });
    }

    modeSelect.addEventListener('change', syncPartnerMode);
    document.addEventListener('DOMContentLoaded', syncPartnerMode);
    syncPartnerMode();
})();