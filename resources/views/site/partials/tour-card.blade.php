@php($I = config('site.icons'))
      <article class="tour rv"@if ($i % 3) style="--d:{{ ($i % 3) * 0.08 }}s"@endif data-cat="{{ implode(' ', $t->categories ?? []) }}" data-price="{{ $t->price_from }}" data-days="{{ $t->days }}" data-acts="{{ implode(' ', $t->activities ?? []) }}" data-dest="{{ implode(' ', array_keys($t->destinations())) }}" data-i="{{ $t->id }}">
        <a class="tour-img" href="{{ lroute('tours.show', $t->slug) }}" tabindex="-1" aria-hidden="true">
          <img loading="lazy" src="{{ img_url($t->hero_image) }}" alt="">
          <span class="tag">{{ $t->tagLabel() }}</span>
          <span class="dur">{!! $I['clock_s'] !!}{{ $t->durationLabel() }}</span>
        </a>
        <div class="tour-body">
          <h3><a href="{{ lroute('tours.show', $t->slug) }}">{{ $t->tr('title') }}</a></h3>
          <p class="tour-route">{!! $I['pin'] !!}<span>{{ implode(' · ', array_slice($t->placeNames(), 0, 4)) }}</span></p>
          <ul class="tour-acts">@foreach (array_slice($t->activities ?? [], 0, 3) as $a)<li>{{ \App\Models\Term::label('activity', $a) }}</li>@endforeach @if (count($t->activities ?? []) > 3)<li class="n">+{{ count($t->activities) - 3 }}</li>@endif</ul>
          <span hidden>{{ implode(' ', array_merge($t->placeNames('en'), $t->placeNames('de'), $t->placeNames('ko'), [$t->tr('title', 'en'), $t->tr('title', 'de'), $t->tr('title', 'ko')], array_map(fn ($a) => \App\Models\Term::label('activity', $a, 'en').' '.\App\Models\Term::label('activity', $a), $t->activities ?? []))) }}</span>
          <div class="tour-foot">
            <span class="price">{{ __('from') }}<b>{{ $t->price_from }} €</b></span>
            <span class="link">{{ __('View tour') }} {!! $I['arrow'] !!}</span>
          </div>
        </div>
      </article>
