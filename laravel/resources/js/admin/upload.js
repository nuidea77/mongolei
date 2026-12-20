/** uploads one image to admin.upload and gives back its address ("/storage/uploads/...") */
export async function uploadImage(file) {
    const meta = (n) => document.querySelector(`meta[name="${n}"]`)?.getAttribute('content');
    const body = new FormData();
    body.append('file', file);
    const res = await fetch(meta('admin-upload-url'), {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': meta('csrf-token'), Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body,
        credentials: 'same-origin',
    });
    let json = {};
    try { json = await res.json(); } catch (e) { /* not json */ }
    if (!res.ok || !json.url) {
        const first = json.errors ? Object.values(json.errors)[0][0] : null;
        throw new Error(first || json.message || `Зураг хуулахад алдаа гарлаа (${res.status}).`);
    }
    return json.url;
}

/** "/assets/img/x.jpg" → a URL the browser can show */
export function imgSrc(path) {
    if (!path) return '';
    if (/^(https?:)?\/\//.test(path) || path.startsWith('data:')) return path;
    return (document.querySelector('meta[name="app-base"]')?.content || '') + '/' + path.replace(/^\/+/, '');
}
