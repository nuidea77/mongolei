@extends('site.layout', ['title' => $page->tr('title').' — Mongolei Tour', 'description' => \App\Support\Content::firstText($page->tr('body')), 'hero' => $page->hero_image, 'bodyClass' => 'inner home2 hdr-w t2', 'ogType' => 'article'])
@push('jsonld')
<script type="application/ld+json">{!! json_encode(array_filter(['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $page->tr('title'), 'description' => \App\Support\Content::firstText($page->tr('body')), 'image' => ($img = $page->hero_image ?: \App\Support\Content::firstImage($page->tr('body'))) ? url(img_url($img)) : null, 'datePublished' => $page->created_at?->toAtomString(), 'dateModified' => $page->updated_at?->toAtomString(), 'inLanguage' => app()->getLocale(), 'mainEntityOfPage' => url()->current(), 'author' => ['@id' => url('/').'#agency'], 'publisher' => ['@id' => url('/').'#agency']]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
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
