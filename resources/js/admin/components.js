import { uploadImage, imgSrc } from './upload';

const LANGS = ['en', 'de', 'ko'];
let uid = 0;
const key = () => `k${++uid}`;
const tri = (v = {}) => ({ en: v?.en ?? '', de: v?.de ?? '', ko: v?.ko ?? '' });

/**
 * The language switch of a form: every translated input is rendered three times and shown with
 * x-show="lang === 'de'". The switch marks DE / KR when one of their fields is empty while the
 * English one is filled. Inputs are found by their name: "title[de]", "itinerary[0][body][ko]" ...
 */
export function i18nForm(extra = {}) {
    return {
        lang: 'en',
        missing: { en: 0, de: 0, ko: 0 },
        dirty: false,
        init() {
            const check = () => setTimeout(() => this.check(), 0);
            this.$el.addEventListener('input', check);
            this.$el.addEventListener('change', check);
            this.$el.addEventListener('input', () => { this.dirty = true; });
            new MutationObserver(check).observe(this.$el, { childList: true, subtree: true });
            this.$nextTick(check);
            window.addEventListener('beforeunload', (e) => {
                if (this.dirty && !this.submitting) { e.preventDefault(); e.returnValue = ''; }
            });
            this.$el.addEventListener('submit', () => { this.submitting = true; });
            if (typeof extra.init === 'function') extra.init.call(this);
        },
        check() {
            const groups = {};
            this.$el.querySelectorAll('[name]').forEach((el) => {
                const m = el.name.match(/^(.*)\[(en|de|ko)\]$/);
                if (!m || el.disabled || el.type === 'hidden' || el.closest('[data-tr-ignore]')) return;
                (groups[m[1]] ||= {})[m[2]] = (el.value || '').replace(/<[^>]*>|&nbsp;/g, '').trim() !== '';
            });
            const missing = { en: 0, de: 0, ko: 0 };
            Object.values(groups).forEach((g) => {
                const any = g.en || g.de || g.ko;
                LANGS.forEach((l) => { if (any && l in g && !g[l]) missing[l]++; });
            });
            this.missing = missing;
        },
        ...Object.fromEntries(Object.entries(extra).filter(([k]) => k !== 'init')),
    };
}

/** tag input: hidden inputs name[] for each tag */
export function tagInput(initial = [], suggestions = []) {
    return {
        tags: [...initial],
        text: '',
        suggestions,
        add(value = this.text) {
            value.split(',').map((v) => v.trim()).filter(Boolean).forEach((v) => {
                if (!this.tags.includes(v)) this.tags.push(v);
            });
            this.text = '';
        },
        remove(i) { this.tags.splice(i, 1); },
        key(e) {
            if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); this.add(); }
            else if (e.key === 'Backspace' && !this.text && this.tags.length) this.tags.pop();
        },
        get options() { return this.suggestions.filter((s) => !this.tags.includes(s)); },
    };
}

/** one image path: preview, upload, type a path, clear */
export function imageField(initial = '') {
    return {
        path: initial || '',
        uploading: false,
        error: '',
        src: imgSrc,
        async upload(e) {
            const f = e.target.files[0];
            e.target.value = '';
            if (!f) return;
            this.uploading = true; this.error = '';
            try { this.path = await uploadImage(f); this.$dispatch('input'); } catch (err) { this.error = err.message; }
            this.uploading = false;
        },
    };
}

/** a list of images: upload several, remove, reorder (buttons or drag), optional hero image */
export function imageList(initial = [], hero = null) {
    return {
        items: initial.map((p) => ({ key: key(), path: p })),
        hero: hero ?? null,
        uploading: 0,
        error: '',
        newPath: '',
        dragIndex: null,
        src: imgSrc,
        async upload(e) {
            const files = [...e.target.files];
            e.target.value = '';
            this.error = '';
            for (const f of files) {
                this.uploading++;
                try {
                    const url = await uploadImage(f);
                    this.items.push({ key: key(), path: url });
                    if (this.hero === '') this.hero = url;
                } catch (err) { this.error = err.message; }
                this.uploading--;
            }
        },
        addPath() {
            const p = this.newPath.trim();
            if (p) this.items.push({ key: key(), path: p });
            this.newPath = '';
        },
        remove(i) {
            const [it] = this.items.splice(i, 1);
            if (this.hero !== null && it.path === this.hero) this.hero = this.items[0]?.path || '';
        },
        move(i, d) {
            const j = i + d;
            if (j < 0 || j >= this.items.length) return;
            const [it] = this.items.splice(i, 1);
            this.items.splice(j, 0, it);
        },
        drop(i) {
            if (this.dragIndex === null || this.dragIndex === i) return;
            const [it] = this.items.splice(this.dragIndex, 1);
            this.items.splice(i, 0, it);
            this.dragIndex = null;
        },
    };
}

const sizeRow = (n) => ({ key: key(), n: String(n), label: n === 1
    ? { en: '1 person', de: '1 Person', ko: '1명' }
    : { en: `${n} persons`, de: `${n} Personen`, ko: `${n}명` } });

