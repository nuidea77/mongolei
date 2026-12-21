// Some hosting firewalls (mod_security) block form posts that contain HTML
// (style=, <img>, <iframe>…) and the save never reaches the app. Before a
// POST form leaves, its fields are packed into one base64 field; the server
// unpacks it (App\Http\Middleware\UnpackFormPayload). _token and _method stay plain.
const KEEP = ['_token', '_method'];

function toBase64(text) {
    const bytes = new TextEncoder().encode(text);
    let bin = '';
    for (let i = 0; i < bytes.length; i += 0x8000) {
        bin += String.fromCharCode.apply(null, bytes.subarray(i, i + 0x8000));
    }
    return btoa(bin);
}

export function packForms() {
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (e.defaultPrevented || !(form instanceof HTMLFormElement)) return;
        if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post' || form.hasAttribute('data-no-pack')) return;

        const data = new FormData(form, e.submitter || undefined);
        const pairs = [];
        for (const [name, value] of data.entries()) {
            if (KEEP.includes(name) || typeof value !== 'string') continue;
            pairs.push([name, value]);
        }
        if (!pairs.length) return;

        e.preventDefault();
        const disabled = [];
        for (const el of form.elements) {
            if (el.name && !KEEP.includes(el.name) && !el.disabled && el.type !== 'file') {
                el.disabled = true;
                disabled.push(el);
            }
        }
        let packed = form.querySelector('input[name="_payload"]');
        if (!packed) {
            packed = document.createElement('input');
            packed.type = 'hidden';
            packed.name = '_payload';
            form.appendChild(packed);
        }
        packed.disabled = false;
        packed.value = toBase64(JSON.stringify(pairs));
        // the page may come back from the back/forward cache: give the fields back
        window.addEventListener('pageshow', () => {
            disabled.forEach((el) => { el.disabled = false; });
            packed.disabled = true;
        }, { once: true });
        HTMLFormElement.prototype.submit.call(form);
    });
}
