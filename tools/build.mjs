// Builds every page except the home page.
//
//   node tools/build.mjs
//
// index.html is written by hand and is the source of the shared header, mobile
// menu and footer: this script copies them into each generated page, so run it
// again after changing the navigation or footer there.
//
// content/site.json   texts copied word for word from mongoleitour.com (EN + DE)
// content/tours.json  category, places, activities and stays of each tour
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const read = f => fs.readFileSync(path.join(ROOT, f), 'utf8');
const write = (f, s) => { const p = path.join(ROOT, f); fs.mkdirSync(path.dirname(p), { recursive: true }); fs.writeFileSync(p, s); };

const site = JSON.parse(read('content/site.json'));
const tours = JSON.parse(read('content/tours.json')).tours;
const home = read('index.html');

/* ---------- shared shell, taken from index.html ---------- */
const cut = (from, to) => { const a = home.indexOf(from), b = home.indexOf(to, a); if (a < 0 || b < 0) throw new Error('index.html: cannot find ' + from); return home.slice(a, b); };
const onSubpage = s => s.replace(/href="#(booking|seasons|tours|stay|gallery|signature)"/g, 'href="/#$1"');
const HEAD_LINKS = cut('<link rel="icon"', '<link rel="preload"');
const HEADER = onSubpage(cut('<!-- =============== HEADER', '<main>'));
const FOOTER = onSubpage(cut('<!-- =============== FOOTER', '</body>'));

/* ---------- helpers ---------- */
const esc = s => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
// text that exists in both languages; the stylesheet shows the block matching <html lang>
const bi = (en, de) => `<span data-l="en">${esc(en)}</span><span data-l="de" lang="de">${esc(de ?? en)}</span>`;
const biBlock = (en, de) => `<div data-l="en">${en}</div>\n<div data-l="de" lang="de">${de}</div>`;
// width hints kept from the old site's inline images
const body = html => html.replace(/<img([^>]*?) data-w="(\d+)"([^>]*)>/g, (m, a, w, b) => /class="f[lr]"/.test(a + b) ? `<img${a}${b} style="--w:${w}%">` : `<img${a}${b} style="width:${w}%">`);
const ARROW = '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg>';
const CLOCK = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="6.2"/><path d="M8 4.5V8l2.3 1.5" stroke-linecap="round"/></svg>';

