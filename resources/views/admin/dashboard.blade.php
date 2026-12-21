@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('subtitle', now()->format('l, j F Y'))
@section('content')
@php
    $tones = [
        'amber' => 'bg-amber-50 text-amber-600 ring-amber-100',
        'sky' => 'bg-sky-50 text-sky-600 ring-sky-100',
        'violet' => 'bg-violet-50 text-violet-600 ring-violet-100',
        'emerald' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
        'rose' => 'bg-rose-50 text-rose-600 ring-rose-100',
    ];
    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    $quick = [
        ['url' => route('admin.tours.create'), 'label' => 'New tour', 'desc' => 'Itinerary, prices, photos', 'icon' => 'M3 20l6-14 4 8 3-5 5 11z'],
        ['url' => route('admin.pages.create', ['type' => 'blog']), 'label' => 'New blog post', 'desc' => 'Write a travel story', 'icon' => 'M4 20h4L19 9l-4-4L4 16zM13 7l4 4'],
        ['url' => route('admin.pages.create'), 'label' => 'New page', 'desc' => 'Stays, legal, about', 'icon' => 'M6 3h9l4 4v14H6zM14 3v5h5'],
        ['url' => route('admin.faqs.create'), 'label' => 'New question', 'desc' => 'Add to the FAQ', 'icon' => 'M9 9a3 3 0 116 0c0 2-3 2-3 5M12 18h.01M12 22a10 10 0 110-20 10 10 0 010 20z'],
    ];
@endphp

{{-- welcome banner --}}
<section class="relative overflow-hidden rounded-2xl bg-slate-950 p-6 text-white shadow-sm sm:p-8">
    <img src="{{ img_url(\App\Http\Controllers\Site\PageController::DEFAULT_HERO) }}" alt="" class="absolute inset-0 size-full object-cover opacity-30">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/80 to-transparent"></div>
    <div class="relative flex flex-wrap items-end gap-4">
        <div class="min-w-0 flex-1">
            <p class="text-sm font-medium text-amber-300">{{ $greeting }},</p>
            <h2 class="mt-1 text-2xl font-semibold tracking-tight sm:text-3xl">{{ auth()->user()->name }}</h2>
            <p class="mt-2 max-w-md text-sm text-slate-300">Manage tours, pages and translations for the English, German and Korean site from one place.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.tours.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-950 shadow-sm transition hover:bg-amber-300">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg> New tour
            </a>
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-lg bg-white/10 px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/20 backdrop-blur transition hover:bg-white/20">View site ↗</a>
        </div>
    </div>
</section>

{{-- stats --}}
<div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-5">
    @foreach ($stats as $s)
        <a href="{{ $s['route'] }}" class="group rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <span class="grid size-10 place-items-center rounded-xl ring-1 {{ $tones[$s['tone']] }}">
                    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $s['icon'] }}"/></svg>
                </span>
                <svg class="size-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></svg>
            </div>
            <div class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">{{ $s['value'] }}</div>
            <div class="mt-0.5 text-sm font-medium text-slate-600">{{ $s['label'] }}</div>
            <div class="mt-0.5 truncate text-xs text-slate-400">{{ $s['hint'] }}</div>
        </a>
    @endforeach
</div>

