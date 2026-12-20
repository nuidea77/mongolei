@extends('admin.layouts.app')
@section('title', 'Pages')
@section('content')
<div class="mb-4 flex flex-wrap items-center gap-2 border-b border-slate-200">
    @foreach ($labels as $t => $label)
        <a href="{{ route('admin.pages.index', ['type' => $t]) }}"
           class="-mb-px border-b-2 px-3 py-2 text-sm font-medium {{ $type === $t ? 'border-slate-900 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
            {{ $label }} <span class="ml-1 rounded-full bg-slate-200 px-1.5 text-xs text-slate-600">{{ $counts[$t] ?? 0 }}</span>
        </a>
    @endforeach
</div>
<div class="mb-4 flex flex-wrap items-center gap-3">
    <form method="GET" class="flex flex-1 items-center gap-2">
        <input type="hidden" name="type" value="{{ $type }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Search…" class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm hover:bg-slate-50">Search</button>
    </form>
    <a href="{{ route('admin.pages.create', ['type' => $type]) }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">+ New {{ mb_strtolower($labels[$type]) }}</a>
</div>
<div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="border-b border-slate-200 bg-slate-50/80 text-left text-[11px] uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">#</th><th class="px-4 py-3">Title</th><th class="px-4 py-3">Address</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Updated</th><th class="px-4 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pages as $page)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-2 text-slate-500">{{ $page->sort }}</td>
                        <td class="px-4 py-2">
                            <div class="flex items-center gap-3">
                                @if ($page->hero_image)<img src="{{ img_url($page->hero_image) }}" alt="" loading="lazy" class="size-10 rounded-md object-cover">@endif
                                <div>
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="font-medium hover:underline">{{ $page->trRaw('title', 'en') ?: '(untitled)' }}</a>
                                    <div class="text-xs text-slate-500">{{ $page->trRaw('title', 'de') }} · {{ $page->trRaw('title', 'ko') }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-2 text-xs text-slate-500">{{ $page->slug }}</td>
                        <td class="px-4 py-2">
                            @if ($page->is_published)<span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">Published</span>
                            @else<span class="rounded-full bg-slate-200 px-2 py-0.5 text-xs font-semibold text-slate-600">Draft</span>@endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-2 text-xs text-slate-500">{{ $page->updated_at?->format('Y-m-d') }}</td>
                        <td class="whitespace-nowrap px-4 py-2 text-right">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="grid size-8 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 inline-grid" title="Edit" aria-label="Edit"><svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16zM13 7l4 4"/></svg></a>
                            <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="inline-block" data-confirm="Delete this page?">
                                @csrf @method('DELETE')
                                <button class="inline-grid size-8 place-items-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Delete" aria-label="Delete"><svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">@include('admin.partials.empty', ['text' => 'No pages yet.', 'icon' => 'M6 3h9l4 4v14H6zM14 3v5h5'])</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $pages->links() }}
@endsection
