@php($heroImg = \App\Http\Controllers\Site\PageController::DEFAULT_HERO)
@extends('site.layout', ['title' => __('Blog').' — Mongolei Tour', 'description' => __('Stories and travel notes about Mongolia: food with nomad families, the weather, Tsagaan Sar and the Naadam festival.'), 'hero' => $heroImg, 'bodyClass' => 'inner home2 hdr-w t2'])
@section('main')
@include('site.partials.hero', ['img' => $heroImg, 'eyebrow' => __('Blog'), 'h1' => __('Stories from Mongolia')])
<section class="h2-sec blog-list">
  <div class="wrap">
    <div class="bgrid">
@foreach ($posts as $b)
@include('site.partials.blog-card', ['b' => $b])
@endforeach
    </div>
  </div>
</section>
@endsection
