@extends('admin.layouts.app')
@section('title', $tour->exists ? 'Аялал засах' : 'Шинэ аялал')
@section('content')
@php
    $input = 'block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200';
    $card = 'rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5';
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
    <div class="sticky top-16 z-10 -mx-4 flex flex-wrap items-center gap-3 border-b border-slate-200 bg-slate-100/95 px-4 py-3 backdrop-blur sm:-mx-6 sm:px-6">
        <a href="{{ route('admin.tours.index') }}" class="text-sm text-slate-500 hover:text-slate-900">← Аялал</a>
        <h2 class="min-w-0 flex-1 truncate font-semibold text-slate-900" x-text="titleEn || 'Шинэ аялал'">{{ $tour->trRaw('title', 'en') ?: 'Шинэ аялал' }}</h2>
        @if ($tour->exists && $tour->is_published)
            <a href="{{ lroute('tours.show', $tour->slug, 'en') }}" target="_blank" rel="noopener" class="hidden text-sm text-slate-500 hover:text-slate-900 sm:inline">Сайтад харах ↗</a>
        @endif
        <div class="ml-auto flex items-center gap-3">
            @include('admin.partials.lang-switch')
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Хадгалах</button>
        </div>
    </div>

    <div class="grid gap-5 xl:grid-cols-3">
        <div class="space-y-5 xl:col-span-2">
            <section class="{{ $card }} space-y-4">
                @include('admin.partials.tr-input', ['name' => 'title', 'label' => 'Гарчиг', 'values' => $tour->title, 'required' => true])
                @include('admin.partials.tr-input', ['name' => 'summary', 'label' => 'Товч тайлбар (карт, хайлтын тайлбар)', 'values' => $tour->summary, 'type' => 'textarea', 'rows' => 3])
                @include('admin.partials.tr-editor', ['name' => 'overview', 'label' => 'Танилцуулга (хөтөлбөрийн өмнө)', 'values' => $tour->overview])
            </section>

            {{-- itinerary --}}
            <section class="{{ $card }}">
                <div class="mb-3 flex flex-wrap items-center gap-2">
                    <h3 class="font-semibold">Хөтөлбөр (өдрүүд)</h3>
                    <span class="text-xs text-slate-500" x-text="days.length + ' өдөр'"></span>
                    <div class="ml-auto flex gap-2">
                        <button type="button" class="{{ $small }}" @click="renumberDays()" title="1, 2, 3 … гэж дугаарлах">Дахин дугаарлах</button>
                        <button type="button" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium hover:bg-slate-50" @click="addDay()">+ Өдөр нэмэх</button>
                    </div>
                </div>
                @error('itinerary.*')<p class="mb-2 text-xs text-red-600">{{ $message }}</p>@enderror
                <div class="space-y-3">
                    <template x-for="(day, i) in days" :key="day.key">
                        <div class="rounded-lg border border-slate-200 bg-slate-50/60 p-3" data-day>
                            <div class="mb-2 flex flex-wrap items-center gap-2">
                                <label class="text-xs font-medium text-slate-500">Өдөр</label>
                                <input type="text" :name="`itinerary[${i}][label]`" x-model="day.label" maxlength="20" placeholder="1 эсвэл 2-3"
                                       class="w-20 rounded-md border border-slate-300 px-2 py-1 text-sm font-semibold">
                                <div class="min-w-0 flex-1">
                                    @foreach ($langs as $l => $ll)
                                        <input type="text" :name="`itinerary[${i}][title][{{ $l }}]`" x-model="day.title.{{ $l }}" x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif
                                               placeholder="Өдрийн гарчиг ({{ $ll }})" lang="{{ $l }}" class="w-full rounded-md border border-slate-300 px-2 py-1 text-sm">
                                    @endforeach
                                </div>
                                <div class="flex items-center">
                                    <button type="button" class="{{ $small }}" @click="moveDay(i, -1)" :disabled="i === 0" title="Дээш">↑</button>
                                    <button type="button" class="{{ $small }}" @click="moveDay(i, 1)" :disabled="i === days.length - 1" title="Доош">↓</button>
                                    <button type="button" class="rounded-md px-2 py-1 text-xs font-medium text-red-600 hover:bg-red-50" @click="removeDay(i)">Устгах</button>
                                </div>
                            </div>
                            @foreach ($langs as $l => $ll)
                                <div x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif>
                                    @include('admin.partials.editor', ['nameExpr' => "`itinerary[\${i}][body][$l]`", 'model' => "day.body.$l", 'locale' => $l, 'small' => true])
                                </div>
                            @endforeach
                        </div>
                    </template>
                    <p x-show="!days.length" class="rounded-lg border border-dashed border-slate-300 py-6 text-center text-sm text-slate-500">Хөтөлбөр хоосон байна.</p>
                </div>
                <button type="button" x-show="days.length > 2" class="mt-3 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium hover:bg-slate-50" @click="addDay()">+ Өдөр нэмэх</button>
            </section>

            <section class="{{ $card }}">
                @include('admin.partials.tr-editor', ['name' => 'details', 'label' => 'Дэлгэрэнгүй (хөтөлбөрийн дараа: үнэд багтсан, багтаагүй …)', 'values' => $tour->details])
            </section>

            {{-- price table --}}
            <section class="{{ $card }}">
                <div class="mb-3 flex flex-wrap items-center gap-3">
                    <h3 class="font-semibold">Үнийн хүснэгт</h3>
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="price_enabled" value="1" x-model="price.enabled" class="rounded border-slate-300"> Хүснэгт харуулах</label>
                    <span class="text-xs text-slate-500">Бүлгийн хэмжээ × тав тухын түвшин. Сонгосон хэлний утгыг засна.</span>
                </div>
                <div x-show="price.enabled" x-cloak class="space-y-3" :data-tr-ignore="!price.enabled">
                    <div class="max-w-md">
                        <label class="mb-1 block text-xs font-medium text-slate-600">Хүснэгтийн гарчиг</label>
                        @foreach ($langs as $l => $ll)
                            <input type="text" name="price_options[title][{{ $l }}]" x-model="price.title.{{ $l }}" x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif
                                   placeholder="Price per person ({{ $ll }})" class="{{ $input }}">
                        @endforeach
                    </div>
                    <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="min-w-full text-sm">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-2 py-2 text-left text-xs font-medium text-slate-500">Түвшин \ Хүний тоо</th>
                                    <template x-for="(size, si) in price.sizes" :key="size.key">
                                        <th class="min-w-28 px-2 py-2 align-top">
                                            <div class="flex items-center gap-1">
                                                <input type="number" min="1" :name="`price_options[sizes][${si}][n]`" x-model="size.n" class="w-14 rounded border border-slate-300 px-1.5 py-1 text-xs" title="Хүний тоо">
                                                <button type="button" class="ml-auto text-xs text-slate-400 hover:text-red-600" @click="removeSize(si)" title="Багана устгах">✕</button>
                                            </div>
                                            @foreach ($langs as $l => $ll)
                                                <input type="text" :name="`price_options[sizes][${si}][label][{{ $l }}]`" x-model="size.label.{{ $l }}" x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif
                                                       placeholder="Нэр ({{ $ll }})" class="mt-1 w-full rounded border border-slate-300 px-1.5 py-1 text-xs font-normal">
                                            @endforeach
                                        </th>
                                    </template>
                                    <th class="px-2 py-2"><button type="button" class="whitespace-nowrap rounded-md border border-slate-300 bg-white px-2 py-1 text-xs hover:bg-slate-50" @click="addSize()">+ Багана</button></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="(level, li) in price.levels" :key="level.key">
                                    <tr>
                                        <td class="min-w-44 px-2 py-2 align-top">
                                            @foreach ($langs as $l => $ll)
                                                <input type="text" :name="`price_options[levels][${li}][name][{{ $l }}]`" x-model="level.name.{{ $l }}" x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif
                                                       placeholder="Түвшний нэр ({{ $ll }})" class="w-full rounded border border-slate-300 px-1.5 py-1 text-xs font-medium">
                                            @endforeach
                                            <div class="mt-1 flex gap-1">
                                                <button type="button" class="{{ $small }}" @click="moveLevel(li, -1)" :disabled="li === 0">↑</button>
                                                <button type="button" class="{{ $small }}" @click="moveLevel(li, 1)" :disabled="li === price.levels.length - 1">↓</button>
                                                <button type="button" class="rounded-md px-2 py-1 text-xs text-red-600 hover:bg-red-50" @click="removeLevel(li)">Устгах</button>
                                            </div>
                                        </td>
                                        <template x-for="(cell, ci) in level.prices" :key="ci">
                                            <td class="px-2 py-2 align-top">
                                                @foreach ($langs as $l => $ll)
                                                    <input type="text" :name="`price_options[levels][${li}][prices][${ci}][{{ $l }}]`" x-model="cell.{{ $l }}" x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif
                                                           placeholder="€" class="w-full rounded border border-slate-300 px-1.5 py-1 text-xs">
                                                @endforeach
                                            </td>
                                        </template>
                                        <td></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium hover:bg-slate-50" @click="addLevel()">+ Түвшин нэмэх</button>
                        <button type="button" class="rounded-lg px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-100" @click="copyPrices()" title="Хоосон DE / KR нүдэнд англи үнийг хуулна">EN үнийг DE/KR руу хуулах</button>
                    </div>
                </div>
            </section>
        </div>

        {{-- side column --}}
        <div class="space-y-5">
            <section class="{{ $card }} space-y-3">
                <h3 class="font-semibold">Нийтлэх</h3>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $tour->is_published)) class="rounded border-slate-300"> Сайтад нийтлэгдсэн</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $tour->is_popular)) class="rounded border-slate-300"> Онцлох аялал (нүүр хуудсанд)</label>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Slug (хаяг)</label>
                    <input type="text" name="slug" value="{{ old('slug', $tour->slug) }}" :placeholder="slugify(titleEn) || 'англи гарчгаас автоматаар'" class="{{ $input }} {{ $errors->has('slug') ? 'border-red-400' : '' }}">
                    @error('slug')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-slate-500">Хоосон орхивол англи гарчгаас үүснэ.</p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    @foreach (['days' => 'Өдөр', 'nights' => 'Шөнө', 'price_from' => 'Үнэ (€, -аас)', 'sort' => 'Эрэмбэ'] as $f => $label)
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
                            <input type="number" min="0" name="{{ $f }}" value="{{ old($f, $tour->{$f}) }}" class="{{ $input }} {{ $errors->has($f) ? 'border-red-400' : '' }}">
                            @error($f)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Хадгалах</button>
            </section>

            <section class="{{ $card }} space-y-3">
                <h3 class="font-semibold">Ангилал</h3>
                @include('admin.partials.tags', ['name' => 'categories', 'label' => 'Бүс / ангилал', 'values' => $state['categories'], 'suggestions' => $suggestions['categories'], 'help' => 'top = онцлох жагсаалт, signature = онцгой аялал; бусад нь бүс нутаг (gobi, central …)'])
                @include('admin.partials.tags', ['name' => 'activities', 'label' => 'Үйл ажиллагаа', 'values' => $state['activities'], 'suggestions' => $suggestions['activities']])
                @include('admin.partials.tags', ['name' => 'stays', 'label' => 'Байрлах газар', 'values' => $state['stays'], 'suggestions' => $suggestions['stays']])
            </section>

            <section class="{{ $card }}">
                <div class="mb-2 flex items-center justify-between">
                    <h3 class="font-semibold">Очих газрууд</h3>
                    <button type="button" class="rounded-lg border border-slate-300 bg-white px-3 py-1 text-xs font-medium hover:bg-slate-50" @click="addPlace()">+ Газар</button>
                </div>
                <div class="space-y-1.5">
                    <template x-for="(place, pi) in places" :key="place.key">
                        <div class="flex items-center gap-1" data-place>
                            <span class="w-5 text-right text-xs text-slate-400" x-text="pi + 1"></span>
                            @foreach ($langs as $l => $ll)
                                <input type="text" :name="`places[${pi}][{{ $l }}]`" x-model="place.{{ $l }}" x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif
                                       :placeholder="'{{ $l }}' === 'en' ? 'Газрын нэр (EN)' : (place.en || 'Газрын нэр ({{ $ll }})')" lang="{{ $l }}"
                                       class="min-w-0 flex-1 rounded-md border border-slate-300 px-2 py-1 text-sm">
                            @endforeach
                            <button type="button" class="{{ $small }}" @click="movePlace(pi, -1)" :disabled="pi === 0">↑</button>
                            <button type="button" class="{{ $small }}" @click="movePlace(pi, 1)" :disabled="pi === places.length - 1">↓</button>
                            <button type="button" class="rounded-md px-1.5 py-1 text-xs text-red-600 hover:bg-red-50" @click="places.splice(pi, 1)" title="Хасах">✕</button>
                        </div>
                    </template>
                    <p x-show="!places.length" class="text-sm text-slate-500">Газар нэмээгүй байна.</p>
                </div>
            </section>

            <section class="{{ $card }}">
                <h3 class="mb-3 font-semibold">Зургийн цомог</h3>
                @include('admin.partials.image-list', ['name' => 'gallery', 'values' => $state['gallery'], 'hero' => $state['hero'], 'heroName' => 'hero_image'])
            </section>
        </div>
    </div>
</form>
@endsection
