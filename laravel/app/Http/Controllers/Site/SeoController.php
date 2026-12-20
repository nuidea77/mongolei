<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Tour;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    private const LANGS = ['en', 'de', 'ko'];

    /** every public page in all three languages, with hreflang alternates */
    public function sitemap(): Response
    {
        $entries = [];
        $add = function (string $name, array $params = [], $updated = null, string $freq = 'monthly', string $prio = '0.6') use (&$entries) {
            $urls = [];
            foreach (self::LANGS as $l) {
                $urls[$l] = lroute($name, $params, $l);
            }
            $entries[] = ['urls' => $urls, 'updated' => $updated, 'freq' => $freq, 'prio' => $prio];
        };

        $latest = fn ($q) => optional($q->max('updated_at'), fn ($d) => \Illuminate\Support\Carbon::parse($d));

        $add('home', [], $latest(Tour::published()), 'weekly', '1.0');
        $add('tours.index', [], $latest(Tour::published()), 'weekly', '0.9');
        foreach (Tour::published()->get(['slug', 'updated_at']) as $t) {
            $add('tours.show', [$t->slug], $t->updated_at, 'monthly', '0.8');
        }
        $add('stay.index', [], null, 'monthly', '0.6');
        $add('blog.index', [], $latest(Page::where('type', 'blog')->where('is_published', true)), 'weekly', '0.6');
        $add('faq', [], null, 'monthly', '0.5');
        $add('contact', [], null, 'yearly', '0.5');
        foreach (Page::where('is_published', true)->get(['slug', 'type', 'updated_at']) as $p) {
            [$route, $prio] = match ($p->type) {
                'season' => ['season', '0.6'],
                'stay' => ['stay.show', '0.5'],
                'blog' => ['blog.show', '0.6'],
                'legal' => ['page', '0.2'],
                default => ['page', '0.6'],
            };
            $add($route, [$p->slug], $p->updated_at, 'monthly', $prio);
        }

        return response()->view('site.sitemap', ['entries' => $entries], 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Allow: /',
            '',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
