@php
    $seg = request()->segment(1);
    if (in_array($seg, ['de', 'ko'], true)) { app()->setLocale($seg); }
@endphp
@extends('site.layout', ['title' => __('Page not found').' — Mongolei Tour', 'hero' => \App\Http\Controllers\Site\PageController::DEFAULT_HERO, 'noindex' => true])
@section('main')
@include('site.partials.hero', ['img' => \App\Http\Controllers\Site\PageController::DEFAULT_HERO, 'h1' => __('Page not found')])
<section class="doc">
  <div class="wrap">
    <article class="prose narrow" style="text-align:center">
      <p>{{ __('The page you are looking for does not exist or has moved.') }}</p>
      <p><a class="btn btn-blue" href="{{ lroute('tours.index') }}">{{ __('See all tours') }} {!! config('site.icons.arrow') !!}</a></p>
    </article>
  </div>
</section>
@endsection
