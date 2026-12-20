<section class="phero">
  <img class="phero-bg" src="{{ img_url($img) }}" alt="">
  <div class="wrap phero-in">
    <nav class="crumbs" aria-label="{{ __('Breadcrumb') }}"><a href="{{ lroute('home') }}">{{ __('Home') }}</a>@foreach ($crumbs ?? [] as [$ct, $cu])<i>/</i><a href="{{ $cu }}">{{ $ct }}</a>@endforeach</nav>
    @if (! empty($eyebrow))<span class="eyebrow">{{ $eyebrow }}</span>@endif

    <h1>{{ $h1 }}</h1>{!! $extra ?? '' !!}
  </div>
</section>
@if (! empty($crumbs))
@push('jsonld')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => collect([[__('Home'), lroute('home')], ...$crumbs, [$h1, url()->current()]])->values()->map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => html_entity_decode(strip_tags($c[0])), 'item' => $c[1]])->all()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@endif
