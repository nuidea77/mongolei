<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Tour;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

class TourController extends Controller
{
    public function index(): View
    {
        $tours = Tour::published()->get();

        $activities = [];
        foreach (array_keys(config('site.activities')) as $a) {
            $n = $tours->filter(fn ($t) => in_array($a, $t->activities ?? [], true))->count();
            if ($n) {
                $activities[$a] = $n;
            }
        }
        uksort($activities, fn ($x, $y) => strcmp(__(config("site.activities.$x.0")), __(config("site.activities.$y.0"))));

        // places on more than one tour, in the current language
        $dest = [];
        foreach ($tours as $t) {
            foreach ($t->destinations() as $key => $place) {
                $dest[$key] ??= ['key' => $key, 'name' => tr_arr($place), 'n' => 0];
                $dest[$key]['n']++;
            }
        }
        $dest = array_values(array_filter($dest, fn ($d) => $d['n'] > 1));
        usort($dest, fn ($a, $b) => strcmp($a['name'], $b['name']));

        $regionCount = collect($tours)->flatMap(fn ($t) => array_diff($t->categories ?? [], ['top', 'signature']))->unique()->count();

        return view('site.tours.index', [
            'tours' => $tours,
            'activities' => $activities,
            'destinations' => $dest,
            'regionCount' => $regionCount,
            'heroImg' => '/assets/img/header/H4SRna6UglnuzWLivsELKOoxqFcuaWSNpfNHFKzX.jpg',
        ]);
    }

    public function show(Tour $tour): View
    {
        abort_unless($tour->is_published, 404);
        $tour->load('tourDays');

        $all = Tour::published()->where('id', '!=', $tour->id)->get();
        $cats = $tour->categories ?? [];
        $related = $all->filter(fn ($o) => array_intersect($o->categories ?? [], $cats))
            ->concat($all->reject(fn ($o) => array_intersect($o->categories ?? [], $cats)))
            ->take(3)->values();

        $staySlugs = array_values(array_filter(array_map(fn ($k) => config('site.stays.'.$k), $tour->stays ?? [])));
        $stays = Page::ofType('stay')->whereIn('slug', $staySlugs)->get()
            ->sortBy(fn ($p) => array_search($p->slug, $staySlugs))->values();

        return view('site.tours.show', [
            'tour' => $tour,
            'days' => $tour->tourDays,
            'related' => $related,
            'stays' => $stays,
            'prices' => $this->prices($tour->price_options),
            'li' => array_search(App::getLocale(), ['en', 'de', 'ko'], true) ?: 0,
        ]);
    }

    /** the price table in the shape the price picker script reads */
    protected function prices(?array $po): ?array
    {
        if (! $po || empty($po['sizes']) || empty($po['levels'])) {
            return null;
        }
        $l3 = fn ($v) => [tr_arr($v, 'en'), tr_arr($v, 'de'), tr_arr($v, 'ko')];
        $sizes = array_map(fn ($s) => [(int) $s['n'], ...$l3($s['label'] ?? (string) $s['n'])], $po['sizes']);
        usort($sizes, fn ($a, $b) => $a[0] <=> $b[0]);
        $opts = array_map(function ($lv) use ($l3, $sizes) {
            $p = [];
            foreach ($sizes as $s) {
                $cell = $lv['prices'][$s[0]] ?? $lv['prices'][(string) $s[0]] ?? null;
                if ($cell && tr_arr($cell, 'en') !== '') {
                    $p[$s[0]] = $l3($cell);
                }
            }
            [$en, $de, $ko] = $l3($lv['name'] ?? '');

            return ['en' => $en, 'de' => $de, 'ko' => $ko, 'p' => $p];
        }, $po['levels']);

        return ['title' => $l3($po['title'] ?? 'Price per person'), 'sizes' => $sizes, 'opts' => $opts];
    }
}
