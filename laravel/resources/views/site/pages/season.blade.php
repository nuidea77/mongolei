@extends('site.layout', ['title' => $page->tr('title').' — Mongolei Tour', 'description' => \App\Support\Content::firstText($page->tr('body')), 'hero' => $page->hero_image])
@section('main')
@include('site.partials.hero', ['img' => $page->hero_image ?: \App\Http\Controllers\Site\PageController::DEFAULT_HERO, 'crumbs' => [[__('Seasons'), lroute('home').'#seasons']], 'eyebrow' => __('Seasons'), 'h1' => $page->tr('title')])
@include('site.partials.subnav', ['items' => $seasons->map(fn ($p) => [__(ucfirst($p->slug)), $p->url()])->all(), 'current' => $page->url()])
@include('site.partials.doc', ['html' => $page->tr('body'), 'wide' => true])
@endsection
