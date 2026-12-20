/*
 * A small rich text editor (Alpine component).
 *
 * <div x-data="editor()">
 *   ... toolbar is rendered by the Blade partial ...
 *   <div x-ref="area" contenteditable></div>
 *   <textarea x-ref="src" name="body[en]">initial html</textarea>
 * </div>
 *
 * The textarea is the value that is submitted. It is kept in sync on every change and
 * before the form is sent; in "HTML" mode the textarea itself is shown and edited.
 */
import { uploadImage } from './upload';

const ALLOWED = {
    P: [], BR: [], STRONG: [], B: [], EM: [], I: [], U: [], H2: [], H3: [], H4: [], UL: [], OL: [], LI: [],
    A: ['href', 'target', 'rel'], IMG: ['src', 'alt'], BLOCKQUOTE: [],
    TABLE: [], THEAD: [], TBODY: [], TR: [], TH: ['colspan', 'rowspan'], TD: ['colspan', 'rowspan'],
    FIGURE: [], FIGCAPTION: [], SPAN: [], DIV: [],
};
const DROP = new Set(['SCRIPT', 'STYLE', 'IFRAME', 'OBJECT', 'EMBED', 'FORM', 'INPUT', 'BUTTON', 'SELECT', 'TEXTAREA', 'NOSCRIPT', 'TEMPLATE', 'SVG', 'MATH', 'LINK', 'META', 'TITLE', 'HEAD', 'VIDEO', 'AUDIO', 'CANVAS']);
// word / google docs put these around everything; they become their content
const RENAME = { H1: 'H2', H5: 'H4', H6: 'H4' };

export function safeUrl(url, isLink = true) {
    const plain = String(url || '').replace(/[\u0000-\u0020\u007f]+/g, '').toLowerCase();
    if (!plain) return false;
    const m = plain.match(/^([a-z][a-z0-9+.-]*):/);
    if (!m) return true;
    return (isLink ? ['http', 'https', 'mailto', 'tel'] : ['http', 'https']).includes(m[1]);
}

/** keep only the allowed tags and attributes (same rules as App\Support\HtmlSanitizer) */
export function sanitize(html) {
    const doc = new DOMParser().parseFromString(`<body>${html}</body>`, 'text/html');
    const walk = (node) => {
        [...node.childNodes].forEach((child) => {
            if (child.nodeType === Node.COMMENT_NODE) return child.remove();
            if (child.nodeType !== Node.ELEMENT_NODE) return;
            let tag = child.tagName.toUpperCase();
            if (DROP.has(tag) || tag.includes(':')) return child.remove();
            if (RENAME[tag]) {
                const el = doc.createElement(RENAME[tag]);
                while (child.firstChild) el.appendChild(child.firstChild);
                child.replaceWith(el);
                child = el;
                tag = RENAME[tag];
            }
            walk(child);
            if (!ALLOWED[tag]) {
                child.replaceWith(...child.childNodes);
                return;
            }
            [...child.attributes].forEach((a) => {
                const name = a.name.toLowerCase();
                if (!ALLOWED[tag].includes(name)) return child.removeAttribute(a.name);
                if ((name === 'href' || name === 'src') && !safeUrl(a.value, name === 'href')) child.removeAttribute(a.name);
                if (name === 'target' && !['_blank', '_self'].includes(a.value)) child.removeAttribute(a.name);
            });
            if (child.getAttribute('target') === '_blank') child.setAttribute('rel', 'noopener noreferrer');
            if (tag === 'IMG' && !child.getAttribute('src')) child.remove();
        });
    };
    walk(doc.body);
    // empty wrappers left by pasted content
    doc.body.querySelectorAll('span:not([class]), div:empty').forEach((el) => {
        if (el.tagName === 'SPAN') el.replaceWith(...el.childNodes);
        else if (!el.querySelector('img')) el.remove();
    });
    doc.body.querySelectorAll('p, h2, h3, h4, blockquote, li').forEach((el) => {
        if (!el.textContent.trim() && !el.querySelector('img, br')) el.remove();
    });
    return doc.body.innerHTML.trim();
}