function page({ file, title, desc, hero, main }) {
  const t = l => esc(`${title[l] ?? title.en} — Mongolei Tour`);
  write(file, `<!DOCTYPE html>
<html lang="en" data-title-en="${t('en')}" data-title-de="${t('de')}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>${t('en')}</title>
<meta name="description" content="${esc(desc)}">
${HEAD_LINKS}<link rel="preload" as="image" href="${hero}">
<link rel="stylesheet" href="/assets/css/site.css">
</head>
<body class="inner">

${HEADER}<main>
${main}
</main>

${FOOTER}</body>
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
  t.en = s.en; t.de = s.de; t.hero = s.hero; t.url = `/tours/${t.slug}/`;
  const n = (s.en.duration.match(/\d+/g) || []).map(Number);
  t.dur = { en: n[1] ? `${n[0]} days · ${n[1]} nights` : `${n[0]} days`, de: n[1] ? `${n[0]} Tage · ${n[1]} Nächte` : `${n[0]} Tage` };
  t.amount = (s.en.price.match(/\d+/) || [''])[0];
  t.placeEn = t.places.map(p => Array.isArray(p) ? p[0] : p);
  t.placeDe = t.places.map(p => Array.isArray(p) ? p[1] : p);
}

const card = (t, i = 0) => `
      <article class="tour rv"${i ? ` style="--d:${(i % 3) * .08}s"` : ''} data-cat="${t.cats.join(' ')}">
        <a class="tour-img" href="${t.url}" tabindex="-1" aria-hidden="true">
          <img loading="lazy" src="${t.hero}" alt="">
          <span class="tag">${esc(CAT[t.cats[0]])}</span>
          <span class="dur">${CLOCK}${t.dur.en}</span>
        </a>
        <div class="tour-body">
          <h3><a href="${t.url}">${bi(t.en.title, t.de.title)}</a></h3>
          <p>${bi(t.placeEn.slice(0, 5).join(' · '), t.placeDe.slice(0, 5).join(' · '))}</p>
          <span hidden>${esc([...t.placeEn, ...t.placeDe, ...t.acts.flatMap(a => ACT[a])].join(' '))}</span>
          <div class="tour-foot">
            <span class="price">from<b>${t.amount} €</b></span>
            <span class="link">View tour ${ARROW}</span>
          </div>
        </div>
      </article>`;

// one page per tour
for (const t of tours) {
  const related = [...tours.filter(o => o !== t && o.cats.some(c => t.cats.includes(c))), ...tours.filter(o => o !== t && !o.cats.some(c => t.cats.includes(c)))].slice(0, 3);
  const bookUrl = `/?tour=${encodeURIComponent(t.en.title)}#booking`;
  page({
    file: `tours/${t.slug}/index.html`,
    title: { en: t.en.title, de: t.de.title },
    desc: firstText(t.en.html),
    hero: t.hero,
    main: `${hero({
      img: t.hero, crumbs: [['Tours', '/tours/']], eyebrow: esc(CAT[t.cats[0]]), h1: bi(t.en.title, t.de.title),
      extra: `
    <ul class="tfacts">
      <li>${CLOCK}${bi(t.en.duration, t.de.duration)}</li>
      <li>${bi(t.en.price, t.de.price)}</li>
    </ul>
    <div class="hero-cta">
      <a class="btn btn-sun" href="${bookUrl}">Book this tour ${ARROW}</a>
      <a class="btn btn-ghost" href="#itinerary">Itinerary &amp; details</a>
    </div>`
    })}

<section class="tsum">
  <div class="wrap tsum-grid">
    <div>
      <h2>Destinations</h2>
      <ul class="tags">${t.places.map((p, i) => `<li>${bi(t.placeEn[i], t.placeDe[i])}</li>`).join('')}</ul>
    </div>
    <div>
      <h2>Activities</h2>
      <ul class="tags">${t.acts.map(a => `<li>${ACT[a][0]}</li>`).join('')}</ul>
    </div>${t.stays.length ? `
    <div>
      <h2>Where you’ll stay</h2>
      <ul class="tags links">${t.stays.map(k => `<li><a href="/stay/${STAY[k].slug}/">${esc(STAY[k].name)}</a></li>`).join('')}</ul>
    </div>` : ''}
  </div>
</section>

<section class="tbody" id="itinerary">
  <div class="wrap tbody-grid">
    <article class="prose">
${biBlock(body(t.en.html), body(t.de.html))}
    </article>
    <aside class="tcard">
      <h2>${bi(t.en.title, t.de.title)}</h2>
      <dl>
        <div><dt>Duration</dt><dd>${bi(t.en.duration, t.de.duration)}</dd></div>
        <div><dt>Price</dt><dd>${bi(t.en.price, t.de.price)}</dd></div>
      </dl>
      <a class="btn btn-blue" href="${bookUrl}">Book this tour ${ARROW}</a>
      <a class="btn btn-ghost-dark" href="https://wa.me/97689848514">Ask on WhatsApp</a>
      <p>No payment now — this is only a request.</p>
    </aside>
  </div>
</section>

<section class="more">
  <div class="wrap">
    <div class="sec-head">
      <div><span class="eyebrow">Popular tours</span><h2>More tours</h2></div>
    </div>
    <div class="tour-grid">${related.map(card).join('')}
    </div>
    <div class="center"><a class="btn btn-line" href="/tours/">See all tours ${ARROW}</a></div>
  </div>
</section>`
  });
}

// all tours, with the category filter
page({
  file: 'tours/index.html',
  title: { en: 'Tours', de: 'Touren' },
  desc: 'All tours across Mongolia: festivals, the Gobi, the northern taiga, the Altai and the eastern steppe.',
  hero: '/assets/img/header/H4SRna6UglnuzWLivsELKOoxqFcuaWSNpfNHFKzX.jpg',
  main: `${hero({ img: '/assets/img/header/H4SRna6UglnuzWLivsELKOoxqFcuaWSNpfNHFKzX.jpg', eyebrow: 'Tours', h1: 'All tours', extra: '\n    <p class="lead">Prices are per person. Every itinerary can be adjusted to your dates, pace and group size.</p>' })}

<section id="tours" class="tlist">
  <div class="wrap">
    <div class="chips" role="group" aria-label="Filter tours by region">
      ${CHIPS.map(([k, l], i) => `<button class="chip" aria-pressed="${!i}" data-filter="${k}">${esc(l)}</button>`).join('\n      ')}
    </div>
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
</section>`
});

// search index used by the header search on every page
write('assets/js/tours.js', '// generated by tools/build.mjs\nwindow.MT_TOURS = ' + JSON.stringify(tours.map(t => ({
  url: t.url, en: t.en.title, de: t.de.title, img: t.hero, pop: !!t.pop, dur: t.dur,
  price: { en: t.en.price, de: t.de.price },
  places: [...new Set([...t.placeEn, ...t.placeDe])].join(' '), acts: t.acts.flatMap(a => ACT[a]).join(' ')
})), null, 1) + ';\n');

/* ---------- where to stay ---------- */
const stayImg = k => site.pages[STAY[k].src].hero || site.pages[STAY[k].src].sub;
for (const [k, st] of Object.entries(STAY)) {
  const p = site.pages[st.src], with_ = tours.filter(t => t.stays.includes(k));
  page({
    file: `stay/${st.slug}/index.html`,
    title: { en: p.en.title, de: p.de.title },
    desc: firstText(p.en.html),
    hero: stayImg(k),
    main: `${hero({ img: stayImg(k), crumbs: [['Where to Stay', '/stay/']], eyebrow: 'Where to Stay', h1: bi(p.en.title, p.de.title) })}

<section class="doc">
  <div class="wrap">
    <article class="prose narrow">
${biBlock(body(p.en.html), body(p.de.html))}
    </article>
  </div>
</section>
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
for (const [dir, src, eyebrow] of DOCS) {
  const p = site.pages[src], img = p.sub || '/assets/img/header/lnZd6CJf6GAo9To3mRhgKBO0DRZgpuVc6EyONVmB.jpg';
  page({
    file: `${dir}/index.html`,
    title: { en: p.en.title, de: p.de.title },
    desc: firstText(p.en.html),
    hero: img,
    main: `${hero({ img, eyebrow, h1: bi(p.en.title, p.de.title) })}

<section class="doc">
  <div class="wrap">
    <article class="prose${src === 'reservations_terms' ? ' narrow' : ''}">
${biBlock(body(p.en.html), body(p.de.html))}
    </article>
  </div>
</section>`
  });
}

/* ---------- contact ---------- */
{
  const c = site.contact;
  const info = l => { const h = c[l].heads, p = c[l].ps; return `<p>${p[0]}</p>\n<h3>${esc(h[2])}</h3>\n<p><a href="tel:+97689077667">${p[1]}</a></p>\n<p><a href="https://wa.me/97689848514">${p[2]}</a></p>\n<h3>${esc(h[3])}</h3>\n<p><a href="mailto:${p[3]}">${p[3]}</a></p>`; };
  const lab = i => bi(c.en.labels[i], c.de.labels[i]);
  page({
    file: 'contact/index.html',
    title: { en: c.en.title, de: c.de.title },
    desc: 'Contact Mongolei Tour in Ulaanbaatar: address, phone, WhatsApp and email.',
    hero: c.sub,
    main: `${hero({ img: c.sub, h1: bi(c.en.title, c.de.title) })}

<section class="doc">
  <div class="wrap contact-grid">
    <div class="prose">
${biBlock(info('en'), info('de'))}
    </div>
    <form class="form" id="contactForm" data-mailto="Info@mongoleitour.com">
      <h3>${bi(c.en.heads[4], c.de.heads[4])}</h3>
      <div class="fields">
        <div class="field"><label for="c-name">${lab(0)}</label><input id="c-name" name="name" autocomplete="name" required></div>
        <div class="field"><label for="c-email">${lab(1)}</label><input id="c-email" name="email" type="email" autocomplete="email" required></div>
        <div class="field full"><label for="c-subject">${lab(2)}</label><input id="c-subject" name="subject"></div>
        <div class="field full"><label for="c-message">${lab(3)}</label><textarea id="c-message" name="message" rows="5" required></textarea></div>
      </div>
      <button class="btn btn-blue" type="submit">${lab(4)} ${ARROW}</button>
    </form>
  </div>${c.en.map ? `
  <div class="wrap"><iframe class="map" src="${esc(c.en.map)}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map"></iframe></div>` : ''}
</section>`
  });
}

console.log(`built ${tours.length} tour pages, tours/, stay/ (${Object.keys(STAY).length}), ${DOCS.length} content pages, contact/`);
