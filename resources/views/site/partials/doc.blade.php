@php([$docHtml, $docToc] = \App\Support\Content::toc($html, app()->getLocale()))
<section class="doc">
  <div class="wrap{{ $docToc ? ' doc-grid' : '' }}">
    @if ($docToc)
    <aside class="toc"><h2>{{ __('On this page') }}</h2><ol>@foreach ($docToc as $n => $item)<li><a href="#{{ app()->getLocale() }}-{{ $n + 1 }}">{{ $item }}</a></li>@endforeach</ol></aside>
    @endif
    <article class="prose{{ $docToc || ($wide ?? false) ? '' : ' narrow' }}">
{!! $docHtml !!}
    </article>
  </div>
</section>
