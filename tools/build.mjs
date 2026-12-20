// Builds every page of the site.
//
//   node tools/build.mjs
//
// content/home.html is written by hand and is the source of the shared header,
// mobile menu and footer: this script copies them into each generated page, so
// run it again after changing the navigation or footer there.
// The home page (/) is the "Home 2" layout built below; the hand-written page
// itself is published unchanged at /home-2/.
//
// content/site.json   texts copied word for word from mongoleitour.com (EN + DE), with a Korean (ko) translation
// content/ko.json     Korean for the short English strings of this script and the place names
// content/tours.json  category, places, activities and stays of each tour
import { FAQ, PRIVACY, REFUND } from '../content/legal.mjs';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const read = f => fs.readFileSync(path.join(ROOT, f), 'utf8');
const write = (f, s) => { const p = path.join(ROOT, f); fs.mkdirSync(path.dirname(p), { recursive: true }); fs.writeFileSync(p, s); };

const site = JSON.parse(read('content/site.json'));
const tours = JSON.parse(read('content/tours.json')).tours;
const home = read('content/home.html');
const KO = JSON.parse(read('content/ko.json'));
// Korean for a short English string: the strings table, a place name, or a list of place names
const KO_MISS = new Set();
const koOf = s => {
  if (s == null) return s;
  s = String(s);
  if (KO.strings[s] != null) return KO.strings[s];
  if (KO.places[s] != null) return KO.places[s];
  const sep = [' · ', ', '].find(x => s.includes(x));
  if (sep && s.split(sep).every(x => KO.places[x] != null)) return s.split(sep).map(x => KO.places[x]).join(sep);
  if (/[A-Za-z]{2}/.test(s)) KO_MISS.add(s);
  return s;
};

/* ---------- shared shell, taken from content/home.html ---------- */
const cut = (from, to) => { const a = home.indexOf(from), b = home.indexOf(to, a); if (a < 0 || b < 0) throw new Error('content/home.html: cannot find ' + from); return home.slice(a, b); };
const onSubpage = s => s.replace(/href="#(booking|seasons|tours|stay|gallery|signature)"/g, 'href="/#$1"');
const HEAD_LINKS = cut('<link rel="icon"', '<link rel="preload"');
const HEADER = onSubpage(cut('<!-- =============== HEADER', '<main>'));
const FOOTER = onSubpage(cut('<!-- =============== FOOTER', '</body>'));

/* ---------- helpers ---------- */
const esc = s => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
// text that exists in both languages; the stylesheet shows the block matching <html lang>
const bi = (en, de, ko) => `<span data-l="en">${esc(en)}</span><span data-l="de" lang="de">${esc(de ?? en)}</span><span data-l="ko" lang="ko">${esc(ko ?? koOf(en))}</span>`;
const biBlock = (en, de, ko) => `<div data-l="en">${en}</div>\n<div data-l="de" lang="de">${de}</div>\n<div data-l="ko" lang="ko">${ko ?? en}</div>`;
// same, for HTML that is already escaped
const biRaw = (en, de, ko) => `<span data-l="en">${en}</span><span data-l="de" lang="de">${de ?? en}</span><span data-l="ko" lang="ko">${ko ?? en}</span>`;
// width hints kept from the old site's inline images
const body = html => html.replace(/<img([^>]*?) data-w="(\d+)"([^>]*)>/g, (m, a, w, b) => /class="f[lr]"/.test(a + b) ? `<img${a}${b} style="--w:${w}%">` : `<img${a}${b} style="width:${w}%">`);
const ARROW = '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg>';
const CLOCK = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="6.2"/><path d="M8 4.5V8l2.3 1.5" stroke-linecap="round"/></svg>';

