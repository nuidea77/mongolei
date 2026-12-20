{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($entries as $e)
@foreach ($e['urls'] as $l => $u)
  <url>
    <loc>{{ $u }}</loc>
@foreach ($e['urls'] as $al => $au)
    <xhtml:link rel="alternate" hreflang="{{ $al }}" href="{{ $au }}"/>
@endforeach
    <xhtml:link rel="alternate" hreflang="x-default" href="{{ $e['urls']['en'] }}"/>
@if ($e['updated'])
    <lastmod>{{ $e['updated']->toAtomString() }}</lastmod>
@endif
    <changefreq>{{ $e['freq'] }}</changefreq>
    <priority>{{ $e['prio'] }}</priority>
  </url>
@endforeach
@endforeach
</urlset>
