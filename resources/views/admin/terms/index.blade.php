@extends('admin.layouts.app')
@section('title', 'Regions & activities')
@section('subtitle', 'The lists you pick from when editing a tour')
@section('content')
@php($ico = config('site.icons'))
<div class="mb-4 flex flex-wrap items-center gap-3">
    <nav class="flex flex-wrap gap-1 rounded-xl bg-slate-100 p-1 text-sm">
        @foreach (\App\Models\Term::TYPES as $t => [$label])
            <a href="{{ route('admin.terms.index', ['type' => $t]) }}" @if ($t === $type) aria-current="page" @endif
               class="rounded-lg px-3 py-1.5 font-medium transition {{ $t === $type ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-900' }}">{{ $label }}</a>
        @endforeach
    </nav>
    <a href="{{ route('admin.terms.create', ['type' => $type]) }}" class="ml-auto rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">+ Add</a>
</div>
<p class="mb-3 text-sm text-slate-500">
    @if ($type === 'category') The first category of a tour is the tag on its card. Categories marked <b>Region</b> appear in the Destinations menu and on the home page.
    @elseif ($type === 'activity') Shown on the tour page with their icon, and as a filter on the tours list.
    @else Each kind of stay links to its “Where to stay” page.
    @endif
</p>
<div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="border-b border-slate-200 bg-slate-50/80 text-left text-[11px] uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-4 py-3">#</th><th class="px-4 py-3">Name (EN)</th><th class="hidden px-4 py-3 md:table-cell">DE</th><th class="hidden px-4 py-3 md:table-cell">KR</th>
                <th class="hidden px-4 py-3 sm:table-cell">Key</th><th class="px-4 py-3">Tours</th><th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($terms as $term)
                @php($n = $counts[$term->key] ?? 0)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-2 text-slate-500">{{ $term->sort }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('admin.terms.edit', $term) }}" class="flex items-center gap-2 font-medium hover:underline">
                            @if ($type === 'activity')<span class="size-5 shrink-0 text-slate-500 [&>svg]:size-5">{!! $ico[$term->icon] ?? '' !!}</span>@endif
                            @if ($type === 'category' && $term->image)<img src="{{ img_url($term->image) }}" alt="" class="size-8 shrink-0 rounded object-cover">@endif
                            {{ $term->trRaw('name', 'en') }}
                        </a>
                        @if ($term->is_region)<span class="mt-0.5 inline-block rounded bg-sky-50 px-1.5 py-0.5 text-[11px] font-medium text-sky-700 ring-1 ring-sky-200">Region</span>@endif
                        @if ($type === 'stay')<span class="text-xs text-slate-500">{{ $term->page ? '/stay/'.$term->page : 'no page' }}</span>@endif
                    </td>
                    <td class="hidden px-4 py-2 md:table-cell {{ $term->trRaw('name', 'de') === '' ? 'text-amber-600' : 'text-slate-600' }}">{{ $term->trRaw('name', 'de') ?: '— missing' }}</td>
                    <td class="hidden px-4 py-2 md:table-cell {{ $term->trRaw('name', 'ko') === '' ? 'text-amber-600' : 'text-slate-600' }}">{{ $term->trRaw('name', 'ko') ?: '— missing' }}</td>
                    <td class="hidden px-4 py-2 font-mono text-xs text-slate-500 sm:table-cell">{{ $term->key }}</td>
                    <td class="px-4 py-2 text-slate-600">{{ $n }}</td>
                    <td class="whitespace-nowrap px-4 py-2 text-right">
                        <a href="{{ route('admin.terms.edit', $term) }}" class="inline-grid size-8 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900" title="Edit" aria-label="Edit"><svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16zM13 7l4 4"/></svg></a>
                        <form method="POST" action="{{ route('admin.terms.destroy', $term) }}" class="inline-block" data-confirm="Delete “{{ $term->trRaw('name', 'en') }}”?{{ $n ? ' It is removed from '.$n.' '.($n === 1 ? 'tour' : 'tours').'.' : '' }}">
                            @csrf @method('DELETE')
                            <button class="inline-grid size-8 place-items-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Delete" aria-label="Delete"><svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">@include('admin.partials.empty', ['text' => 'Nothing here yet.', 'icon' => 'M4 6h16M4 12h16M4 18h10', 'action' => route('admin.terms.create', ['type' => $type]), 'actionLabel' => 'Add one'])</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
