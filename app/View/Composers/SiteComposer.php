<?php

namespace App\View\Composers;

use App\Models\Page;
use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

/** what the header, footer and booking form of every public page need */
class SiteComposer
{
    public function compose(View $view): void
    {
        // built once per request and language (every partial of a page shares it)
        $bag = request()->attributes;
        $key = 'site.composer.'.App::getLocale();
        if (! $bag->has($key)) {
            $bag->set($key, $this->build());
        }
        $view->with($bag->get($key));
    }

    protected function build(): array
    {
        $tours = Tour::published()->get();
        $phone = (string) Setting::get('contact.phone', '');
        $wa = (string) Setting::get('contact.whatsapp', '');
        $seasonPages = Page::ofType('season')->get()->keyBy('slug');

        $seasons = [];
        foreach ((array) Setting::get('home.seasons', []) as $s) {
            $p = $seasonPages[$s['slug'] ?? ''] ?? null;
            if (! $p) {
                continue;
            }
            $seasons[] = $s + ['title' => $p->tr('title'), 'page' => $p];
        }

        $regions = [];
        foreach (config('site.regions') as $k) {
            $n = $tours->filter(fn ($t) => in_array($k, $t->categories ?? [], true))->count();
            if ($n) {
                $regions[$k] = $n;
            }
        }

        // booking form: tours grouped by their first category
        $booking = [];
        foreach ($tours as $t) {
            $booking[config('site.categories.'.($t->categories[0] ?? 'top'), 'Tours')][] = $t;
        }

        $loc = App::getLocale();
        $search = $tours->map(fn (Tour $t) => [
            'url' => lroute('tours.show', $t->slug),
            'en' => $t->tr('title', 'en'), 'de' => $t->tr('title', 'de'), 'ko' => $t->tr('title', 'ko'),
            'img' => img_url($t->hero_image), 'pop' => (bool) $t->is_popular,
            'dur' => $t->durationLabel(), 'price' => ['en' => $t->priceLabel(), $loc => $t->priceLabel()],
            'places' => implode(' ', array_unique(array_merge($t->placeNames('en'), $t->placeNames('de'), $t->placeNames('ko')))),
            'acts' => implode(' ', array_map(fn ($a) => __(config('site.activities.'.$a.'.0', $a)).' '.config('site.activities.'.$a.'.0', $a), $t->activities ?? [])),
        ])->values();

        return [
            'site' => [
                'email' => (string) Setting::get('contact.email', ''),
                'phone' => $phone,
                'tel' => preg_replace('/[^\d+]/', '', $phone),
                'whatsapp' => $wa,
                'wa_url' => 'https://wa.me/'.preg_replace('/\D/', '', $wa),
                'address' => (string) Setting::get('contact.address', ''),
                'map' => (string) Setting::get('contact.map', ''),
                'facebook' => (string) Setting::get('social.facebook', ''),
                'instagram' => (string) Setting::get('social.instagram', ''),
                'messenger' => (string) Setting::get('social.messenger', ''),
            ],
            'nav' => [
                'tours' => $tours,
                'signature' => $tours->filter(fn ($t) => in_array('signature', $t->categories ?? [], true))->take(4),
                'popular' => $tours->firstWhere('is_popular', true) ?? $tours->first(),
                'regions' => $regions,
                'stays' => Page::ofType('stay')->get(),
                'seasons' => $seasons,
                'booking' => $booking,
                'search' => $search,
            ],
        ];
    }
}
