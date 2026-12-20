// One-off: turns the static site's content into seed data for the Laravel app.
//
//   node tools/export-laravel.mjs   ->  laravel/database/data/*.json
//
// Reuses the parsing helpers of tools/build.mjs (copied from its source at run time),
// so the tours are split into overview, day-by-day itinerary and details exactly like the static pages.
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { FAQ, PRIVACY, REFUND } from '../content/legal.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const read = f => fs.readFileSync(path.join(ROOT, f), 'utf8');
const OUT = path.join(ROOT, 'laravel/database/data');
fs.mkdirSync(OUT, { recursive: true });
const out = (f, d) => fs.writeFileSync(path.join(OUT, f), JSON.stringify(d, null, 1) + '\n');

// ---- helpers from build.mjs ----
const src = read('tools/build.mjs');
const grab = start => { const a = src.indexOf(start); if (a < 0) throw new Error('build.mjs: ' + start); let i = src.indexOf('{', a), d = 0; for (; i < src.length; i++) { if (src[i] === '{') d++; else if (src[i] === '}' && !--d) break; } return src.slice(a, i + 1); };
const line = start => { const a = src.indexOf(start); return src.slice(a, src.indexOf('\n', a)); };
const block = (start, end) => { const a = src.indexOf(start); return src.slice(a, src.indexOf(end, a) + end.length); };
const code = [line('const body = '), grab('function days('), grab('function incl('), grab('function priceTable('), block('const aboutMarkup = ', ";\n"), grab('function h2parts('), line('const firstText = '), line('const key = ')].join('\n');
const H = new Function(code + '\nreturn { body, days, incl, priceTable, aboutMarkup, h2parts, firstText, key };')();

const site = JSON.parse(read('content/site.json'));
const meta = JSON.parse(read('content/tours.json')).tours;
const KO = JSON.parse(read('content/ko.json'));
const L = ['en', 'de', 'ko'];
const tri = f => Object.fromEntries(L.map(l => [l, f(l)]));

