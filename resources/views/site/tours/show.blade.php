@extends('site.layout', ['title' => $tour->tr('title').' — Mongolei Tour', 'description' => \App\Support\Content::firstText($tour->tr('overview')) ?: \App\Support\Content::firstText($tour->tr('summary')) ?: \App\Support\Content::firstText($tour->tr('details')), 'hero' => $tour->hero_image, 'bodyClass' => 'inner has-bookbar no-hero home2 hdr-w t2', 'solid' => true])
@php($I = config('site.icons'))
@php($pics = $tour->images())
@php($bookUrl = lroute('home').'?tour='.urlencode($tour->slug).'#booking')
@push('jsonld')
@include('site.partials.tour-jsonld')
@endpush
@section('main')
<section class="tpage">
  <div class="wrap tpage-grid">
    <div class="tmain">
      <nav class="crumbs" aria-label="{{ __('Breadcrumb') }}"><a href="{{ lroute('home') }}">{{ __('Home') }}</a><i>›</i><a href="{{ lroute('tours.index') }}">{{ __('Tours') }}</a><i>›</i><span>{{ $tour->tr('title') }}</span></nav>
      <div class="tbadges"><span class="badge">{{ $tour->tagLabel() }}</span><span class="badge alt">{!! $I['clock_s'] !!}{{ $tour->durationLabel() }}</span></div>
      <p class="tplaces">{{ implode(', ', array_slice($tour->placeNames(), 0, 4)) }}</p>
      <h1>{{ $tour->tr('title') }}</h1>
      <div class="tmeta"><button class="tpill" type="button" id="tshare" data-done="{{ __('Link copied') }}"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="15" cy="4.5" r="2.3"/><circle cx="5" cy="10" r="2.3"/><circle cx="15" cy="15.5" r="2.3"/><path d="M7 9l6-3.4M7 11l6 3.4"/></svg><span>{{ __('Share') }}</span></button><a class="tpill" href="{{ $site['wa_url'] }}"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l1.2-3.6A7 7 0 1 1 7 16.2L3 17z"/></svg><span>{{ __('Ask on WhatsApp') }}</span></a></div>

      <div class="tgal" id="tgal">
        <div class="tgal-main">@foreach ($pics as $p)<img{!! $loop->first ? ' class="on"' : ' loading="lazy"' !!} src="{{ img_url($p) }}" alt="{{ $tour->tr('title') }} – {{ __('Photo :n', ['n' => $loop->iteration]) }}">@endforeach
@if (count($pics) > 1)
          <button class="tgal-nav prev" type="button" aria-label="{{ __('Previous photo') }}"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 10H4M9 5l-5 5 5 5"/></svg></button>
          <button class="tgal-nav next" type="button" aria-label="{{ __('Next photo') }}">{!! $I['arrow'] !!}</button>
          <div class="tgal-ctl"><button class="tgal-play" type="button" aria-label="{{ __('Pause slideshow') }}"></button><span class="tgal-count"><b>1</b> / {{ count($pics) }}</span></div>
@endif
        </div>
@if (count($pics) > 1)
        <div class="tgal-thumbs">@foreach ($pics as $p)<button type="button"@if ($loop->first) class="on"@endif aria-label="{{ __('Photo :n', ['n' => $loop->iteration]) }}"><img loading="lazy" src="{{ img_url($p) }}" alt=""></button>@endforeach</div>
@endif
      </div>

      <nav class="ttabs" aria-label="{{ __('Section') }}"><ul>
        <li><a href="#overview">{{ __('Overview') }}</a></li>@if ($days->count())<li><a href="#itinerary">{{ __('Itinerary') }}</a></li>@endif @if (trim(strip_tags($tour->tr('details'), '<img>')) !== '')<li><a href="#details">{{ __('Details') }}</a></li>@endif @if ($stays->count())<li><a href="#stay">{{ __('Accommodation') }}</a></li>@endif

      </ul></nav>

      <section class="tsec" id="overview">
        <h2>{{ __('Overview') }}</h2>
        <div class="prose">
{!! $tour->tr('overview') !!}
        </div>
        <ul class="tiles">
          <li>{!! $I['clock'] !!}<span>{{ __('Duration') }}</span><b>{{ $tour->durationLabel() }}</b></li>
          <li>{!! $I['price'] !!}<span>{{ __('Price') }}</span><b>{{ $tour->priceLabel() }}</b></li>
          <li>{!! $I['pin'] !!}<span>{{ __('Region') }}</span><b class="sep">@foreach ($tour->regionLabels() as $r)<i>{{ $r }}</i>@endforeach</b></li>
          <li>{!! $I['flag'] !!}<span>{{ __('Destinations') }}</span><b>{{ count($tour->places ?? []) }}</b></li>
        </ul>
@if (count($tour->activities ?? []))
        <div class="tbox">
          <h3>{{ __('Activities') }}</h3>
          <ul class="acts">@foreach ($tour->activities as $a)<li>{!! $I[config('site.activities.'.$a.'.1', 'flag')] !!}<span>{{ __(config('site.activities.'.$a.'.0', $a)) }}</span></li>@endforeach</ul>
        </div>
@endif
      </section>
@if ($days->count())

      <section class="tsec" id="itinerary">
        <div class="tsec-head"><h2>{{ __('Day-by-Day Itinerary') }}</h2><div class="tsec-side"><span class="day-n">{{ __(':d days', ['d' => $tour->days]) }}</span><button class="day-all" type="button" data-open="{{ __('Expand all') }}" data-close="{{ __('Collapse all') }}">{{ __('Expand all') }}</button></div></div>
        <div class="prose days">
