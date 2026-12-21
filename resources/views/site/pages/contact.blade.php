@php($heroImg = '/assets/img/header/3qrLE1y6zt8eUF0RsLX2GINxdt0QS2iEfm1N3XTN.jpg')
@extends('site.layout', ['title' => __('Contact').' — Mongolei Tour', 'description' => __('Contact Mongolei Tour in Ulaanbaatar: address, phone, WhatsApp and email.'), 'hero' => $heroImg])
@php($I = config('site.icons'))
@section('main')
@include('site.partials.hero', ['img' => $heroImg, 'h1' => __('Contact')])

<section class="ct">
  <div class="wrap ct-grid">
    <aside class="ct-info">
      <h2>{{ __('Get in touch') }}</h2>
      <p class="ct-lead">{{ __('We usually answer within one working day.') }}</p>
      <ul class="ct-rows">
        <li><i>{!! $I['pin'] !!}</i><div><span>{{ __('Office') }}</span><p>{!! nl2br(e(strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $site['address'])))) !!}</p></div></li>
        <li><i>{!! $I['phone'] !!}</i><div><span>{{ __('Phone') }}</span><p><a href="tel:{{ $site['tel'] }}">{{ $site['phone'] }}</a></p></div></li>
        <li><i>{!! $I['whatsapp'] !!}</i><div><span>WhatsApp</span><p><a href="{{ $site['wa_url'] }}">{{ $site['whatsapp'] }}</a></p></div></li>
        <li><i>{!! $I['mail'] !!}</i><div><span>{{ __('Email') }}</span><p><a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></p></div></li>
      </ul>
    </aside>
    <form class="form ct-form" id="contactForm" method="post" action="{{ lroute('contact.send') }}" novalidate>
      @csrf
      <div class="hp" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>
      <h3>{{ __('Send us a message') }}</h3>
      @if ($errors->any())
      <p class="form-err" role="alert">{{ $errors->first() }}</p>
      @endif
      <div class="fields">
        <div class="field"><label for="c-name">{{ __('Your Name') }}</label><input id="c-name" name="name" autocomplete="name" value="{{ old('name') }}" required></div>
        <div class="field"><label for="c-email">{{ __('Your Email') }}</label><input id="c-email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required></div>
        <div class="field full"><label for="c-subject">{{ __('Subject') }}</label><input id="c-subject" name="subject" value="{{ old('subject') }}"></div>
        <div class="field full"><label for="c-message">{{ __('Message') }}</label><textarea id="c-message" name="message" rows="6" required>{{ old('message') }}</textarea></div>
      </div>
      <button class="btn btn-blue" type="submit">{{ __('Send message') }} {!! $I['arrow'] !!}</button>
    </form>
  </div>
@if ($site['map'])
  <div class="wrap"><div class="ct-map"><iframe class="map" src="{{ $site['map'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="{{ __('Map') }}"></iframe></div></div>
@endif
</section>
@endsection
