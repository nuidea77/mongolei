@extends('site.layout', ['title' => __('Mongolei Tour — Mongolian Tour Agency').' | '.__('Tours across Mongolia'), 'description' => __('Small-group and private tours across Mongolia: Naadam Festival, the Gobi, the Tsaatan reindeer herders, eagle hunters of the west. Planned by a local team in Ulaanbaatar.'), 'hero' => $heroImages[0] ?? null, 'bodyClass' => 'home2 hdr-w'])
@php($A = config('site.icons.arrow'))
@php($CH = fn ($d) => '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.$d.'"/></svg>')
@section('main')
<section class="h2-hero" style="padding:0">
  <div class="hero-media" id="heroMedia" data-gap="3000" aria-hidden="true">
@foreach ($heroImages as $src)
    <img{!! $loop->first ? ' class="on"' : ' loading="lazy"' !!} src="{{ img_url($src) }}" alt="">
@endforeach
  </div>
  <div class="wrap h2-hero-in">
    <h1 class="sr-only" data-l>{{ __('Mongolei Tour — Mongolian Tour Agency') }}</h1>
    <div class="h2-hero-foot">
      <div class="h2-hero-l">
        <div class="dots" id="heroDots" hidden></div>
      </div>
      <a class="h2-scroll" href="#h2-tours" aria-label="{{ __('Scroll down') }}"><i></i><span>{{ __('Scroll') }}</span></a>
      <div class="h2-hero-r">
        <h2>{!! $heroTitle !!}</h2>
        <p>{{ $heroText }}</p>
        <a class="h2-btn" href="#h2-tours">{{ __('Explore tours') }} {!! $A !!}</a>
      </div>
    </div>
  </div>
</section>

<section class="h2-sec" id="h2-tours">
  <div class="wrap">
    <div class="h2-head">
      <h2>{{ __('Popular tours') }}</h2>
      <div class="h2-nav"><button type="button" id="h2Prev" aria-label="{{ __('Previous') }}">{!! $CH('M12.5 4 6.5 10l6 6') !!}</button><button type="button" id="h2Next" aria-label="{{ __('Next') }}">{!! $CH('M7.5 4l6 6-6 6') !!}</button></div>
    </div>
    <div class="h2-row" id="h2Row">
@foreach ($tours as $t)
        <article class="h2-card">
          <a class="h2-card-img" href="{{ lroute('tours.show', $t->slug) }}" tabindex="-1" aria-hidden="true">
            <img loading="lazy" src="{{ img_url($t->hero_image) }}" alt="">
            <span class="h2-badge">{{ $t->tagLabel() }}</span>
            <span class="h2-dur">{!! config('site.icons.clock_s') !!}{{ $t->durationLabel() }}</span>
          </a>
          <h3><a href="{{ lroute('tours.show', $t->slug) }}">{{ $t->tr('title') }}</a></h3>
          <p>{{ implode(' · ', array_slice($t->placeNames(), 0, 4)) }}</p>
          <div class="h2-card-foot"><span class="price">{{ __('from') }}<b>{{ $t->price_from }} €</b></span><a class="h2-more" href="{{ lroute('tours.show', $t->slug) }}">{{ __('View tour') }} {!! $A !!}</a></div>
        </article>
@endforeach
    </div>
    <p class="h2-all"><a class="h2-btn" href="{{ lroute('tours.index') }}">{{ __('See all tours') }} {!! $A !!}</a></p>
  </div>
</section>

<section class="h2-sec h2-dest" id="destinations">
  <div class="wrap">
    <div class="h2-head">
      <h2>{{ __('Destinations') }}</h2>
      <a class="h2-link" href="{{ lroute('tours.index') }}">{{ __('All tours') }} {!! $A !!}</a>
    </div>
    <div class="dgrid">
@foreach ($destinations as $d)
      <a class="dcard" href="{{ lroute('tours.index') }}?cat={{ $d['k'] }}">
        <img loading="lazy" src="{{ img_url($d['img']) }}" alt="">
        <span class="dcard-n">{{ $d['n'] === 1 ? __('1 tour') : __(':n tours', ['n' => $d['n']]) }}</span>
        <span class="dcard-txt"><b>{{ \App\Models\Term::label('category', $d['k']) }}</b><small>{{ implode(' · ', $d['places']) }}</small></span>
        <i class="dcard-go">{!! $A !!}</i>
      </a>
@endforeach
    </div>
  </div>
</section>

@if ($signature->count())
<section class="signature" id="signature">
  <div class="wrap">
    <div class="sec-head rv">
      <div>
        <span class="eyebrow">{{ __('Signature tours') }}</span>
        <h2>{!! __('Four journeys you’ll find <em>only with us</em>') !!}</h2>
      </div>
      <p>{{ __('Our own routes, built around the festivals and people that make Mongolia unlike anywhere else.') }}</p>
    </div>
    <div class="sig-grid">
@foreach ($signature as $t)
      <a class="sig rv"@if ($loop->index) style="--d:.{{ str_pad((string) ($loop->index * 8), 2, '0', STR_PAD_LEFT) }}s"@endif href="{{ lroute('tours.show', $t->slug) }}">
        <img loading="lazy" src="{{ img_url($t->hero_image) }}" alt="">
        <span class="sig-num">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
        <div class="sig-body">
          <h3>{{ $t->tr('title') }}</h3>
          <p>{{ ($b = config('site.signature_blurbs.'.$t->slug)) ? __($b) : \Illuminate\Support\Str::limit($t->tr('summary'), 90, '…') }}</p>
          <span class="go">{{ __('View tour') }} {!! $A !!}</span>
        </div>
      </a>
@endforeach
    </div>
    <p class="h2-all"><a class="h2-btn" href="{{ lroute('tours.index') }}?cat=signature">{{ __('All signature tours') }} {!! $A !!}</a></p>
  </div>
</section>
@endif

<section class="h2-sec h2-split">
  <div class="wrap h2-split-in">
    <div>
      <h2>{!! __('Tell us your dates. <em>We’ll do the rest.</em>') !!}</h2>
      <p class="h2-lead">{{ __('Whether you need help planning an itinerary or just have a question, our team is here for every step of your journey to Mongolia.') }}</p>
      <ul class="h2-feats">
@foreach ([
    ['<path d="M3 10 17 4l-4 13-3-5-7-2z"/>', 'Send your request', 'Pick a tour, or simply tell us what you’d like to see.'],
    ['<path d="M4 5h12M4 10h12M4 15h7"/>', 'Get a personal plan', 'We reply with a route, dates and a clear price.'],
    ['<circle cx="10" cy="7" r="3"/><path d="M4 17c.6-3.2 3-5 6-5s5.4 1.8 6 5"/>', 'Travel with a local team', 'Guide, driver and stays — all arranged for you.'],
    ['<path d="m10 3 2.1 4.6 4.9.600-3.6 3.4.900 4.900L10 14.1 5.7 16.500l.900-4.900L3 8.200l4.9-.600L10 3z"/>', 'Book a tour', 'We usually answer within one working day.'],
] as [$ic, $b, $s])
        <li><i><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $ic !!}</svg></i><b>{{ __($b) }}</b><span>{{ __($s) }}</span></li>
