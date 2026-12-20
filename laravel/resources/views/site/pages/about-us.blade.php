@extends('site.layout', ['title' => $page->tr('title').' — Mongolei Tour', 'description' => \App\Support\Content::firstText($about['ps'][0] ?? ''), 'hero' => $page->hero_image, 'bodyClass' => 'inner p-us home2 hdr-w'])
@php($I = config('site.icons'))
@section('main')
@include('site.partials.hero', ['img' => $page->hero_image ?: \App\Http\Controllers\Site\PageController::DEFAULT_HERO, 'h1' => $page->tr('title')])

<section class="au">
  <div class="wrap au-intro">
    <div class="au-lead">
      <span class="eyebrow">{{ $about['h2'] }}</span>
      <p class="au-big">{!! $about['ps'][0] ?? '' !!}</p>
      <ul class="au-stats">@foreach ($stats as [$n, $label])<li><b>{{ $n }}</b><span>{{ $label }}</span></li>@endforeach</ul>
    </div>
    <div class="au-pics">@foreach ($pics as $s)<img loading="lazy" src="{{ img_url($s) }}" alt="">@endforeach</div>
  </div>
  <div class="wrap au-cards">
@foreach (array_slice($about['ps'], 1) as $t)
    <article class="au-card"><i>{!! $I[['ger', 'mountain', 'temple'][$loop->index % 3]] !!}</i><p>{!! $t !!}</p></article>
@endforeach
  </div>
@if ($about['name'])
  <div class="wrap">
    <div class="au-team">
      <img class="au-photo" loading="lazy" src="{{ img_url($about['img']) }}" alt="{{ $about['name'] }}">
      <div class="au-who">
        <h2>{{ $about['name'] }}</h2>
        <p class="au-role">{{ $about['role'] }}</p>
        <p class="au-co">{{ $about['company'] }}</p>
        <p class="au-addr">{!! $I['pin'] !!}<span>{{ $about['address'] }}</span></p>
        <div class="au-acts">
          <a class="au-btn" href="tel:{{ $site['tel'] }}">{!! $I['phone'] !!}<span>{{ $site['phone'] }}</span></a>
          <a class="au-btn" href="{{ $site['wa_url'] }}">{!! $I['whatsapp'] !!}<span>WhatsApp</span></a>
          <a class="au-btn" href="mailto:{{ $site['email'] }}">{!! $I['mail'] !!}<span>{{ $site['email'] }}</span></a>
        </div>
      </div>
    </div>
  </div>
@endif
</section>
@endsection
