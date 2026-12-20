@extends('site.layout', ['title' => $page->tr('title').' — Mongolei Tour', 'description' => \App\Support\Content::firstText($page->tr('body')), 'hero' => $page->hero_image, 'bodyClass' => 'inner home2 hdr-w t2'])
@section('main')
@include('site.partials.hero', ['img' => $page->hero_image ?: \App\Http\Controllers\Site\PageController::DEFAULT_HERO, 'crumbs' => [[__('Blog'), lroute('blog.index')]], 'h1' => $page->tr('title')])
<section class="doc">
  <div class="wrap">
    <article class="prose narrow">
{!! $page->tr('body') !!}
    </article>
  </div>
</section>
@if ($more->count())
<section class="h2-sec blog-more">
  <div class="wrap">
    <div class="h2-head"><h2>{{ __('More stories') }}</h2></div>
    <div class="bgrid">
@foreach ($more as $b)
@include('site.partials.blog-card', ['b' => $b])
@endforeach
    </div>
  </div>
</section>
@endif
@endsection