/** the tour form: itinerary days, places and the price table */
export function tourForm(state) {
    const price = state.price || {};
    return i18nForm({
        days: (state.days || []).map((d) => ({ key: key(), label: d.label, title: tri(d.title), body: tri(d.body) })),
        places: (state.places || []).map((p) => ({ key: key(), ...tri(p) })),
        price: {
            enabled: !!price.enabled,
            title: tri(price.title),
            sizes: (price.sizes || []).map((s) => ({ key: key(), n: s.n, label: tri(s.label) })),
            levels: (price.levels || []).map((l) => ({ key: key(), name: tri(l.name), prices: (l.prices || []).map(tri) })),
        },
        titleEn: '',
        slugTouched: false,

        /** turning the table on for a tour without one starts it at 1–6 travellers, one level */
        initPrice() {
            this.$watch('price.enabled', (on) => { if (on) this.ensurePriceTable(); });
            if (this.price.enabled) this.ensurePriceTable();
        },
        ensurePriceTable() {
            const p = this.price;
            if (!p.title.en) p.title = { en: 'Price per person', de: 'Preis pro Person', ko: '1인당 요금' };
            if (!p.sizes.length) {
                for (let n = 1; n <= 6; n++) p.sizes.push(sizeRow(n));
                p.levels.forEach((l) => { while (l.prices.length < p.sizes.length) l.prices.push(tri()); });
            }
            if (!p.levels.length) p.levels.push({ key: key(), name: { en: 'Standard', de: 'Standard', ko: '스탠다드' }, prices: p.sizes.map(() => tri()) });
        },
        /** adds the 1–6 traveller columns this table is missing */
        fillSizes() {
            const have = this.price.sizes.map((s) => parseInt(s.n, 10));
            for (let n = 1; n <= 6; n++) {
                if (have.includes(n)) continue;
                const at = this.price.sizes.findIndex((s) => parseInt(s.n, 10) > n);
                const i = at < 0 ? this.price.sizes.length : at;
                this.price.sizes.splice(i, 0, sizeRow(n));
                this.price.levels.forEach((l) => l.prices.splice(i, 0, tri()));
            }
        },

        addDay() {
            const last = this.days[this.days.length - 1];
            const n = last ? (parseInt(String(last.label).split('-').pop(), 10) || this.days.length) + 1 : 1;
            this.days.push({ key: key(), label: String(n), title: tri(), body: tri() });
        },
        removeDay(i) {
            if (confirm('Delete this day?')) this.days.splice(i, 1);
        },
        moveDay(i, d) {
            const j = i + d;
            if (j < 0 || j >= this.days.length) return;
            const [day] = this.days.splice(i, 1);
            this.days.splice(j, 0, day);
        },
        renumberDays() {
            this.days.forEach((d, i) => { d.label = String(i + 1); });
        },

        addPlace() { this.places.push({ key: key(), ...tri() }); },
        movePlace(i, d) {
            const j = i + d;
            if (j < 0 || j >= this.places.length) return;
            const [p] = this.places.splice(i, 1);
            this.places.splice(j, 0, p);
        },

        addSize() {
            const last = this.price.sizes[this.price.sizes.length - 1];
            const n = last ? (parseInt(last.n, 10) || 0) + 1 : 2;
            this.price.sizes.push(sizeRow(n));
            this.price.levels.forEach((l) => l.prices.push(tri()));
        },
        removeSize(i) {
            this.price.sizes.splice(i, 1);
            this.price.levels.forEach((l) => l.prices.splice(i, 1));
        },
        addLevel() {
            this.price.levels.push({ key: key(), name: tri(), prices: this.price.sizes.map(() => tri()) });
        },
        removeLevel(i) { this.price.levels.splice(i, 1); },
        moveLevel(i, d) {
            const j = i + d;
            if (j < 0 || j >= this.price.levels.length) return;
            const [l] = this.price.levels.splice(i, 1);
            this.price.levels.splice(j, 0, l);
        },
        /** copy the English price of every cell into the empty DE / KR cells */
        copyPrices() {
            this.price.levels.forEach((l) => l.prices.forEach((p) => {
                if (!p.de) p.de = p.en;
                if (!p.ko) p.ko = p.en;
            }));
        },
    });
}

/** settings: home gallery rows */
export function settingsForm(gallery = []) {
    return i18nForm({
        gallery: gallery.map((g) => ({ key: key(), image: g.image, caption: tri(g.caption) })),
        src: imgSrc,
        addGallery() { this.gallery.push({ key: key(), image: '', caption: tri() }); },
        moveGallery(i, d) {
            const j = i + d;
            if (j < 0 || j >= this.gallery.length) return;
            const [g] = this.gallery.splice(i, 1);
            this.gallery.splice(j, 0, g);
        },
    });
}

/** "Naadam Tour" → "naadam-tour" while the slug field was not edited by hand */
export function slugify(s) {
    return String(s || '').normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLowerCase()
        .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
}
