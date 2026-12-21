@extends('site.layout', ['title' => __('Tours').' — Mongolei Tour', 'description' => __('All tours across Mongolia: festivals, the Gobi, the northern taiga, the Altai and the eastern steppe.'), 'hero' => $heroImg, 'bodyClass' => 'inner home2 hdr-w t2'])
@php($I = config('site.icons'))
@section('main')
@include('site.partials.hero', ['img' => $heroImg, 'eyebrow' => __('Tours'), 'h1' => __('All tours'), 'extra' => '
    <p class="lead">'.e(__('Prices are per person. Every itinerary can be adjusted to your dates, pace and group size.')).'</p>
    <ul class="pstats">
      <li><b>'.$tours->count().'</b><span>'.e(__('Tours')).'</span></li>
      <li><b>'.$regionCount.'</b><span>'.e(__('Regions')).'</span></li>
      <li><b>'.$tours->min('days').'–'.$tours->max('days').'</b><span>'.e(__('Days')).'</span></li>
    </ul>'])

<section id="tours" class="tlist">
  <div class="wrap tlay">
    <aside class="tfil" aria-label="{{ __('Filter tours') }}">
      <details id="tFil" open>
        <summary><b>{{ __('Filters') }}</b><i id="tFilN" hidden></i></summary>
        <div class="tfil-in">
          <button class="tfil-clear" type="button" id="tFilClear" hidden>{{ __('Clear filters') }}</button>
          <label class="tsort"><span>{{ __('Sort by') }}</span>
            <select id="tSort">
              <option value="rec">{{ __('Recommended') }}</option>
              <option value="price">{{ __('Price: low to high') }}</option>
              <option value="short">{{ __('Shortest first') }}</option>
              <option value="long">{{ __('Longest first') }}</option>
            </select>
          </label>
          <details class="tdd" open>
            <summary><span>{{ __('Category') }}</span></summary>
            <div class="chips" role="group" aria-label="{{ __('Filter tours by region') }}">
@foreach (['all' => __('All tours')] + \App\Models\Term::list('category')->map(fn ($c) => $c->tr('name'))->all() as $k => $label)
              <button class="chip" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" data-filter="{{ $k }}">{{ $label }} <i>{{ $k === 'all' ? $tours->count() : $tours->filter(fn ($t) => in_array($k, $t->categories ?? [], true))->count() }}</i></button>
@endforeach
            </div>
          </details>
          <details class="tdd">
            <summary><span>{{ __('Duration') }}</span><i data-n="dur" hidden></i></summary>
            <ul>@foreach (['1-10' => 'Up to 10 days', '11-15' => '11–15 days', '16-99' => '16 days or more'] as $v => $label)@php([$lo, $hi] = explode('-', $v))<li><button type="button" class="tf" data-f="dur" data-v="{{ $v }}" aria-pressed="false"><span>{{ __($label) }}</span><i>{{ $tours->filter(fn ($t) => $t->days >= $lo && $t->days <= $hi)->count() }}</i></button></li>@endforeach</ul>
          </details>
          <details class="tdd">
            <summary><span>{{ __('Activity') }}</span><i data-n="act" hidden></i></summary>
            <ul>@foreach ($activities as $a => $n)<li><button type="button" class="tf" data-f="act" data-v="{{ $a }}" aria-pressed="false"><span>{{ \App\Models\Term::label('activity', $a) }}</span><i>{{ $n }}</i></button></li>@endforeach</ul>
          </details>
          <details class="tdd">
            <summary><span>{{ __('Destination') }}</span><i data-n="dest" hidden></i></summary>
            <ul>@foreach ($destinations as $d)<li><button type="button" class="tf" data-f="dest" data-v="{{ $d['key'] }}" aria-pressed="false"><span>{{ $d['name'] }}</span><i>{{ $d['n'] }}</i></button></li>@endforeach</ul>
          </details>
        </div>
      </details>
    </aside>
    <div class="tlay-main">
    <p class="ts-status" id="tsStatus" aria-live="polite" hidden></p>
    <div class="tour-list" id="tourGrid">
@foreach ($tours as $t)
@include('site.partials.tour-card', ['t' => $t, 'i' => $loop->index])
@endforeach
    </div>
    <div class="ts-empty" id="tsEmpty" hidden>
      <h3>{{ __('No tours match your search') }}</h3>
      <p>{{ __('Try a different word — or tell us what you have in mind and we will plan it for you.') }}</p>
      <div class="ts-empty-act">
        <button class="btn btn-ghost-dark" type="button" id="tsClear">{{ __('Clear search') }}</button>
        <a class="btn btn-blue" href="{{ lroute('home') }}#booking">{{ __('Plan a custom trip') }}</a>
      </div>
    </div>
    </div>
  </div>
</section>
@endsection
