<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    use AdminHelpers;

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $faqs = Faq::query()
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w->where('question->en', 'like', "%$q%")
                ->orWhere('question->de', 'like', "%$q%")->orWhere('question->ko', 'like', "%$q%")->orWhere('group->en', 'like', "%$q%")))
            ->orderBy('sort')->orderBy('id')->paginate(50)->withQueryString();

        return view('admin.faqs.index', compact('faqs', 'q'));
    }

    public function create()
    {
        $last = Faq::orderByDesc('sort')->first();

        return view('admin.faqs.form', ['faq' => new Faq(['sort' => (int) ($last?->sort) + 1, 'group' => $last?->group]), 'groups' => $this->groups()]);
    }

    public function store(Request $request)
    {
        $faq = new Faq;
        $this->save($request, $faq);

        return redirect()->route('admin.faqs.edit', $faq)->with('success', 'Асуулт нэмэгдлээ.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.form', ['faq' => $faq, 'groups' => $this->groups()]);
    }

    public function update(Request $request, Faq $faq)
    {
        $this->save($request, $faq);

        return redirect()->route('admin.faqs.edit', $faq)->with('success', 'Асуулт хадгалагдлаа.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('success', 'Асуулт устгагдлаа.');
    }

    protected function groups(): array
    {
        return Faq::query()->get(['group'])->pluck('group')->unique(fn ($g) => $g['en'] ?? '')->values()->all();
    }

    protected function save(Request $request, Faq $faq): void
    {
        $data = $this->validateMn($request, [
            'group.en' => ['required', 'string', 'max:255'],
            'group.*' => ['nullable', 'string', 'max:255'],
            'question.en' => ['required', 'string', 'max:1000'],
            'question.*' => ['nullable', 'string', 'max:1000'],
            'answer.en' => ['required', 'string'],
            'answer.*' => ['nullable', 'string'],
            'sort' => ['nullable', 'integer', 'min:0'],
        ]);

        $faq->fill([
            'group' => $this->tri($request->input('group')),
            'question' => $this->tri($request->input('question')),
            'answer' => $this->triHtml($request->input('answer')),
            'sort' => (int) ($data['sort'] ?? 0),
        ])->save();
    }
}
