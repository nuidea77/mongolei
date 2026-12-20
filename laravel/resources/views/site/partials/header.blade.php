<header class="header{{ $solid ?? false ? ' solid' : '' }}" id="header">
  <div class="header-top">
    <div class="wrap">
      <div class="ht-contact">
        <a href="mailto:{{ $site['email'] }}"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="4.5" width="15" height="11" rx="2"/><path d="m3 6 7 5 7-5"/></svg>{{ $site['email'] }}</a>
        <a href="tel:{{ $site['tel'] }}"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 3h3l1.5 4-2 1.2a10 10 0 0 0 5.3 5.3l1.2-2 4 1.5v3a1.5 1.5 0 0 1-1.6 1.5A14 14 0 0 1 2.5 4.6 1.5 1.5 0 0 1 4 3z"/></svg>{{ $site['phone'] }}</a>
        <a href="{{ $site['wa_url'] }}"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17l1.2-3.6A7 7 0 1 1 7 16.2L3 17z"/></svg>WhatsApp {{ $site['whatsapp'] }}</a>
      </div>
      <div class="ht-tools">
    <div class="lang" id="lang">
      <button type="button" class="lang-btn" id="langBtn" aria-haspopup="true" aria-expanded="false" aria-label="{{ __('Language') }}">
        <svg class="globe" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="10" cy="10" r="7.5"/><path d="M2.5 10h15M10 2.5c2.3 2.4 2.3 12.6 0 15M10 2.5c-2.3 2.4-2.3 12.6 0 15"/></svg>
        <span id="langCur">{{ ['en' => 'EN', 'de' => 'DE', 'ko' => 'KR'][app()->getLocale()] }}</span>
        <svg class="chev" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M1 3l4 4 4-4"/></svg>
      </button>
      <ul class="lang-menu">
        <li><button type="button" data-lang="en" aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}">English <small>EN</small></button></li>
        <li><button type="button" data-lang="de" aria-pressed="{{ app()->getLocale() === 'de' ? 'true' : 'false' }}">Deutsch <small>DE</small></button></li>
        <li><button type="button" data-lang="ko" aria-pressed="{{ app()->getLocale() === 'ko' ? 'true' : 'false' }}">한국어 <small>KR</small></button></li>
      </ul>
    </div>
    <div class="lang cur" id="cur">
      <button type="button" class="lang-btn" id="curBtn" aria-haspopup="true" aria-expanded="false" aria-label="{{ __('Currency') }}">
        <b id="curSym">€</b>
        <span id="curCur">EUR</span>
        <svg class="chev" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M1 3l4 4 4-4"/></svg>
      </button>
      <ul class="lang-menu cur-menu">
        <li><button type="button" data-cur="EUR" aria-pressed="true"><i>€</i><span>{{ __('Euro') }}<small>EUR</small></span></button></li>
        <li><button type="button" data-cur="USD" aria-pressed="false"><i>$</i><span>{{ __('US Dollar') }}<small>USD</small></span></button></li>
        <li><button type="button" data-cur="GBP" aria-pressed="false"><i>£</i><span>{{ __('British Pound') }}<small>GBP</small></span></button></li>
        <li><button type="button" data-cur="SGD" aria-pressed="false"><i>S$</i><span>{{ __('Singapore Dollar') }}<small>SGD</small></span></button></li>
        <li><button type="button" data-cur="JPY" aria-pressed="false"><i>¥</i><span>{{ __('Japanese Yen') }}<small>JPY</small></span></button></li>
        <li><button type="button" data-cur="CNY" aria-pressed="false"><i>¥</i><span>{{ __('Chinese Yuan') }}<small>CNY</small></span></button></li>
        <li><button type="button" data-cur="KRW" aria-pressed="false"><i>₩</i><span>{{ __('Korean Won') }}<small>KRW</small></span></button></li>
        <li class="cur-note">{{ __('Converted prices are approximate. Tours are priced in euro.') }}</li>
      </ul>
    </div>
      </div>
    </div>
  </div>
  <div class="wrap header-in">
    <a class="brand" href="{{ lroute('home') }}" aria-label="{{ __('Mongolei Tour — Mongolian Tour Agency, home') }}">
      <img src="/assets/img/site/logo.png" alt="" width="407" height="239">
      <span><b>Mongolei Tour</b><small>{{ __('Mongolian Tour Agency') }}</small></span>
    </a>

    <ul class="nav" aria-label="{{ __('Main') }}">
      <li><a href="{{ lroute('page', 'about-mongolia') }}">{{ __('About Mongolia') }}</a></li>
      <li>
        <a href="{{ lroute('tours.index') }}">{{ __('Tours') }} <svg class="chev" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M1 3l4 4 4-4"/></svg></a>
        <div class="mega">
          <div class="mega-intro mega-sig">
            <h3>{{ __('Signature Tours') }}</h3>
            <div class="mega-sig-list">