const ico = d => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${d}</svg>`;
const I = {
  clock: ico('<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>'),
  price: ico('<path d="M3.5 12.5 12 4h7.5v7.5L11 20z"/><circle cx="15.5" cy="8.5" r="1.3"/>'),
  pin: ico('<path d="M12 21s6.5-5.6 6.5-11A6.5 6.5 0 0 0 5.5 10c0 5.4 6.5 11 6.5 11z"/><circle cx="12" cy="10" r="2.4"/>'),
  bed: ico('<path d="M3 18v-7.500a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2V18M3 15h18M7 8.500V6.500h10v2"/>'),
  flag: ico('<path d="M5 21V4M5 4.500c4-2 6 2 10 0 1.5-.7 3-.6 4 0v8c-1-.6-2.5-.7-4 0-4 2-6-2-10 0"/>'),
  city: ico('<path d="M4 20V9l6-3v14M10 20V4l8 3.500V20M3 20h18M13.5 10h1.500M13.5 13.500h1.500M13.5 17h1.5"/>'),
  temple: ico('<path d="M3 9.5 12 4l9 5.500M5 9.500h14M6 20v-7M18 20v-7M4 13h16M10 20v-4h4v4M3 20h18"/>'),
  museum: ico('<path d="M3 9 12 4l9 5v1.500H3zM6 10.500V17M10 10.500V17M14 10.500V17M18 10.500V17M3 20h18M4 17h16"/>'),
  music: ico('<path d="M9 18V6l10-2v11.5"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="15.5" r="2.5"/>'),
  mountain: ico('<path d="M2.5 19 9 7l4 7 2.5-3.500L21.5 19z"/><path d="M7.2 10.5 9 12l1.8-1.5"/>'),
  paw: ico('<ellipse cx="12" cy="15.5" rx="4" ry="3.2"/><circle cx="6.5" cy="11" r="1.6"/><circle cx="17.5" cy="11" r="1.6"/><circle cx="9.5" cy="7" r="1.6"/><circle cx="14.5" cy="7" r="1.6"/>'),
  ger: ico('<path d="M3 20v-6.500L12 7l9 6.500V20zM3 13.500h18M10 20v-4h4v4M12 7V4"/>'),
  bird: ico('<path d="M3 13c3-5 7-6 10-4l5-3-1.5 5c1.5 3-1 7-6.5 7H7l-2 2v-3.500C3.5 15.5 3 14.5 3 13z"/><circle cx="14.5" cy="10" r=".6"/>'),
  waves: ico('<path d="M3 9c2-2 4-2 6 0s4 2 6 0 4-2 6 0M3 14c2-2 4-2 6 0s4 2 6 0 4-2 6 0M3 19c2-2 4-2 6 0s4 2 6 0 4-2 6 0"/>'),
  boat: ico('<path d="M3 14h18l-2.5 5h-13zM12 14V4l6 7.500H12M3 21.500c2-1.5 4-1.5 6 0s4 1.5 6 0 4-1.5 6 0"/>'),
  camera: ico('<path d="M4 8h3.500l1.5-2.500h6L16.5 8H20a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/><circle cx="12" cy="13.2" r="3.4"/>'),
  snow: ico('<path d="M12 3v18M4.2 7.500l15.6 9M19.8 7.500l-15.6 9M9.5 4.5 12 7l2.5-2.500M9.5 19.5 12 17l2.5 2.5"/>'),
  arrow: ARROW
};
const ACT_ICON = { naadam: 'flag', eagle: 'bird', ice: 'snow', city: 'city', monastery: 'temple', museum: 'museum', folklore: 'music', hiking: 'mountain', horse: 'paw', camel: 'paw', nomads: 'ger', reindeer: 'ger', wildlife: 'paw', birds: 'bird', hotsprings: 'waves', swim: 'waves', boat: 'boat', photo: 'camera', skate: 'snow', sled: 'snow' };

// itinerary: split the text into what comes before the days, the days (one
// collapsible block each) and what follows. Only markup is added, no wording changes.
function days(html) {
  const re = /<p><strong>(?:<strong>)*\s*(?:(?:Day|Tag)[\s\u00a0]*\d+|\d+(?:\s*[–-]\s*\d+)?\s*일차)/g, at = [];
  for (let m; (m = re.exec(html));) at.push(m.index);
  if (at.length < 2) return { pre: html, days: '', post: '', n: 0 };
  let out = '', post = '', n = 0;
  at.forEach((a, i) => {
    let seg = html.slice(a, at[i + 1] ?? html.length), rest = '';
    const stop = seg.slice(10).search(/<h[2-4]>|<div|<figure class="pics n[34]/);
    if (stop > -1 && (i === at.length - 1 || /<h[2-4]>|<div/.test(seg))) { rest = seg.slice(stop + 10); seg = seg.slice(0, stop + 10); }
    const bal = t => (seg.match(new RegExp('<' + t + '[ >]', 'g')) || []).length === (seg.match(new RegExp('</' + t + '>', 'g')) || []).length;
    const head = seg.match(/^<p>((?:<strong>)+[\s\S]*?(?:<\/strong>)+)(?:\s*<br>)*([\s\S]*?)<\/p>/);
    if (!head || !['ul', 'ol', 'div', 'table', 'li'].every(bal)) out += seg;
    else {
      const more = head[2].trim() ? `<p>${head[2]}</p>` : '';
      const hm = head[1].match(/^((?:<strong>)+\s*)((?:Day|Tag)[\s\u00a0]*\d+|\d+(?:\s*[–-]\s*\d+)?\s*일차)(\s*[–:\-]?\s*)([\s\S]*?)((?:<\/strong>)+[\s\S]*)$/);
      const sum = hm ? `${hm[1]}<span class="dn">${hm[2]}</span><span class="ds">${hm[3]}</span>${hm[4].trim() ? `<span class="dt">${hm[4]}</span>` : ''}${hm[5]}` : head[1];
      out += `<details class="day${hm && !hm[4].trim() ? ' solo' : ''}"${n++ ? '' : ' open'}><summary>${sum}</summary><div class="day-b">${more}${seg.slice(head[0].length)}</div></details>`;
    }
    if (i === at.length - 1) post = rest; else out += rest;
  });
  return { pre: html.slice(0, at[0]), days: out, post, n };
}
// the "Included / Not included" lists are left out of the tour pages (they stay in content/site.json)
function incl(html) {
  return html.replace(/<h2>(?:Rates and Services|Preise und Leistungen|요금 및 서비스)<\/h2>\s*<p><strong>[^<]*<\/strong>[^<]*<\/p>\s*/, '').replace(/(<p><strong>[^<]*(?:ncluded|enthalten|포함)[^<]*<\/strong><\/p>)((?:\s*<p>(?!<strong>)[^<]*<\/p>)+)\s*(<p><strong>[^<]*<\/strong><\/p>)((?:\s*<p>(?!<strong>)[^<]*<\/p>)+)/, '');
}
// headings get ids so a contents list can link to them
function toc(html, l) {
  const pick = re => { const list = []; const h = html.replace(re, (m, tag, inner) => { const text = inner.replace(/<[^>]+>/g, '').replace(/\s+/g, ' ').trim(); if (!text) return m; list.push(text); return `<${tag} id="${l}-${list.length}">${inner}</${tag}>`; }); return { html: h, list }; };
  let r = pick(/<(h[23])>([\s\S]*?)<\/\1>/g);
  if (r.list.length < 4) r = pick(/<(h[2-4])>([\s\S]*?)<\/\1>/g);
  return r.list.length < 4 ? { html, list: [] } : r;
}
const subnav = (items, cur) => `
<nav class="subnav" aria-label="Section"><div class="wrap"><ul>${items.map(([t, u]) => `<li><a href="${u}"${u === cur ? ' aria-current="page"' : ''}>${esc(t)}</a></li>`).join('')}</ul></div></nav>`;
/* About Mongolia: same words, richer markup (pull quote, even photo rows, fact tiles, paired cards) */
const aboutMarkup = html => html
  .replace(/<p>&gt;\s*([\s\S]*?)<\/p>/, '<blockquote class="pq"><p>$1</p></blockquote>')
  .replace(/(?:<img[^>]*? style="width:\d+%">\s*){2,4}/g, m => { const im = m.match(/<img[^>]*>/g).map(x => x.replace(/ style="width:\d+%"/, '')); return '<figure class="pics n' + im.length + '">' + im.join('') + '</figure>\n'; })
  .replace(/<ul>((?:\s*<li>[^<:]{2,24}: [^<]+<\/li>)+\s*)<\/ul>/g, (m, li) => '<ul class="facts">' + li.replace(/<li>([^<:]+): ([^<]+)<\/li>/g, '<li><span>$1</span><b>$2</b></li>') + '</ul>')
  .replace(/(<div class="c c6">(?:(?!<div)[\s\S])*?<\/div>\s*<div class="c c6">(?:(?!<div)[\s\S])*?<\/div>)\s*$/, '<div class="r">\n$1\n</div>');
function doc({ en, de, ko = en, wide, post = x => x }) {
  const a = toc(body(en), 'en'), b = toc(body(de), 'de'), c = toc(body(ko), 'ko');
  a.html = post(a.html); b.html = post(b.html); c.html = post(c.html);
  const has = a.list.length && b.list.length && c.list.length;
  const list = (r, l) => `<ol data-l="${l}"${l !== 'en' ? ` lang="${l}"` : ''}>${r.list.map((t, i) => `<li><a href="#${l}-${i + 1}">${t}</a></li>`).join('')}</ol>`;
  return `
<section class="doc">
  <div class="wrap${has ? ' doc-grid' : ''}">${has ? `
    <aside class="toc"><h2>On this page</h2>${list(a, 'en')}${list(b, 'de')}${list(c, 'ko')}</aside>` : ''}
    <article class="prose${has || wide ? '' : ' narrow'}">
${biBlock(has ? a.html : post(body(en)), has ? b.html : post(body(de)), has ? c.html : post(body(ko)))}
    </article>
  </div>
</section>`;
}

const FOOTER2 = FOOTER.replace('<footer class="ft">', '<footer class="ft ft2">')
  .replace('<div class="news-in">', m => m + "\n      <figure class=\"news-pic\"><img loading=\"lazy\" src=\"/assets/img/header/H4SRna6UglnuzWLivsELKOoxqFcuaWSNpfNHFKzX.jpg\" alt=\"\"></figure>")
  .replace(/( placeholder="Enter your email address" required>)/, m => m + "\n        <label class=\"sr-only\" for=\"n-country\">Country / Region</label>\n        <select id=\"n-country\" name=\"country\" autocomplete=\"country-name\" required>\n          <option value=\"\" selected disabled>Country / Region</option>\n          <option>Mongolia</option>\n          <option>United States</option>\n          <option>United Kingdom</option>\n          <option>Germany</option>\n          <option>France</option>\n          <option>South Korea</option>\n          <option>Japan</option>\n          <option>China</option>\n          <option>Australia</option>\n          <option>Canada</option>\n          <option>Russia</option>\n          <option>Other</option>\n        </select>");
function page({ file, title, desc, hero, main, cls = '', v2 = false }) {
  // every page shares the home page's header and footer; v2 pages also take its tour-page look
  cls = (cls ? cls + ' ' : '') + 'home2 hdr-w' + (v2 ? ' t2' : '');
  const t = l => esc(`${title[l] ?? (l === 'ko' ? koOf(title.en) : title.en)} — Mongolei Tour`);
  write(file, `<!DOCTYPE html>
<html lang="en" data-title-en="${t('en')}" data-title-de="${t('de')}" data-title-ko="${t('ko')}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>${t('en')}</title>
<meta name="description" content="${esc(desc)}">
${HEAD_LINKS}<link rel="preload" as="image" href="${hero}">
<link rel="stylesheet" href="/assets/css/site.css">
</head>
<body class="inner${cls ? ' ' + cls : ''}">

${/no-hero/.test(cls || '') ? HEADER.replace('class="header"', 'class="header solid"') : HEADER}<main>
${main}
</main>

${FOOTER2}</body>
</html>
`);
}

const hero = ({ img, crumbs = [], eyebrow, h1, extra = '' }) => `
<section class="phero">
  <img class="phero-bg" src="${img}" alt="">
  <div class="wrap phero-in">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a>${crumbs.map(([t, u]) => `<i>/</i><a href="${u}">${t}</a>`).join('')}</nav>
    ${eyebrow ? `<span class="eyebrow">${eyebrow}</span>` : ''}
    <h1>${h1}</h1>${extra}
  </div>