{{-- quick actions --}}
<div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($quick as $q)
        <a href="{{ $q['url'] }}" class="group flex items-center gap-3 rounded-2xl border border-dashed border-slate-300 bg-white/60 p-4 transition hover:border-amber-400 hover:bg-white">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-500 transition group-hover:bg-amber-400 group-hover:text-slate-950">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $q['icon'] }}"/></svg>
            </span>
            <span class="min-w-0">
                <span class="block text-sm font-semibold text-slate-800">+ {{ $q['label'] }}</span>
                <span class="block truncate text-xs text-slate-500">{{ $q['desc'] }}</span>
            </span>
        </a>
    @endforeach
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    {{-- latest bookings --}}
    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm xl:col-span-2">
        <div class="flex items-center justify-between px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Latest bookings</h2>
                <p class="text-xs text-slate-500">Booking requests from the tour pages</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="rounded-lg px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">View all →</a>
        </div>
        @if ($bookings->isEmpty())
            @include('admin.partials.empty', ['text' => 'No bookings yet.', 'icon' => 'M4 5h16v16H4zM4 10h16M9 3v4M15 3v4'])
        @else
            <ul class="divide-y divide-slate-100 border-t border-slate-100">
                @foreach ($bookings as $b)
                    <li>
                        <a href="{{ route('admin.bookings.show', $b) }}" class="flex items-center gap-3 px-5 py-3 transition hover:bg-slate-50">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-slate-100 text-sm font-semibold text-slate-600">{{ mb_strtoupper(mb_substr($b->name, 0, 1)) }}</span>
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-sm font-medium text-slate-900">{{ $b->name }} <span class="font-normal text-slate-400">· {{ $b->travellers }} {{ $b->travellers == 1 ? 'person' : 'people' }}</span></div>
                                <div class="truncate text-xs text-slate-500">{{ $b->tour?->tr('title', 'en') ?? $b->tour_name ?? '—' }}</div>
                            </div>
                            <div class="hidden text-right text-xs text-slate-400 sm:block">{{ $b->created_at?->diffForHumans() }}</div>
                            @include('admin.partials.status-badge', ['status' => $b->status])
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    {{-- latest messages --}}
    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex items-center justify-between px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Latest messages</h2>
                <p class="text-xs text-slate-500">From the contact form</p>
            </div>
            <a href="{{ route('admin.messages.index') }}" class="rounded-lg px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">All →</a>
        </div>
        @if ($messages->isEmpty())
            @include('admin.partials.empty', ['text' => 'No messages yet.', 'icon' => 'M3 6h18v12H3zM3 6l9 7 9-7'])
        @else
            <ul class="divide-y divide-slate-100 border-t border-slate-100">
                @foreach ($messages as $m)
                    <li>
                        <a href="{{ route('admin.messages.show', $m) }}" class="block px-5 py-3 transition hover:bg-slate-50">
                            <div class="flex items-center gap-2">
                                @unless ($m->read_at)<span class="size-2 shrink-0 rounded-full bg-amber-500"></span>@endunless
                                <span class="truncate text-sm {{ $m->read_at ? 'text-slate-700' : 'font-semibold text-slate-900' }}">{{ $m->name }}</span>
                                <span class="ml-auto shrink-0 text-xs text-slate-400">{{ $m->created_at?->diffForHumans(short: true) }}</span>
                            </div>
                            <div class="truncate text-xs text-slate-500">{{ $m->subject ?: \Illuminate\Support\Str::limit($m->body, 80) }}</div>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    {{-- recently edited tours --}}
    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm xl:col-span-2">
        <div class="flex items-center justify-between px-5 py-4">
            <div>
                <h2 class="font-semibold text-slate-900">Recently edited tours</h2>
                <p class="text-xs text-slate-500">Jump back into your work</p>
            </div>
            <a href="{{ route('admin.tours.index') }}" class="rounded-lg px-2.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-slate-100">All tours →</a>
        </div>
        <div class="grid gap-3 border-t border-slate-100 p-4 sm:grid-cols-2">
            @forelse ($recentTours as $t)
                <a href="{{ route('admin.tours.edit', $t) }}" class="group flex items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50">
                    @if ($t->hero_image)
                        <img src="{{ img_url($t->hero_image) }}" alt="" loading="lazy" class="size-14 shrink-0 rounded-lg object-cover">
                    @else
                        <span class="size-14 shrink-0 rounded-lg bg-slate-200"></span>
                    @endif
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-medium text-slate-900 group-hover:text-amber-700">{{ $t->trRaw('title', 'en') ?: '(untitled)' }}</span>
                        <span class="block text-xs text-slate-500">{{ $t->days }} days · €{{ number_format($t->price_from) }} · {{ $t->updated_at?->diffForHumans() }}</span>
                    </span>
                </a>
            @empty
                <div class="sm:col-span-2">@include('admin.partials.empty', ['text' => 'No tours yet.', 'action' => route('admin.tours.create'), 'actionLabel' => 'Create the first tour'])</div>
            @endforelse
        </div>
    </section>

    {{-- translation status --}}
    <section class="rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="px-5 py-4">
            <h2 class="font-semibold text-slate-900">Translations</h2>
            <p class="text-xs text-slate-500">Tours missing a German or Korean title</p>
        </div>
        @if ($untranslated->isEmpty())
            <div class="flex items-center gap-3 border-t border-slate-100 px-5 py-6 text-sm text-emerald-700">
                <span class="grid size-9 place-items-center rounded-full bg-emerald-50">
                    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                </span>
                All tours are translated into EN, DE and KR.
            </div>
        @else
            <ul class="divide-y divide-slate-100 border-t border-slate-100">
                @foreach ($untranslated as $t)
                    <li>
                        <a href="{{ route('admin.tours.edit', $t) }}" class="flex items-center gap-2 px-5 py-3 text-sm hover:bg-slate-50">
                            <span class="min-w-0 flex-1 truncate">{{ $t->trRaw('title', 'en') ?: '(untitled)' }}</span>
                            @foreach (['de' => 'DE', 'ko' => 'KR'] as $l => $ll)
                                @unless ($t->trRaw('title', $l))<span class="rounded bg-amber-100 px-1.5 py-0.5 text-[11px] font-semibold text-amber-800">{{ $ll }}</span>@endunless
                            @endforeach
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection
