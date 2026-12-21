<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Term;
use App\Models\Tour;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

class TourController extends Controller
{
    public function index(): View
    {
        $tours = Tour::published()->get();

        $activities = [];
        foreach (Term::list('activity')->keys() as $a) {
            $n = $tours->filter(fn ($t) => in_array($a, $t->activities ?? [], true))->count();
            if ($n) {
                $activities[$a] = $n;
            }
        }
        uksort($activities, fn ($x, $y) => strcmp(Term::label('activity', $x), Term::label('activity', $y)));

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

        $staySlugs = array_values(array_filter(array_map(fn ($k) => Term::list('stay')->get($k)?->page, $tour->stays ?? [])));
        $stays = Page::ofType('stay')->whereIn('slug', $staySlugs)->get()
            ->sortBy(fn ($p) => array_search($p->slug, $staySlugs))->values();

        return view('site.tours.show', [
            'tour' => $tour,
            'days' => $tour->tourDays,
            'related' => $related,
            'stays' => $stays,
            'prices' => $tour->perPerson() ?: null,
            'li' => array_search(App::getLocale(), ['en', 'de', 'ko'], true) ?: 0,
        ]);
    }
}