</section>`;

const firstText = html => html.replace(/<[^>]+>/g, ' ').replace(/&amp;/g, '&').replace(/&nbsp;/g, ' ').replace(/&[a-z]+;/g, ' ').replace(/\s+/g, ' ').trim().slice(0, 155);

/* ---------- tours ---------- */
const CAT = { top: 'Top Tour', central: 'Central Mongolia', north: 'Northern Mongolia', south: 'Southern Mongolia & Gobi', east: 'Eastern Mongolia', west: 'Western Mongolia', signature: 'Signature Tours' };
const CHIPS = [['all', 'All tours'], ['top', 'Top Tours'], ['signature', 'Signature Tours'], ['central', 'Central Mongolia'], ['north', 'Northern Mongolia'], ['south', 'Southern Mongolia & Gobi'], ['east', 'Eastern Mongolia'], ['west', 'Western Mongolia'], ['city', 'City VIP Tour']];
const ACT = {
  naadam: ['Naadam festival', 'Naadam-Fest'], eagle: ['Eagle Festival', 'Adlerfest'], ice: ['Ice Festival', 'Eisfestival'],
  city: ['City tour', 'Stadtrundfahrt'], monastery: ['Monastery visits', 'Klosterbesuche'], museum: ['Museum visits', 'Museumsbesuche'],
  folklore: ['Folklore performance', 'Folklore-Aufführung'], hiking: ['Hiking', 'Wandern'], horse: ['Horse riding', 'Reiten'],
  camel: ['Camel riding', 'Kamelreiten'], nomads: ['Visiting nomadic families', 'Besuch bei Nomadenfamilien'],
  reindeer: ['Visiting reindeer herders', 'Besuch bei Rentierzüchtern'], wildlife: ['Wildlife watching', 'Tierbeobachtung'],
  birds: ['Birdwatching', 'Vogelbeobachtung'], hotsprings: ['Hot springs', 'Heiße Quellen'], swim: ['Swimming', 'Schwimmen'],
  boat: ['Boat trips', 'Bootsfahrten'], photo: ['Photography', 'Fotografie'], skate: ['Ice skating', 'Eislaufen'], sled: ['Dog sledding', 'Hundeschlittenfahren']
};
// one name for places the tours spell in more than one way (used by the destination filter only)
const PLACE_AS = { 'Lake Khuvsgul': 'Khovsgol Lake', 'Lake Khovsgol': 'Khovsgol Lake', 'Khuvsgul Lake': 'Khovsgol Lake', 'Khövsgöl Lake': 'Khovsgol Lake', 'Lake Khövsgöl': 'Khovsgol Lake', 'Khongor Sand Dunes': 'Khongoriin Els', 'Ongii Monastery': 'Ongi Monastery', 'Baga Gazriin Chuluu': 'Baga Gazariin Chuluu', 'Shine Ider': 'Shine-Ider', 'Urantogoo': 'Uran Togoo Volcano', 'Dadal Sum': 'Dadal', 'Batshireet Sum': 'Batshireet', 'Khalkh Gol Sum': 'Khalkhin Gol' };
function priceTable(html) {
  const m = html.match(/<h2>((?:Price per person|Preis pro Person|1인당 요금):?)<\/h2>\s*<table>([\s\S]*?)<\/table>\s*/);
  if (!m) return null;
  const rows = [...m[2].matchAll(/<tr>([\s\S]*?)<\/tr>/g)].map(r => [...r[1].matchAll(/<t[hd]>([\s\S]*?)<\/t[hd]>/g)].map(c => c[1].trim()));
  return { title: m[1].replace(/:$/, ''), head: rows[0], rows: rows.slice(1), html: html.replace(m[0], '') };
}
const key = s => s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-');
const STAY = {
  ger: { slug: 'ger-camp', src: 'destinations_2', name: 'Ger Camp', blurb: 'Traditional felt gers in the middle of the landscape' },
  nomadic: { slug: 'nomadic-family-stay', src: 'destinations_bei', name: 'Nomadic Family Stay', blurb: 'Live with a herder family and share their everyday life.' },
  tent: { slug: 'tent-camping', src: 'destinations_zelten', name: 'Tent Camping Experience', blurb: 'Camp where no road leads — under a sky full of stars.' },
  guest: { slug: 'guest-house', src: 'destinations_3', name: 'Guest House', blurb: 'Simple, friendly, family-run' },
  hotel: { slug: 'hotels', src: 'destinations_4', name: 'Hotels', blurb: 'Comfort in Ulaanbaatar before and after' }
};

for (const t of tours) {
  const s = site.tours[t.src];
  if (!s) throw new Error('content/site.json has no tour ' + t.src);
  if (!s.ko) throw new Error('content/site.json has no Korean for tour ' + t.src);
  t.en = s.en; t.de = s.de; t.ko = s.ko; t.hero = s.hero; t.url = `/tours/${t.slug}/`;
  // a "Price per person" table (group size x comfort level) leaves the text and becomes the price picker
  const pe = priceTable(s.en.html), pd = priceTable(s.de.html), pk = priceTable(s.ko.html);
  if (pe && pd && pk) {
    t.en = { ...s.en, html: pe.html }; t.de = { ...s.de, html: pd.html }; t.ko = { ...s.ko, html: pk.html };
    t.prices = { title: [pe.title, pd.title, pk.title], opts: pe.head.slice(1).map((h, i) => ({ en: h, de: pd.head[i + 1], ko: pk.head[i + 1], p: Object.fromEntries(pe.rows.map((r, j) => [parseInt(r[0]), [r[i + 1], pd.rows[j][i + 1], pk.rows[j][i + 1]]])) })), sizes: pe.rows.map((r, j) => [parseInt(r[0]), r[0], pd.rows[j][0], pk.rows[j][0]]) };
  }
  const n = (s.en.duration.match(/\d+/g) || []).map(Number);
  t.dur = { en: n[1] ? `${n[0]} days · ${n[1]} nights` : `${n[0]} days`, de: n[1] ? `${n[0]} Tage · ${n[1]} Nächte` : `${n[0]} Tage`, ko: n[1] ? `${n[0]}일 · ${n[1]}박` : `${n[0]}일` };
  t.ko = { ...t.ko, duration: t.dur.ko };
  t.amount = (s.en.price.match(/\d+/) || [''])[0];
  t.days = n[0] || 0;
  t.region = t.cats.filter(c => !['top', 'signature'].includes(c)).map(c => CAT[c]);
  if (!t.region.length) t.region = [CAT[t.cats[0]]];
  t.placeEn = t.places.map(p => Array.isArray(p) ? p[0] : p);
  t.placeDe = t.places.map(p => Array.isArray(p) ? p[1] : p);
  t.placeKo = t.placeEn.map(p => { if (KO.places[p] == null) throw new Error('content/ko.json: no Korean for place ' + p); return KO.places[p]; });
  t.dest = [...new Set(t.placeEn.map(p => PLACE_AS[p] || p))];
}

const card = (t, i = 0) => `
      <article class="tour rv"${i ? ` style="--d:${(i % 3) * .08}s"` : ''} data-cat="${t.cats.join(' ')}" data-price="${t.amount}" data-days="${t.days}" data-acts="${t.acts.join(' ')}" data-dest="${t.dest.map(key).join(' ')}" data-i="${tours.indexOf(t)}">
        <a class="tour-img" href="${t.url}" tabindex="-1" aria-hidden="true">
          <img loading="lazy" src="${t.hero}" alt="">
          <span class="tag">${esc(CAT[t.cats[0]])}</span>
          <span class="dur">${CLOCK}${t.dur.en}</span>
        </a>
        <div class="tour-body">
          <h3><a href="${t.url}">${bi(t.en.title, t.de.title, t.ko?.title)}</a></h3>
          <p class="tour-route">${I.pin}<span>${bi(t.placeEn.slice(0, 4).join(' · '), t.placeDe.slice(0, 4).join(' · '), t.placeKo.slice(0, 4).join(' · '))}</span></p>
          <ul class="tour-acts">${t.acts.slice(0, 3).map(a => `<li>${ACT[a][0]}</li>`).join('')}${t.acts.length > 3 ? `<li class="n">+${t.acts.length - 3}</li>` : ''}</ul>
          <span hidden>${esc([...t.placeEn, ...t.placeDe, ...t.placeKo, t.ko.title, ...t.acts.flatMap(a => [...ACT[a], koOf(ACT[a][0])])].join(' '))}</span>
          <div class="tour-foot">
            <span class="price">from<b>${t.amount} €</b></span>
            <span class="link">View tour ${ARROW}</span>
          </div>
        </div>
      </article>`;

const stayImg = k => site.pages[STAY[k].src].hero || site.pages[STAY[k].src].sub;

// one page per tour
for (const t of tours) {
  const related = [...tours.filter(o => o !== t && o.cats.some(c => t.cats.includes(c))), ...tours.filter(o => o !== t && !o.cats.some(c => t.cats.includes(c)))].slice(0, 3);
  const bookUrl = `/?tour=${encodeURIComponent(t.en.title)}#booking`;
  page({
    file: `tours/${t.slug}/index.html`,
    title: { en: t.en.title, de: t.de.title, ko: t.ko?.title },
    desc: firstText(t.en.html),
    hero: t.hero,
    cls: 'has-bookbar no-hero',
    v2: true,
    main: (() => {
      const en = days(body(t.en.html)), de = days(body(t.de.html)), ko = days(body(t.ko.html));
      const pics = [...new Set([t.hero, ...[...t.en.html.matchAll(/<img[^>]*? src="([^"]+)"/g)].map(m => m[1])])];
      const block = (a, b, c) => [a.trim() ? `<div data-l="en">${a}</div>` : '', b.trim() ? `<div data-l="de" lang="de">${b}</div>` : '', (c.trim() || a.trim()) ? `<div data-l="ko" lang="ko">${c.trim() ? c : a}</div>` : ''].join('\n');
      const tab = (id, label, show) => show ? `<li><a href="#${id}">${label}</a></li>` : '';
      return `
<section class="tpage">
  <div class="wrap tpage-grid">
    <div class="tmain">
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><i>›</i><a href="/tours/">Tours</a><i>›</i><span>${bi(t.en.title, t.de.title, t.ko?.title)}</span></nav>
      <div class="tbadges"><span class="badge">${esc(CAT[t.cats[0]])}</span><span class="badge alt">${CLOCK}${bi(t.en.duration, t.de.duration, t.ko?.duration)}</span></div>
      <p class="tplaces">${bi(t.placeEn.slice(0, 4).join(', '), t.placeDe.slice(0, 4).join(', '), t.placeKo.slice(0, 4).join(', '))}</p>
      <h1>${bi(t.en.title, t.de.title, t.ko?.title)}</h1>
      <div class="tmeta"><button class="tpill" type="button" id="tshare" data-done="Link copied"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="15" cy="4.5" r="2.3"/><circle cx="5" cy="10" r="2.3"/><circle cx="15" cy="15.5" r="2.3"/><path d="M7 9l6-3.4M7 11l6 3.4"/></svg><span>Share</span></button><a class="tpill" href="https://wa.me/97689848514"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l1.2-3.6A7 7 0 1 1 7 16.2L3 17z"/></svg><span>Ask on WhatsApp</span></a></div>

      <div class="tgal" id="tgal">
        <div class="tgal-main">${pics.map((p, i) => `<img${i ? ' loading="lazy"' : ' class="on"'} src="${p}" alt="">`).join('')}${pics.length > 1 ? `
          <button class="tgal-nav prev" type="button" aria-label="Previous photo"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 10H4M9 5l-5 5 5 5"/></svg></button>
          <button class="tgal-nav next" type="button" aria-label="Next photo">${ARROW}</button>
          <div class="tgal-ctl"><button class="tgal-play" type="button" aria-label="Pause slideshow"></button><span class="tgal-count"><b>1</b> / ${pics.length}</span></div>` : ''}
        </div>${pics.length > 1 ? `
        <div class="tgal-thumbs">${pics.map((p, i) => `<button type="button"${i ? '' : ' class="on"'} aria-label="Photo ${i + 1}"><img loading="lazy" src="${p}" alt=""></button>`).join('')}</div>` : ''}
      </div>

      <nav class="ttabs" aria-label="Section"><ul>
        ${tab('overview', 'Overview', true)}${tab('itinerary', 'Itinerary', en.n)}${tab('details', 'Details', en.post.trim())}${tab('stay', 'Accommodation', t.stays.length)}
      </ul></nav>

      <section class="tsec" id="overview">
        <h2>Overview</h2>
        <div class="prose">
${block(en.pre, de.pre, ko.pre)}
        </div>
        <ul class="tiles">
          <li>${I.clock}<span>Duration</span><b>${bi(t.en.duration, t.de.duration, t.ko?.duration)}</b></li>
          <li>${I.price}<span>Price</span><b>${bi(t.en.price, t.de.price, t.ko?.price)}</b></li>
          <li>${I.pin}<span>Region</span><b class="sep">${t.region.map(r => `<i>${esc(r)}</i>`).join('')}</b></li>
          <li>${I.flag}<span>Destinations</span><b>${t.places.length}</b></li>
        </ul>${t.prices ? (() => { const P = t.prices, s0 = P.sizes[0][0]; return `
        <div class="tprice" id="tprice" data-prices="${esc(JSON.stringify(P))}">
          <div class="tprice-head">
            <h3>${bi(P.title[0], P.title[1], P.title[2])}</h3>
            <div class="tprice-size" role="group" aria-label="Group size">${P.sizes.map(([n, en, de, ko]) => `<button type="button" data-n="${n}" aria-pressed="${n === s0}">${bi(en, de, ko)}</button>`).join('')}</div>
          </div>
          <div class="tprice-opts" role="group" aria-label="Comfort level">${P.opts.map((o, i) => `
            <button type="button" class="tpo" data-o="${i}" aria-pressed="${!i}"><span class="tpo-n">${bi(o.en, o.de, o.ko)}</span><b>${bi(o.p[s0][0], o.p[s0][1], o.p[s0][2])}</b><small>${bi('per person', 'pro Person', '1인')}</small></button>`).join('')}
          </div>
        </div>`; })() : ''}
        <div class="tbox">
          <h3>Activities</h3>
          <ul class="acts">${t.acts.map(a => `<li>${I[ACT_ICON[a]]}<span>${ACT[a][0]}</span></li>`).join('')}</ul>
        </div>
      </section>
${en.n || de.n || ko.n ? `
      <section class="tsec" id="itinerary">
        <div class="tsec-head"><h2>Day-by-Day Itinerary</h2><div class="tsec-side"><span class="day-n">${t.days} days</span>${en.n ? `<button class="day-all" type="button" data-open="Expand all" data-close="Collapse all">Expand all</button>` : ''}</div></div>
        <div class="prose days">
${block(en.days, de.days, ko.days)}
        </div>
      </section>` : ''}${en.post.trim() || de.post.trim() || ko.post.trim() ? `
      <section class="tsec" id="details">
        <h2>Details</h2>
        <div class="prose">
${block(incl(en.post), incl(de.post), incl(ko.post))}
        </div>
      </section>` : ''}${t.stays.length ? `
      <section class="tsec" id="stay">
        <h2>Where you’ll stay</h2>
        <div class="tstay-row">${t.stays.map(k => `
          <a class="ministay" href="/stay/${STAY[k].slug}/"><img loading="lazy" src="${stayImg(k)}" alt=""><span><b>${esc(STAY[k].name)}</b><small>${esc(STAY[k].blurb)}</small></span>${ARROW}</a>`).join('')}
        </div>
      </section>` : ''}
    </div>

    <aside class="tside">
      <div class="tcard">
        <div class="tcard-top">
          <span>Booking details</span>
          <p class="tcard-price">${bi(t.en.price, t.de.price, t.ko?.price)}</p>${t.prices ? `
          <p class="tcard-opt" id="tb-opt" hidden></p>` : ''}
        </div>
        <div class="tcard-body">
          <label class="tf"><span>Select date</span><input type="date" id="tb-date"></label>
          <div class="tf"><span>Travellers</span>
            <div class="tstep"><button type="button" data-d="-1" aria-label="Fewer travellers">−</button><output id="tb-pax">2</output><button type="button" data-d="1" aria-label="More travellers">+</button></div>
          </div>
          <div class="trow"><span>Duration</span><b>${bi(t.en.duration, t.de.duration, t.ko?.duration)}</b></div>
          <a class="btn btn-blue" id="tb-go" href="${bookUrl}">Book this tour <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 14L14 6M7 6h7v7"/></svg></a>
        </div>
        <ul class="tfoot"><li><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2.5l6 2.2v4.6c0 3.7-2.5 6.7-6 8.2-3.5-1.5-6-4.5-6-8.2V4.7l6-2.2z"/></svg><span>No payment now</span></li><li>${I.clock}<span>Reply within a day</span></li></ul>
      </div>
      <div class="tcustom">
        <p>Need a custom itinerary?</p>
        <a href="/#booking">Plan a custom trip ${ARROW}</a>
      </div>
    </aside>
  </div>
</section>

<div class="bookbar">
  <div><span>${bi(t.en.duration, t.de.duration, t.ko?.duration)}</span><b>${bi(t.en.price, t.de.price, t.ko?.price)}</b></div>
  <a class="btn btn-sun" href="${bookUrl}">Book this tour</a>
</div>

<section class="more">
  <div class="wrap">
    <div class="sec-head">
      <div><span class="eyebrow">Popular tours</span><h2>More tours</h2></div>
    </div>
    <div class="tour-grid">${related.map(card).join('')}
    </div>
    <div class="center"><a class="btn btn-line" href="/tours/">See all tours ${ARROW}</a></div>
  </div>
</section>`;
    })()
  });
}

// all tours, with the category filter
page({
  file: 'tours/index.html',
  v2: true,
  title: { en: 'Tours', de: 'Touren' },
  desc: 'All tours across Mongolia: festivals, the Gobi, the northern taiga, the Altai and the eastern steppe.',
  hero: '/assets/img/header/H4SRna6UglnuzWLivsELKOoxqFcuaWSNpfNHFKzX.jpg',
  main: `${hero({
    img: '/assets/img/header/H4SRna6UglnuzWLivsELKOoxqFcuaWSNpfNHFKzX.jpg', eyebrow: 'Tours', h1: 'All tours',
    extra: `
    <p class="lead">Prices are per person. Every itinerary can be adjusted to your dates, pace and group size.</p>
    <ul class="pstats">
      <li><b>${tours.length}</b><span>Tours</span></li>
      <li><b>${new Set(tours.flatMap(t => t.cats.filter(c => !['top', 'signature'].includes(c)))).size}</b><span>Regions</span></li>
      <li><b>${Math.min(...tours.map(t => t.days))}–${Math.max(...tours.map(t => t.days))}</b><span>Days</span></li>
    </ul>`
  })}

<section id="tours" class="tlist">
  <div class="wrap tlay">
    <aside class="tfil" aria-label="Filter tours">
      <details id="tFil" open>
        <summary><b>Filters</b><i id="tFilN" hidden></i></summary>
        <div class="tfil-in">
          <button class="tfil-clear" type="button" id="tFilClear" hidden>Clear filters</button>
          <label class="tsort"><span>Sort by</span>
            <select id="tSort">
              <option value="rec">Recommended</option>
              <option value="price">Price: low to high</option>
              <option value="short">Shortest first</option>
              <option value="long">Longest first</option>
            </select>
          </label>
          <details class="tdd" open>
            <summary><span>Category</span></summary>
            <div class="chips" role="group" aria-label="Filter tours by region">
              ${CHIPS.map(([k, l], i) => `<button class="chip" aria-pressed="${!i}" data-filter="${k}">${esc(l)} <i>${k === 'all' ? tours.length : tours.filter(t => t.cats.includes(k)).length}</i></button>`).join('\n              ')}
            </div>
          </details>
          <details class="tdd">
            <summary><span>Duration</span><i data-n="dur" hidden></i></summary>
            <ul>${[['1-10', 'Up to 10 days'], ['11-15', '11–15 days'], ['16-99', '16 days or more']].map(([v, l]) => `<li><button type="button" class="tf" data-f="dur" data-v="${v}" aria-pressed="false"><span>${l}</span><i>${tours.filter(t => t.days >= +v.split('-')[0] && t.days <= +v.split('-')[1]).length}</i></button></li>`).join('')}</ul>
          </details>
          <details class="tdd">
            <summary><span>Activity</span><i data-n="act" hidden></i></summary>
            <ul>${Object.keys(ACT).filter(a => tours.some(t => t.acts.includes(a))).sort((x, y) => ACT[x][0].localeCompare(ACT[y][0])).map(a => `<li><button type="button" class="tf" data-f="act" data-v="${a}" aria-pressed="false"><span>${esc(ACT[a][0])}</span><i>${tours.filter(t => t.acts.includes(a)).length}</i></button></li>`).join('')}</ul>
          </details>
          <details class="tdd">
            <summary><span>Destination</span><i data-n="dest" hidden></i></summary>
            <ul>${[...new Set(tours.flatMap(t => t.dest))].filter(p => tours.filter(t => t.dest.includes(p)).length > 1).sort((x, y) => x.localeCompare(y)).map(p => `<li><button type="button" class="tf" data-f="dest" data-v="${key(p)}" aria-pressed="false"><span>${bi(p, p, koOf(p))}</span><i>${tours.filter(t => t.dest.includes(p)).length}</i></button></li>`).join('')}</ul>
          </details>
        </div>
      </details>
    </aside>
    <div class="tlay-main">
    <p class="ts-status" id="tsStatus" aria-live="polite" hidden></p>
    <div class="tour-list" id="tourGrid">${tours.map(card).join('')}
    </div>
    <div class="ts-empty" id="tsEmpty" hidden>
      <h3>No tours match your search</h3>
      <p>Try a different word — or tell us what you have in mind and we will plan it for you.</p>
      <div class="ts-empty-act">
        <button class="btn btn-ghost-dark" type="button" id="tsClear">Clear search</button>
        <a class="btn btn-blue" href="/#booking">Plan a custom trip</a>
      </div>
    </div>
    </div>
  </div>
</section>`
});

// search index used by the header search on every page
write('assets/js/tours.js', '// generated by tools/build.mjs\nwindow.MT_TOURS = ' + JSON.stringify(tours.map(t => ({
  url: t.url, en: t.en.title, de: t.de.title, ko: t.ko.title, img: t.hero, pop: !!t.pop, dur: t.dur,
  price: { en: t.en.price, de: t.de.price, ko: t.ko.price },
  places: [...new Set([...t.placeEn, ...t.placeDe, ...t.placeKo])].join(' '), acts: t.acts.flatMap(a => ACT[a]).join(' ')
})), null, 1) + ';\n');

/* ---------- where to stay ---------- */
for (const [k, st] of Object.entries(STAY)) {
  const p = site.pages[st.src], with_ = tours.filter(t => t.stays.includes(k));
  page({
    file: `stay/${st.slug}/index.html`,
    title: { en: p.en.title, de: p.de.title, ko: p.ko?.title },
    desc: firstText(p.en.html),
    hero: stayImg(k),
    main: `${hero({ img: stayImg(k), crumbs: [['Where to Stay', '/stay/']], eyebrow: 'Where to Stay', h1: bi(p.en.title, p.de.title, p.ko?.title) })}
${subnav(Object.values(STAY).map(x => [x.name, `/stay/${x.slug}/`]), `/stay/${st.slug}/`)}
${doc({ en: p.en.html, de: p.de.html, ko: p.ko.html })}
${with_.length ? `
<section class="more">
  <div class="wrap">
    <div class="sec-head">
      <div><span class="eyebrow">Tours</span><h2>Tours with this kind of stay</h2></div>
    </div>
    <div class="tour-grid">${with_.map(card).join('')}
    </div>
  </div>
</section>` : ''}`
  });
}
page({
  file: 'stay/index.html',
  title: { en: 'Where to Stay', de: 'Unterkünfte' },
  desc: 'Ger camps, nomadic family stays, tent camping, guest houses and hotels in Mongolia.',
  hero: '/assets/img/subheader/gpRihEFM5YaEutQk0dJ4lSVV2xixneDT7jSZJybs.jpg',
  main: `${hero({ img: '/assets/img/subheader/gpRihEFM5YaEutQk0dJ4lSVV2xixneDT7jSZJybs.jpg', eyebrow: 'Where you’ll stay', h1: 'Where to Stay', extra: '\n    <p class="lead">Choose how close you want to be to nomadic life. Most tours combine several kinds of stay.</p>' })}

<section class="doc">
  <div class="wrap">
    <div class="stay-all">${Object.entries(STAY).map(([k, st]) => `
      <a class="stay" href="/stay/${st.slug}/">
        <img loading="lazy" src="${stayImg(k)}" alt="">
        <div><h3>${esc(st.name)}</h3><span>${esc(st.blurb)}</span></div>
      </a>`).join('')}
    </div>
  </div>
</section>`
});

/* ---------- plain content pages ---------- */
const DOCS = [
  ['about-mongolia', 'about_list'],
  ['about-us', 'news_about'],
  ['terms', 'reservations_terms'],
  ['seasons/spring', 'about_frahling', 'Seasons'],
  ['seasons/summer', 'about_summer', 'Seasons'],
  ['seasons/autumn', 'about_herbst', 'Seasons'],
  ['seasons/winter', 'about_winter', 'Seasons']
];
const SEASONS = [['Spring', '/seasons/spring/'], ['Summer', '/seasons/summer/'], ['Autumn', '/seasons/autumn/'], ['Winter', '/seasons/winter/']];
const LEGAL = [['FAQ', '/faq/'], ['Privacy Policy', '/privacy/'], ['Terms of Service', '/terms/'], ['Refund Policy', '/refund/']];
/* About Us: the same words as the old page, laid out as an intro, three cards, a few numbers and the team card */
function aboutUs(p) {
  const part = l => { const h = p[l].html, ps = [...h.split('<h2>')[1].matchAll(/<p>([\s\S]*?)<\/p>/g)].map(m => m[1].trim());
    const info = (h.match(/<p><strong>[^<]*<\/strong><br>([\s\S]*?)<\/p>/) || [, ''])[1].split(/<br>\s*/).map(s => s.trim());
    return { h2: (h.match(/<h2>([^<]*)<\/h2>/) || [, ''])[1], ps, img: (h.match(/<img src="([^"]+)"/) || [, ''])[1], name: (h.match(/<h3>([^<]*)<\/h3>/) || [, ''])[1], role: (h.match(/<p><strong>([^<]*)<\/strong><\/p>/) || [, ''])[1], company: (h.match(/<p><strong>([^<]*)<\/strong><br>/) || [, ''])[1], address: (info.find(s => /^(Address|Adresse|주소)\s*:/.test(s)) || '').replace(/^[^:]+:\s*/, '') }; };
  const e = part('en'), d = part('de'), k = part('ko');
  const pics = ['nomadic-tour', 'land-of-the-tsaatans', 'gobi-desert-highlights'].map(s => (tours.find(t => t.slug === s) || tours[0]).hero);
  const icons = [I.ger, I.mountain, I.temple];
  const stats = [[tours.length, 'Tours', 'Touren', '투어'], [new Set(tours.flatMap(t => t.cats.filter(c => !['top', 'signature'].includes(c)))).size, 'Regions', 'Regionen', '지역'], [Object.keys(STAY).length, 'Ways to stay', 'Unterkunftsarten', '숙박 형태'], [Math.max(...tours.map(t => t.days)), 'Days, the longest tour', 'Tage, die längste Reise', '일, 가장 긴 투어']];
  const html = s => s;
  return `
<section class="au">
  <div class="wrap au-intro">
    <div class="au-lead">
      <span class="eyebrow">${bi(e.h2, d.h2, k.h2)}</span>
      <p class="au-big">${biRaw(html(e.ps[0]), html(d.ps[0]), html(k.ps[0]))}</p>
      <ul class="au-stats">${stats.map(s => `<li><b>${s[0]}</b><span>${bi(s[1], s[2], s[3])}</span></li>`).join('')}</ul>
    </div>
    <div class="au-pics">${pics.map(s => `<img loading="lazy" src="${s}" alt="">`).join('')}</div>
  </div>
  <div class="wrap au-cards">${e.ps.slice(1).map((t, i) => `
    <article class="au-card"><i>${icons[i % 3]}</i><p>${biRaw(html(t), html(d.ps[i + 1] || t), html(k.ps[i + 1] || t))}</p></article>`).join('')}
  </div>
  <div class="wrap">
    <div class="au-team">
      <img class="au-photo" loading="lazy" src="${e.img}" alt="${esc(e.name)}">
      <div class="au-who">
        <h2>${esc(e.name)}</h2>
        <p class="au-role">${bi(e.role, d.role, k.role)}</p>
        <p class="au-co">${bi(e.company, d.company, k.company)}</p>
        <p class="au-addr">${I.pin}<span>${bi(e.address, d.address, k.address)}</span></p>
        <div class="au-acts">
          <a class="au-btn" href="tel:+97689077667">${ico('<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>')}<span>+976 8907 7667</span></a>
          <a class="au-btn" href="https://wa.me/97689848514">${ico('<path d="M3.500 20.500l1.300-4.200A8.500 8.500 0 1 1 8 19.500l-4.500 1z"/>')}<span>WhatsApp</span></a>
          <a class="au-btn" href="mailto:Info@mongoleitour.com">${ico('<path d="M3.5 6.500h17v11h-17zM3.5 7l8.5 6.500L20.5 7"/>')}<span>Info@mongoleitour.com</span></a>
        </div>
      </div>
    </div>
  </div>
</section>`;
}
for (const [dir, src, eyebrow] of DOCS) {
  const p = site.pages[src], img = p.sub || '/assets/img/header/lnZd6CJf6GAo9To3mRhgKBO0DRZgpuVc6EyONVmB.jpg';
  page({
    file: `${dir}/index.html`,
    title: { en: p.en.title, de: p.de.title, ko: p.ko?.title },
    desc: firstText(p.en.html),
    hero: img,
    cls: src === 'about_list' ? 'p-about' : src === 'news_about' ? 'p-us' : '',
    main: `${hero({ img, eyebrow, crumbs: eyebrow ? [['Seasons', '/#seasons']] : [], h1: bi(p.en.title, p.de.title, p.ko?.title) })}${eyebrow ? subnav(SEASONS, `/${dir}/`) : dir === 'terms' ? subnav(LEGAL, '/terms/') : ''}
${src === 'news_about' ? aboutUs(p) : doc({ en: p.en.html, de: p.de.html, ko: p.ko.html, wide: src !== 'reservations_terms', post: src === 'about_list' ? aboutMarkup : undefined })}`
  });
}

/* ---------- FAQ, privacy, refund: texts in content/legal.mjs ---------- */
{
  const img = '/assets/img/header/lnZd6CJf6GAo9To3mRhgKBO0DRZgpuVc6EyONVmB.jpg';
  for (const [dir, p] of [['privacy', PRIVACY], ['refund', REFUND]]) page({
    file: `${dir}/index.html`, title: p.title, desc: firstText(p.en), hero: img, cls: 'p-legal',
    main: `${hero({ img, h1: bi(p.title.en, p.title.de, p.title.ko) })}${subnav(LEGAL, `/${dir}/`)}
${doc({ en: p.en, de: p.de, ko: p.ko })}`
  });
  page({
    file: 'faq/index.html', title: FAQ.title, desc: 'Booking, payment, cancellation and travelling in Mongolia: short answers to the questions our guests ask most.', hero: img, cls: 'p-legal',
    main: `${hero({ img, h1: bi(FAQ.title.en, FAQ.title.de, FAQ.title.ko) })}${subnav(LEGAL, '/faq/')}
<section class="doc"><div class="wrap faq">${FAQ.groups.map(g => `
  <div class="faq-g">
    <h2>${bi(g.en, g.de, g.ko)}</h2>
    <div>${g.items.map(q => `
      <details class="faq-q"><summary>${bi(q.en[0], q.de[0], q.ko?.[0])}</summary><div class="faq-a">${biBlock(q.en[1], q.de[1], q.ko?.[1])}</div></details>`).join('')}
    </div>
  </div>`).join('')}
</div></section>`
  });
}

/* ---------- blog: the About Mongolia articles, one page each (same words) ---------- */
// split a text at its top-level <h2>s; a top-level <div> after some text ends a part
function h2parts(html) {
  const parts = []; let depth = 0, cur = null;
  for (const m of html.matchAll(/<(\/?)(div|h2)\b[^>]*>/g)) {
    if (m[2] === 'div') {
      if (!m[1] && !depth && cur && html.slice(cur.from, m.index).replace(/<[^>]+>/g, '').trim()) { cur.to = m.index; cur = null; }
      depth += m[1] ? -1 : 1;
    } else if (!m[1] && !depth) {
      if (cur) cur.to = m.index;
      const end = html.indexOf('</h2>', m.index);
      cur = { title: html.slice(m.index + m[0].length, end).replace(/<[^>]+>/g, '').trim(), from: end + 5, to: html.length };
      parts.push(cur);
    }
  }
  return parts.map(p => ({ title: p.title, html: html.slice(p.from, p.to).trim() }));
}
const BLOG = (() => {
  const p = site.pages.about_list, en = h2parts(p.en.html), de = h2parts(p.de.html), ko = h2parts(p.ko.html);
  if (en.length !== de.length || en.length !== ko.length) throw new Error('About Mongolia: EN, DE and KO have different sections');
  // the first "Food and Drink" part says the same as "Dining Experience", so only the second is used
  return [0, 2, 3, 4, 5].filter(i => en[i]).map(i => {
    const img = (en[i].html.match(/<img[^>]*? src="([^"]+)"/) || [])[1] || p.sub;
    return { en: en[i], de: de[i], ko: ko[i], img, slug: key(en[i].title).replace(/^-|-$/g, ''), url: `/blog/${key(en[i].title).replace(/^-|-$/g, '')}/` };
  });
})();
const blogCard = b => `
      <a class="bcard" href="${b.url}">
        <span class="bcard-img"><img loading="lazy" src="${b.img}" alt=""><span class="h2-badge">About Mongolia</span></span>
        <h3>${bi(b.en.title, b.de.title, b.ko?.title)}</h3>
        <p>${bi(firstText(b.en.html).slice(0, 120) + '…', firstText(b.de.html).slice(0, 120) + '…', firstText(b.ko.html).slice(0, 75) + '…')}</p>
        <span class="bcard-more">${bi('Read more', 'Weiterlesen', '더 읽기')} ${ARROW}</span>
      </a>`;
const BLOG_HERO = '/assets/img/header/lnZd6CJf6GAo9To3mRhgKBO0DRZgpuVc6EyONVmB.jpg';
page({
  file: 'blog/index.html',
  v2: true,
  title: { en: 'Blog', de: 'Blog' },
  desc: 'Stories and travel notes about Mongolia: food with nomad families, the weather, Tsagaan Sar and the Naadam festival.',
  hero: BLOG_HERO,
  main: `${hero({ img: BLOG_HERO, eyebrow: 'Blog', h1: 'Stories from Mongolia' })}
<section class="h2-sec blog-list">
  <div class="wrap">
    <div class="bgrid">${BLOG.map(blogCard).join('')}
    </div>
  </div>
</section>`
});
for (const b of BLOG) {
  page({
    file: `blog/${b.slug}/index.html`,
    v2: true,
    title: { en: b.en.title, de: b.de.title, ko: b.ko?.title },
    desc: firstText(b.en.html),
    hero: b.img,
    main: `${hero({ img: b.img, crumbs: [['Blog', '/blog/']], h1: bi(b.en.title, b.de.title, b.ko?.title) })}
<section class="doc">
  <div class="wrap">
    <article class="prose narrow">
${biBlock(aboutMarkup(body(b.en.html)), aboutMarkup(body(b.de.html)), aboutMarkup(body(b.ko.html)))}
    </article>
  </div>
</section>
<section class="h2-sec blog-more">
  <div class="wrap">
    <div class="h2-head"><h2>More stories</h2></div>
    <div class="bgrid">${BLOG.filter(o => o !== b).slice(0, 3).map(blogCard).join('')}
    </div>
  </div>
</section>`
  });
}

/* ---------- contact ---------- */
{
  const c = site.contact;
  const lab = i => bi(c.en.labels[i], c.de.labels[i], c.ko?.labels[i]);
  // the office is in Ulaanbaatar: a city photo instead of the old letters picture
  const CONTACT_HERO = '/assets/img/header/3qrLE1y6zt8eUF0RsLX2GINxdt0QS2iEfm1N3XTN.jpg';
  page({
    file: 'contact/index.html',
    title: { en: c.en.title, de: c.de.title, ko: c.ko?.title },
    desc: 'Contact Mongolei Tour in Ulaanbaatar: address, phone, WhatsApp and email.',
    hero: CONTACT_HERO,
    main: `${hero({ img: CONTACT_HERO, h1: bi(c.en.title, c.de.title, c.ko?.title) })}

<section class="ct">
  <div class="wrap ct-grid">
    <aside class="ct-info">
      <h2>${bi('Get in touch', 'Kontakt')}</h2>
      <p class="ct-lead">${bi('We usually answer within one working day.', 'Wir antworten in der Regel innerhalb eines Werktages.')}</p>
      <ul class="ct-rows">
        <li><i>${I.pin}</i><div><span>${bi('Office', 'Büro')}</span><p>${biRaw(c.en.ps[0], c.de.ps[0] || c.en.ps[0], c.ko.ps[0] || c.en.ps[0])}</p></div></li>
        <li><i>${ico('<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>')}</i><div><span>${bi(c.en.heads[2], c.de.heads[2], c.ko?.heads[2])}</span><p><a href="tel:+97689077667">${c.en.ps[1]}</a></p></div></li>
        <li><i>${ico('<path d="M3.500 20.500l1.300-4.200A8.500 8.500 0 1 1 8 19.500l-4.500 1z"/>')}</i><div><span>WhatsApp</span><p><a href="https://wa.me/97689848514">+976 8984 8514</a></p></div></li>
        <li><i>${ico('<path d="M3.5 6.500h17v11h-17zM3.5 7l8.5 6.500L20.5 7"/>')}</i><div><span>${bi(c.en.heads[3], c.de.heads[3], c.ko?.heads[3])}</span><p><a href="mailto:${c.en.ps[3]}">${c.en.ps[3]}</a></p></div></li>
      </ul>
    </aside>
    <form class="form ct-form" id="contactForm" data-mailto="Info@mongoleitour.com">
      <h3>${bi(c.en.heads[4], c.de.heads[4], c.ko?.heads[4])}</h3>
      <div class="fields">
        <div class="field"><label for="c-name">${lab(0)}</label><input id="c-name" name="name" autocomplete="name" required></div>
        <div class="field"><label for="c-email">${lab(1)}</label><input id="c-email" name="email" type="email" autocomplete="email" required></div>
        <div class="field full"><label for="c-subject">${lab(2)}</label><input id="c-subject" name="subject"></div>
        <div class="field full"><label for="c-message">${lab(3)}</label><textarea id="c-message" name="message" rows="6" required></textarea></div>
      </div>
      <button class="btn btn-blue" type="submit">${lab(4)} ${ARROW}</button>
    </form>
  </div>${c.en.map ? `
  <div class="wrap"><div class="ct-map"><iframe class="map" src="${esc(c.en.map)}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map"></iframe></div></div>` : ''}
</section>`
  });
}

/* ---------- / : home page (photo hero, tour carousel, feature split); the hand-written layout moves to /home-2/ ---------- */
write('home-2/index.html', home.replace(/(<meta name="description"[^>]*>)/, '$1\n<meta name="robots" content="noindex">'));
{
  // Home 2 hero: the sharpest wide photos on the site (1920px and up), a new one every 3 seconds
  const HERO_SRC = ['header/lnZd6CJf6GAo9To3mRhgKBO0DRZgpuVc6EyONVmB.jpg', 'header/H4SRna6UglnuzWLivsELKOoxqFcuaWSNpfNHFKzX.jpg', 'imageupload/Yr1lzOJXieIGy6ySJ6NJZOvIKtvmGJouFIcoICwX.jpg', 'header/s7ArhKRxbA756cL97Rg1uAtDZjEUoqRcQVMvee56.jpg', 'header/Ik3SotG8Naezb9xJQkTgPJe5AeH1TotWyGsAUbQG.jpg'];
  const HERO_IMGS = '<div class="hero-media" id="heroMedia" data-gap="3000" aria-hidden="true">' + HERO_SRC.map((s, i) => '\n    <img' + (i ? ' loading="lazy"' : ' class="on"') + ' src="/assets/img/' + s + '" alt="">').join('') + '\n  </div>';
  const nImgs = (HERO_IMGS.match(/<img/g) || []).length;
  const ic = d => '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + d + '</svg>';
  const CH = d => '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' + d + '"/></svg>';
  const h2card = t => `
        <article class="h2-card">
          <a class="h2-card-img" href="${t.url}" tabindex="-1" aria-hidden="true">
            <img loading="lazy" src="${t.hero}" alt="">
            <span class="h2-badge">${esc(CAT[t.cats[0]])}</span>
            <span class="h2-dur">${CLOCK}${t.dur.en}</span>
          </a>
          <h3><a href="${t.url}">${bi(t.en.title, t.de.title, t.ko?.title)}</a></h3>
          <p>${bi(t.placeEn.slice(0, 4).join(' · '), t.placeDe.slice(0, 4).join(' · '), t.placeKo.slice(0, 4).join(' · '))}</p>
          <div class="h2-card-foot"><span class="price">from<b>${t.amount} €</b></span><a class="h2-more" href="${t.url}">View tour ${ARROW}</a></div>
        </article>`;
  const feats = [
    ['<path d="M3 10 17 4l-4 13-3-5-7-2z"/>', 'Send your request', 'Pick a tour, or simply tell us what you’d like to see.'],
    ['<path d="M4 5h12M4 10h12M4 15h7"/>', 'Get a personal plan', 'We reply with a route, dates and a clear price.'],
    ['<circle cx="10" cy="7" r="3"/><path d="M4 17c.6-3.2 3-5 6-5s5.4 1.8 6 5"/>', 'Travel with a local team', 'Guide, driver and stays — all arranged for you.'],
    ['<path d="m10 3 2.1 4.6 4.9.600-3.6 3.4.900 4.900L10 14.1 5.7 16.500l.900-4.900L3 8.200l4.9-.600L10 3z"/>', 'Book a tour', 'We usually answer within one working day.'],
  ];
  const SEC = id => (home.match(new RegExp('<section[^>]*id="' + id + '"[\\s\\S]*?</section>')) || [''])[0];
  const MORE = (sec, href, label) => { const i = sec.lastIndexOf("</div>"); return i < 0 ? sec : sec.slice(0, i) + `  <p class="h2-all"><a class="h2-btn" href="${href}">${label} ${ARROW}</a></p>
  ` + sec.slice(i); };
  // photo beside "Tell us your dates": a sharp, full-size picture (the Gobi tour's own photo is too small for this size)
  // destinations: the five regions, each with its tour count, its most-visited places and a photo of one of its tours
  const used = new Set();
  const DEST = ['central', 'north', 'south', 'east', 'west'].map(k => {
    const ts = tours.filter(t => t.cats.includes(k));
    const count = (pick) => { const c = {}; ts.forEach(t => pick(t).forEach(p => { if (!/Ulaanbaatar/.test(p)) c[p] = (c[p] || 0) + 1; })); return Object.keys(c).sort((a, b) => c[b] - c[a]).slice(0, 3); };
    const own = ts.find(t => !used.has(t.hero)) || ts[0]; if (own) used.add(own.hero);
    return { k, n: ts.length, img: own ? own.hero : '', en: count(t => t.placeEn), de: count(t => t.placeDe) };
  }).filter(d => d.n);
  const gobi = { ...(tours.find(t => t.slug === 'eagle-festival-trip') || tours[0]), hero: '/assets/img/imageupload/mh1OnPCdsczT3M5MsaRD6dvIJyhAwszm0dPw4Ron.jpg' };
  write('index.html', `<!DOCTYPE html>
<html lang="en" data-title-en="Mongolei Tour — Mongolian Tour Agency" data-title-de="Mongolei Tour — Mongolei-Reiseagentur" data-title-ko="Mongolei Tour — 몽골 전문 여행사">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
${(home.match(/<title>[\s\S]*?<meta name="description"[^>]*>/) || [''])[0]}
${HEAD_LINKS}<link rel="preload" as="image" href="/assets/img/${HERO_SRC[0]}">
<link rel="stylesheet" href="/assets/css/site.css">
</head>
<body class="home2 hdr-w">

${HEADER}<main>
<section class="h2-hero" style="padding:0">
  ${HERO_IMGS}
  <div class="wrap h2-hero-in">
    <h1 class="sr-only" data-l>Mongolei Tour — Mongolian Tour Agency</h1>
    <div class="h2-hero-foot">
      <div class="h2-hero-l">
        <div class="dots" id="heroDots" hidden></div>
      </div>
      <a class="h2-scroll" href="#h2-tours" aria-label="Scroll down"><i></i><span>Scroll</span></a>
      <div class="h2-hero-r">
        <h2 data-h="hero">The land of the <em>endless</em> sky.</h2>
        <p>Ride across open steppe, sleep in a nomad’s ger, stand in the roar of Naadam. Every journey is planned and guided by our local team in Ulaanbaatar.</p>
        <a class="h2-btn" href="#h2-tours">Explore tours ${ARROW}</a>
      </div>
    </div>
  </div>
</section>

<section class="h2-sec" id="h2-tours">
  <div class="wrap">
    <div class="h2-head">
      <h2>Popular tours</h2>
      <div class="h2-nav"><button type="button" id="h2Prev" aria-label="Previous">${CH('M12.5 4 6.5 10l6 6')}</button><button type="button" id="h2Next" aria-label="Next">${CH('M7.5 4l6 6-6 6')}</button></div>
    </div>
    <div class="h2-row" id="h2Row">${tours.map(h2card).join('')}
    </div>
    <p class="h2-all"><a class="h2-btn" href="/tours/">See all tours ${ARROW}</a></p>
  </div>
</section>

<section class="h2-sec h2-dest" id="destinations">
  <div class="wrap">
    <div class="h2-head">
      <h2>Destinations</h2>
      <a class="h2-link" href="/tours/">All tours ${ARROW}</a>
    </div>
    <div class="dgrid">${DEST.map(d => `
      <a class="dcard" href="/tours/?cat=${d.k}">
        <img loading="lazy" src="${d.img}" alt="">
        <span class="dcard-n">${d.n} ${d.n === 1 ? 'tour' : 'tours'}</span>
        <span class="dcard-txt"><b>${esc(CAT[d.k])}</b><small>${bi(d.en.join(' · '), d.de.join(' · '))}</small></span>
        <i class="dcard-go">${ARROW}</i>
      </a>`).join('')}
    </div>
  </div>
</section>

${MORE(SEC('signature'), '/tours/?cat=signature', 'All signature tours')}

<section class="h2-sec h2-split">
  <div class="wrap h2-split-in">
    <div>
      <h2 data-h="book">Tell us your dates. <em>We’ll do the rest.</em></h2>
      <p class="h2-lead">Whether you need help planning an itinerary or just have a question, our team is here for every step of your journey to Mongolia.</p>
      <ul class="h2-feats">${feats.map(f => '\n        <li><i>' + ic(f[0]) + '</i><b>' + f[1] + '</b><span>' + f[2] + '</span></li>').join('')}
      </ul>
      <a class="h2-btn" href="#booking">Plan my trip ${ARROW}</a>
    </div>
    <a class="h2-photo" href="${gobi.url}">
      <img loading="lazy" src="${gobi.hero}" alt="">
      <span class="h2-badge">${esc(CAT[gobi.cats[0]])}</span>
      <span class="h2-pill">${bi(gobi.en.title, gobi.de.title, gobi.ko?.title)}</span>
    </a>
  </div>
</section>

${SEC('seasons')}

<section class="h2-sec h2-blog" id="blog">
  <div class="wrap">
    <div class="h2-head">
      <h2>From our blog</h2>
      <a class="h2-link" href="/blog/">All stories ${ARROW}</a>
    </div>
    <div class="bgrid">${BLOG.slice(0, 3).map(blogCard).join('')}
    </div>
  </div>
</section>

${SEC('gallery')}
</main>

${FOOTER2.replace('</body>', '').replace(/<script src="\/assets\/js\/site\.js"><\/script>/, m => m + `
<script>
(function(){
  var row = document.getElementById('h2Row');
  function step(d){ var c = row.querySelector('.h2-card'); row.scrollBy({left: d * (c.offsetWidth + 16) * 2, behavior:'smooth'}); }
  document.getElementById('h2Prev').addEventListener('click', function(){ step(-1); });
  document.getElementById('h2Next').addEventListener('click', function(){ step(1); });
})();
</script>`)}</body>
</html>
`);
}

if (KO_MISS.size) console.warn('No Korean in content/ko.json for:\n  ' + [...KO_MISS].join('\n  '));
console.log(`built ${tours.length} tour pages, tours/, stay/ (${Object.keys(STAY).length}), ${DOCS.length} content pages, contact/`);
