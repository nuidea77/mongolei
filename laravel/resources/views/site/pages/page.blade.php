@extends('site.layout', ['title' => $page->tr('title').' — Mongolei Tour', 'description' => \App\Support\Content::firstText($page->tr('body')), 'hero' => $page->hero_image ?: \App\Http\Controllers\Site\PageController::DEFAULT_HERO, 'bodyClass' => 'inner '.($page->slug === 'about-mongolia' ? 'p-about ' : ($page->type === 'legal' && $page->slug !== 'terms' ? 'p-legal ' : '')).'home2 hdr-w'])
@section('main')
@include('site.partials.hero', ['img' => $page->hero_image ?: \App\Http\Controllers\Site\PageController::DEFAULT_HERO, 'h1' => $page->tr('title')])
@if ($legal)
@include('site.partials.subnav', ['items' => $legal, 'current' => $page->url()])
@endif
@include('site.partials.doc', ['html' => $page->tr('body'), 'wide' => $page->slug !== 'terms'])
@endsection
