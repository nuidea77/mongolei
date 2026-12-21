@php($heroImg = \App\Http\Controllers\Site\PageController::DEFAULT_HERO)
@extends('site.layout', ['title' => __('Frequently Asked Questions').' — Mongolei Tour', 'description' => __('Booking, payment, cancellation and travelling in Mongolia: short answers to the questions our guests ask most.'), 'hero' => $heroImg, 'bodyClass' => 'inner p-legal home2 hdr-w'])
@push('jsonld')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $groups->flatten()->map(fn ($q) => ['@type' => 'Question', 'name' => $q->tr('question'), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags($q->tr('answer'), '<p><br><ul><ol><li><a><b><strong><em>'))]])->values()->all()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@section('main')
@include('site.partials.hero', ['img' => $heroImg, 'h1' => __('Frequently Asked Questions')])
@include('site.partials.subnav', ['items' => $legal, 'current' => lroute('faq')])
<section class="doc"><div class="wrap faq">
@foreach ($groups as $items)
  <div class="faq-g">
    <h2>{{ $items->first()->tr('group') }}</h2>
    <div>
@foreach ($items as $q)
      <details class="faq-q"><summary>{{ $q->tr('question') }}</summary><div class="faq-a">{!! $q->tr('answer') !!}</div></details>
@endforeach
    </div>
  </div>
@endforeach
</div></section>
@endsection