function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

export default function editor() {
    return {
        source: false,
        uploading: false,
        active: {},
        savedRange: null,
        imageUrl: '',
        imageAlt: '',
        imageOpen: false,
        linkOpen: false,
        linkUrl: '',
        linkBlank: false,

        init() {
            // the textarea may get its value from x-model a moment later
            this.$nextTick(() => {
                this.$refs.area.innerHTML = this.$refs.src.value;
                this.normalize();
            });
            this.$refs.area.addEventListener('input', () => this.sync());
            this.$refs.area.addEventListener('blur', () => this.sync());
            this.$refs.area.addEventListener('paste', (e) => this.paste(e));
            this.$refs.area.addEventListener('keyup', () => this.updateActive());
            this.$refs.area.addEventListener('mouseup', () => this.updateActive());
            this.$refs.area.addEventListener('keydown', (e) => this.keydown(e));
            // the value can change from outside (x-model on the textarea, e.g. a row moved)
            this.$refs.src.addEventListener('editor:refresh', () => { this.$refs.area.innerHTML = this.$refs.src.value; });
            const form = this.$el.closest('form');
            if (form) form.addEventListener('submit', () => this.sync(), true);
        },

        /** first line typed into an empty editor becomes a paragraph */
        normalize() {
            const area = this.$refs.area;
            if (!area.innerHTML.trim()) return;
            [...area.childNodes].forEach((n) => {
                if (n.nodeType === Node.TEXT_NODE && n.textContent.trim()) {
                    const p = document.createElement('p');
                    n.replaceWith(p);
                    p.appendChild(n);
                }
            });
        },

        html() {
            const h = this.$refs.area.innerHTML.trim();
            return h === '<br>' || h === '<p><br></p>' ? '' : h;
        },

        sync() {
            if (this.source) return; // the textarea is the editor right now
            const v = sanitize(this.html());
            if (this.$refs.src.value !== v) {
                this.$refs.src.value = v;
                this.$refs.src.dispatchEvent(new Event('input', { bubbles: true }));
            }
        },

        focus() {
            this.$refs.area.focus();
        },

        saveRange() {
            const sel = window.getSelection();
            if (sel.rangeCount && this.$refs.area.contains(sel.anchorNode)) this.savedRange = sel.getRangeAt(0).cloneRange();
        },

        restoreRange() {
            this.focus();
            if (!this.savedRange) return;
            const sel = window.getSelection();
            sel.removeAllRanges();
            sel.addRange(this.savedRange);
        },

        cmd(name, value = null) {
            if (this.source) return;
            this.focus();
            document.execCommand(name, false, value);
            this.sync();
            this.updateActive();
        },

        block(tag) {
            if (this.source) return;
            this.focus();
            const current = (document.queryCommandValue('formatBlock') || '').toLowerCase();
            // a second click on H2 / quote turns the block back into a paragraph
            document.execCommand('formatBlock', false, current === tag ? '<p>' : `<${tag}>`);
            this.sync();
            this.updateActive();
        },

        clear() {
            if (this.source) return;
            this.focus();
            document.execCommand('removeFormat');
            document.execCommand('unlink');
            document.execCommand('formatBlock', false, '<p>');
            this.sync();
            this.updateActive();
        },

        updateActive() {
            if (this.source) return;
            try {
                const block = (document.queryCommandValue('formatBlock') || '').toLowerCase();
                this.active = {
                    bold: document.queryCommandState('bold'),
                    italic: document.queryCommandState('italic'),
                    ul: document.queryCommandState('insertUnorderedList'),
                    ol: document.queryCommandState('insertOrderedList'),
                    h2: block === 'h2', h3: block === 'h3', blockquote: block === 'blockquote', p: block === 'p',
                };
            } catch (e) {
                this.active = {};
            }
        },

        keydown(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                this.openLink();
            }
        },

        // links
        openLink() {
            if (this.source) return;
            this.saveRange();
            const a = this.currentLink();
            this.linkUrl = a ? a.getAttribute('href') : 'https://';
            this.linkBlank = a ? a.getAttribute('target') === '_blank' : false;
            this.linkOpen = true;
            this.imageOpen = false;
            this.$nextTick(() => this.$refs.linkInput && this.$refs.linkInput.select());
        },

        currentLink() {
            const sel = window.getSelection();
            let n = sel.rangeCount ? sel.anchorNode : null;
            while (n && n !== this.$refs.area) {
                if (n.nodeType === 1 && n.tagName === 'A') return n;
                n = n.parentNode;
            }
            return null;
        },

        applyLink() {
            const url = this.linkUrl.trim();
            this.linkOpen = false;
            this.restoreRange();
            if (!url || url === 'https://') return;
            if (!safeUrl(url)) {
                alert('Энэ холбоосыг ашиглах боломжгүй.');
                return;
            }
            const sel = window.getSelection();
            const existing = this.currentLink();
            if (existing) {
                existing.setAttribute('href', url);
            } else if (sel.isCollapsed) {
                document.execCommand('insertHTML', false, `<a href="${escapeHtml(url)}">${escapeHtml(url)}</a>`);
            } else {
                document.execCommand('createLink', false, url);
            }
            const a = this.currentLink() || existing;
            if (a) {
                if (this.linkBlank) { a.setAttribute('target', '_blank'); a.setAttribute('rel', 'noopener noreferrer'); }
                else { a.removeAttribute('target'); a.removeAttribute('rel'); }
            }
            this.sync();
        },

        unlink() {
            if (this.source) return;
            this.focus();
            const a = this.currentLink();
            if (a) {
                const range = document.createRange();
                range.selectNodeContents(a);
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);
            }
            document.execCommand('unlink');
            this.sync();
        },

        // images
        openImage() {
            if (this.source) return;
            this.saveRange();
            this.imageUrl = '';
            this.imageAlt = '';
            this.imageOpen = true;
            this.linkOpen = false;
        },

        insertImage(url) {
            url = (url || '').trim();
            this.imageOpen = false;
            if (!url) return;
            if (!safeUrl(url, false)) {
                alert('Энэ зургийн хаягийг ашиглах боломжгүй.');
                return;
            }
            this.restoreRange();
            document.execCommand('insertHTML', false, `<img src="${escapeHtml(url)}" alt="${escapeHtml(this.imageAlt)}">`);
            this.sync();
        },

        async upload(e) {
            const file = e.target.files[0];
            e.target.value = '';
            if (!file) return;
            this.uploading = true;
            try {
                const url = await uploadImage(file);
                this.insertImage(url);
            } catch (err) {
                alert(err.message);
            } finally {
                this.uploading = false;
            }
        },

        // HTML view
        toggleSource() {
            if (this.source) {
                this.$refs.area.innerHTML = sanitize(this.$refs.src.value);
                this.source = false;
                this.sync();
            } else {
                this.sync();
                this.source = true;
                this.$nextTick(() => this.$refs.src.focus());
            }
        },

        paste(e) {
            const data = e.clipboardData;
            if (!data) return;
            e.preventDefault();
            const html = data.getData('text/html');
            let clean;
            if (html) {
                clean = sanitize(html.replace(/^[\s\S]*<!--StartFragment-->|<!--EndFragment-->[\s\S]*$/g, ''));
            } else {
                const text = data.getData('text/plain') || '';
                const paras = text.replace(/\r/g, '').split(/\n{2,}/).map((p) => escapeHtml(p).replace(/\n/g, '<br>'));
                clean = paras.length > 1 ? paras.map((p) => `<p>${p}</p>`).join('') : paras[0] || '';
            }
            document.execCommand('insertHTML', false, clean);
            this.sync();
        },
    };
}
