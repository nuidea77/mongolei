@extends('admin.layouts.app')
@section('title', $tour->exists ? 'Edit tour' : 'New tour')
@section('content')
@php
    $input = 'block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200';
    $card = 'rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5';
    $small = 'rounded-md px-2 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100 disabled:opacity-30';
    $langs = ['en' => 'EN', 'de' => 'DE', 'ko' => 'KR'];
@endphp
<form method="POST" action="{{ $tour->exists ? route('admin.tours.update', $tour) : route('admin.tours.store') }}"
      x-data="tourForm(@js($state))" x-init="titleEn = @js(old('title.en', $tour->trRaw('title', 'en')))"
      @input="if ($event.target.name === 'title[en]') titleEn = $event.target.value"
      class="space-y-5" id="tour-form" novalidate>
    @csrf
    @if ($tour->exists) @method('PUT') @endif

    {{-- header: back, title, language switch (top right), save --}}
    <div class="sticky top-16 z-10 -mx-4 -mt-4 flex flex-wrap items-center gap-3 border-b border-slate-200/80 bg-slate-50/90 px-4 py-3 backdrop-blur sm:-mx-6 sm:-mt-6 sm:px-6 lg:-mx-8 lg:-mt-8 lg:px-8">
        <a href="{{ route('admin.tours.index') }}" class="text-sm text-slate-500 hover:text-slate-900">← Tours</a>
        <h2 class="min-w-0 flex-1 truncate font-semibold text-slate-900" x-text="titleEn || 'New tour'">{{ $tour->trRaw('title', 'en') ?: 'New tour' }}</h2>
        @if ($tour->exists && $tour->is_published)
            <a href="{{ lroute('tours.show', $tour->slug, 'en') }}" target="_blank" rel="noopener" class="hidden text-sm text-slate-500 hover:text-slate-900 sm:inline">View on site ↗</a>
        @endif
        <div class="ml-auto flex items-center gap-3">
            @include('admin.partials.lang-switch')
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">Save</button>
        </div>
    </div>

    <div class="grid gap-5 xl:grid-cols-3">
        <div class="space-y-5 xl:col-span-2">
            <section class="{{ $card }} space-y-4">
                @include('admin.partials.tr-input', ['name' => 'title', 'label' => 'Title', 'values' => $tour->title, 'required' => true])
                @include('admin.partials.tr-input', ['name' => 'summary', 'label' => 'Summary (cards, search description)', 'values' => $tour->summary, 'type' => 'textarea', 'rows' => 3])
                @include('admin.partials.tr-editor', ['name' => 'overview', 'label' => 'Overview (before the itinerary)', 'values' => $tour->overview])
            </section>

            {{-- itinerary --}}
            <section class="{{ $card }}">
                <div class="mb-3 flex flex-wrap items-center gap-2">
                    <h3 class="font-semibold">Itinerary (days)</h3>
                    <span class="text-xs text-slate-500" x-text="days.length + ' days'"></span>
                    <div class="ml-auto flex gap-2">
                        <button type="button" class="{{ $small }}" @click="renumberDays()" title="Number as 1, 2, 3 …">Renumber</button>
                        <button type="button" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium hover:bg-slate-50" @click="addDay()">+ Add day</button>
                    </div>
                </div>
                @error('itinerary.*')<p class="mb-2 text-xs text-red-600">{{ $message }}</p>@enderror
                <div class="space-y-3">
                    <template x-for="(day, i) in days" :key="day.key">
                        <div class="rounded-lg border border-slate-200 bg-slate-50/60 p-3" data-day>
                            <div class="mb-2 flex flex-wrap items-center gap-2">
                                <label class="text-xs font-medium text-slate-500">Days</label>
                                <input type="text" :name="`itinerary[${i}][label]`" x-model="day.label" maxlength="20" placeholder="1 or 2-3"
                                       class="w-20 rounded-md border border-slate-300 px-2 py-1 text-sm font-semibold">
                                <div class="min-w-0 flex-1">
                                    @foreach ($langs as $l => $ll)
                                        <input type="text" :name="`itinerary[${i}][title][{{ $l }}]`" x-model="day.title.{{ $l }}" x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif
                                               placeholder="Day title ({{ $ll }})" lang="{{ $l }}" class="w-full rounded-md border border-slate-300 px-2 py-1 text-sm">
                                    @endforeach
                                </div>
                                <div class="flex items-center">
                                    <button type="button" class="{{ $small }}" @click="moveDay(i, -1)" :disabled="i === 0" title="Up">↑</button>
                                    <button type="button" class="{{ $small }}" @click="moveDay(i, 1)" :disabled="i === days.length - 1" title="Down">↓</button>
                                    <button type="button" class="rounded-md px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50" @click="removeDay(i)">Delete</button>
                                </div>
                            </div>
                            @foreach ($langs as $l => $ll)
                                <div x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif>
                                    @include('admin.partials.editor', ['nameExpr' => "`itinerary[\${i}][body][$l]`", 'model' => "day.body.$l", 'locale' => $l, 'small' => true])
                                </div>
                            @endforeach
                        </div>
                    </template>
                    <p x-show="!days.length" class="rounded-lg border border-dashed border-slate-300 py-6 text-center text-sm text-slate-500">The itinerary is empty.</p>
                </div>
                <button type="button" x-show="days.length > 2" class="mt-3 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium hover:bg-slate-50" @click="addDay()">+ Add day</button>
            </section>

            <section class="{{ $card }}">
                @include('admin.partials.tr-editor', ['name' => 'details', 'label' => 'Details (after the itinerary: included, not included …)', 'values' => $tour->details])
            </section>

            {{-- price per person by group size --}}
            <section class="{{ $card }}">
                <div class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
                    <h3 class="font-semibold">Price per person</h3>
                    <span class="text-xs text-slate-500">In euro. The booking card shows the price for the chosen number of travellers; an empty field shows “on request”.</span>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6">
                    @foreach (\App\Models\Tour::GROUP_SIZES as $n)
                        <label class="block">
                            <span class="mb-1 block text-xs font-medium text-slate-600">{{ $n }} {{ $n === 1 ? 'person' : 'persons' }}</span>
                            <span class="relative block">
                                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-slate-400">€</span>
                                <input type="number" min="1" step="1" inputmode="numeric" name="prices[{{ $n }}]" value="{{ old('prices.'.$n, $tour->perPerson()[$n] ?? '') }}"
                                       placeholder="—" class="{{ $input }} pl-7 tabular-nums {{ $errors->has('prices.'.$n) ? 'border-red-400' : '' }}">
                            </span>
                        </label>
                    @endforeach
                </div>
                @if ($errors->has('prices.*'))<p class="mt-2 text-xs text-red-600">{{ $errors->first('prices.*') }}</p>@endif
                <p class="mt-3 text-xs text-slate-500">
                    “Prices from” on the tour cards is the lowest of these.
                    @if ($tour->exists && $tour->price_from) Now: <b class="font-semibold text-slate-700">€{{ number_format($tour->price_from) }}</b> @endif
                </p>
            </section>
        </div>

        {{-- side column --}}
        <div class="space-y-5">
            <section class="{{ $card }} space-y-3">
                <h3 class="font-semibold">Publishing</h3>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $tour->is_published)) class="rounded border-slate-300"> Published on the site</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $tour->is_popular)) class="rounded border-slate-300"> Featured tour (home page)</label>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Slug (address)</label>
                    <input type="text" name="slug" value="{{ old('slug', $tour->slug) }}" :placeholder="slugify(titleEn) || 'automatic from the English title'" class="{{ $input }} {{ $errors->has('slug') ? 'border-red-400' : '' }}">
                    @error('slug')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-slate-500">Left empty, it is made from the English title.</p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    @foreach (['days' => 'Days', 'nights' => 'Nights', 'sort' => 'Order'] as $f => $label)
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
                            <input type="number" min="0" name="{{ $f }}" value="{{ old($f, $tour->{$f}) }}" class="{{ $input }} {{ $errors->has($f) ? 'border-red-400' : '' }}">
                            @error($f)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">Save</button>
            </section>

            <section class="{{ $card }} space-y-3">
                <h3 class="font-semibold">Categories</h3>
                @include('admin.partials.tags', ['name' => 'categories', 'label' => 'Region / category', 'values' => $state['categories'], 'suggestions' => $suggestions['categories'], 'help' => 'top = featured list, signature = signature tour; the others are regions (gobi, central …)'])
                @include('admin.partials.tags', ['name' => 'activities', 'label' => 'Activities', 'values' => $state['activities'], 'suggestions' => $suggestions['activities']])
                @include('admin.partials.tags', ['name' => 'stays', 'label' => 'Where to stay', 'values' => $state['stays'], 'suggestions' => $suggestions['stays']])
            </section>

            <section class="{{ $card }}">
                <div class="mb-2 flex items-center justify-between">
                    <h3 class="font-semibold">Places</h3>
                    <button type="button" class="rounded-lg border border-slate-300 bg-white px-3 py-1 text-xs font-medium hover:bg-slate-50" @click="addPlace()">+ Place</button>
                </div>
                <div class="space-y-1.5">
                    <template x-for="(place, pi) in places" :key="place.key">
                        <div class="flex items-center gap-1" data-place>
                            <span class="w-5 text-right text-xs text-slate-400" x-text="pi + 1"></span>
                            @foreach ($langs as $l => $ll)
                                <input type="text" :name="`places[${pi}][{{ $l }}]`" x-model="place.{{ $l }}" x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif
                                       :placeholder="'{{ $l }}' === 'en' ? 'Place name (EN)' : (place.en || 'Place name ({{ $ll }})')" lang="{{ $l }}"
                                       class="min-w-0 flex-1 rounded-md border border-slate-300 px-2 py-1 text-sm">
                            @endforeach
                            <button type="button" class="{{ $small }}" @click="movePlace(pi, -1)" :disabled="pi === 0">↑</button>
                            <button type="button" class="{{ $small }}" @click="movePlace(pi, 1)" :disabled="pi === places.length - 1">↓</button>
                            <button type="button" class="rounded-md px-1.5 py-1 text-xs text-red-600 hover:bg-red-50" @click="places.splice(pi, 1)" title="Remove">✕</button>
                        </div>
                    </template>
                    <p x-show="!places.length" class="text-sm text-slate-500">No places yet.</p>
                </div>
            </section>

            <section class="{{ $card }}">
                <h3 class="mb-3 font-semibold">Gallery</h3>
                @include('admin.partials.image-list', ['name' => 'gallery', 'values' => $state['gallery'], 'hero' => $state['hero'], 'heroName' => 'hero_image'])
            </section>
        </div>
    </div>
</form>
@endsection