// ---- tours ----
function splitDays(html) {
  html = html.replace(/<p><strong>(\d+)\. Tag\b/g, '<p><strong>Tag $1');   // one German text writes "1. Tag"
  const r = H.days(H.body(html));
  const items = [];
  const re = /<details class="day[^"]*"[^>]*><summary>([\s\S]*?)<\/summary><div class="day-b">([\s\S]*?)<\/div><\/details>/g;
  let last = 0, m;
  while ((m = re.exec(r.days))) {
    const between = r.days.slice(last, m.index).trim();
    if (between && items.length) items[items.length - 1].body += '\n' + between;
    const sum = m[1];
    const label = ((sum.match(/<span class="dn">([\s\S]*?)<\/span>/) || [, ''])[1]).replace(/[^\d–-]+/g, '').replace(/[–]/g, '-');
    const title = ((sum.match(/<span class="dt">([\s\S]*?)<\/span>/) || [, ''])[1]).replace(/<[^>]+>/g, '').trim();
    items.push({ label, title, body: m[2].trim() });
    last = m.index + m[0].length;
  }
  const tail = r.days.slice(last).trim();
  if (tail && items.length) items[items.length - 1].body += '\n' + tail;
  return { pre: r.pre.trim(), days: items, post: H.incl(r.post).trim() };
}
const tours = meta.map((t, i) => {
  const s = site.tours[t.src];
  const P = {}, parts = {};
  for (const l of L) { P[l] = H.priceTable(s[l].html); parts[l] = splitDays(P[l] ? P[l].html : s[l].html); }
  const n = parts.en.days.length;
  for (const l of L) if (parts[l].days.length !== n) console.warn(`${t.slug}: ${l} has ${parts[l].days.length} days, en has ${n}`);
  const days = parts.en.days.map((d, j) => ({ label: d.label || String(j + 1), title: tri(l => (parts[l].days[j] || {}).title || ''), body: tri(l => (parts[l].days[j] || {}).body || '') }));
  let price_options = null;
  if (P.en && P.de && P.ko) {
    price_options = {
      title: tri(l => P[l].title),
      sizes: P.en.rows.map((r, j) => ({ n: parseInt(r[0]), label: tri(l => P[l].rows[j][0]) })),
      levels: P.en.head.slice(1).map((h, k) => ({ name: tri(l => P[l].head[k + 1]), prices: Object.fromEntries(P.en.rows.map((r, j) => [parseInt(r[0]), tri(l => P[l].rows[j][k + 1])])) }))
    };
  }
  const nums = (s.en.duration.match(/\d+/g) || []).map(Number);
  const pics = [...new Set([...s.en.html.matchAll(/<img[^>]*? src="([^"]+)"/g)].map(m => m[1]))].filter(p => p !== s.hero);
  return {
    slug: t.slug, sort: i + 1, is_popular: !!t.pop,
    title: tri(l => s[l].title || s.en.title),
    summary: tri(l => H.firstText(parts[l].pre || s[l].html)),
    overview: tri(l => parts[l].pre),
    details: tri(l => parts[l].post),
    categories: t.cats,
    places: t.places.map(p => { const en = Array.isArray(p) ? p[0] : p; return { en, de: Array.isArray(p) ? p[1] : p, ko: KO.places[en] || en }; }),
    activities: t.acts, stays: t.stays,
    price_options, price_from: +(s.en.price.match(/\d+/) || [0])[0], days: nums[0] || 1, nights: nums[1] || 0,
    hero_image: s.hero, gallery: pics, itinerary: days
  };
});
out('tours.json', tours);

// ---- pages ----
const STAY = [['ger', 'ger-camp', 'destinations_2', 'Traditional felt gers in the middle of the landscape'], ['nomadic', 'nomadic-family-stay', 'destinations_bei', 'Live with a herder family and share their everyday life.'], ['tent', 'tent-camping', 'destinations_zelten', 'Camp where no road leads — under a sky full of stars.'], ['guest', 'guest-house', 'destinations_3', 'Simple, friendly, family-run'], ['hotel', 'hotels', 'destinations_4', 'Comfort in Ulaanbaatar before and after']];
const STAY_KO = { ger: '풍경 한가운데 자리한 전통 펠트 게르', nomadic: '유목민 가족과 함께 지내며 일상을 나눠 보세요.', tent: '길이 닿지 않는 곳에서, 별이 가득한 하늘 아래 캠핑', guest: '소박하고 친절한 가족 운영 숙소', hotel: '여행 전후 울란바토르에서의 편안함' };
const STAY_DE = { ger: 'Traditionelle Filzjurten mitten in der Landschaft', nomadic: 'Leben Sie bei einer Hirtenfamilie und teilen Sie ihren Alltag.', tent: 'Zelten, wo keine Straße hinführt – unter einem Himmel voller Sterne.', guest: 'Einfach, freundlich, familiengeführt', hotel: 'Komfort in Ulaanbaatar vor und nach der Reise' };
const pages = [];
const pg = (type, slug, p, extra = {}) => pages.push({ type, slug, title: tri(l => p[l].title || p.en.title), excerpt: tri(l => H.firstText(p[l].html)), body: tri(l => H.body(p[l].html)), hero_image: p.hero || p.sub || null, ...extra });
pg('page', 'about-mongolia', site.pages.about_list, { body: tri(l => H.aboutMarkup(H.body(site.pages.about_list[l].html))) });
pg('page', 'about-us', site.pages.news_about);
pg('legal', 'terms', site.pages.reservations_terms);
[['spring', 'about_frahling'], ['summer', 'about_summer'], ['autumn', 'about_herbst'], ['winter', 'about_winter']].forEach(([s, k], i) => pg('season', s, site.pages[k], { sort: i + 1 }));
STAY.forEach(([k, slug, srcKey, blurb], i) => pg('stay', slug, site.pages[srcKey], { sort: i + 1, key: k, excerpt: { en: blurb, de: STAY_DE[k], ko: STAY_KO[k] } }));
for (const [slug, p] of [['privacy', PRIVACY], ['refund', REFUND]]) pages.push({ type: 'legal', slug, title: p.title, excerpt: tri(l => H.firstText(p[l])), body: tri(l => p[l]), hero_image: null });
// blog: the About Mongolia articles, one each (like the static /blog/)
{
  const p = site.pages.about_list, parts = tri(l => H.h2parts(p[l].html));
  [0, 2, 3, 4, 5].filter(i => parts.en[i]).forEach((i, n) => {
    const img = (parts.en[i].html.match(/<img[^>]*? src="([^"]+)"/) || [])[1] || p.sub;
    pages.push({ type: 'blog', slug: H.key(parts.en[i].title).replace(/^-|-$/g, ''), sort: n + 1, title: tri(l => parts[l][i].title), excerpt: tri(l => H.firstText(parts[l][i].html)), body: tri(l => H.aboutMarkup(H.body(parts[l][i].html))), hero_image: img });
  });
}
out('pages.json', pages);

// ---- faq ----
const faqs = [];
FAQ.groups.forEach(g => g.items.forEach(q => faqs.push({ group: { en: g.en, de: g.de, ko: g.ko }, question: tri(l => q[l][0]), answer: tri(l => q[l][1]) })));
out('faqs.json', { title: FAQ.title, items: faqs });

// ---- contact ----
out('contact.json', site.contact);
console.log(`tours ${tours.length}, pages ${pages.length}, faqs ${faqs.length}`);
