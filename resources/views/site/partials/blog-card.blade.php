      <a class="bcard" href="{{ $b->url() }}">
        <span class="bcard-img"><img loading="lazy" src="{{ img_url($b->hero_image) }}" alt=""><span class="h2-badge">{{ __('About Mongolia') }}</span></span>
        <h3>{{ $b->tr('title') }}</h3>
        <p>{{ $b->tr('excerpt') ?: \Illuminate\Support\Str::limit(\App\Support\Content::firstText($b->tr('body'), 400), app()->getLocale() === 'ko' ? 75 : 120, '…') }}</p>
        <span class="bcard-more">{{ __('Read more') }} {!! config('site.icons.arrow') !!}</span>
      </a>
