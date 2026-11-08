<style>
.pdp-overlay { position: fixed; inset: 0; z-index: 1050; display: none; }
.pdp-popup {
    position: absolute; z-index: 1051; background: #fff; border: 1px solid #e5e7eb;
    border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,.15); width: 300px;
    font-family: 'Vazirmatn', sans-serif; display: none; overflow: hidden;
}
.pdp-header { display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; background: #4F46E5; color: #fff; }
.pdp-header button { background: none; border: none; color: #fff; font-size: 1.1rem; cursor: pointer; padding: 2px 8px; border-radius: 6px; }
.pdp-header button:hover { background: rgba(255,255,255,.2); }
.pdp-title { font-weight: 700; cursor: pointer; user-select: none; }
.pdp-title:hover { text-decoration: underline; }
.pdp-weekdays, .pdp-days { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; padding: 8px; }
.pdp-weekdays span { text-align: center; font-size: .75rem; color: #6b7280; font-weight: 600; padding: 4px 0; }
.pdp-days button {
    aspect-ratio: 1; border: none; background: none; border-radius: 8px; cursor: pointer;
    font-size: .875rem; color: #1f2937; transition: all .15s;
}
.pdp-days button:hover { background: #eef2ff; }
.pdp-days button.empty { visibility: hidden; cursor: default; }
.pdp-days button.today { border: 1px solid #4F46E5; }
.pdp-days button.selected { background: #4F46E5; color: #fff; font-weight: 700; }
.pdp-footer { border-top: 1px solid #e5e7eb; padding: 10px 12px; background: #f9fafb; }
.pdp-time { display: flex; align-items: center; justify-content: center; gap: 6px; margin-bottom: 8px; }
.pdp-time label { font-size: .8rem; color: #6b7280; }
.pdp-time input { width: 52px; text-align: center; border: 1px solid #d1d5db; border-radius: 6px; padding: 4px; font-size: .875rem; }
.pdp-actions { display: flex; gap: 6px; }
.pdp-actions button { flex: 1; border: none; border-radius: 6px; padding: 6px; font-size: .8rem; font-weight: 600; cursor: pointer; }
.pdp-btn-clear { background: #fee2e2; color: #991b1b; }
.pdp-btn-today { background: #e0e7ff; color: #3730a3; }
.pdp-btn-ok { background: #4F46E5; color: #fff; }
.pdp-btn-clear:hover { background: #fecaca; }
.pdp-btn-today:hover { background: #c7d2fe; }
.pdp-btn-ok:hover { background: #4338ca; }
.pdp-view-months, .pdp-view-years { display: grid; grid-template-columns: repeat(4, 1fr); gap: 4px; padding: 8px; max-height: 220px; overflow-y: auto; }
.pdp-view-months button, .pdp-view-years button { border: none; background: none; padding: 8px 4px; border-radius: 6px; cursor: pointer; font-size: .85rem; }
.pdp-view-months button:hover, .pdp-view-years button:hover { background: #eef2ff; }
.pdp-view-months button.selected, .pdp-view-years button.selected { background: #4F46E5; color: #fff; }
</style>

<script src="https://cdn.jsdelivr.net/npm/jalaali-js@1.2.7/dist/jalaali.min.js"></script>
<script>
(function () {
    const FA_MONTHS = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'];
    const FA_WEEKDAYS = ['ش','ی','د','۳','۴','۵','ج'];
    const faNum = n => String(n).replace(/\d/g, d => '۰۱۳۴۵۷۸۹'[d]);
    const pad = n => String(n).padStart(2, '0');

    function parseValue(val) {
        if (!val) return null;
        const m = String(val).trim().match(/^(\d{4})\/(\d{1,2})\/(\d{1,2})(?:\s+(\d{1,2}):(\d{1,2}))?$/);
        if (!m) return null;
        return { jy: +m[1], jm: +m[2], jd: +m[3], hh: +(m[4] || 0), mm: +(m[5] || 0) };
    }
    function formatValue(v) {
        return `${v.jy}/${pad(v.jm)}/${pad(v.jd)} ${pad(v.hh)}:${pad(v.mm)}`;
    }
    function todayJalali() {
        const d = new Date();
        const j = jalaali.toJalaali(d.getFullYear(), d.getMonth() + 1, d.getDate());
        return { jy: j.jy, jm: j.jm, jd: j.jd, hh: d.getHours(), mm: d.getMinutes() };
    }

    class PersianDatepicker {
        constructor(input) {
            this.input = input;
            this.value = parseValue(input.value) || todayJalali();
            this.view = { jy: this.value.jy, jm: this.value.jm, mode: 'days' };
            this.build();
            this.bind();
        }
        build() {
            this.popup = document.createElement('div');
            this.popup.className = 'pdp-popup';
            this.popup.innerHTML = `
                <div class="pdp-header">
                    <button type="button" data-nav="-1">&#8250;</button>
                    <span class="pdp-title"></span>
                    <button type="button" data-nav="1">&#8249;</button>
                </div>
                <div class="pdp-body"></div>
                <div class="pdp-footer">
                    <div class="pdp-time">
                        <label>ساعت</label><input type="number" min="0" max="23" class="pdp-hh">
                        <span>:</span>
                        <label>دقیقه</label><input type="number" min="0" max="59" class="pdp-mm">
                    </div>
                    <div class="pdp-actions">
                        <button type="button" class="pdp-btn-clear">حذف</button>
                        <button type="button" class="pdp-btn-today">امروز</button>
                        <button type="button" class="pdp-btn-ok">تأیید</button>
                    </div>
                </div>`;
            document.body.appendChild(this.popup);
            this.overlay = document.createElement('div');
            this.overlay.className = 'pdp-overlay';
            document.body.appendChild(this.overlay);
        }
        bind() {
            this.input.addEventListener('click', () => this.open());
            const toggle = this.input.closest('.input-group')?.querySelector('.persian-date-toggle');
            if (toggle) toggle.addEventListener('click', () => this.open());
            this.overlay.addEventListener('click', () => this.close());
            this.popup.querySelector('[data-nav="-1"]').addEventListener('click', () => this.nav(-1));
            this.popup.querySelector('[data-nav="1"]').addEventListener('click', () => this.nav(1));
            this.popup.querySelector('.pdp-title').addEventListener('click', () => this.toggleMode());
            this.popup.querySelector('.pdp-btn-ok').addEventListener('click', () => this.confirm());
            this.popup.querySelector('.pdp-btn-today').addEventListener('click', () => { this.value = todayJalali(); this.view = { jy: this.value.jy, jm: this.value.jm, mode: 'days' }; this.render(); });
            this.popup.querySelector('.pdp-btn-clear').addEventListener('click', () => { this.input.value = ''; this.close(); });
            this.popup.querySelector('.pdp-hh').addEventListener('change', e => { this.value.hh = Math.min(23, Math.max(0, +e.target.value || 0)); });
            this.popup.querySelector('.pdp-mm').addEventListener('change', e => { this.value.mm = Math.min(59, Math.max(0, +e.target.value || 0)); });
        }
        open() {
            this.value = parseValue(this.input.value) || this.value || todayJalali();
            this.view = { jy: this.value.jy, jm: this.value.jm, mode: 'days' };
            this.render();
            const r = this.input.getBoundingClientRect();
            this.popup.style.display = 'block';
            this.overlay.style.display = 'block';
            let top = r.bottom + window.scrollY + 6;
            let left = r.left + window.scrollX;
            if (left + 300 > window.innerWidth) left = window.innerWidth - 310;
            this.popup.style.top = top + 'px';
            this.popup.style.left = Math.max(6, left) + 'px';
        }
        close() { this.popup.style.display = 'none'; this.overlay.style.display = 'none'; }
        nav(dir) {
            if (this.view.mode === 'days') {
                this.view.jm += dir;
                if (this.view.jm > 12) { this.view.jm = 1; this.view.jy++; }
                if (this.view.jm < 1) { this.view.jm = 12; this.view.jy--; }
            } else if (this.view.mode === 'months') {
                this.view.jy += dir;
            } else {
                this.view.jy += dir * 12;
            }
            this.render();
        }
        toggleMode() {
            this.view.mode = this.view.mode === 'days' ? 'months' : (this.view.mode === 'months' ? 'years' : 'days');
            this.render();
        }
        render() {
            const title = this.popup.querySelector('.pdp-title');
            const body = this.popup.querySelector('.pdp-body');
            this.popup.querySelector('.pdp-hh').value = pad(this.value.hh);
            this.popup.querySelector('.pdp-mm').value = pad(this.value.mm);
            if (this.view.mode === 'days') {
                title.textContent = `${FA_MONTHS[this.view.jm - 1]} ${faNum(this.view.jy)}`;
                body.innerHTML = `<div class="pdp-weekdays">${FA_WEEKDAYS.map(w => `<span>${w}</span>`).join('')}</div><div class="pdp-days"></div>`;
                const grid = body.querySelector('.pdp-days');
                const g = jalaali.toGregorian(this.view.jy, this.view.jm, 1);
                const firstDow = (new Date(g.gy, g.gm - 1, g.gd).getDay() + 1) % 7;
                const days = jalaali.daysInJalaaliMonth(this.view.jy, this.view.jm);
                const t = todayJalali();
                for (let i = 0; i < firstDow; i++) grid.insertAdjacentHTML('beforeend', '<button class="empty" tabindex="-1"></button>');
                for (let d = 1; d <= days; d++) {
                    const sel = this.value.jy === this.view.jy && this.value.jm === this.view.jm && this.value.jd === d;
                    const today = t.jy === this.view.jy && t.jm === this.view.jm && t.jd === d;
                    grid.insertAdjacentHTML('beforeend', `<button type="button" data-day="${d}" class="${sel ? 'selected' : ''} ${today ? 'today' : ''}">${faNum(d)}</button>`);
                }
                grid.querySelectorAll('button[data-day]').forEach(b => b.addEventListener('click', () => {
                    this.value.jd = +b.dataset.day; this.value.jy = this.view.jy; this.value.jm = this.view.jm; this.render();
                }));
            } else if (this.view.mode === 'months') {
                title.textContent = faNum(this.view.jy);
                body.innerHTML = `<div class="pdp-view-months">${FA_MONTHS.map((m, i) => `<button type="button" data-m="${i + 1}" class="${this.value.jm === i + 1 && this.value.jy === this.view.jy ? 'selected' : ''}">${m}</button>`).join('')}</div>`;
                body.querySelectorAll('button[data-m]').forEach(b => b.addEventListener('click', () => { this.view.jm = +b.dataset.m; this.view.mode = 'days'; this.render(); }));
            } else {
                const start = this.view.jy - 6;
                body.innerHTML = `<div class="pdp-view-years">${Array.from({ length: 12 }, (_, i) => start + i).map(y => `<button type="button" data-y="${y}" class="${this.value.jy === y ? 'selected' : ''}">${faNum(y)}</button>`).join('')}</div>`;
                body.querySelectorAll('button[data-y]').forEach(b => b.addEventListener('click', () => { this.view.jy = +b.dataset.y; this.view.mode = 'months'; this.render(); }));
            }
        }
        confirm() { this.input.value = formatValue(this.value); this.close(); }
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.persian-date').forEach(el => { el.readOnly = true; el._pdp = new PersianDatepicker(el); });
    });
})();
</script>