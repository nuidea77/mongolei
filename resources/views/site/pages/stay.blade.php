@extends('site.layout', ['title' => $page->tr('title').' — Mongolei Tour', 'description' => \App\Support\Content::firstText($page->tr('body')), 'hero' => $page->hero_image])
@section('main')
@include('site.partials.hero', ['img' => $page->hero_image ?: \App\Http\Controllers\Site\PageController::DEFAULT_HERO, 'crumbs' => [[__('Where to Stay'), lroute('stay.index')]], 'eyebrow' => __('Where to Stay'), 'h1' => $page->tr('title')])
@include('site.partials.subnav', ['items' => $stays->map(fn ($p) => [$p->tr('title'), $p->url()])->all(), 'current' => $page->url()])
@include('site.partials.doc', ['html' => $page->tr('body')])
@if ($tours->count())

<section class="more">
  <div class="wrap">
    <div class="sec-head">
      <div><span class="eyebrow">{{ __('Tours') }}</span><h2>{{ __('Tours with this kind of stay') }}</h2></div>
    </div>
    <div class="tour-grid">
@foreach ($tours as $t)
@include('site.partials.tour-card', ['t' => $t, 'i' => $loop->index])
@endforeach
    </div>
  </div>
</section>
@endif
@endsection