@foreach ($nav['signature'] as $t)
              <a href="{{ lroute('tours.show', $t->slug) }}"><img src="{{ img_url($t->hero_image) }}" alt="" loading="lazy"><b>{{ $t->tr('title') }}</b></a>
@endforeach
            </div>
            <a class="link" href="{{ lroute('tours.index') }}?cat=signature">{{ __('All signature tours') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </div>
          <div class="mega-split">
            <div class="mega-col"><div class="mega-links"><b class="mega-cap">{{ __('Region') }}</b>
              <a href="{{ lroute('tours.index') }}">{{ __('All tours') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
              <a href="{{ lroute('tours.index') }}?cat=top">{{ __('Top Tours') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
              <a href="{{ lroute('tours.index') }}?cat=central">{{ __('Central Mongolia') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
              <a href="{{ lroute('tours.index') }}?cat=north">{{ __('Northern Mongolia') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
              <a href="{{ lroute('tours.index') }}?cat=south">{{ __('Southern Mongolia & Gobi') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
              <a href="{{ lroute('tours.index') }}?cat=east">{{ __('Eastern Mongolia') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
              <a href="{{ lroute('tours.index') }}?cat=west">{{ __('Western Mongolia') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
              <a href="{{ lroute('tours.index') }}?cat=city">{{ __('City VIP Tour') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
            </div>
            <div class="mega-pick">
              <div><b>{{ __('Activity') }}</b><p><a href="{{ lroute('tours.index') }}?act=horse">{{ __('Horse riding') }}</a><a href="{{ lroute('tours.index') }}?act=camel">{{ __('Camel riding') }}</a><a href="{{ lroute('tours.index') }}?act=hiking">{{ __('Hiking') }}</a><a href="{{ lroute('tours.index') }}?act=eagle">{{ __('Eagle Festival') }}</a><a href="{{ lroute('tours.index') }}?act=naadam">{{ __('Naadam festival') }}</a><a href="{{ lroute('tours.index') }}?act=nomads">{{ __('Visiting nomadic families') }}</a><a href="{{ lroute('tours.index') }}?act=wildlife">{{ __('Wildlife watching') }}</a><a href="{{ lroute('tours.index') }}?act=photo">{{ __('Photography') }}</a></p></div>
              <div><b>{{ __('Duration') }}</b><p><a href="{{ lroute('tours.index') }}?dur=1-10">{{ __('Up to 10 days') }}</a><a href="{{ lroute('tours.index') }}?dur=11-15">{{ __('11–15 days') }}</a><a href="{{ lroute('tours.index') }}?dur=16-99">{{ __('16 days or more') }}</a></p></div>
            </div></div>
            @if ($nav['popular'])
            <a class="mega-card" href="{{ lroute('tours.show', $nav['popular']->slug) }}"><img src="{{ img_url($nav['popular']->hero_image) }}" alt=""><span><small>{{ __('Popular tours') }}</small><b>{{ $nav['popular']->tr('title') }}</b></span></a>
@endif
          </div>
        </div>
      </li>
      <li>
        <a href="{{ lroute('home') }}#destinations">{{ __('Destinations') }} <svg class="chev" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M1 3l4 4 4-4"/></svg></a>
        <div class="mega">
          <div class="mega-intro">
            <h3>{{ __('Destinations') }}</h3>
            <p>{{ __('Five regions, five different Mongolias. Pick a region to see the tours that go there.') }}</p>
            <a class="link" href="{{ lroute('home') }}#destinations">{{ __('All destinations') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </div>
          <div class="mega-grid c5">
@foreach ($nav['regions'] as $k => $n)
            <a class="mega-card" href="{{ lroute('tours.index') }}?cat={{ $k }}"><img src="{{ img_url(config('site.region_images.'.$k)) }}" alt="" loading="lazy"><span><small>{{ $n === 1 ? __('1 tour') : __(':n tours', ['n' => $n]) }}</small><b>{{ __(config('site.categories.'.$k)) }}</b></span></a>
@endforeach
          </div>
        </div>
      </li>
      <li>
        <a href="{{ lroute('stay.index') }}">{{ __('Where to Stay') }} <svg class="chev" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M1 3l4 4 4-4"/></svg></a>
        <div class="mega">
          <div class="mega-intro">
            <h3>{{ __('Where to Stay') }}</h3>
            <p>{{ __('Choose how close you want to be to nomadic life. Most tours combine several kinds of stay.') }}</p>
            <a class="link" href="{{ lroute('stay.index') }}">{{ __('All accommodation') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </div>
          <div class="mega-grid c5">
@foreach ($nav['stays'] as $p)
            <a class="mega-card" href="{{ $p->url() }}"><img src="{{ img_url($p->hero_image) }}" alt=""><span><b>{{ $p->tr('title') }}</b></span></a>
@endforeach
          </div>
        </div>
      </li>
      <li>
        <a href="{{ lroute('home') }}#seasons">{{ __('Seasons') }} <svg class="chev" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M1 3l4 4 4-4"/></svg></a>
        <div class="mega">
          <div class="mega-intro">
            <h3>{{ __('Seasons') }}</h3>
            <p>{{ __('The country changes completely through the year. Pick the season first — the right tour follows.') }}</p>
            <a class="link" href="{{ lroute('home') }}#seasons">{{ __('When to go') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></a>
          </div>
          <div class="mega-grid">
@foreach ($nav['seasons'] as $s)
            <a class="mega-card" href="{{ lroute('season', $s['slug']) }}"><img src="{{ img_url($s['image']) }}" alt=""><span><small>{{ tr_arr($s['months']) }}</small><b>{{ $s['title'] }}</b></span></a>
@endforeach
          </div>
        </div>
      </li>
      <li><a href="{{ lroute('blog.index') }}">{{ __('Blog') }}</a></li>
      <li><a href="{{ lroute('page', 'about-us') }}">{{ __('About Us') }}</a></li>
      <li><a href="{{ lroute('contact') }}">{{ __('Contact') }}</a></li>
    </ul>

    <div class="header-tools">
      <button type="button" class="hs-btn" id="hsBtn" aria-label="{{ __('Search tours') }}" aria-expanded="false" aria-controls="hsPanel">
        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="9" cy="9" r="5.6"/><path d="m13.4 13.4 3.6 3.6"/></svg>
      </button>
      <a class="btn btn-sun" href="{{ lroute('home') }}#booking">{{ __('Plan my trip') }}</a>
      <button class="burger" id="burger" aria-label="{{ __('Open menu') }}" aria-expanded="false" aria-controls="mobile"><span></span></button>
    </div>
  </div>
  <div class="hs-panel" id="hsPanel" aria-hidden="true">
    <div class="wrap">
      <form class="hs-form" id="hsForm" role="search" onsubmit="return false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16.2 16.2 4.3 4.3"/></svg>
        <input type="search" id="hsQ" data-ph="{{ __('Tour, place or festival') }}" placeholder="{{ __('Tour, place or festival') }}" autocomplete="off" aria-label="{{ __('Search tours') }}">
        <kbd class="hs-kbd">Esc</kbd>
        <button class="hs-close" type="button" id="hsClose" aria-label="{{ __('Close search') }}"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15"/></svg></button>
      </form>
      <div class="hs-head">
        <span class="hs-label" id="hsLblPop">{{ __('Popular tours') }}</span>
        <span class="hs-label" id="hsLblRes" hidden>{{ __('Results') }}</span>
        <button class="link hs-all" type="submit" form="hsForm">{{ __('Show all results') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10h12M11 5l5 5-5 5"/></svg></button>
      </div>
      <div class="hs-list" id="hsSug"></div>
      <p class="hs-none" id="hsNone" hidden>{{ __('No tours match your search') }}</p>
    </div>
  </div>
</header>
<div class="hs-backdrop" id="hsBackdrop"></div>

<nav class="mobile" id="mobile" aria-label="{{ __('Mobile') }}">
  <a class="m-link" href="{{ lroute('page', 'about-mongolia') }}">{{ __('About Mongolia') }}</a>
  <details>
    <summary>{{ __('Tours') }}</summary>
    <div>
      <a href="{{ lroute('tours.index') }}">{{ __('All tours') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=signature">{{ __('Signature Tours') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=top">{{ __('Top Tours') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=central">{{ __('Central Mongolia') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=north">{{ __('Northern Mongolia') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=south">{{ __('Southern Mongolia & Gobi') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=east">{{ __('Eastern Mongolia') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=west">{{ __('Western Mongolia') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=city">{{ __('City VIP Tour') }}</a>
      <b class="m-cap">{{ __('Activity') }}</b>
      <p class="m-chips"><a href="{{ lroute('tours.index') }}?act=horse">{{ __('Horse riding') }}</a><a href="{{ lroute('tours.index') }}?act=camel">{{ __('Camel riding') }}</a><a href="{{ lroute('tours.index') }}?act=hiking">{{ __('Hiking') }}</a><a href="{{ lroute('tours.index') }}?act=eagle">{{ __('Eagle Festival') }}</a><a href="{{ lroute('tours.index') }}?act=naadam">{{ __('Naadam festival') }}</a><a href="{{ lroute('tours.index') }}?act=nomads">{{ __('Visiting nomadic families') }}</a><a href="{{ lroute('tours.index') }}?act=wildlife">{{ __('Wildlife watching') }}</a><a href="{{ lroute('tours.index') }}?act=photo">{{ __('Photography') }}</a></p>
      <b class="m-cap">{{ __('Duration') }}</b>
      <p class="m-chips"><a href="{{ lroute('tours.index') }}?dur=1-10">{{ __('Up to 10 days') }}</a><a href="{{ lroute('tours.index') }}?dur=11-15">{{ __('11–15 days') }}</a><a href="{{ lroute('tours.index') }}?dur=16-99">{{ __('16 days or more') }}</a></p>
    </div>
  </details>
  <details>
    <summary>{{ __('Destinations') }}</summary>
    <div>
      <a href="{{ lroute('home') }}#destinations">{{ __('All destinations') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=central">{{ __('Central Mongolia') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=north">{{ __('Northern Mongolia') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=south">{{ __('Southern Mongolia & Gobi') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=east">{{ __('Eastern Mongolia') }}</a>
      <a href="{{ lroute('tours.index') }}?cat=west">{{ __('Western Mongolia') }}</a>
    </div>
  </details>
  <details>
    <summary>{{ __('Where to Stay') }}</summary>
    <div>
@foreach ($nav['stays'] as $p)
      <a href="{{ $p->url() }}">{{ $p->tr('title') }}</a>
@endforeach
    </div>
  </details>
  <details>
    <summary>{{ __('Seasons') }}</summary>
    <div>
@foreach ($nav['seasons'] as $s)
      <a href="{{ lroute('season', $s['slug']) }}">{{ $s['title'] }}</a>
@endforeach
    </div>
  </details>
  <a class="m-link" href="{{ lroute('blog.index') }}">{{ __('Blog') }}</a>
  <a class="m-link" href="{{ lroute('page', 'about-us') }}">{{ __('About Us') }}</a>
  <a class="m-link" href="{{ lroute('contact') }}">{{ __('Contact') }}</a>
  <div class="m-lang" aria-label="{{ __('Language') }}">
    <button type="button" data-lang="en" aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}">English</button>
    <button type="button" data-lang="de" aria-pressed="{{ app()->getLocale() === 'de' ? 'true' : 'false' }}">Deutsch</button>
    <button type="button" data-lang="ko" aria-pressed="{{ app()->getLocale() === 'ko' ? 'true' : 'false' }}">한국어</button>
  </div>
  <div class="m-lang m-cur" aria-label="{{ __('Currency') }}">
    <button type="button" data-cur="EUR" aria-pressed="true">€ EUR</button>
    <button type="button" data-cur="USD" aria-pressed="false">$ USD</button>
    <button type="button" data-cur="GBP" aria-pressed="false">£ GBP</button>
    <button type="button" data-cur="SGD" aria-pressed="false">S$ SGD</button>
    <button type="button" data-cur="JPY" aria-pressed="false">¥ JPY</button>
    <button type="button" data-cur="CNY" aria-pressed="false">¥ CNY</button>
    <button type="button" data-cur="KRW" aria-pressed="false">₩ KRW</button>
  </div>
  <a class="btn btn-sun" href="{{ lroute('home') }}#booking">{{ __('Plan my trip') }}</a>
</nav>

