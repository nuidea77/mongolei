@extends('admin.layouts.app')
@section('title', 'Settings')
@section('content')
@php
    $input = 'block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200';
    $card = 'rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5';
    $langs = ['en' => 'EN', 'de' => 'DE', 'ko' => 'KR'];
@endphp
<form method="POST" action="{{ route('admin.settings.update') }}" x-data="settingsForm(@js($gallery))" class="space-y-5" novalidate>
    @csrf @method('PUT')
    <div class="sticky top-16 z-10 -mx-4 -mt-4 flex flex-wrap items-center gap-3 border-b border-slate-200/80 bg-slate-50/90 px-4 py-3 backdrop-blur sm:-mx-6 sm:-mt-6 sm:px-6 lg:-mx-8 lg:-mt-8 lg:px-8">
        <h2 class="flex-1 font-semibold">Site settings</h2>
        <div class="ml-auto flex items-center gap-3">
            @include('admin.partials.lang-switch')
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">Save</button>
        </div>
    </div>

    <div class="grid gap-5 lg:grid-cols-2">
        <section class="{{ $card }} space-y-3">
            <h3 class="font-semibold">Contact</h3>
            @foreach (['phone' => 'Phone', 'whatsapp' => 'WhatsApp', 'email' => 'Email'] as $f => $label)
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
                    <input type="{{ $f === 'email' ? 'email' : 'text' }}" name="contact[{{ $f }}]" value="{{ old("contact.$f", $s["contact.$f"] ?? '') }}" class="{{ $input }} {{ $errors->has("contact.$f") ? 'border-red-400' : '' }}">
                    @error("contact.$f")<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            @endforeach
            @include('admin.partials.tr-input', ['name' => 'contact[address]', 'label' => 'Address', 'values' => $address, 'type' => 'textarea', 'rows' => 2])
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Map link (Google Maps embed URL)</label>
                <input type="text" name="contact[map]" value="{{ old('contact.map', $s['contact.map'] ?? '') }}" class="{{ $input }}">
            </div>
        </section>

        <section class="{{ $card }} space-y-3">
            <h3 class="font-semibold">Social networks</h3>
            @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'messenger' => 'Messenger'] as $f => $label)
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
                    <input type="text" name="social[{{ $f }}]" value="{{ old("social.$f", $s["social.$f"] ?? '') }}" placeholder="https://" class="{{ $input }}">
                </div>
            @endforeach
        </section>
    </div>

    <section class="{{ $card }} space-y-4">
        <h3 class="font-semibold">Home page — hero</h3>
        @include('admin.partials.tr-input', ['name' => 'home[hero_title]', 'label' => 'Title', 'values' => $heroTitle, 'help' => 'Put the highlighted word inside <em>...</em>. Example: The land of the <em>endless</em> sky.'])
        @include('admin.partials.tr-input', ['name' => 'home[hero_text]', 'label' => 'Text', 'values' => $heroText, 'type' => 'textarea', 'rows' => 3])
        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Hero slideshow images</label>
            @include('admin.partials.image-list', ['name' => 'home[hero_images]', 'values' => $heroImages])
        </div>
        <div class="max-w-lg">
            @include('admin.partials.image-field', ['name' => 'home[split_image]', 'label' => 'Image of the two-column section', 'value' => old('home.split_image', $s['home.split_image'] ?? '')])
        </div>
    </section>

    <section class="{{ $card }}">
        <h3 class="mb-3 font-semibold">Seasons</h3>
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($seasons as $i => $row)
                <div class="space-y-3 rounded-lg border border-slate-200 p-3" data-season="{{ $row['slug'] }}">
                    <div class="font-medium">{{ $row['label'] }} <span class="text-xs text-slate-400">({{ $row['slug'] }})</span></div>
                    <input type="hidden" name="home[seasons][{{ $i }}][slug]" value="{{ $row['slug'] }}">
                    @include('admin.partials.image-field', ['name' => "home[seasons][$i][image]", 'label' => 'Image', 'value' => $row['image']])
                    @include('admin.partials.tr-input', ['name' => "home[seasons][$i][months]", 'label' => 'Months', 'values' => $row['months']])
                    @include('admin.partials.tr-input', ['name' => "home[seasons][$i][text]", 'label' => 'Text', 'values' => $row['text'], 'type' => 'textarea', 'rows' => 2])
                </div>
            @endforeach
        </div>
    </section>

    <section class="{{ $card }}">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="font-semibold">Home page gallery</h3>
            <button type="button" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium hover:bg-slate-50" @click="addGallery()">+ Add image</button>
        </div>
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
            <template x-for="(g, gi) in gallery" :key="g.key">
                <div class="space-y-2 rounded-lg border border-slate-200 p-3" data-home-gallery>
                    <div x-data="imageField(g.image)" x-effect="g.image = path">
                        <div class="flex gap-2">
                            <div class="size-20 shrink-0 overflow-hidden rounded-md bg-slate-100">
                                <template x-if="path"><img :src="src(path)" alt="" class="size-full object-cover"></template>
                            </div>
                            <div class="min-w-0 flex-1 space-y-1">
                                <input type="text" :name="`home[gallery][${gi}][image]`" x-model="path" placeholder="Image address" class="block w-full rounded border border-slate-300 px-2 py-1 text-xs">
                                <label class="inline-block cursor-pointer rounded border border-slate-300 bg-white px-2 py-1 text-xs hover:bg-slate-50">
                                    <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden" @change="upload($event)">
                                    <span x-text="uploading ? 'Uploading…' : 'Upload image'"></span>
                                </label>
                                <p x-show="error" x-text="error" class="text-xs text-red-600"></p>
                            </div>
                        </div>
                    </div>
                    @foreach ($langs as $l => $ll)
                        <input type="text" :name="`home[gallery][${gi}][caption][{{ $l }}]`" x-model="g.caption.{{ $l }}" x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif
                               placeholder="Caption ({{ $ll }})" class="block w-full rounded border border-slate-300 px-2 py-1 text-sm">
                    @endforeach
                    <div class="flex justify-end gap-1 text-xs">
                        <button type="button" class="rounded px-2 py-1 hover:bg-slate-100" @click="moveGallery(gi, -1)">←</button>
                        <button type="button" class="rounded px-2 py-1 hover:bg-slate-100" @click="moveGallery(gi, 1)">→</button>
                        <button type="button" class="rounded px-2 py-1 text-red-600 hover:bg-red-50" @click="gallery.splice(gi, 1)">Delete</button>
                    </div>
                </div>
            </template>
        </div>
    </section>

    <div class="flex justify-end">
        <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">Save</button>
    </div>
</form>
@endsection
