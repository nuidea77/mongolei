@php
    $trip = [
        '@context' => 'https://schema.org',
        '@graph' => [
            array_filter([
                '@type' => 'TouristTrip',
                'name' => $tour->tr('title'),
                'description' => \App\Support\Content::firstText($tour->tr('overview'), 300) ?: \App\Support\Content::firstText($tour->tr('summary'), 300),
                'url' => url()->current(),
                'image' => collect($pics)->take(5)->map(fn ($p) => url(img_url($p)))->values()->all(),
                'touristType' => 'Travellers to Mongolia',
                'inLanguage' => app()->getLocale(),
                'provider' => ['@id' => url('/').'#agency'],
                'itinerary' => $days->count() ? [
                    '@type' => 'ItemList',
                    'numberOfItems' => $days->count(),
                    'itemListElement' => $days->values()->map(fn ($d, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'item' => ['@type' => 'TouristAttraction', 'name' => trim(strip_tags((string) $d->tr('title'))) ?: __('Day :n', ['n' => $i + 1])]])->all(),
                ] : null,
                'offers' => $tour->price_from ? [
                    '@type' => 'Offer', 'price' => (string) $tour->price_from, 'priceCurrency' => 'EUR',
                    'availability' => 'https://schema.org/InStock', 'url' => url()->current(),
                    'seller' => ['@id' => url('/').'#agency'],
                ] : null,
            ]),
            ['@type' => 'BreadcrumbList', 'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => lroute('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => __('Tours'), 'item' => lroute('tours.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $tour->tr('title'), 'item' => url()->current()],
            ]],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($trip, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
