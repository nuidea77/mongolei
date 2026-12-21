@extends('admin.layouts.app')
@section('title', \App\Models\Term::TYPES[$term->type][0])
@section('content')
@php
    $kind = \App\Models\Term::TYPES[$term->type][0];
    $card = 'rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5';
    $input = 'block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm';
    $ico = config('site.icons');
@endphp
<form method="POST" action="{{ $term->exists ? route('admin.terms.update', $term) : route('admin.terms.store') }}" class="max-w-3xl space-y-5" novalidate x-data="{ icon: @js(old('icon', $term->icon)) }">
    @csrf
    @if ($term->exists) @method('PUT') @else <input type="hidden" name="type" value="{{ $term->type }}"> @endif
    <div class="sticky top-16 z-10 -mx-4 -mt-4 flex flex-wrap items-center gap-3 border-b border-slate-200/80 bg-slate-50/90 px-4 py-3 backdrop-blur sm:-mx-6 sm:-mt-6 sm:px-6 lg:-mx-8 lg:-mt-8 lg:px-8">
        <a href="{{ route('admin.terms.index', ['type' => $term->type]) }}" class="text-sm text-slate-500 hover:text-slate-900">← {{ $kind }}</a>
        <h2 class="min-w-0 flex-1 truncate font-semibold">{{ $term->trRaw('name', 'en') ?: 'New' }}</h2>
        <button type="submit" class="ml-auto rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">Save</button>
    </div>

    <section class="{{ $card }} space-y-4">
        <h3 class="font-semibold">Name</h3>
        <div class="grid gap-3 sm:grid-cols-3">
            @foreach (['en' => 'English', 'de' => 'German', 'ko' => 'Korean'] as $l => $ll)
                <label class="block">
                    <span class="mb-1 block text-xs font-medium text-slate-600">{{ $ll }}@if ($l === 'en') <span class="text-red-500">*</span>@endif</span>
                    <input type="text" name="name[{{ $l }}]" value="{{ old('name.'.$l, $term->trRaw('name', $l)) }}" @if ($l === 'en') required @endif class="{{ $input }} {{ $errors->has('name.'.$l) ? 'border-red-400' : '' }}">
                    @error('name.'.$l)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </label>
            @endforeach
        </div>
        <div class="grid gap-3 sm:grid-cols-3">
            <label class="block sm:col-span-2">
                <span class="mb-1 block text-xs font-medium text-slate-600">Key</span>
                @if ($term->exists)
                    <input type="text" value="{{ $term->key }}" disabled class="{{ $input }} bg-slate-50 font-mono text-slate-500">
                    <span class="mt-1 block text-xs text-slate-500">Tours store this key, so it does not change.</span>
                @else
                    <input type="text" name="key" value="{{ old('key') }}" placeholder="made from the English name" class="{{ $input }} font-mono {{ $errors->has('key') ? 'border-red-400' : '' }}">
                    @error('key')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    <span class="mt-1 block text-xs text-slate-500">Small letters, numbers and “-”. Left empty, it is made from the English name.</span>
                @endif
            </label>
            <label class="block">
                <span class="mb-1 block text-xs font-medium text-slate-600">Order</span>
                <input type="number" min="0" name="sort" value="{{ old('sort', $term->sort) }}" class="{{ $input }}">
            </label>
        </div>
    </section>

    @if ($term->type === 'category')
        <section class="{{ $card }} space-y-4">
            <label class="flex items-start gap-3 text-sm">
                <input type="checkbox" name="is_region" value="1" @checked(old('is_region', $term->is_region)) class="mt-0.5 rounded border-slate-300">
                <span><b class="font-medium">Region of Mongolia</b><span class="block text-xs text-slate-500">Shown in the Destinations menu (with the photo below) and on the home page.</span></span>
            </label>
            @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Photo (Destinations menu)', 'value' => old('image', $term->image)])
        </section>
    @elseif ($term->type === 'activity')
        <section class="{{ $card }}">
            <h3 class="mb-3 font-semibold">Icon</h3>
            <input type="hidden" name="icon" :value="icon">
            <div class="flex flex-wrap gap-2">
                @foreach ($icons as $i)
                    <button type="button" @click="icon = @js($i)" :aria-pressed="icon === @js($i)" title="{{ $i }}"
                            class="grid size-11 place-items-center rounded-lg border text-slate-600 transition [&>svg]:size-6"
                            :class="icon === @js($i) ? 'border-amber-500 bg-amber-50 text-amber-700 ring-2 ring-amber-200' : 'border-slate-200 hover:border-slate-400'">{!! $ico[$i] !!}</button>
                @endforeach
            </div>
        </section>
    @else
        <section class="{{ $card }}">
            <label class="block">
                <span class="mb-1 block text-sm font-medium text-slate-700">“Where to stay” page</span>
                <select name="page" class="{{ $input }} {{ $errors->has('page') ? 'border-red-400' : '' }}">
                    <option value="">— none —</option>
                    @foreach ($stayPages as $p)
                        <option value="{{ $p->slug }}" @selected(old('page', $term->page) === $p->slug)>{{ $p->trRaw('title', 'en') }} (/stay/{{ $p->slug }})</option>
                    @endforeach
                </select>
                @error('page')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                <span class="mt-1 block text-xs text-slate-500">A tour with this kind of stay links to that page. New pages are added under Pages → Where to stay.</span>
            </label>
        </section>
    @endif
</form>
@endsection
