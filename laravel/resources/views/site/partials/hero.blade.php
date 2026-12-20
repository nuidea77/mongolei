<section class="phero">
  <img class="phero-bg" src="{{ img_url($img) }}" alt="">
  <div class="wrap phero-in">
    <nav class="crumbs" aria-label="{{ __('Breadcrumb') }}"><a href="{{ lroute('home') }}">{{ __('Home') }}</a>@foreach ($crumbs ?? [] as [$ct, $cu])<i>/</i><a href="{{ $cu }}">{{ $ct }}</a>@endforeach</nav>
    @if (! empty($eyebrow))<span class="eyebrow">{{ $eyebrow }}</span>@endif

    <h1>{{ $h1 }}</h1>{!! $extra ?? '' !!}
  </div>
</section>
