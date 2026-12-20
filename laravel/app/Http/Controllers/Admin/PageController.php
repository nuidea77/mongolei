<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    use AdminHelpers;

    public const TYPE_LABELS = ['page' => 'Хуудас', 'season' => 'Улирал', 'stay' => 'Байрлах газар', 'legal' => 'Хууль, журам', 'blog' => 'Блог'];

    public function index(Request $request)
    {
        $type = array_key_exists((string) $request->query('type'), Page::TYPES) ? $request->query('type') : 'page';
        $q = trim((string) $request->query('q'));

        $pages = Page::query()->where('type', $type)
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w->where('slug', 'like', "%$q%")
                ->orWhere('title->en', 'like', "%$q%")->orWhere('title->de', 'like', "%$q%")->orWhere('title->ko', 'like', "%$q%")))
            ->orderBy('sort')->orderBy('id')->paginate(40)->withQueryString();

        $counts = Page::selectRaw('type, count(*) c')->groupBy('type')->pluck('c', 'type');

        return view('admin.pages.index', ['pages' => $pages, 'type' => $type, 'counts' => $counts, 'labels' => self::TYPE_LABELS, 'q' => $q]);
    }

    public function create(Request $request)
    {
        $type = array_key_exists((string) $request->query('type'), Page::TYPES) ? $request->query('type') : 'page';

        return view('admin.pages.form', ['page' => new Page(['type' => $type, 'is_published' => true, 'sort' => (int) Page::where('type', $type)->max('sort') + 1]), 'labels' => self::TYPE_LABELS]);
    }

    public function store(Request $request)
    {
        $page = new Page;
        $this->save($request, $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Хуудас нэмэгдлээ.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', ['page' => $page, 'labels' => self::TYPE_LABELS]);
    }

    public function update(Request $request, Page $page)
    {
        $this->save($request, $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Хуудас хадгалагдлаа.');
    }

    public function destroy(Page $page)
    {
        $type = $page->type;
        $page->delete();

        return redirect()->route('admin.pages.index', ['type' => $type])->with('success', 'Хуудас устгагдлаа.');
    }

    protected function save(Request $request, Page $page): void
    {
        $request->merge(['slug' => Str::slug((string) $request->input('slug'))]);
        if ($request->input('slug') === '' && $request->filled('title.en')) {
            $request->merge(['slug' => Str::slug((string) $request->input('title.en'))]);
        }

        $data = $this->validateMn($request, [
            'type' => ['required', Rule::in(array_keys(Page::TYPES))],
            'slug' => ['required', 'string', 'max:190', Rule::unique('pages', 'slug')->where('type', $request->input('type'))->ignore($page->id)],
            'title.en' => ['required', 'string', 'max:255'],
            'title.*' => ['nullable', 'string', 'max:255'],
            'excerpt.*' => ['nullable', 'string', 'max:2000'],
            'body.*' => ['nullable', 'string'],
            'hero_image' => ['nullable', 'string', 'max:500'],
            'sort' => ['nullable', 'integer', 'min:0'],
        ], ['excerpt.*' => 'Товч тайлбар']);

        $page->fill([
            'type' => $data['type'],
            'slug' => $data['slug'],
            'title' => $this->tri($request->input('title')),
            'excerpt' => $this->tri($request->input('excerpt')),
            'body' => $this->triHtml($request->input('body')),
            'hero_image' => trim((string) ($data['hero_image'] ?? '')) ?: null,
            'is_published' => $request->boolean('is_published'),
            'sort' => (int) ($data['sort'] ?? 0),
        ])->save();
    }
}
