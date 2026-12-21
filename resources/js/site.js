(function(){
  var doc = document.documentElement, body = document.body;

  // header state
  var header = document.getElementById('header');
  var lastY = window.scrollY;
  function onScroll(){
    var y = window.scrollY;
    header.classList.toggle('solid', y > 40 || document.body.classList.contains('no-hero'));
    // hide while scrolling down, show again on scroll up
    if(Math.abs(y - lastY) > 6){
      var busy = header.classList.contains('searching') || body.classList.contains('menu-open') || header.querySelector('.lang.open') || header.querySelector('.nav > li:hover > .mega') || header.contains(document.activeElement);
      header.classList.toggle('hide', y > lastY && y > 160 && !busy);
      // sticky bars below the header move up into its place while it is hidden
      body.classList.toggle('hdr-hidden', header.classList.contains('hide'));
      lastY = y;
    }
  }
  onScroll(); window.addEventListener('scroll', onScroll, {passive:true});

  // mobile menu
  var burger = document.getElementById('burger'), mobile = document.getElementById('mobile');
  function setMenu(open){
    body.classList.toggle('menu-open', open);
    burger.setAttribute('aria-expanded', open);
    burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    if(open) header.classList.remove('solid'); else onScroll();
  }
  burger.addEventListener('click', function(){ setMenu(!body.classList.contains('menu-open')); });
  mobile.addEventListener('click', function(e){ if(e.target.closest('a,[data-lang]')) setMenu(false); });
  document.addEventListener('keydown', function(e){ if(e.key === 'Escape') setMenu(false); });

  // hero slideshow
  var slides = [].slice.call(document.querySelectorAll('#heroMedia img')), dots = document.getElementById('heroDots'), cur = 0, timer;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(dots) slides.forEach(function(_, i){
    var b = document.createElement('button');
    b.setAttribute('aria-label', 'Photo ' + (i + 1));
    b.addEventListener('click', function(){ show(i); start(); });
    dots.appendChild(b);
  });
  function show(i){
    slides[cur].classList.remove('on');
    cur = (i + slides.length) % slides.length;
    slides[cur].loading = 'eager';
    slides[cur].classList.add('on');
    [].forEach.call(dots.children, function(d, n){ d.setAttribute('aria-current', n === cur); });
  }
  function start(){ clearInterval(timer); if(!reduce) timer = setInterval(function(){ show(cur + 1); }, +(slides[0].parentNode.dataset.gap) || 6500); }
  if(slides.length && dots){ show(0); start(); }

  // reveal on scroll
  var rv = document.querySelectorAll('.rv');
  if('IntersectionObserver' in window && !reduce){
    var io = new IntersectionObserver(function(es){
      es.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } });
    }, {threshold:.12, rootMargin:'0px 0px -40px 0px'});
    rv.forEach(function(el){ io.observe(el); });
  } else rv.forEach(function(el){ el.classList.add('in'); });

  // tour filter + search (region chips + keyword from the nav search)
  var chips = document.querySelectorAll('.chip'), tours = document.querySelectorAll('.tour');
  var tourQuery = '';
  var tsStatus = document.getElementById('tsStatus'), tsEmpty = document.getElementById('tsEmpty'), region = 'all';
  var F = {act:[], dur:[], dest:[]}, fNs = document.querySelectorAll('.tdd [data-n]'), fBtns = document.querySelectorAll('.tf[data-f]'), fClear = document.getElementById('tFilClear'), fBox = document.getElementById('tFil'), fN = document.getElementById('tFilN');
  function has(list, v){ return (' ' + (list || '') + ' ').indexOf(' ' + v + ' ') > -1; }
  var COUNT = {
    en:function(n){ return n === 1 ? '1 tour found' : n + ' tours found'; },
    de:function(n){ return n === 1 ? '1 Tour gefunden' : n + ' Touren gefunden'; },
    ko:function(n){ return '투어 ' + n + '개'; }
  };
  function fold(v){ return v.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); }
  function applyTours(){
    var q = fold(tourQuery.trim()).split(/\s+/).filter(Boolean), shown = 0;
    var act = F.act.length, dest = F.dest.length, dur = F.dur.length, nF = act + dest + dur;
    fBtns.forEach(function(b){ b.setAttribute('aria-pressed', F[b.dataset.f].indexOf(b.dataset.v) > -1); });
    fNs.forEach(function(n){ var c = F[n.dataset.n].length; n.hidden = !c; n.textContent = c; });
    if(fN){ fN.hidden = !nF; fN.textContent = nF; }
    tours.forEach(function(t){
      var text = fold(t.textContent);
      var ok = (region === 'all' || (' ' + t.dataset.cat + ' ').indexOf(' ' + region + ' ') > -1)
        && q.every(function(w){ return text.indexOf(w) > -1; })
        && (!act || F.act.some(function(v){ return has(t.dataset.acts, v); })) && (!dest || F.dest.some(function(v){ return has(t.dataset.dest, v); }))
        && (!dur || F.dur.some(function(v){ var r = v.split('-'); return +t.dataset.days >= +r[0] && +t.dataset.days <= +r[1]; }));
      t.hidden = !ok; t.classList.add('in'); if(ok) shown++;
    });
    var active = q.length || act || dest || dur;
    if(fClear) fClear.hidden = !(act || dest || dur);
    if(tsEmpty) tsEmpty.hidden = shown > 0;
    if(tsStatus){ tsStatus.hidden = !active || shown === 0; tsStatus.textContent = (COUNT[document.documentElement.lang] || COUNT.en)(shown); }
    var tg = document.getElementById('tourGrid'); if(tg) tg.scrollLeft = 0; if(typeof swipeRefresh === 'function') swipeRefresh();
  }
  chips.forEach(function(c){
    c.addEventListener('click', function(){
      chips.forEach(function(x){ x.setAttribute('aria-pressed', x === c); });
      region = c.dataset.filter; applyTours();
    });
  });
  function clearFilters(){ F.act = []; F.dur = []; F.dest = []; }
  fBtns.forEach(function(b){ b.addEventListener('click', function(){ var l = F[b.dataset.f], k = l.indexOf(b.dataset.v); if(k > -1) l.splice(k, 1); else l.push(b.dataset.v); applyTours(); }); });
  if(fBox && window.matchMedia('(max-width:1000px)').matches) fBox.open = false;
  if(fClear) fClear.addEventListener('click', function(){ clearFilters(); applyTours(); });
  var hasGrid = !!document.getElementById('tourGrid');
  function goTours(){
    if(!hasGrid){ location.href = (doc.getAttribute('data-tours-url') || '/tours/') + (tourQuery.trim() ? '?q=' + encodeURIComponent(tourQuery.trim()) : ''); return; }
    applyTours(); document.getElementById('tours').scrollIntoView();
  }
  // tour page: photo slider
  var tgal = document.getElementById('tgal');
  if(tgal){
    var gImgs = tgal.querySelectorAll('.tgal-main img'), gTh = tgal.querySelectorAll('.tgal-thumbs button'), gCount = tgal.querySelector('.tgal-count b'), gi = 0;
    var gShow = function(n){
      gi = (n + gImgs.length) % gImgs.length;
      gImgs.forEach(function(im, k){ im.classList.toggle('on', k === gi); });
      gTh.forEach(function(b, k){ b.classList.toggle('on', k === gi); });
      if(gCount) gCount.textContent = gi + 1;
      if(gTh[gi]){ var row = gTh[gi].parentNode; row.scrollTo({left: gTh[gi].offsetLeft - row.clientWidth / 2 + gTh[gi].offsetWidth / 2, behavior:'smooth'}); }
    };
    var gPrev = tgal.querySelector('.prev'), gNext = tgal.querySelector('.next');
    if(gPrev) gPrev.addEventListener('click', function(){ gShow(gi - 1); });
    if(gNext) gNext.addEventListener('click', function(){ gShow(gi + 1); });
    gTh.forEach(function(b, k){ b.addEventListener('click', function(){ gShow(k); }); });
    var gx = null, gMain = tgal.querySelector('.tgal-main');
    gMain.addEventListener('touchstart', function(e){ gx = e.touches[0].clientX; }, {passive:true});
    gMain.addEventListener('touchend', function(e){ if(gx === null || gImgs.length < 2) return; var dx = e.changedTouches[0].clientX - gx; gx = null; if(Math.abs(dx) > 40) gShow(gi + (dx < 0 ? 1 : -1)); });
    // slideshow with a pause button
    var gPlay = tgal.querySelector('.tgal-play'), gTimer = null;
    var gRun = function(on){
      clearInterval(gTimer); gTimer = on ? setInterval(function(){ if(!document.hidden) gShow(gi + 1); }, 5000) : null;
      if(gPlay){ gPlay.classList.toggle('off', !on); gPlay.setAttribute('aria-label', on ? 'Pause slideshow' : 'Play slideshow'); }
    };
    if(gPlay){
      gPlay.addEventListener('click', function(){ gRun(!gTimer); });
      gRun(!matchMedia('(prefers-reduced-motion: reduce)').matches);
      [gPrev, gNext].concat([].slice.call(gTh)).forEach(function(b){ if(b) b.addEventListener('click', function(){ if(gTimer) gRun(true); }); });
    }
  }
  // tour page: share button
  var tShare = document.getElementById('tshare');
  if(tShare) tShare.addEventListener('click', function(){
    var lab = tShare.querySelector('span'), url = location.origin + location.pathname;
    if(navigator.share){ navigator.share({title: document.title, url: url}).catch(function(){}); return; }
    var done = function(){ var dl = document.documentElement.lang, k = tShare.dataset.done; lab.textContent = dl === 'en' ? k : (tr(k, dl) || k); setTimeout(function(){ lab.textContent = dl === 'en' ? 'Share' : (tr('Share', dl) || 'Share'); }, 2200); };
    if(navigator.clipboard) navigator.clipboard.writeText(url).then(done, function(){});
  });
  // tour page: date and group size go along to the request form
  var tbGo = document.getElementById('tb-go');
  if(tbGo){
    var tbDate = document.getElementById('tb-date'), tbPax = document.getElementById('tb-pax'), tbBase = tbGo.getAttribute('href');
    tbDate.min = new Date().toISOString().slice(0,10);
    var tbSync = function(){
      var parts = tbBase.split('#');
      tbGo.href = parts[0] + (tbDate.value ? '&start=' + tbDate.value : '') + '&pax=' + tbPax.value + (tbGo.dataset.opt ? '&opt=' + encodeURIComponent(tbGo.dataset.opt) : '') + '#' + parts[1];
      document.querySelectorAll('.bookbar a').forEach(function(a){ a.href = tbGo.href; });
    };
    document.querySelectorAll('.tstep button').forEach(function(b){ b.addEventListener('click', function(){ tbPax.value = Math.min(40, Math.max(1, (+tbPax.value || 2) + (+b.dataset.d))); tbSync(); }); });
    tbDate.addEventListener('change', tbSync);
    // small screens: the price in the bottom bar opens the booking card
    var bbInfo = document.querySelector('.bookbar div'), tBook = document.getElementById('tbook');
    if(bbInfo && tBook){ bbInfo.setAttribute('role', 'button'); bbInfo.tabIndex = 0; bbInfo.style.cursor = 'pointer';
      var toBook = function(){ tBook.scrollIntoView({behavior: 'smooth', block: 'start'}); };
      bbInfo.addEventListener('click', toBook); bbInfo.addEventListener('keydown', function(e){ if(e.key === 'Enter' || e.key === ' '){ e.preventDefault(); toBook(); } }); }
    // price per person: the group size and comfort level pick the price on the booking card
    var tp = document.getElementById('tprice');
    if(tp){
      var TP = JSON.parse(tp.dataset.prices), tpO = 0;
      var tpPrice = document.querySelector('.tcard-price'), tpOpt = document.getElementById('tb-opt'), tpBar = document.querySelector('.bookbar b');
      var tpTot = document.getElementById('tb-total');
      var tpOrig = tpPrice.innerHTML, tpBarOrig = tpBar ? tpBar.innerHTML : '';
      var bi2 = function(en, de, ko){ return '<span data-l="en">' + en + '</span><span data-l="de" lang="de">' + de + '</span><span data-l="ko" lang="ko">' + (ko == null ? en : ko) + '</span>'; };
      var onReq = bi2('on request', 'auf Anfrage', '별도 문의');
      // "€2,820" × 3 → "€8,460" in the format of each language
      var times = function(s, n, loc){
        var v = parseInt(String(s).replace(/[^\d]/g, ''), 10);
        if(!v || !/\d/.test(s)) return null;
        return String(s).replace(/\d[\d.,\s]*\d|\d/, (v * n).toLocaleString(loc));
      };
      var tpRender = function(){
        var n = +tbPax.value, sz = TP.sizes.filter(function(s){ return s[0] === n; })[0], lv = TP.opts[tpO];
        tp.querySelectorAll('.tpo').forEach(function(b, i){ b.setAttribute('aria-pressed', i === tpO); });
        tp.querySelectorAll('.tpx-list button').forEach(function(b){
          var k = +b.dataset.n, p = lv.p[k];
          b.setAttribute('aria-pressed', k === n);
          b.querySelector('b').innerHTML = p ? bi2(p[0], p[1], p[2]) : onReq;
        });
        var p = sz && lv.p[n];
        if(p){
          tpPrice.innerHTML = bi2(p[0] + ' <small>/ person</small>', p[1] + ' <small>/ Person</small>', p[2] + ' <small>/ 1인</small>');
          tpOpt.innerHTML = TP.opts.length > 1 ? bi2(lv.en + ' · ' + sz[1], lv.de + ' · ' + sz[2], lv.ko + ' · ' + sz[3]) : bi2(sz[1], sz[2], sz[3]);
          tpOpt.hidden = false;
          var t = [times(p[0], n, 'en-US'), times(p[1], n, 'de-DE'), times(p[2], n, 'en-US')];
          if(tpTot){ tpTot.hidden = !t[0]; if(t[0]) tpTot.querySelector('b').innerHTML = bi2(t[0], t[1] || t[0], t[2] || t[0]); }
          if(tpBar) tpBar.innerHTML = tpPrice.innerHTML;
          tbGo.dataset.opt = TP.opts.length > 1 ? lv.en : '';
          if(!tbGo.dataset.opt) delete tbGo.dataset.opt;
        } else {
          delete tbGo.dataset.opt; tpPrice.innerHTML = tpOrig; tpOpt.hidden = true; if(tpTot) tpTot.hidden = true;
          if(tpBar) tpBar.innerHTML = tpBarOrig;
        }
      };
      tp.querySelectorAll('.tpx-list button').forEach(function(b){ b.addEventListener('click', function(){ tbPax.value = b.dataset.n; tpRender(); tbSync(); }); });
      tp.querySelectorAll('.tpo').forEach(function(b, i){ b.addEventListener('click', function(){ tpO = i; tpRender(); tbSync(); }); });
      document.querySelectorAll('.tstep button').forEach(function(b){ b.addEventListener('click', function(){ tpRender(); tbSync(); }); });
      tpRender(); tbSync();
    }
  }
  // tour page: open or close every day at once
  var dayAll = document.querySelector('.day-all');
  if(dayAll) dayAll.addEventListener('click', function(){
    var all = document.querySelectorAll('details.day'), open = dayAll.dataset.state !== 'open';
    all.forEach(function(d){ d.open = open; });
    dayAll.dataset.state = open ? 'open' : '';
    var key = open ? dayAll.dataset.close : dayAll.dataset.open;
    dayAll.dataset.key = key; dayLabel();
  });
  function dayLabel(){ if(!dayAll || !dayAll.dataset.key) return; var dl = document.documentElement.lang; dayAll.textContent = dl === 'en' ? dayAll.dataset.key : tr(dayAll.dataset.key, dl); }
  new MutationObserver(function(){ setTimeout(dayLabel, 0); }).observe(document.documentElement, {attributes:true, attributeFilter:['lang']});
  // tour page: mark the section being read in the tab row
  var tTabs = document.querySelectorAll('.ttabs a');
  if(tTabs.length) tTabs[0].classList.add('on');
  if(tTabs.length && 'IntersectionObserver' in window){
    var tabIO = new IntersectionObserver(function(es){
      es.forEach(function(e){ if(e.isIntersecting) tTabs.forEach(function(a){ a.classList.toggle('on', a.getAttribute('href') === '#' + e.target.id); }); });
    }, {rootMargin:'-25% 0px -65% 0px'});
    tTabs.forEach(function(a){ var el = document.getElementById(a.getAttribute('href').slice(1)); if(el) tabIO.observe(el); });
  }

  // all tours: sort order
  var tSort = document.getElementById('tSort'), tGrid = document.getElementById('tourGrid');
  if(tSort && tGrid) tSort.addEventListener('change', function(){
    var key = {price:'price', short:'days', long:'days'}[tSort.value] || 'i', dir = tSort.value === 'long' ? -1 : 1;
    Array.prototype.slice.call(tGrid.children).sort(function(a, b){
      return dir * (a.dataset[key] - b.dataset[key]) || a.dataset.i - b.dataset.i;
    }).forEach(function(el){ tGrid.appendChild(el); });
  });
  // long pages: mark the section being read in the contents list
  var tocLinks = document.querySelectorAll('.toc a');
  if(tocLinks.length){
    var tocHs = [].map.call(tocLinks, function(a){ return [a, document.getElementById(a.getAttribute('href').slice(1))]; }), tocT = 0;
    var tocSpy = function(){
      tocT = 0; var cur = null, line = innerHeight * .3;
      tocHs.forEach(function(p){ if(p[1] && p[1].offsetParent && p[1].getBoundingClientRect().top < line) cur = p[0]; });
      tocLinks.forEach(function(a){ a.classList.toggle('on', a === cur); });
    };
    addEventListener('scroll', function(){ if(!tocT) tocT = requestAnimationFrame(tocSpy); }, {passive:true});
    tocSpy();
  }

  var tsClear = document.getElementById('tsClear');
  if(tsClear) tsClear.addEventListener('click', function(){
    tourQuery = ''; clearFilters(); chips[0].click();
  });
  var qs = new URLSearchParams(location.search);
  if(hasGrid && (qs.get('act') || qs.get('dur') || qs.get('dest'))){
    ['act','dur','dest'].forEach(function(k){ (qs.get(k) || '').split(',').forEach(function(v){ var b = v && document.querySelector('.tf[data-f="' + k + '"][data-v="' + v.replace(/[^\w-]/g, '') + '"]'); if(b){ F[k].push(b.dataset.v); var d = b.closest('details'); if(d) d.open = true; } }); });
    if(fBox && (F.act.length || F.dur.length || F.dest.length)) fBox.open = true;
    applyTours();
  }
  if(hasGrid && (qs.get('cat') || qs.get('q'))){
    tourQuery = qs.get('q') || '';
    chips.forEach(function(c){ if(c.dataset.filter === qs.get('cat')){ region = c.dataset.filter; chips.forEach(function(x){ x.setAttribute('aria-pressed', x === c); }); } });
    applyTours();
  }
  new MutationObserver(applyTours).observe(document.documentElement, {attributes:true, attributeFilter:['lang']});

  // mobile: progress bar under each swipe row
  var swipeRows = [];
  document.querySelectorAll('.sig-grid,.tour-grid,.season-grid,.stay-grid').forEach(function(row){
    var bar = document.createElement('div'), fill = document.createElement('i');
    bar.className = 'swipe-bar'; bar.setAttribute('aria-hidden', 'true'); bar.appendChild(fill);
    row.insertAdjacentElement('afterend', bar);
    function upd(){
      var max = row.scrollWidth - row.clientWidth;
      bar.style.visibility = max > 4 ? '' : 'hidden';
      var w = max > 4 ? row.clientWidth / row.scrollWidth : 1;
      fill.style.width = (w * 100) + '%';
      fill.style.transform = 'translateX(' + (max > 4 ? (row.scrollLeft / max) * (1 / w - 1) * 100 : 0) + '%)';
    }
    row.addEventListener('scroll', upd, {passive:true});
    window.addEventListener('resize', upd);
    swipeRows.push({row:row, upd:upd}); upd();
  });
  function swipeRefresh(){ (swipeRows || []).forEach(function(r){ r.upd(); }); }
  window.addEventListener('load', swipeRefresh);

  // chat button steps aside where the page already offers WhatsApp
  if('IntersectionObserver' in window){
    var waBtn = document.querySelector('.wa'), topFab = document.querySelector('.top-fab'), waSeen = {};
    var waIO = new IntersectionObserver(function(es){
      es.forEach(function(e){ waSeen[e.target.id || e.target.tagName] = e.isIntersecting; });
      var aside = Object.keys(waSeen).some(function(k){ return waSeen[k]; });
      waBtn.classList.toggle('off', aside);
      if(topFab) topFab.classList.toggle('off', !aside);
    }, {rootMargin:'0px 0px -25% 0px'});
    [document.querySelector('#booking .bk2-card'), document.querySelector('footer')].forEach(function(el){ if(el) waIO.observe(el); });
  }

  // chat button opens a small panel: WeChat and Messenger, each with its QR code
  var chatBtn = document.getElementById('chatBtn'), chatPanel = document.getElementById('chatPanel');
  if(chatBtn && chatPanel){
    var chatSet = function(open){ chatPanel.hidden = !open; chatBtn.setAttribute('aria-expanded', open); if(open) chatPanel.querySelector('.chat-x').focus(); };
    chatBtn.addEventListener('click', function(){ chatSet(chatPanel.hidden); });
    chatPanel.querySelector('.chat-x').addEventListener('click', function(){ chatSet(false); chatBtn.focus(); });
    document.addEventListener('keydown', function(e){ if(e.key === 'Escape' && !chatPanel.hidden){ chatSet(false); chatBtn.focus(); } });
    document.addEventListener('click', function(e){ if(!chatPanel.hidden && !chatPanel.contains(e.target) && !chatBtn.contains(e.target)) chatSet(false); });
    // other buttons on the page (contact page) open the same panel
    [].forEach.call(document.querySelectorAll('[data-open-chat]'), function(b){ b.addEventListener('click', function(e){ e.stopPropagation(); chatSet(true); }); });
    // until the real Messenger link is filled in, the button does nothing
    [].forEach.call(chatPanel.querySelectorAll('a[href="#"]'), function(l){ l.addEventListener('click', function(e){ e.preventDefault(); }); });
  }

  var topBtn = document.querySelector('.top-fab');
  if(topBtn) topBtn.addEventListener('click', function(e){ e.preventDefault(); window.scrollTo({top:0, behavior:'smooth'}); });

  // search in nav: panel under the header with live results, drives the same tour filter
  var hsBtn = document.getElementById('hsBtn'), hsPanel = document.getElementById('hsPanel'), hsQ = document.getElementById('hsQ');
  var hsSug = document.getElementById('hsSug'), hsBack = document.getElementById('hsBackdrop'), hsNone = document.getElementById('hsNone');
  var hsLblPop = document.getElementById('hsLblPop'), hsLblRes = document.getElementById('hsLblRes'), hsIsOpen = false;
  var ARROW = '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10h12M11 5l5 5-5 5"/></svg>';
  var ALL = window.MT_TOURS || [];
  function hsRender(){
    var lang = doc.lang === 'de' || doc.lang === 'ko' ? doc.lang : 'en';
    var q = fold(hsQ.value.trim()).split(/\s+/).filter(Boolean), n = 0;
    hsSug.innerHTML = '';
    ALL.forEach(function(t){
      if(!q.length && !t.pop) return;
      var hay = fold([t.en, t.de, t.ko, t.places, t.acts].join(' '));
      if(!q.every(function(w){ return hay.indexOf(w) > -1; })) return;
      var b = document.createElement('a');
      b.href = t.url; b.className = 'hs-item';
      var img = document.createElement('img'); img.src = t.img; img.alt = ''; img.loading = 'lazy';
      var box = document.createElement('span'), name = document.createElement('b'), meta = document.createElement('small');
      name.textContent = t[lang] || t.en;
      [typeof t.dur === 'object' ? (t.dur[lang] || t.dur.en) : t.dur, t.price[lang] || t.price.en].forEach(function(x, i){
        if(i) meta.appendChild(document.createTextNode(' · '));
        var e = document.createElement('span'); e.style.whiteSpace = 'nowrap'; e.textContent = x; meta.appendChild(e);
      });
      box.appendChild(name); box.appendChild(meta); b.appendChild(img); b.appendChild(box); b.insertAdjacentHTML('beforeend', ARROW);
      hsSug.appendChild(b); n++;
    });
    hsNone.hidden = n > 0; hsLblPop.hidden = q.length > 0; hsLblRes.hidden = !q.length;
  }
  function hsOpen(o){
    hsIsOpen = o; hsBtn.setAttribute('aria-expanded', o); hsPanel.setAttribute('aria-hidden', !o);
    header.classList.toggle('searching', o); hsBack.classList.toggle('on', o);
    if(o){ hsQ.value = tourQuery; hsRender(); setTimeout(function(){ hsQ.focus(); }, 60); }
  }
  function hsGo(){ tourQuery = hsQ.value; hsOpen(false); goTours(); }
  hsBtn.addEventListener('click', function(){ hsOpen(!hsIsOpen); });
  hsQ.addEventListener('input', hsRender);
  hsBack.addEventListener('click', function(){ hsOpen(false); });
  document.getElementById('hsClose').addEventListener('click', function(){ hsOpen(false); hsBtn.focus(); });
  document.getElementById('hsForm').addEventListener('submit', hsGo);
  document.addEventListener('keydown', function(e){ if(e.key === 'Escape' && hsIsOpen){ hsOpen(false); hsBtn.focus(); } });

  // lightbox
  var lb = document.getElementById('lightbox'), lbImg = document.getElementById('lbImg'), lbCap = document.getElementById('lbCap');
  document.addEventListener('click', function(e){
    var b = e.target.closest('#gal button, .prose img'); if(!b || !lb || !lb.showModal) return;
    var im = b.tagName === 'IMG' ? b : b.querySelector('img');
    lbImg.src = im.src; lbImg.alt = im.alt; lbCap.textContent = (b.querySelector('.cap') || {}).textContent || '';
    lb.showModal();
  });
  if(lb) lb.addEventListener('click', function(e){ if(e.target === lb) lb.close(); });

  // booking form: min dates + mail fallback (replace with real backend action)
  var form = document.getElementById('bookForm');
  if(form){
  var s = form.elements.start, en = form.elements.end;
  var today = new Date().toISOString().slice(0,10);
  s.min = today; en.min = today;
  s.addEventListener('change', function(){ en.min = s.value || today; if(en.value && en.value < s.value) en.value = ''; });
  form.addEventListener('submit', function(e){
    if(form.getAttribute('action')) return;   // Laravel: the form posts to the server
    e.preventDefault();
    var d = form.elements;
    var lines = ['Name: ' + d.name.value, 'Email: ' + d.email.value, 'Phone: ' + d.phone.value, 'Tour: ' + d.tour.value,
                 'Dates: ' + d.start.value + ' to ' + (d.end.value || '?'), 'Travellers: ' + d.pax.value, '', d.msg.value];
    location.href = 'mailto:Info@mongoleitour.com?subject=' + encodeURIComponent('Tour request: ' + d.tour.value) + '&body=' + encodeURIComponent(lines.join('\n'));
  });

  var bookFill = function(bq){
    if(/^\d{4}-\d\d-\d\d$/.test(bq.get('start') || '') && bq.get('start') >= today){ s.value = bq.get('start'); en.min = s.value; }
    if(+bq.get('pax') >= 1 && +bq.get('pax') <= 40) form.elements.pax.value = +bq.get('pax');
    var wantTour = bq.get('tour');
    if(wantTour) [].forEach.call(form.elements.tour.options, function(o){ if(o.value === wantTour || o.text === wantTour) form.elements.tour.value = o.value; });
    if(bq.get('opt') && !form.elements.msg.value) form.elements.msg.value = 'Price option: ' + bq.get('opt').slice(0, 40);
  };
  // the form lives in a pop-up: every link to #booking opens it, with the tour, date and group size the link carries
  var bookModal = document.getElementById('bookModal');
  var bookOpen = function(q){
    bookFill(q);
    if(!bookModal || !bookModal.showModal) return false;
    setMenu(false);
    if(!bookModal.open) bookModal.showModal();
    return true;
  };
  document.addEventListener('click', function(e){
    var a = e.target.closest && e.target.closest('a[href*="#booking"]');
    if(a && bookOpen(new URL(a.href, location.href).searchParams)) e.preventDefault();
    if(bookModal && (e.target === bookModal || (e.target.closest && e.target.closest('.bk-x')))) bookModal.close();
  });
  var bq0 = new URLSearchParams(location.search);
  if(location.hash === '#booking' && (bq0.get('tour') || bq0.get('start') || !document.getElementById('booking'))) bookOpen(bq0); else bookFill(bq0);
  }

  // newsletter: until a mailing service is connected, the address goes to the office by email
  var nForm = document.getElementById('newsForm');
  if(nForm) nForm.addEventListener('submit', function(e){
    if(nForm.getAttribute('action')) return;
    e.preventDefault();
    location.href = 'mailto:Info@mongoleitour.com?subject=' + encodeURIComponent('Newsletter subscription') + '&body=' + encodeURIComponent('Please add me to the Mongolei Tour newsletter: ' + nForm.elements.email.value + (nForm.elements.country && nForm.elements.country.value ? '\nCountry / Region: ' + nForm.elements.country.value : ''));
  });

  var cForm = document.querySelector('form[data-mailto]');
  if(cForm) cForm.addEventListener('submit', function(e){
    if(cForm.getAttribute('action')) return;
    e.preventDefault();
    var d = cForm.elements;
    location.href = 'mailto:' + cForm.dataset.mailto + '?subject=' + encodeURIComponent(d.subject.value) + '&body=' + encodeURIComponent(['Name: ' + d.name.value, 'Email: ' + d.email.value, '', d.message.value].join('\n'));
  });

  document.getElementById('year').textContent = new Date().getFullYear();

  // ---------- languages: EN (source text in the HTML) / DE / KR ----------
  // key = English text exactly as written in the HTML, value = [German, Korean]
  var T = {
    "Blog":["Blog", "블로그"],
    "Euro":["Euro", "유로"],
    "US Dollar":["US-Dollar", "미국 달러"],
    "British Pound":["Britisches Pfund", "영국 파운드"],
    "Singapore Dollar":["Singapur-Dollar", "싱가포르 달러"],
    "Japanese Yen":["Japanischer Yen", "일본 엔"],
    "Chinese Yuan":["Chinesischer Yuan", "중국 위안"],
    "Korean Won":["Südkoreanischer Won", "한국 원"],
    "Converted prices are approximate. Tours are priced in euro.":["Umgerechnete Preise sind Richtwerte. Die Reisen werden in Euro berechnet.", "환산 금액은 참고용입니다. 투어 요금은 유로 기준입니다."],
    "Five regions, five different Mongolias. Pick a region to see the tours that go there.":["Fünf Regionen, fünfmal eine andere Mongolei. Wählen Sie eine Region, um die Reisen dorthin zu sehen.", "다섯 지역, 다섯 가지 몽골. 지역을 고르면 그곳으로 가는 투어를 볼 수 있습니다."],
    "Sukhbaatar District, 8th Khoroo, 11th Khoroolol, Munkhbul Office 19-305":["Bezirk Sukhbaatar, 8. Khoroo, 11. Khoroolol, Munkhbul Büro 19-305", "수흐바타르 구 제8호로, 제11호롤롤, 뭉흐볼 오피스 19-305"],
    "211213 Ulaanbaatar, Mongolia":["211213 Ulaanbaatar, Mongolei", "211213 몽골 울란바토르"],
    "Mongoleitour.com. All rights reserved.":["Mongoleitour.com. Alle Rechte vorbehalten.", "Mongoleitour.com. All rights reserved."],
    "Developed by":["Entwickelt von", "제작:"],
    "More stories":["Weitere Geschichten", "다른 이야기"],
    "Stories from Mongolia":["Geschichten aus der Mongolei", "몽골 이야기"],
    "From our blog":["Aus unserem Blog", "블로그 소식"],
    "All stories":["Alle Geschichten", "모든 이야기"],
    "Summer":["Sommer", "여름"],
    "Winter":["Winter", "겨울"],
    "Spring":["Frühling", "봄"],
    "Autumn":["Herbst", "가을"],
    "Mongolei Tour — Mongolian Tour Agency":["Mongolei Tour — Mongolei-Reiseagentur", "Mongolei Tour — 몽골 전문 여행사"],
    "Language":["Sprache", "언어"],
    "Currency":["Währung", "통화"],
    "Close":["Schließen", "닫기"],
    "Search tours":["Touren suchen", "투어 검색"],
    "Mongolei Tour — Mongolian Tour Agency, home":["Mongolei Tour — Startseite", "Mongolei Tour — 홈"],
    "Main":["Hauptmenü", "메인 메뉴"],
    "Open menu":["Menü öffnen", "메뉴 열기"],
    "Close menu":["Menü schließen", "메뉴 닫기"],
    "Mobile":["Mobil", "모바일 메뉴"],
    "Legal":["Rechtliches", "법적 고지"],
    "Back to top":["Nach oben", "맨 위로"],
    "Chat with us":["Chatten Sie mit uns", "채팅 상담"],
    "Photo":["Foto", "사진"],
    "Book a tour":["Tour buchen", "투어 예약"],
    "WeChat QR code":["WeChat-QR-Code", "위챗 QR 코드"],
    "KakaoTalk QR code":["KakaoTalk-QR-Code", "카카오톡 QR 코드"],
    "Breadcrumb":["Navigationspfad", "현재 위치"],
    "Section":["Abschnitt", "섹션"],
    "Fewer travellers":["Weniger Reisende", "인원 줄이기"],
    "More travellers":["Mehr Reisende", "인원 늘리기"],
    "Previous photo":["Vorheriges Foto", "이전 사진"],
    "Next photo":["Nächstes Foto", "다음 사진"],
    "Pause slideshow":["Diashow anhalten", "슬라이드쇼 일시정지"],
    "Play slideshow":["Diashow abspielen", "슬라이드쇼 재생"],
    "Filter tours by region":["Touren nach Region filtern", "지역별 투어 보기"],
    "Filter tours":["Touren filtern", "투어 필터"],
    "Group size":["Gruppengröße", "인원"],
    "Comfort level":["Komfortstufe", "숙박 등급"],
    "Map":["Karte", "지도"],
    "Background photo":["Hintergrundfoto", "배경 사진"],
    "Scroll down":["Nach unten scrollen", "아래로 스크롤"],
    "Previous":["Zurück", "이전"],
    "Next":["Weiter", "다음"],
    "Kazakh eagle hunter holding a golden eagle":["Kasachischer Adlerjäger mit einem Steinadler", "검독수리를 든 카자흐 독수리 사냥꾼"],
    "Reindeer in the northern taiga":["Rentiere in der nördlichen Taiga", "북부 타이가의 순록"],
    "Family in traditional deel on a frozen lake":["Familie in traditionellem Deel auf einem zugefrorenen See", "얼어붙은 호수 위 전통 델을 입은 가족"],
    "Traveller walking across green steppe":["Reisender auf grüner Steppe", "푸른 초원을 걷는 여행자"],
    "Edelweiss flowers in the grass":["Edelweiß im Gras", "풀밭의 에델바이스"],
    "Horse race on the steppe":["Pferderennen in der Steppe", "초원의 말 경주"],
    "Golden autumn steppe":["Goldene Herbststeppe", "황금빛 가을 초원"],
    "People in traditional dress on a frozen lake":["Menschen in Tracht auf einem zugefrorenen See", "얼어붙은 호수 위 전통 의상을 입은 사람들"],
    "Red cliffs in the Gobi Desert":["Rote Felsen in der Wüste Gobi", "고비 사막의 붉은 절벽"],
    "Eagle hunters riding with golden eagles":["Adlerjäger reiten mit Steinadlern", "검독수리와 함께 말을 타는 독수리 사냥꾼"],
    "Family in traditional dress on the frozen lake":["Familie in Tracht auf dem zugefrorenen See", "얼어붙은 호수 위 전통 의상을 입은 가족"],
    "Golden temple above a green valley":["Goldener Tempel über einem grünen Tal", "푸른 계곡 위의 황금 사원"],
    "Reindeer resting in the taiga":["Rentiere ruhen in der Taiga", "타이가에서 쉬는 순록"],
    "Horses crossing a river":["Pferde durchqueren einen Fluss", "강을 건너는 말들"],
    "Ger camp by a lake":["Jurtencamp an einem See", "호숫가의 게르 캠프"],
    "Countryside guest house":["Gästehaus auf dem Land", "시골 게스트하우스"],
    "Hotel in Ulaanbaatar":["Hotel in Ulaanbaatar", "울란바토르의 호텔"],
    "Results":["Ergebnisse", "검색 결과"],
    "Show all results":["Alle Ergebnisse anzeigen", "전체 결과 보기"],
    "Close search":["Suche schließen", "검색 닫기"],
    "Search":["Suche", "검색"],
    "Tour, place or festival":["Tour, Ort oder Fest", "투어, 지역 또는 축제"],
    "Duration":["Dauer", "기간"],
    "Any length":["Beliebige Dauer", "기간 무관"],
    "Up to 14 days":["Bis 14 Tage", "14일 이하"],
    "15–21 days":["15–21 Tage", "15–21일"],
    "22 days or more":["22 Tage oder mehr", "22일 이상"],
    "Budget per person":["Budget pro Person", "1인 예산"],
    "Any budget":["Beliebiges Budget", "예산 무관"],
    "Up to 1000 €":["Bis 1000 €", "1000 € 이하"],
    "Up to 1500 €":["Bis 1500 €", "1500 € 이하"],
    "Up to 2000 €":["Bis 2000 €", "2000 € 이하"],
    "Search tours":["Touren suchen", "투어 검색"],
    "No tours match your search":["Keine Tour passt zu Ihrer Suche", "검색 조건에 맞는 투어가 없습니다"],
    "Try a different word — or tell us what you have in mind and we will plan it for you.":["Versuchen Sie ein anderes Wort — oder sagen Sie uns, was Sie sich vorstellen, und wir planen es für Sie.", "다른 검색어로 시도해 보세요. 원하시는 여행을 알려 주시면 저희가 직접 계획해 드립니다."],
    "Clear search":["Suche zurücksetzen", "검색 초기화"],
    "Mongolian Tour Agency":["Mongolei-Reiseagentur","몽골 전문 여행사"],
    "About Mongolia":["Die Mongolei","몽골 소개"],
    "Signature Tours":["Signature-Touren","시그니처 투어"],
    "Signature tours":["Signature-Touren","시그니처 투어"],
    "Bayan Khangai Eco Tour":["Bayan-Khangai-Öko-Tour","바양 항가이 에코 투어"],
    "Eagle Festival Trip":["Reise zum Adlerfest","독수리 축제 여행"],
    "Excursion into the Land of the Tsaatans":["Ausflug ins Land der Tsaatan","차탕족의 땅으로 떠나는 여행"],
    "Land of the Tsaatans":["Im Land der Tsaatan","차탕족의 땅"],
    "Ice Festival Trip in Mongolia":["Reise zum Eisfestival in der Mongolei","몽골 얼음 축제 여행"],
    "Ice Festival Trip":["Reise zum Eisfestival","얼음 축제 여행"],
    "Tours":["Touren","투어"],
    "All tours":["Alle Touren","전체 투어"],
    "Top Tours":["Top-Touren","인기 투어"],
    "Top tours":["Top-Touren","인기 투어"],
    "Top Tour":["Top-Tour","인기 투어"],
    "Central Mongolia":["Zentralmongolei","중부 몽골"],
    "Northern Mongolia":["Nordmongolei","북부 몽골"],
    "Southern Mongolia & Gobi":["Südmongolei & Gobi","남부 몽골 · 고비"],
    "Eastern Mongolia":["Ostmongolei","동부 몽골"],
    "Western Mongolia":["Westmongolei","서부 몽골"],
    "Eastern Journey":["Ostmongolei","동부 여행"],
    "City VIP Tour":["VIP-Stadttour","시티 VIP 투어"],
    "Northern":["Norden","북부"],
    "Central":["Zentrum","중부"],
    "Eastern":["Osten","동부"],
    "Where to Stay":["Unterkünfte","숙소"],
    "Ger Camp":["Jurtencamp","게르 캠프"],
    "Nomadic Family Stay":["Bei einer Nomadenfamilie","유목민 가정 체험"],
    "Tent Camping Experience":["Zelten in der Natur","텐트 캠핑 체험"],
    "Guest House":["Gästehaus","게스트하우스"],
    "Hotels":["Hotels","호텔"],
    "Seasons":["Jahreszeiten","계절"],
    "Spring":["Frühling","봄"],
    "Summer Festival":["Sommerfest","여름 축제"],
    "Autumn":["Herbst","가을"],
    "Winter Festival":["Winterfest","겨울 축제"],
    "About Us":["Über uns","회사 소개"],
    "Contact":["Kontakt","문의"],
    "Plan my trip":["Reise planen","여행 계획하기"],

    "Welcome to Mongolia":["Willkommen in der Mongolei","몽골에 오신 것을 환영합니다"],
    "Ride across open steppe, sleep in a nomad’s ger, stand in the roar of Naadam. Every journey is planned and guided by our local team in Ulaanbaatar.":
      ["Reiten Sie durch die weite Steppe, schlafen Sie in der Jurte einer Nomadenfamilie, erleben Sie das Naadam-Fest hautnah. Jede Reise wird von unserem Team in Ulaanbaatar geplant und begleitet.",
       "드넓은 초원을 달리고, 유목민의 게르에서 잠들고, 나담 축제의 함성 속에 서 보세요. 모든 여정은 울란바토르 현지 팀이 직접 기획하고 안내합니다."],
    "Explore tours":["Touren entdecken","투어 둘러보기"],
    "Plan a custom trip":["Individuelle Reise planen","맞춤 여행 문의"],
    "regions of Mongolia":["Regionen der Mongolei","개 지역"],
    "signature tours":["Signature-Touren","개 시그니처 투어"],
    "day journeys":["Tage Reisedauer","일 일정"],
    "speaking team":["Betreuung","상담 가능"],

    "Our own routes, built around the festivals and people that make Mongolia unlike anywhere else.":
      ["Unsere eigenen Routen – rund um die Feste und Menschen, die die Mongolei einzigartig machen.",
       "몽골을 특별하게 만드는 축제와 사람들을 중심으로 저희가 직접 설계한 코스입니다."],
    "Meet the eagle hunters of western Mongolia and watch them compete.":
      ["Begegnen Sie den Adlerjägern der Westmongolei und erleben Sie ihren Wettkampf.","서부 몽골의 독수리 사냥꾼들을 만나고 그들의 경연을 관람합니다."],
    "An excursion to the reindeer herders of the northern taiga.":
      ["Ein Ausflug zu den Rentierzüchtern der nördlichen Taiga.","북부 타이가의 순록 유목민을 찾아가는 여행입니다."],
    "Winter on a frozen lake — the quiet, bright side of Mongolia.":
      ["Winter auf dem zugefrorenen See – die stille, helle Seite der Mongolei.","얼어붙은 호수 위의 겨울, 고요하고 눈부신 몽골을 만납니다."],
    "Slow travel through green Khangai country, close to the land.":
      ["Entschleunigt durch das grüne Khangai-Gebirge – ganz nah an der Natur.","푸른 항가이 지역을 자연 가까이에서 천천히 여행합니다."],
    "View tour":["Zur Tour","투어 보기"],

    "Popular tours":["Beliebte Touren","인기 투어"],
    "Prices are per person. Every itinerary can be adjusted to your dates, pace and group size.":
      ["Preise pro Person. Jede Route lässt sich an Ihre Termine, Ihr Tempo und Ihre Gruppengröße anpassen.",
       "가격은 1인 기준입니다. 모든 일정은 날짜, 여행 속도, 인원에 맞춰 조정할 수 있습니다."],
    "Naadam Tour":["Naadam-Tour","나담 축제 투어"],
    "Grand Mongolia & Eagle Festival Adventure":["Große Mongolei-Reise & Adlerfest","몽골 대일주 & 독수리 축제"],
    "Heart of Mongolia Adventure":["Herz der Mongolei","몽골의 심장 어드벤처"],
    "Journey Through Eastern Mongolia":["Reise durch die Ostmongolei","동부 몽골 여행"],
    "Grand Adventure – Nature & Experience Journey":["Großes Abenteuer – Natur- und Erlebnisreise","그랜드 어드벤처 – 자연 & 체험 여행"],
    "Gobi Desert Highlights":["Höhepunkte der Wüste Gobi","고비 사막 하이라이트"],
    "Nomadic Tour":["Nomaden-Tour","유목민 투어"],
    "Grand Journey Through Eastern & Northern Mongolia":["Große Reise durch die Ost- und Nordmongolei","동부 · 북부 몽골 대일주"],
    "The Majestic Eagle Adventure":["Das majestätische Adler-Abenteuer","웅장한 독수리 어드벤처"],
    "Saiga Antelope Wildlife Adventure":["Saiga-Antilopen – Wildtier-Abenteuer","사이가 영양 야생 탐험"],
    "Wrestling, archery and horse racing — Mongolia’s biggest festival, seen up close.":
      ["Ringen, Bogenschießen und Pferderennen – das größte Fest der Mongolei aus nächster Nähe.","씨름, 활쏘기, 말 경주 — 몽골 최대의 축제를 가까이에서 즐깁니다."],
    "Travel north to the taiga and the families who live with their reindeer.":
      ["In den Norden zur Taiga und zu den Familien, die mit ihren Rentieren leben.","북쪽 타이가로 떠나 순록과 함께 살아가는 가족들을 만납니다."],
    "From Ulaanbaatar and Gandan Monastery to the eagle hunters’ festival.":
      ["Von Ulaanbaatar und dem Gandan-Kloster bis zum Fest der Adlerjäger.","울란바토르와 간단 사원에서 독수리 사냥꾼 축제까지 이어지는 여정입니다."],
    "The classic first journey: the country’s heartland in under two weeks.":
      ["Die klassische erste Reise: das Herzland in weniger als zwei Wochen.","처음 가는 분께 추천하는 코스, 2주 안에 몽골의 중심부를 여행합니다."],
    "Some of the most untouched and authentic regions of the east.":
      ["Einige der unberührtesten und ursprünglichsten Regionen des Ostens.","가장 때 묻지 않은 동부 지역의 본모습을 만납니다."],
    "Our longest route, for travellers who want to see it all without rushing.":
      ["Unsere längste Route – für alle, die alles sehen möchten, ohne Eile.","서두르지 않고 모든 것을 보고 싶은 분들을 위한 가장 긴 코스입니다."],
    "from":["ab","최저"],
    "See all tours":["Alle Touren ansehen","전체 투어 보기"],

    "When to go":["Beste Reisezeit","여행 시기"],
    "The country changes completely through the year. Pick the season first — the right tour follows.":
      ["Das Land verändert sich im Lauf des Jahres völlig. Wählen Sie zuerst die Jahreszeit – die passende Tour ergibt sich daraus.",
       "몽골은 계절마다 전혀 다른 모습입니다. 먼저 계절을 고르면 알맞은 투어가 보입니다."],
    "March – May":["März – Mai","3월 – 5월"],
    "June – August":["Juni – August","6월 – 8월"],
    "September – October":["September – Oktober","9월 – 10월"],
    "November – February":["November – Februar","11월 – 2월"],
    "The steppe wakes up, young animals arrive, and the roads are still empty.":
      ["Die Steppe erwacht, die Jungtiere kommen zur Welt, und die Wege sind noch leer.","초원이 깨어나고 어린 가축이 태어나며, 길은 아직 한적합니다."],
    "Green valleys and Naadam — the high point of the Mongolian year.":
      ["Grüne Täler und Naadam – der Höhepunkt des mongolischen Jahres.","푸른 계곡과 나담 축제 — 몽골의 한 해 중 절정입니다."],
    "Golden light, clear air and the eagle festivals of the west.":
      ["Goldenes Licht, klare Luft und die Adlerfeste im Westen.","황금빛 햇살, 맑은 공기, 그리고 서부의 독수리 축제."],
    "Frozen lakes, ice festivals and a silence you won’t forget.":
      ["Zugefrorene Seen, Eisfestivals und eine Stille, die man nicht vergisst.","얼어붙은 호수와 얼음 축제, 그리고 잊지 못할 고요함."],

    "Where you’ll stay":["Ihre Unterkünfte","숙소 안내"],
    "Choose how close you want to be to nomadic life. Most tours combine several kinds of stay.":
      ["Entscheiden Sie, wie nah Sie dem Nomadenleben kommen möchten. Die meisten Touren verbinden mehrere Unterkunftsarten.",
       "유목 생활을 얼마나 가까이에서 경험할지 선택하세요. 대부분의 투어는 여러 숙소 유형을 함께 이용합니다."],
    "Traditional felt gers in the middle of the landscape":["Traditionelle Filzjurten mitten in der Landschaft","자연 한가운데 자리한 전통 게르"],
    "Simple, friendly, family-run":["Einfach, herzlich, familiengeführt","소박하고 친절한 가족 운영 숙소"],
    "Comfort in Ulaanbaatar before and after":["Komfort in Ulaanbaatar – vor und nach der Tour","여행 전후 울란바토르에서의 편안한 숙박"],
    "Live with a herder family and share their everyday life.":["Leben Sie bei einer Hirtenfamilie und teilen Sie ihren Alltag.","유목민 가족과 함께 지내며 그들의 일상을 나눕니다."],
    "Camp where no road leads — under a sky full of stars.":["Zelten, wo keine Straße hinführt – unter einem Himmel voller Sterne.","길이 닿지 않는 곳, 별이 쏟아지는 하늘 아래에서 캠핑합니다."],

    "Gallery":["Galerie","갤러리"],
    "A few moments from the road. Tap any photo to see it larger.":["Ein paar Momente von unterwegs. Tippen Sie auf ein Foto, um es größer zu sehen.","여행길에서 담은 순간들입니다. 사진을 누르면 크게 볼 수 있습니다."],
    "Gobi Desert":["Wüste Gobi","고비 사막"],
    "Eagle hunters":["Adlerjäger","독수리 사냥꾼"],
    "Naadam":["Naadam","나담 축제"],
    "Chinggis Khaan":["Dschingis Khan","칭기즈 칸"],
    "Monasteries":["Klöster","사원"],
    "Open steppe":["Weite Steppe","드넓은 초원"],
    "Waterfalls":["Wasserfälle","폭포"],
    "Sacred sites":["Heilige Stätten","성지"],
    "Ice Festival":["Eisfestival","얼음 축제"],
    "Reindeer herders":["Rentierzüchter","순록 유목민"],

    "Booking":["Buchung","예약"],
    "Whether you need help planning an itinerary or just have a question, our team is here for every step of your journey to Mongolia.":
      ["Ob Sie Hilfe bei der Reiseplanung brauchen oder einfach eine Frage haben – unser Team begleitet Sie bei jedem Schritt Ihrer Mongolei-Reise.",
       "일정 계획에 도움이 필요하시거나 궁금한 점이 있으시면, 몽골 여행의 모든 단계에서 저희 팀이 함께합니다."],
    "Send your request":["Anfrage senden","문의 보내기"],
    "Pick a tour, or simply tell us what you’d like to see.":["Wählen Sie eine Tour oder sagen Sie uns einfach, was Sie sehen möchten.","투어를 고르거나, 보고 싶은 것을 편하게 알려 주세요."],
    "Get a personal plan":["Persönlichen Plan erhalten","맞춤 일정 받기"],
    "We reply with a route, dates and a clear price.":["Wir antworten mit Route, Terminen und einem klaren Preis.","코스, 날짜, 명확한 가격을 정리해 답변드립니다."],
    "Travel with a local team":["Mit einem lokalen Team reisen","현지 팀과 함께 여행"],
    "Guide, driver and stays — all arranged for you.":["Guide, Fahrer und Unterkünfte – alles für Sie organisiert.","가이드, 기사, 숙소까지 모두 준비해 드립니다."],
    "Book a tour":["Tour anfragen","투어 예약 문의"],
    "No payment now — this is only a request.":["Jetzt keine Zahlung – dies ist nur eine Anfrage.","지금 결제하지 않습니다. 문의만 접수됩니다."],
    "Your name":["Ihr Name","이름"],
    "Email":["E-Mail","이메일"],
    "Start date":["Anreise","시작일"],
    "End date":["Abreise","종료일"],
    "Tour":["Tour","투어"],
    "Not sure yet — help me choose":["Noch unsicher – bitte beraten Sie mich","아직 미정 — 추천해 주세요"],
    "Phone / WhatsApp":["Telefon / WhatsApp","전화 / WhatsApp"],
    "Travellers":["Reisende","인원"],
    "Anything we should know?":["Was sollten wir wissen?","전하고 싶은 말씀"],
    "(optional)":["(optional)","(선택)"],
    "Send request":["Anfrage senden","문의 보내기"],
    "We usually answer within one working day.":["Wir antworten in der Regel innerhalb eines Werktags.","보통 영업일 기준 1일 이내에 답변드립니다."],

    "Company":["Unternehmen","회사"],
    "Travel Destination":["Reiseziele","여행지"],
    "Support":["Service","고객 지원"],
    "Terms and Conditions":["Allgemeine Geschäftsbedingungen","이용 약관"],
    "FAQ":["FAQ","자주 묻는 질문"],
    "Privacy Policy":["Datenschutz","개인정보 처리방침"],
    "Terms of Service":["AGB","이용 약관"],
    "Refund Policy":["Rückerstattung","환불 정책"],
    "Online Booking":["Online-Buchung","온라인 예약"],
    "Get in touch":["Kontakt","연락처"],
    "Follow us":["Folgen Sie uns","팔로우"],
    "All signature tours":["Alle Signature-Touren","시그니처 투어 전체 보기"],
    "All accommodation":["Alle Unterkünfte","숙소 전체 보기"],
    "Small-group and private tours across Mongolia, planned and guided by our local team in Ulaanbaatar.":
      ["Kleingruppen- und Privatreisen durch die Mongolei – geplant und begleitet von unserem Team in Ulaanbaatar.","울란바토르 현지 팀이 직접 기획하고 안내하는 소규모 · 프라이빗 몽골 여행."],
    "Back to top":["Nach oben","맨 위로"],
    "Mongoleitour.com. All rights reserved.":["Mongoleitour.com. Alle Rechte vorbehalten.","Mongoleitour.com. 모든 권리 보유."],
    "Chat with us":["Chatten Sie mit uns","채팅 상담"],

    // inner pages
    "Home":["Startseite","홈"],
    "Regions":["Regionen","지역"],
    "Overview":["Überblick","개요"],
    "Itinerary":["Reiseverlauf","일정"],
    "Details":["Details","상세 정보"],
    "Day-by-Day Itinerary":["Reiseverlauf Tag für Tag","일자별 일정"],
    "Booking details":["Buchungsdetails","예약 정보"],
    "Stay inspired":["Bleiben Sie inspiriert","여행 소식 받기"],
    "Get Mongolia travel tips and offers":["Reisetipps und Angebote für die Mongolei","몽골 여행 팁과 특가 소식"],
    "Seasonal highlights, new tours and festival dates from our team in Ulaanbaatar. No spam.":["Saisonale Höhepunkte, neue Touren und Festtermine von unserem Team in Ulaanbaatar. Kein Spam.","울란바토르 현지 팀이 전하는 계절별 추천, 새 투어, 축제 일정. 스팸은 없습니다."],
    "Enter your email address":["E-Mail-Adresse eingeben","이메일 주소 입력"],
    "Subscribe":["Abonnieren","구독하기"],
    "You can unsubscribe at any time.":["Sie können sich jederzeit abmelden.","언제든지 구독을 취소할 수 있습니다."],
    "Select date":["Datum wählen","날짜 선택"],
    "No payment now":["Jetzt keine Zahlung","지금 결제 없음"],
    "Reply within a day":["Antwort binnen eines Tages","하루 안에 답변"],
    "Share":["Teilen","공유"],
    "Link copied":["Link kopiert","링크 복사됨"],
    "Need a custom itinerary?":["Individuelle Reiseroute gewünscht?","맞춤 일정이 필요하신가요?"],
    "Expand all":["Alle öffnen","모두 펼치기"],
    "Collapse all":["Alle schließen","모두 접기"],
    "Days":["Tage","일"],
    "Region":["Region","지역"],
    "Accommodation":["Unterkunft","숙소"],
    "Sort by":["Sortieren nach","정렬"],
    "Recommended":["Empfohlen","추천순"],
    "Activity":["Aktivität","액티비티"],
    "Filters":["Filter","필터"],
    "Scroll":["Scrollen","스크롤"],
    "Country / Region":["Land / Region","국가 / 지역"],
    "Mongolia":["Mongolei","몽골"],
    "United States":["Vereinigte Staaten","미국"],
    "United Kingdom":["Vereinigtes Königreich","영국"],
    "Germany":["Deutschland","독일"],
    "France":["Frankreich","프랑스"],
    "South Korea":["Südkorea","대한민국"],
    "Japan":["Japan","일본"],
    "China":["China","중국"],
    "Australia":["Australien","호주"],
    "Canada":["Kanada","캐나다"],
    "Russia":["Russland","러시아"],
    "Other":["Andere","기타"],
    "Category":["Kategorie","카테고리"],
    "Destination":["Reiseziel","여행지"],
    "All activities":["Alle Aktivitäten","모든 액티비티"],
    "Any duration":["Beliebige Dauer","모든 기간"],
    "All destinations":["Alle Reiseziele","모든 여행지"],
    "Up to 10 days":["Bis 10 Tage","10일 이하"],
    "11–15 days":["11–15 Tage","11–15일"],
    "16 days or more":["16 Tage und mehr","16일 이상"],
    "Clear filters":["Filter zurücksetzen","필터 초기화"],
    "Price: low to high":["Preis: aufsteigend","가격 낮은순"],
    "Shortest first":["Kürzeste zuerst","짧은 일정순"],
    "Longest first":["Längste zuerst","긴 일정순"],
    "On this page":["Auf dieser Seite","이 페이지에서"],
    "Destinations":["Reiseziele","여행지"],
    "Activities":["Aktivitäten","액티비티"],
    "Book this tour":["Diese Tour anfragen","이 투어 문의하기"],
    "Itinerary & details":["Reiseverlauf & Details","일정 및 상세 정보"],
    "Price":["Preis","가격"],
    "Ask on WhatsApp":["Per WhatsApp fragen","WhatsApp으로 문의"],
    "More tours":["Weitere Touren","다른 투어"],
    "Tours with this kind of stay":["Touren mit dieser Unterkunft","이 숙소를 이용하는 투어"],
    "Naadam festival":["Naadam-Fest","나담 축제"],
    "Eagle Festival":["Adlerfest","독수리 축제"],
    "City tour":["Stadtrundfahrt","시티 투어"],
    "Monastery visits":["Klosterbesuche","사원 방문"],
    "Museum visits":["Museumsbesuche","박물관 관람"],
    "Folklore performance":["Folklore-Aufführung","민속 공연"],
    "Hiking":["Wandern","하이킹"],
    "Horse riding":["Reiten","승마"],
    "Camel riding":["Kamelreiten","낙타 타기"],
    "Visiting nomadic families":["Besuch bei Nomadenfamilien","유목민 가정 방문"],
    "Visiting reindeer herders":["Besuch bei Rentierzüchtern","순록 유목민 방문"],
    "Wildlife watching":["Tierbeobachtung","야생동물 관찰"],
    "Birdwatching":["Vogelbeobachtung","조류 관찰"],
    "Hot springs":["Heiße Quellen","온천"],
    "Swimming":["Schwimmen","수영"],
    "Boat trips":["Bootsfahrten","보트 타기"],
    "Photography":["Fotografie","사진 촬영"],
    "Ice skating":["Eislaufen","아이스 스케이팅"],
    "Dog sledding":["Hundeschlittenfahren","개썰매"]
  };
  // headings that contain an <em> highlight
  var H = {
    hero:{en:"The land of the <em>endless</em> sky.", de:"Das Land des <em>endlosen</em> Himmels.", ko:"<em>끝없는</em> 하늘의 땅."},
    sig:{en:"Four journeys you’ll find <em>only with us</em>", de:"Vier Reisen, die es <em>nur bei uns</em> gibt", ko:"<em>오직 저희와 함께</em> 만나는 네 가지 여정"},
    tours:{en:"Find the journey that <em>fits you</em>", de:"Finden Sie die Reise, die <em>zu Ihnen passt</em>", ko:"<em>나에게 맞는</em> 여행을 찾아보세요"},
    seasons:{en:"Four seasons, <em>four Mongolias</em>", de:"Vier Jahreszeiten, <em>viermal Mongolei</em>", ko:"사계절, <em>네 가지 몽골</em>"},
    stay:{en:"From a felt ger to a <em>city hotel</em>", de:"Von der Filzjurte bis zum <em>Stadthotel</em>", ko:"전통 게르에서 <em>도심 호텔</em>까지"},
    gal:{en:"Mongolia, <em>in pictures</em>", de:"Die Mongolei <em>in Bildern</em>", ko:"<em>사진으로 보는</em> 몽골"},
    book:{en:"Tell us your dates. <em>We’ll do the rest.</em>", de:"Nennen Sie uns Ihre Daten. <em>Den Rest erledigen wir.</em>", ko:"날짜만 알려주세요. <em>나머지는 저희가 준비합니다.</em>"},
    foot:{en:"Your journey starts <em>with one message.</em>", de:"Ihre Reise beginnt <em>mit einer Nachricht.</em>", ko:"여행은 <em>메시지 한 통으로</em> 시작됩니다."}
  };
  var TITLE = {
    en:"Mongolei Tour — Mongolian Tour Agency | Tours across Mongolia",
    de:"Mongolei Tour — Mongolei-Reiseagentur | Reisen durch die Mongolei",
    ko:"Mongolei Tour — 몽골 전문 여행사 | 몽골 투어"
  };
  var IDX = {de:0, ko:1};
  function norm(s){ return s.replace(/\s+/g, ' ').trim(); }
  function tr(key, lang){
    if(lang === 'en') return key;
    var m = key.match(/^(\d+) days · (\d+) nights$/);
    if(m) return lang === 'de' ? m[1] + ' Tage · ' + m[2] + ' Nächte' : m[1] + '일 · ' + m[2] + '박';
    m = key.match(/^(\d+) days$/);
    if(m) return lang === 'de' ? m[1] + ' Tage' : m[1] + '일';
    m = key.match(/^(\d+) tours?$/);
    if(m) return lang === 'de' ? m[1] + (m[1] === '1' ? ' Tour' : ' Touren') : '투어 ' + m[1] + '개';
    m = key.match(/^Photo (\d+)$/);
    if(m) return (lang === 'de' ? 'Foto ' : '사진 ') + m[1];
    m = key.match(/^View (.+)$/);
    if(m) return lang === 'de' ? tr(m[1], lang) + ' ansehen' : tr(m[1], lang) + ' 보기';
    return T[key] ? T[key][IDX[lang]] : key;
  }
  // Laravel renders each language at its own address (/, /de/, /ko/): the page is already translated
  var SERVER = doc.hasAttribute('data-url-en');
  var nodes = [], w = document.createTreeWalker(body, NodeFilter.SHOW_TEXT), n;
  while(!SERVER && (n = w.nextNode())){
    var p = n.parentElement;
    if(!p || p.closest('script,style,[data-h],[data-lang],[data-l],.prose')) continue;
    var k = norm(n.nodeValue);
    if(k) nodes.push({n:n, k:k, lead:n.nodeValue.match(/^\s*/)[0], trail:n.nodeValue.match(/\s*$/)[0]});
  }
  var groups = [].map.call(document.querySelectorAll('optgroup'), function(g){ return {g:g, k:g.label}; });
  // labels read out by screen readers and photo descriptions follow the language too
  var attrs = [];
  ['aria-label', 'alt', 'title'].forEach(function(at){
    document.querySelectorAll('[' + at + ']').forEach(function(e){
      if(e.closest('[data-l],.prose') || e.tagName === 'HTML') return;
      var v = e.getAttribute(at);
      if(v && /[A-Za-z]/.test(v)) attrs.push({e:e, a:at, k:norm(v)});
    });
  });
  function setLang(lang, save){
    if(!TITLE[lang]) lang = 'en';
    if(SERVER){
      if(save && lang !== doc.lang && doc.getAttribute('data-url-' + lang)){ try{ localStorage.setItem('lang', lang); }catch(e){} location.href = doc.getAttribute('data-url-' + lang); return; }
      // labels the scripts above wrote in English (photo buttons, slideshow)
      if(doc.lang !== 'en') attrs.forEach(function(o){ o.e.setAttribute(o.a, tr(o.k, doc.lang)); });
      document.querySelectorAll('[data-lang]').forEach(function(b){ b.setAttribute('aria-pressed', b.dataset.lang === doc.lang); });
      document.getElementById('langCur').textContent = {en:'EN', de:'DE', ko:'KR'}[doc.lang] || 'EN';
      if(typeof curApply === 'function') curApply();
      return;
    }
    nodes.forEach(function(o){ o.n.nodeValue = o.lead + tr(o.k, lang) + o.trail; });
    groups.forEach(function(o){ o.g.label = tr(o.k, lang); });
    attrs.forEach(function(o){ o.e.setAttribute(o.a, tr(o.k, lang)); });
    document.querySelectorAll('[data-ph]').forEach(function(i){ i.placeholder = tr(i.dataset.ph, lang); });
    document.querySelectorAll('[data-h]').forEach(function(h){ h.innerHTML = H[h.dataset.h][lang]; });
    document.querySelectorAll('[data-lang]').forEach(function(b){ b.setAttribute('aria-pressed', b.dataset.lang === lang); });
    doc.lang = lang; document.title = doc.getAttribute('data-title-' + lang) || doc.getAttribute('data-title-en') || TITLE[lang];
    document.getElementById('langCur').textContent = {en:'EN', de:'DE', ko:'KR'}[lang];
    if(save) try{ localStorage.setItem('lang', lang); }catch(e){}
    if(typeof curApply === 'function') curApply();
  }
  var langBox = document.getElementById('lang'), langBtn = document.getElementById('langBtn');
  function langOpen(o){ langBox.classList.toggle('open', o); langBtn.setAttribute('aria-expanded', o); }
  document.addEventListener('click', function(e){
    var b = e.target.closest('[data-lang]');
    if(b) setLang(b.dataset.lang, true);
    langOpen(e.target.closest('#langBtn') ? !langBox.classList.contains('open') : false);
    var c = e.target.closest('[data-cur]');
    if(c) setCur(c.dataset.cur, true);
    curOpen(e.target.closest('#curBtn') ? !curBox.classList.contains('open') : false);
  });

  // ---------- currency: prices are written in euro, shown in the chosen currency ----------
  var CUR = {EUR:['€',1,1], USD:['$',1.082,1], GBP:['£',0.835,1], SGD:['S$',1.4024,1], JPY:['¥',174.42,100], CNY:['CN¥',7.2284,1], KRW:['₩',1434.19,1000]};   // symbol, rate per euro, rounding step
  var PRICE = /€\s?\d[\d.,]*|\d[\d.,]*\s?€/g, fxCur = 'EUR';
  var curBox = document.getElementById('cur'), curBtn = document.getElementById('curBtn');
  function curOpen(o){ if(!curBox) return; curBox.classList.toggle('open', o); curBtn.setAttribute('aria-expanded', o); }
  var byNode = new Map(); nodes.forEach(function(o){ byNode.set(o.n, o); });
  var prices = [], pw = document.createTreeWalker(body, NodeFilter.SHOW_TEXT), pn;
  while((pn = pw.nextNode())){
    var pp = pn.parentElement;
    if(!pp || pp.closest('script,style,select,[data-cur],.cur-note') || !/\d/.test(pn.nodeValue) || pn.nodeValue.indexOf('€') < 0) continue;
    PRICE.lastIndex = 0;
    if(PRICE.test(pn.nodeValue)) prices.push({n:pn, src:pn.nodeValue, o:byNode.get(pn)});
  }
  function curText(s){
    if(fxCur === 'EUR') return s;
    var c = CUR[fxCur];
    return s.replace(PRICE, function(m){
      var v = parseFloat(m.replace(/[€\s]/g, '').replace(/[.,](?=\d{3}(\D|$))/g, '').replace(',', '.'));
      if(!isFinite(v)) return m;
      return c[0] + (Math.round(v * c[1] / c[2]) * c[2]).toLocaleString('en-US');
    });
  }
  function curApply(){
    prices.forEach(function(p){ p.n.nodeValue = curText(p.o ? p.o.lead + tr(p.o.k, doc.lang) + p.o.trail : p.src); });
  }
  function setCur(code, save){
    if(!CUR[code]) code = 'EUR';
    fxCur = code;
    document.querySelectorAll('[data-cur]').forEach(function(b){ b.setAttribute('aria-pressed', b.dataset.cur === code); });
    var sym = document.getElementById('curSym'), lab = document.getElementById('curCur');
    if(sym){ sym.textContent = CUR[code][0].replace('CN', ''); lab.textContent = code; }
    curApply();
    if(save) try{ localStorage.setItem('cur', code); }catch(e){}
  }
  // today's rates (European Central Bank reference rates); the numbers above are the fallback
  (function(){
    var day = new Date().toISOString().slice(0,10), hit = null;
    try{ hit = JSON.parse(localStorage.getItem('fx') || 'null'); }catch(e){}
    var use = function(r){ Object.keys(r || {}).forEach(function(k){ if(CUR[k] && r[k] > 0) CUR[k][1] = r[k]; }); if(fxCur !== 'EUR') curApply(); };
    if(hit && hit.day === day) return use(hit.rates);
    if(!window.fetch) return;
    fetch('https://api.frankfurter.dev/v1/latest?base=EUR&symbols=USD,GBP,SGD,JPY,CNY,KRW').then(function(r){ return r.ok ? r.json() : null; }).then(function(j){
      if(!j || !j.rates) return;
      use(j.rates);
      try{ localStorage.setItem('fx', JSON.stringify({day:day, rates:j.rates})); }catch(e){}
    }).catch(function(){});
  })();
  var savedCur = null; try{ savedCur = localStorage.getItem('cur'); }catch(e){}
  if(savedCur && savedCur !== 'EUR') setCur(savedCur, false);
  document.addEventListener('keydown', function(e){ if(e.key === 'Escape'){ langOpen(false); curOpen(false); } });
  var saved = null; try{ saved = localStorage.getItem('lang'); }catch(e){}
  var nav = (navigator.language || 'en').slice(0,2).toLowerCase();
  setLang(SERVER ? doc.lang : (saved || (TITLE[nav] ? nav : 'en')), false);
})();
// placeholder links (href="#") do nothing instead of jumping to the top of the page
document.addEventListener('click', function(e){
  var a = e.target.closest && e.target.closest('a[href="#"]');
  if(a) e.preventDefault();
});

// white-header pages (home, Home 2): language and currency as two dropdowns in the phone menu
(function(){
  if(!document.body.classList.contains('hdr-w')) return;
  var groups = [].slice.call(document.querySelectorAll('#mobile .m-lang')), box = document.createElement('div');
  box.className = 'm-sel';
  groups.forEach(function(g){
    var btns = [].slice.call(g.querySelectorAll('button')), lab = document.createElement('label'), sel = document.createElement('select');
    sel.setAttribute('aria-label', g.getAttribute('aria-label'));
    btns.forEach(function(b, i){ var o = document.createElement('option'); o.value = i; o.textContent = b.textContent; sel.appendChild(o); });
    function sync(){ btns.forEach(function(b, i){ if(b.getAttribute('aria-pressed') === 'true') sel.value = i; }); }
    sel.addEventListener('change', function(){ btns[sel.value].click(); });
    if(window.MutationObserver) btns.forEach(function(b){ new MutationObserver(sync).observe(b, {attributes:true, attributeFilter:['aria-pressed']}); });
    sync(); lab.appendChild(sel); box.appendChild(lab);
  });
  if(groups[0]) groups[0].parentNode.insertBefore(box, groups[0]);
})();
