@extends('admin.layouts.app')
@section('title', 'Tours')
@section('content')
@php
    $sortLink = function (string $col, string $label) use ($sort, $dir) {
        $next = $sort === $col && $dir === 'asc' ? 'desc' : 'asc';
        $arrow = $sort === $col ? ($dir === 'asc' ? '↑' : '↓') : '';
        return '<a class="hover:text-slate-900" href="'.e(request()->fullUrlWithQuery(['sort' => $col, 'dir' => $next, 'page' => null])).'">'.e($label).' '.$arrow.'</a>';
    };
@endphp
<div class="mb-4 flex flex-wrap items-center gap-3">
    <form method="GET" class="flex flex-1 flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ $q }}" placeholder="Search name or slug…" class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="published" @selected($status === 'published')>Published</option>
            <option value="draft" @selected($status === 'draft')>Draft</option>
            <option value="popular" @selected($status === 'popular')>Featured</option>
        </select>
        <input type="hidden" name="sort" value="{{ $sort }}"><input type="hidden" name="dir" value="{{ $dir }}">
        <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm hover:bg-slate-50">Search</button>
        @if ($q || $status)<a href="{{ route('admin.tours.index') }}" class="text-sm text-slate-500 hover:underline">Clear</a>@endif
    </form>
    <a href="{{ route('admin.tours.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">+ New tour</a>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="border-b border-slate-200 bg-slate-50/80 text-left text-[11px] uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="hidden px-4 py-3 sm:table-cell">{!! $sortLink('sort', '#') !!}</th>
                    <th class="px-4 py-3">{!! $sortLink('title', 'Tours') !!}</th>
                    <th class="hidden px-4 py-3 lg:table-cell">{!! $sortLink('days', 'Dates') !!}</th>
                    <th class="hidden px-4 py-3 lg:table-cell">{!! $sortLink('price_from', 'Price') !!}</th>
                    <th class="px-4 py-3">Published</th>
                    <th class="px-4 py-3">Featured</th>
                    <th class="hidden px-4 py-3 2xl:table-cell">{!! $sortLink('updated_at', 'Updated') !!}</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($tours as $tour)
                    <tr class="hover:bg-slate-50">
                        <td class="hidden px-4 py-2 text-slate-500 sm:table-cell">{{ $tour->sort }}</td>
                        <td class="px-4 py-2">
                            <div class="flex items-center gap-3">
                                @if ($tour->hero_image)
                                    <img src="{{ img_url($tour->hero_image) }}" alt="" loading="lazy" class="size-12 shrink-0 rounded-lg object-cover">
                                @else
                                    <div class="size-12 shrink-0 rounded-lg bg-slate-200"></div>
                                @endif
                                <div class="min-w-0">
                                    <a href="{{ route('admin.tours.edit', $tour) }}" class="font-medium text-slate-900 hover:underline">{{ $tour->trRaw('title', 'en') ?: '(untitled)' }}</a>
                                    <div class="text-xs text-slate-500 lg:hidden">{{ $tour->days }} days · €{{ number_format($tour->price_from) }}</div>
                                    <div class="hidden truncate text-xs text-slate-500 lg:block">{{ $tour->slug }} · {{ implode(', ', $tour->categories ?? []) }}</div>
                                    @if (! $tour->trRaw('title', 'de') || ! $tour->trRaw('title', 'ko'))
                                        <span class="mt-0.5 inline-flex items-center gap-1 rounded bg-amber-50 px-1.5 py-0.5 text-[11px] font-medium text-amber-700 ring-1 ring-amber-200">Translation missing</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="hidden whitespace-nowrap px-4 py-2 lg:table-cell">{{ $tour->days }} days / {{ $tour->nights }} nights<div class="text-xs text-slate-500">{{ $tour->tour_days_count }} itinerary days</div></td>
                        <td class="hidden whitespace-nowrap px-4 py-2 lg:table-cell">€{{ number_format($tour->price_from) }}</td>
                        @foreach (['is_published', 'is_popular'] as $field)
                            <td class="px-4 py-2">
                                <form method="POST" action="{{ route('admin.tours.update', $tour) }}">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="toggle" value="{{ $field }}">
                                    <button class="relative inline-flex h-6 w-11 items-center rounded-full transition {{ $tour->{$field} ? 'bg-emerald-500' : 'bg-slate-200' }}"
                                            title="{{ $tour->{$field} ? 'Turn off' : 'Turn on' }}" aria-pressed="{{ $tour->{$field} ? 'true' : 'false' }}" data-toggle="{{ $field }}">
                                        <span class="inline-block size-5 rounded-full bg-white shadow transition {{ $tour->{$field} ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                    </button>
                                </form>
                            </td>
                        @endforeach
                        <td class="hidden whitespace-nowrap px-4 py-2 text-xs text-slate-500 2xl:table-cell">{{ $tour->updated_at?->format('Y-m-d') }}</td>
                        <td class="whitespace-nowrap px-4 py-2 text-right">
                            <div class="inline-flex items-center gap-0.5">
                                <a href="{{ route('admin.tours.edit', $tour) }}" class="grid size-8 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900" title="Edit" aria-label="Edit"><svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16zM13 7l4 4"/></svg></a>
                                <form method="POST" action="{{ route('admin.tours.duplicate', $tour) }}">
                                    @csrf
                                    <button class="grid size-8 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900" title="Duplicate" aria-label="Duplicate"><svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M8 8h12v12H8zM16 8V4H4v12h4"/></svg></button>
                                </form>
                                <form method="POST" action="{{ route('admin.tours.destroy', $tour) }}" data-confirm="&quot;{{ $tour->trRaw('title', 'en') }}&quot;: delete this tour? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button class="grid size-8 place-items-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Delete" aria-label="Delete"><svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8">@include('admin.partials.empty', ['text' => 'No tours found.', 'icon' => 'M3 20l6-14 4 8 3-5 5 11z', 'action' => route('admin.tours.create'), 'actionLabel' => 'Create a tour'])</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $tours->links() }}
@endsection