@endforeach
      </ul>
      <a class="h2-btn" href="#booking">{{ __('Plan my trip') }} {!! $A !!}</a>
    </div>
    <a class="h2-photo" href="{{ $splitTour ? lroute('tours.show', $splitTour->slug) : lroute('tours.index') }}">
      <img loading="lazy" src="{{ img_url($splitImage) }}" alt="">
      @if ($splitTour)<span class="h2-badge">{{ $splitTour->tagLabel() }}</span>
      <span class="h2-pill">{{ $splitTour->tr('title') }}</span>@endif

    </a>
  </div>
</section>

@if (count($seasons))
<section class="seasons" id="seasons">
  <div class="wrap">
    <div class="sec-head rv">
      <div>
        <span class="eyebrow">{{ __('When to go') }}</span>
        <h2>{!! __('Four seasons, <em>four Mongolias</em>') !!}</h2>
      </div>
      <p>{{ __('The country changes completely through the year. Pick the season first — the right tour follows.') }}</p>
    </div>
    <div class="season-grid">
@foreach ($seasons as $s)
      <a class="season rv"@if ($loop->index) style="--d:.{{ str_pad((string) ($loop->index * 8), 2, '0', STR_PAD_LEFT) }}s"@endif href="{{ lroute('season', $s['slug']) }}">
        <img loading="lazy" src="{{ img_url($s['image']) }}" alt="">
        <small>{{ tr_arr($s['months'] ?? '') }}</small>
        <h3>{{ $s['title'] }}</h3>
        <p>{{ tr_arr($s['text'] ?? '') }}</p>
      </a>
@endforeach
    </div>
  </div>
</section>
@endif

@if ($posts->count())
<section class="h2-sec h2-blog" id="blog">
  <div class="wrap">
    <div class="h2-head">
      <h2>{{ __('From our blog') }}</h2>
      <a class="h2-link" href="{{ lroute('blog.index') }}">{{ __('All stories') }} {!! $A !!}</a>
    </div>
    <div class="bgrid">
@foreach ($posts as $b)
@include('site.partials.blog-card', ['b' => $b])
@endforeach
    </div>
  </div>
</section>
@endif

@if (count($gallery))
<section class="gallery" id="gallery">
  <div class="wrap">
    <div class="sec-head rv">
      <div>
        <span class="eyebrow">{{ __('Gallery') }}</span>
        <h2>{!! __('Mongolia, <em>in pictures</em>') !!}</h2>
      </div>
      <p>{{ __('A few moments from the road. Tap any photo to see it larger.') }}</p>
    </div>
    <div class="gal rv" id="gal">
@foreach ($gallery as $g)
      <button class="{{ ['wide tall', '', '', 'wide', 'wide', 'wide'][$loop->index % 6] }}"><img loading="lazy" src="{{ img_url($g['image'] ?? '') }}" alt="{{ tr_arr($g['caption'] ?? '') }}"><span class="cap">{{ tr_arr($g['caption'] ?? '') }}</span></button>
@endforeach
    </div>
  </div>
</section>
@endif
@endsection

@push('scripts')
<script>
(function(){
  var row = document.getElementById('h2Row'); if(!row) return;
  function step(d){ var c = row.querySelector('.h2-card'); if(c) row.scrollBy({left: d * (c.offsetWidth + 16) * 2, behavior:'smooth'}); }
  document.getElementById('h2Prev').addEventListener('click', function(){ step(-1); });
  document.getElementById('h2Next').addEventListener('click', function(){ step(1); });
})();
</script>
@endpush
