@php
    use Illuminate\Support\Str;
    $loc = app()->getLocale();
    $brand = 'Mongolei Tour';
    $seoTitle = $title ?? __('Mongolei Tour — Mongolian Tour Agency');
    // keep titles short enough for search results: drop the brand suffix from long ones
    if (mb_strlen(html_entity_decode($seoTitle)) > 62 && Str::endsWith($seoTitle, ' — '.$brand)) {
        $seoTitle = Str::beforeLast($seoTitle, ' — '.$brand);
    }
    $seoDesc = trim((string) ($description ?? '')) ?: __('Small-group and private tours across Mongolia, planned and guided by our local team in Ulaanbaatar.');
    $seoDesc = Str::limit(preg_replace('/\s+/u', ' ', $seoDesc), 158, '…', preserveWords: true);
    $abs = fn (?string $p) => $p ? (Str::startsWith($u = img_url($p), ['http://', 'https://']) ? $u : url($u)) : null;
    $seoImage = $abs($ogImage ?? $hero ?? null) ?? $abs(\App\Http\Controllers\Site\PageController::DEFAULT_HERO);
    $ogLocales = ['en' => 'en_US', 'de' => 'de_DE', 'ko' => 'ko_KR'];
    $canonical = url()->current();
@endphp
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDesc }}">
@if (! empty($noindex))<meta name="robots" content="noindex, follow">@else<meta name="robots" content="index, follow, max-image-preview:large">@endif
<link rel="canonical" href="{{ $canonical }}">
@unless (! empty($noindex))
@foreach (['en', 'de', 'ko'] as $l)
<link rel="alternate" hreflang="{{ $l }}" href="{{ switch_url($l) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ switch_url('en') }}">
@endunless
<meta name="theme-color" content="#0f2a44">
@if (config('site.google_verification'))<meta name="google-site-verification" content="{{ config('site.google_verification') }}">@endif
<meta property="og:site_name" content="{{ $brand }}">
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDesc }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:image:alt" content="{{ $seoTitle }}">
<meta property="og:locale" content="{{ $ogLocales[$loc] }}">
@foreach ($ogLocales as $l => $ol)@if ($l !== $loc)<meta property="og:locale:alternate" content="{{ $ol }}">
@endif @endforeach
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
<meta name="twitter:image" content="{{ $seoImage }}">
@php
    $org = array_filter([
        '@type' => 'TravelAgency',
        '@id' => url('/').'#agency',
        'name' => $brand,
        'url' => lroute('home'),
        'logo' => asset('assets/img/site/logo.png'),
        'image' => $abs(\App\Http\Controllers\Site\PageController::DEFAULT_HERO),
        'email' => $site['email'] ?: null,
        'telephone' => $site['phone'] ?: null,
        'address' => $site['address'] ? ['@type' => 'PostalAddress', 'streetAddress' => trim(preg_replace('/\s+/', ' ', strip_tags(str_replace(['<br>', '<br/>', '<br />'], ', ', $site['address'])))), 'addressLocality' => 'Ulaanbaatar', 'addressCountry' => 'MN'] : null,
        'areaServed' => 'Mongolia',
        'sameAs' => array_values(array_filter([$site['facebook'], $site['instagram']])) ?: null,
    ]);
    $graph = [$org, [
        '@type' => 'WebSite', '@id' => url('/').'#website', 'name' => $brand, 'url' => lroute('home'),
        'inLanguage' => $loc, 'publisher' => ['@id' => url('/').'#agency'],
    ]];
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@stack('jsonld')
