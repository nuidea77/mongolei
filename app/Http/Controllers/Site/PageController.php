<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Term;
use App\Models\Tour;
use Illuminate\View\View;

class PageController extends Controller
{
    public const DEFAULT_HERO = '/assets/img/header/lnZd6CJf6GAo9To3mRhgKBO0DRZgpuVc6EyONVmB.jpg';

    public function home(): View
    {
        $tours = Tour::published()->get();

        // the five regions, each with its tour count, its most-visited places and a photo of one of its tours
        $used = [];
        $destinations = [];
        foreach (Term::regionKeys() as $k) {
            $ts = $tours->filter(fn ($t) => in_array($k, $t->categories ?? [], true));
            if (! $ts->count()) {
                continue;
            }
            $count = [];
            foreach ($ts as $t) {
                foreach ($t->placeNames() as $i => $p) {
                    $en = $t->placeNames('en')[$i] ?? $p;
                    if (! str_contains($en, 'Ulaanbaatar')) {
                        $count[$p] = ($count[$p] ?? 0) + 1;
                    }
                }
            }
            arsort($count);
            $own = $ts->first(fn ($t) => ! in_array($t->hero_image, $used, true)) ?? $ts->first();
            $used[] = $own->hero_image;
            $destinations[] = ['k' => $k, 'n' => $ts->count(), 'img' => $own->hero_image, 'places' => array_slice(array_keys($count), 0, 3)];
        }

        $seasonPages = Page::ofType('season')->get()->keyBy('slug');
        $seasons = [];
        foreach ((array) Setting::get('home.seasons', []) as $s) {
            if ($p = $seasonPages[$s['slug'] ?? ''] ?? null) {
                $seasons[] = $s + ['title' => $p->tr('title')];
            }
        }

        return view('site.pages.home', [
            'tours' => $tours,
            'destinations' => $destinations,
            'signature' => $tours->filter(fn ($t) => in_array('signature', $t->categories ?? [], true))->take(4)->values(),
            'splitTour' => $tours->firstWhere('slug', config('site.split_tour')) ?? $tours->first(),
            'splitImage' => Setting::get('home.split_image'),
            'heroImages' => array_values(array_filter((array) Setting::get('home.hero_images', []))) ?: [self::DEFAULT_HERO],
            'heroTitle' => Setting::get('home.hero_title', ''),
            'heroText' => Setting::get('home.hero_text', ''),
            'seasons' => $seasons,
            'posts' => Page::ofType('blog')->take(3)->get(),
            'gallery' => (array) Setting::get('home.gallery', []),
        ]);
    }

    public function stays(): View
    {
        return view('site.pages.stays', [
            'stays' => Page::ofType('stay')->get(),
            'heroImg' => '/assets/img/subheader/gpRihEFM5YaEutQk0dJ4lSVV2xixneDT7jSZJybs.jpg',
        ]);
    }

    public function stay(string $slug): View
    {
        $page = $this->find('stay', $slug);
        $kind = Term::list('stay')->firstWhere('page', $slug)?->key;
        $tours = $kind ? Tour::published()->get()->filter(fn ($t) => in_array($kind, $t->stays ?? [], true))->values() : collect();

        return view('site.pages.stay', ['page' => $page, 'stays' => Page::ofType('stay')->get(), 'tours' => $tours]);
    }

    public function season(string $slug): View
    {
        return view('site.pages.season', ['page' => $this->find('season', $slug), 'seasons' => Page::ofType('season')->get()]);
    }

    public function blog(): View
    {
        return view('site.pages.blog', ['posts' => Page::ofType('blog')->get()]);
    }

    public function post(string $slug): View
    {
        $page = $this->find('blog', $slug);

        return view('site.pages.post', [
            'page' => $page,
            'more' => Page::ofType('blog')->where('id', '!=', $page->id)->take(3)->get(),
        ]);
    }

    public function faq(): View
    {
        $groups = Faq::orderBy('sort')->orderBy('id')->get()->groupBy(fn ($f) => $f->tr('group', 'en'));

        return view('site.pages.faq', ['groups' => $groups, 'legal' => $this->legalNav()]);
    }

    public function contact(): View
    {
        return view('site.pages.contact');
    }

    /** about-mongolia, about-us, terms, privacy, refund and any page made in the admin */
    public function page(string $slug): View
    {
        $page = Page::where('slug', $slug)->whereIn('type', ['page', 'legal'])->where('is_published', true)->firstOrFail();

        if ($slug === 'about-us') {
            $tours = Tour::published()->get();
            $pics = collect(['nomadic-tour', 'land-of-the-tsaatans', 'gobi-desert-highlights'])
                ->map(fn ($s) => optional($tours->firstWhere('slug', $s) ?? $tours->first())->hero_image)->filter()->values();

            return view('site.pages.about-us', [
                'page' => $page,
                'about' => \App\Support\Content::aboutUs($page->tr('body')),
                'pics' => $pics,
                'stats' => [
                    [$tours->count(), __('Tours')],
                    [$tours->flatMap(fn ($t) => array_diff($t->categories ?? [], ['top', 'signature']))->unique()->count(), __('Regions')],
                    [Page::ofType('stay')->count(), __('Ways to stay')],
                    [(int) $tours->max('days'), __('Days, the longest tour')],
                ],
            ]);
        }

        return view('site.pages.page', [
            'page' => $page,
            'legal' => $page->type === 'legal' ? $this->legalNav() : null,
        ]);
    }

    protected function find(string $type, string $slug): Page
    {
        return Page::where('type', $type)->where('slug', $slug)->where('is_published', true)->firstOrFail();
    }

    protected function legalNav(): array
    {
        $items = [[__('FAQ'), lroute('faq')]];
        foreach (['privacy' => 'Privacy Policy', 'terms' => 'Terms of Service', 'refund' => 'Refund Policy'] as $slug => $label) {
            $items[] = [__($label), lroute('page', $slug)];
        }

        return $items;
    }
}
