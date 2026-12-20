<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-tours-url="{{ lroute('tours.index') }}" data-url-en="{{ switch_url('en') }}" data-url-de="{{ switch_url('de') }}" data-url-ko="{{ switch_url('ko') }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title ?? __('Mongolei Tour — Mongolian Tour Agency') }}</title>
<meta name="description" content="{{ $description ?? __('Small-group and private tours across Mongolia, planned and guided by our local team in Ulaanbaatar.') }}">
<link rel="canonical" href="{{ url()->current() }}">
@foreach (['en', 'de', 'ko'] as $l)
<link rel="alternate" hreflang="{{ $l }}" href="{{ switch_url($l) }}">
@endforeach
<link rel="icon" href="{{ asset('assets/img/site/logo.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..600&family=Inter:wght@400..700&family=Noto+Sans+KR:wght@400;500;700&display=swap" rel="stylesheet">
@isset($hero)<link rel="preload" as="image" href="{{ img_url($hero) }}">@endisset
@vite('resources/css/site.css')
</head>
<body class="{{ $bodyClass ?? 'inner home2 hdr-w' }}">

@include('site.partials.header')
@if (session('sent'))
<div class="flash" role="status">{{ session('sent') }}</div>
@elseif ($errors->any() && ! request()->routeIs('contact', '*.contact'))
<div class="flash err" role="alert">{{ $errors->first() }}</div>
@endif
<main>
@yield('main')
</main>

@include('site.partials.footer')
</html>
