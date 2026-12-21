@extends('admin.layouts.app')
@section('title', 'FAQ')
@section('content')
<div class="mb-4 flex flex-wrap items-center gap-3">
    <form method="GET" class="flex flex-1 items-center gap-2">
        <input type="search" name="q" value="{{ $q }}" placeholder="Search questions…" class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm hover:bg-slate-50">Search</button>
    </form>
    <a href="{{ route('admin.faqs.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">+ New question</a>
</div>
<div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="border-b border-slate-200 bg-slate-50/80 text-left text-[11px] uppercase tracking-wide text-slate-500">
            <tr><th class="px-4 py-3">#</th><th class="px-4 py-3">Question</th><th class="px-4 py-3">Group</th><th class="px-4 py-3 text-right">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($faqs as $faq)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-2 text-slate-500">{{ $faq->sort }}</td>
                    <td class="px-4 py-2"><a href="{{ route('admin.faqs.edit', $faq) }}" class="font-medium hover:underline">{{ $faq->trRaw('question', 'en') }}</a>
                        <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit(strip_tags($faq->trRaw('answer', 'en')), 110) }}</div></td>
                    <td class="px-4 py-2 text-xs text-slate-600">{{ $faq->trRaw('group', 'en') }}</td>
                    <td class="whitespace-nowrap px-4 py-2 text-right">
                        <a href="{{ route('admin.faqs.edit', $faq) }}" class="grid size-8 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 inline-grid" title="Edit" aria-label="Edit"><svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16zM13 7l4 4"/></svg></a>
                        <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="inline-block" data-confirm="Delete this question?">
                            @csrf @method('DELETE')
                            <button class="inline-grid size-8 place-items-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Delete" aria-label="Delete"><svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">@include('admin.partials.empty', ['text' => 'No questions yet.', 'icon' => 'M9 9a3 3 0 116 0c0 2-3 2-3 5M12 18h.01', 'action' => route('admin.faqs.create'), 'actionLabel' => 'Add a question'])</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $faqs->links() }}
@endsection
