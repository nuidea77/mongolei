<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Term;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** the lists tours pick from: regions & categories, activities, kinds of stay */
class TermController extends Controller
{
    use AdminHelpers;

    public function index(Request $request)
    {
        $type = $this->type($request->query('type'));
        $terms = Term::query()->where('type', $type)->sorted()->get();
        $col = Term::TYPES[$type][1];
        $counts = [];
        foreach (Tour::query()->get([$col]) as $t) {
            foreach ((array) $t->{$col} as $k) {
                $counts[$k] = ($counts[$k] ?? 0) + 1;
            }
        }

        return view('admin.terms.index', compact('type', 'terms', 'counts'));
    }

    public function create(Request $request)
    {
        $type = $this->type($request->query('type'));
        $last = Term::query()->where('type', $type)->max('sort');

        return view('admin.terms.form', $this->formData(new Term(['type' => $type, 'sort' => (int) $last + 1, 'icon' => $type === 'activity' ? 'flag' : null])));
    }

    public function store(Request $request)
    {
        $term = new Term(['type' => $this->type($request->input('type'))]);
        $this->save($request, $term);

        return redirect()->route('admin.terms.index', ['type' => $term->type])->with('success', 'Added.');
    }

    public function edit(Term $term)
    {
        return view('admin.terms.form', $this->formData($term));
    }

    public function update(Request $request, Term $term)
    {
        $this->save($request, $term);

        return redirect()->route('admin.terms.index', ['type' => $term->type])->with('success', 'Saved.');
    }

    /** deleting also takes the term off every tour that had it */
    public function destroy(Term $term)
    {
        $col = Term::TYPES[$term->type][1];
        DB::transaction(function () use ($term, $col) {
            foreach (Tour::query()->whereJsonContains($col, $term->key)->get() as $tour) {
                $tour->{$col} = array_values(array_diff((array) $tour->{$col}, [$term->key]));
                $tour->save();
            }
            $term->delete();
        });

        return redirect()->route('admin.terms.index', ['type' => $term->type])->with('success', 'Deleted.');
    }

    protected function type(?string $type): string
    {
        return array_key_exists((string) $type, Term::TYPES) ? $type : 'category';
    }

    protected function formData(Term $term): array
    {
        return [
            'term' => $term,
            'icons' => array_keys(config('site.icons')),
            'stayPages' => Page::query()->where('type', 'stay')->orderBy('sort')->get(),
        ];
    }

    protected function save(Request $request, Term $term): void
    {
        $type = $term->type;
        $data = $request->validate([
            'name.en' => ['required', 'string', 'max:120'],
            'name.de' => ['nullable', 'string', 'max:120'],
            'name.ko' => ['nullable', 'string', 'max:120'],
            'key' => [$term->exists ? 'prohibited' : 'nullable', 'string', 'max:60', 'regex:/^[a-z0-9-]+$/',
                Rule::unique('terms', 'key')->where('type', $type)],
            'icon' => ['nullable', Rule::in(array_keys(config('site.icons')))],
            'image' => ['nullable', 'string', 'max:500'],
            'page' => ['nullable', 'string', Rule::exists('pages', 'slug')->where('type', 'stay')],
            'sort' => ['nullable', 'integer', 'min:0'],
        ], [], ['name.en' => 'Name (EN)', 'key' => 'Key']);

        if (! $term->exists) {
            $key = ($data['key'] ?? '') ?: Str::slug($data['name']['en']) ?: 'item';
            $base = $key;
            for ($i = 2; Term::query()->where('type', $type)->where('key', $key)->exists(); $i++) {
                $key = "$base-$i";
            }
            $term->key = $key;
        }

        $term->fill([
            'name' => $this->tri($data['name']),
            'is_region' => $type === 'category' && $request->boolean('is_region'),
            'icon' => $type === 'activity' ? ($data['icon'] ?? 'flag') : null,
            'image' => $type === 'category' ? (trim((string) ($data['image'] ?? '')) ?: null) : null,
            'page' => $type === 'stay' ? ($data['page'] ?? null) : null,
            'sort' => (int) ($data['sort'] ?? 0),
        ])->save();
    }
}
