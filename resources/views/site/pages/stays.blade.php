@extends('site.layout', ['title' => __('Where to Stay').' — Mongolei Tour', 'description' => __('Ger camps, nomadic family stays, tent camping, guest houses and hotels in Mongolia.'), 'hero' => $heroImg])
@section('main')
@include('site.partials.hero', ['img' => $heroImg, 'eyebrow' => __('Where you’ll stay'), 'h1' => __('Where to Stay'), 'extra' => '
    <p class="lead">'.e(__('Choose how close you want to be to nomadic life. Most tours combine several kinds of stay.')).'</p>'])

<section class="doc">
  <div class="wrap">
    <div class="stay-all">
@foreach ($stays as $p)
      <a class="stay" href="{{ $p->url() }}">
        <img loading="lazy" src="{{ img_url($p->hero_image) }}" alt="">
        <div><h3>{{ $p->tr('title') }}</h3><span>{{ $p->tr('excerpt') }}</span></div>
      </a>
@endforeach
    </div>
  </div>
</section>
@endsection