@foreach ($days as $d)
@php($dt = $d->tr('title'))
<details class="day{{ $dt === '' ? ' solo' : '' }}"@if ($loop->first) open @endif><summary><strong><span class="dn">{{ $d->label !== '' && $d->label !== null ? __('Day :n', ['n' => $d->label]) : '' }}</span>@if ($dt !== '')<span class="ds"> – </span><span class="dt">{{ $dt }}</span>@endif</strong></summary><div class="day-b">{!! $d->tr('body') !!}</div></details>
@endforeach
        </div>
      </section>
@endif
@if (trim(strip_tags($tour->tr('details'), '<img>')) !== '')

      <section class="tsec" id="details">
        <h2>{{ __('Details') }}</h2>
        <div class="prose">
{!! $tour->tr('details') !!}
        </div>
      </section>
@endif
@if ($stays->count())

      <section class="tsec" id="stay">
        <h2>{{ __('Where you’ll stay') }}</h2>
        <div class="tstay-row">
@foreach ($stays as $p)
          <a class="ministay" href="{{ $p->url() }}"><img loading="lazy" src="{{ img_url($p->hero_image) }}" alt=""><span><b>{{ $p->tr('title') }}</b><small>{{ $p->tr('excerpt') }}</small></span>{!! $I['arrow'] !!}</a>
@endforeach
        </div>
      </section>
@endif
    </div>

    <aside class="tside" id="tbook">
      <div class="tcard">
        <div class="tcard-top">
          <span>{{ __('Booking details') }}</span>
          <p class="tcard-price">{{ $tour->priceLabel() }}@if ($tour->price_from) <small>/ {{ __('person') }}</small>@endif</p>@if ($prices)

          <p class="tcard-opt" id="tb-opt" hidden></p>@endif

        </div>
        <div class="tcard-body">
          <label class="tf"><span>{{ __('Select date') }}</span><input type="date" id="tb-date"></label>
          <div class="tf"><span>{{ __('Travellers') }}</span>
            <div class="tstep"><button type="button" data-d="-1" aria-label="{{ __('Fewer travellers') }}">−</button><output id="tb-pax">2</output><button type="button" data-d="1" aria-label="{{ __('More travellers') }}">+</button></div>
          </div>
@if ($prices)
          <div class="tpx" id="tprice" data-prices="{{ json_encode($prices, JSON_UNESCAPED_UNICODE) }}">
@if (count($prices['opts']) > 1)
            <div class="tf"><span>{{ __('Comfort level') }}</span>
              <div class="tpx-lv" role="group" aria-label="{{ __('Comfort level') }}">@foreach ($prices['opts'] as $o)<button type="button" class="tpo" data-o="{{ $loop->index }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $o[['en', 'de', 'ko'][$li]] }}</button>@endforeach</div>
            </div>
@endif
            <div class="tf"><span>{{ $prices['title'][$li] }}</span>
              <ul class="tpx-list">@foreach ($prices['sizes'] as $sz)<li><button type="button" data-n="{{ $sz[0] }}" aria-pressed="false"><span>{{ $sz[$li + 1] }}</span><b>{{ $prices['opts'][0]['p'][$sz[0]][$li] ?? __('on request') }}</b></button></li>@endforeach</ul>
            </div>
          </div>
          <div class="trow" id="tb-total" hidden><span>{{ __('Total') }}</span><b></b></div>
@endif
          <div class="trow"><span>{{ __('Duration') }}</span><b>{{ $tour->durationLabel() }}</b></div>
          <a class="btn btn-blue" id="tb-go" href="{{ $bookUrl }}">{{ __('Book this tour') }} <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 14L14 6M7 6h7v7"/></svg></a>
        </div>
        <ul class="tfoot"><li><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2.5l6 2.2v4.6c0 3.7-2.5 6.7-6 8.2-3.5-1.5-6-4.5-6-8.2V4.7l6-2.2z"/></svg><span>{{ __('No payment now') }}</span></li><li>{!! $I['clock'] !!}<span>{{ __('Reply within a day') }}</span></li></ul>
      </div>
      <div class="tcustom">
        <p>{{ __('Need a custom itinerary?') }}</p>
        <a href="{{ lroute('home') }}#booking">{{ __('Plan a custom trip') }} {!! $I['arrow'] !!}</a>
      </div>
    </aside>
  </div>
</section>

<div class="bookbar">
  <div><span>{{ $tour->durationLabel() }}</span><b>{{ $tour->priceLabel() }}</b></div>
  <a class="btn btn-sun" href="{{ $bookUrl }}">{{ __('Book this tour') }}</a>
</div>

@if ($related->count())
<section class="more">
  <div class="wrap">
    <div class="sec-head">
      <div><span class="eyebrow">{{ __('Popular tours') }}</span><h2>{{ __('More tours') }}</h2></div>
    </div>
    <div class="tour-grid">
@foreach ($related as $t)
@include('site.partials.tour-card', ['t' => $t, 'i' => $loop->index])
@endforeach
    </div>
    <div class="center"><a class="btn btn-line" href="{{ lroute('tours.index') }}">{{ __('See all tours') }} {!! $I['arrow'] !!}</a></div>
  </div>
</section>
@endif
@endsection
