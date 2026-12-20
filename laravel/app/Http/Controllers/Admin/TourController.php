<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TourController extends Controller
{
    use AdminHelpers;

    protected const SORTS = ['sort', 'title', 'price_from', 'days', 'updated_at'];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $status = $request->query('status');
        $sort = in_array($request->query('sort'), self::SORTS, true) ? $request->query('sort') : 'sort';
        $dir = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $tours = Tour::query()
            ->withCount('tourDays')
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w
                ->where('slug', 'like', "%$q%")
                ->orWhere('title->en', 'like', "%$q%")
                ->orWhere('title->de', 'like', "%$q%")
                ->orWhere('title->ko', 'like', "%$q%")))
            ->when($status === 'published', fn ($b) => $b->where('is_published', true))
            ->when($status === 'draft', fn ($b) => $b->where('is_published', false))
            ->when($status === 'popular', fn ($b) => $b->where('is_popular', true))
            ->orderBy($sort === 'title' ? 'title->en' : $sort, $dir)
            ->orderBy('id')
            ->paginate(30)->withQueryString();

        return view('admin.tours.index', compact('tours', 'q', 'status', 'sort', 'dir'));
    }

    public function create()
    {
        return $this->form(new Tour(['is_published' => true, 'days' => 1, 'nights' => 0, 'sort' => (int) Tour::max('sort') + 1]));
    }

    public function store(Request $request)
    {
        $tour = new Tour;
        $this->save($request, $tour);

        return redirect()->route('admin.tours.edit', $tour)->with('success', 'Аялал нэмэгдлээ.');
    }

    public function edit(Tour $tour)
    {
        return $this->form($tour->load('tourDays'));
    }

    public function update(Request $request, Tour $tour)
    {
        // quick on/off switches from the list
        if (in_array($request->input('toggle'), ['is_published', 'is_popular'], true)) {
            $field = $request->input('toggle');
            $tour->update([$field => ! $tour->{$field}]);

            return back()->with('success', '"'.$tour->tr('title', 'en').'" шинэчлэгдлээ.');
        }

        $this->save($request, $tour);

        return redirect()->route('admin.tours.edit', $tour)->with('success', 'Аялал хадгалагдлаа.');
    }

    public function destroy(Tour $tour)
    {
        $title = $tour->trRaw('title', 'en');
        $tour->delete();

        return redirect()->route('admin.tours.index')->with('success', '"'.$title.'" аялал устгагдлаа.');
    }

    public function duplicate(Tour $tour)
    {
        $copy = DB::transaction(function () use ($tour) {
            $copy = $tour->replicate();
            $title = $tour->title ?? [];
            $title['en'] = ($title['en'] ?? '').' (хуулбар)';
            $copy->title = $title;
            $copy->slug = $this->uniqueSlug($tour->slug.'-copy');
            $copy->is_published = false;
            $copy->save();
            foreach ($tour->tourDays as $day) {
                $copy->tourDays()->create($day->only(['label', 'title', 'body', 'sort']));
            }

            return $copy;
        });

        return redirect()->route('admin.tours.edit', $copy)->with('success', 'Аяллын хуулбар үүслээ (нийтлэгдээгүй).');
    }

    protected function form(Tour $tour)
    {
        $all = Tour::query()->get(['categories', 'activities', 'stays']);
        $suggest = fn (string $f) => $all->pluck($f)->flatten()->filter()->unique()->sort()->values()->all();

        return view('admin.tours.form', [
            'tour' => $tour,
            'state' => $this->formState($tour),
            'suggestions' => [
                'categories' => array_values(array_unique(array_merge(['top', 'signature', 'gobi', 'central', 'north', 'west', 'east', 'south'], $suggest('categories')))),
                'activities' => $suggest('activities'),
                'stays' => $suggest('stays'),
            ],
        ]);
    }

    /** the data the Alpine form starts with (the old input after a failed save) */
    protected function formState(Tour $tour): array
    {
        $old = session()->getOldInput();
        $has = fn ($k) => array_key_exists($k, $old);
        $blank = ['en' => '', 'de' => '', 'ko' => ''];

        $days = $has('itinerary') ? array_values((array) old('itinerary')) : $tour->tourDays->map(fn ($d) => [
            'label' => $d->label, 'title' => ($d->title ?? []) + $blank, 'body' => ($d->body ?? []) + $blank,
        ])->all();
        $days = array_map(fn ($d) => [
            'label' => (string) ($d['label'] ?? ''),
            'title' => $this->tri($d['title'] ?? []),
            'body' => $this->tri($d['body'] ?? []),
        ], $days);

        $places = array_map(fn ($p) => is_array($p) ? $this->tri($p) : ['en' => (string) $p, 'de' => '', 'ko' => ''],
            $has('places') ? array_values((array) old('places')) : ($tour->places ?? []));

        if ($has('price_options') || $has('price_enabled')) {
            $po = (array) old('price_options', []);
            $price = $this->priceState($po, true, (bool) old('price_enabled'));
        } else {
            $price = $this->priceState($tour->price_options ?? [], false, ! empty($tour->price_options));
        }

        return [
            'days' => $days,
            'places' => $places,
            'price' => $price,
            'gallery' => $this->paths($has('gallery') ? old('gallery', []) : ($tour->gallery ?? [])),
            'hero' => (string) ($has('hero_image') ? old('hero_image') : $tour->hero_image),
            'categories' => $this->list($has('categories') ? old('categories') : ($tour->categories ?? [])),
            'activities' => $this->list($has('activities') ? old('activities') : ($tour->activities ?? [])),
            'stays' => $this->list($has('stays') ? old('stays') : ($tour->stays ?? [])),
        ];
    }

    /** price table in the shape of the form: prices are a list in the order of the sizes */
    protected function priceState(array $po, bool $fromInput, bool $enabled): array
    {
        $sizes = array_values(array_map(fn ($s) => ['n' => (string) ($s['n'] ?? ''), 'label' => $this->tri($s['label'] ?? [])], (array) ($po['sizes'] ?? [])));
        $levels = array_values(array_map(function ($lv) use ($sizes, $fromInput) {
            $prices = (array) ($lv['prices'] ?? []);
            $row = [];
            foreach ($sizes as $i => $s) {
                $row[] = $this->tri($fromInput ? ($prices[$i] ?? []) : ($prices[$s['n']] ?? []));
            }

            return ['name' => $this->tri($lv['name'] ?? []), 'prices' => $row];
        }, (array) ($po['levels'] ?? [])));

        return ['enabled' => $enabled, 'title' => $this->tri($po['title'] ?? []), 'sizes' => $sizes, 'levels' => $levels];
    }

    protected function save(Request $request, Tour $tour): void
    {
        $request->merge(['slug' => Str::slug((string) $request->input('slug'))]);

        $data = $this->validateMn($request, [
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('tours', 'slug')->ignore($tour->id)],
            'title' => ['required', 'array'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.de' => ['nullable', 'string', 'max:255'],
            'title.ko' => ['nullable', 'string', 'max:255'],
            'summary.*' => ['nullable', 'string', 'max:2000'],
            'overview.*' => ['nullable', 'string'],
            'details.*' => ['nullable', 'string'],
            'categories' => ['nullable'],
            'activities' => ['nullable'],
            'stays' => ['nullable'],
            'places' => ['nullable', 'array'],
            'places.*.*' => ['nullable', 'string', 'max:255'],
            'itinerary' => ['nullable', 'array'],
            'itinerary.*.label' => ['required', 'string', 'max:20'],
            'itinerary.*.title.*' => ['nullable', 'string', 'max:255'],
            'itinerary.*.body.*' => ['nullable', 'string'],
            'price_options' => ['nullable', 'array'],
            'price_options.sizes.*.n' => ['required', 'integer', 'min:1', 'max:999'],
            'price_from' => ['nullable', 'integer', 'min:0'],
            'days' => ['required', 'integer', 'min:1', 'max:365'],
            'nights' => ['nullable', 'integer', 'min:0', 'max:365'],
            'hero_image' => ['nullable', 'string', 'max:500'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['nullable', 'string', 'max:500'],
            'sort' => ['nullable', 'integer', 'min:0'],
        ], [
            'itinerary.*.label' => 'Өдрийн дугаар',
            'price_options.sizes.*.n' => 'Хүний тоо',
            'summary.*' => 'Товч тайлбар',
        ]);

        $slug = $data['slug'] ?: $this->uniqueSlug(Str::slug($data['title']['en']) ?: 'tour', $tour->id);

        $places = array_values(array_filter(array_map(fn ($p) => $this->tri($p), (array) ($data['places'] ?? [])), fn ($p) => implode('', $p) !== ''));

        $gallery = $this->paths($data['gallery'] ?? []);
        $hero = trim((string) ($data['hero_image'] ?? '')) ?: ($gallery[0] ?? null);

        DB::transaction(function () use ($request, $tour, $data, $slug, $places, $gallery, $hero) {
            $tour->fill([
                'slug' => $slug,
                'title' => $this->tri($data['title']),
                'summary' => $this->tri($request->input('summary')),
                'overview' => $this->triHtml($request->input('overview')),
                'details' => $this->triHtml($request->input('details')),
                'categories' => $this->list($request->input('categories')),
                'activities' => $this->list($request->input('activities')),
                'stays' => $this->list($request->input('stays')),
                'places' => $places,
                'price_options' => $request->boolean('price_enabled') ? $this->priceFromInput((array) $request->input('price_options', [])) : null,
                'price_from' => (int) ($data['price_from'] ?? 0),
                'days' => (int) $data['days'],
                'nights' => (int) ($data['nights'] ?? 0),
                'hero_image' => $hero,
                'gallery' => $gallery,
                'is_popular' => $request->boolean('is_popular'),
                'is_published' => $request->boolean('is_published'),
                'sort' => (int) ($data['sort'] ?? 0),
            ])->save();

            $tour->tourDays()->delete();
            foreach (array_values((array) $request->input('itinerary', [])) as $i => $d) {
                $tour->tourDays()->create([
                    'label' => trim((string) ($d['label'] ?? (string) ($i + 1))),
                    'title' => $this->tri($d['title'] ?? []),
                    'body' => $this->triHtml($d['body'] ?? []),
                    'sort' => $i + 1,
                ]);
            }
        });
    }

    /** form shape (prices by size position) → stored shape (prices by group size) */
    protected function priceFromInput(array $po): ?array
    {
        $sizes = [];
        foreach (array_values((array) ($po['sizes'] ?? [])) as $i => $s) {
            $sizes[$i] = ['n' => (int) ($s['n'] ?? 0), 'label' => $this->tri($s['label'] ?? [])];
        }
        $levels = [];
        foreach (array_values((array) ($po['levels'] ?? [])) as $lv) {
            $prices = [];
            $given = array_values((array) ($lv['prices'] ?? []));
            foreach ($sizes as $i => $s) {
                $prices[(string) $s['n']] = $this->tri($given[$i] ?? []);
            }
            $levels[] = ['name' => $this->tri($lv['name'] ?? []), 'prices' => $prices];
        }
        if (! $sizes && ! $levels) {
            return null;
        }

        return ['title' => $this->tri($po['title'] ?? []), 'sizes' => array_values($sizes), 'levels' => $levels];
    }

    protected function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = $base;
        $n = 2;
        while (Tour::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}
