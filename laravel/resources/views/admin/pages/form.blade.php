@extends('admin.layouts.app')
@section('title', $page->exists ? 'Хуудас засах' : 'Шинэ хуудас')
@section('content')
@php
    $input = 'block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200';
    $card = 'rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5';
@endphp
<form method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" x-data="i18nForm()" class="space-y-5" novalidate>
    @csrf
    @if ($page->exists) @method('PUT') @endif
    <div class="sticky top-16 z-10 -mx-4 flex flex-wrap items-center gap-3 border-b border-slate-200 bg-slate-100/95 px-4 py-3 backdrop-blur sm:-mx-6 sm:px-6">
        <a href="{{ route('admin.pages.index', ['type' => $page->type]) }}" class="text-sm text-slate-500 hover:text-slate-900">← {{ $labels[$page->type] ?? 'Хуудас' }}</a>
        <h2 class="min-w-0 flex-1 truncate font-semibold">{{ $page->trRaw('title', 'en') ?: 'Шинэ хуудас' }}</h2>
        <div class="ml-auto flex items-center gap-3">
            @include('admin.partials.lang-switch')
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Хадгалах</button>
        </div>
    </div>
    <div class="grid gap-5 xl:grid-cols-3">
        <section class="{{ $card }} space-y-4 xl:col-span-2">
            @include('admin.partials.tr-input', ['name' => 'title', 'label' => 'Гарчиг', 'values' => $page->title, 'required' => true])
            @include('admin.partials.tr-input', ['name' => 'excerpt', 'label' => 'Товч тайлбар', 'values' => $page->excerpt, 'type' => 'textarea', 'rows' => 3])
            @include('admin.partials.tr-editor', ['name' => 'body', 'label' => 'Агуулга', 'values' => $page->body])
        </section>
        <div class="space-y-5">
            <section class="{{ $card }} space-y-3">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Төрөл</label>
                    <select name="type" class="{{ $input }}">
                        @foreach ($labels as $t => $label)
                            <option value="{{ $t }}" @selected(old('type', $page->type) === $t)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Slug (хаяг)</label>
                    <input type="text" name="slug" value="{{ old('slug', $page->slug) }}" placeholder="англи гарчгаас автоматаар" class="{{ $input }} {{ $errors->has('slug') ? 'border-red-400' : '' }}">
                    @error('slug')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Эрэмбэ</label>
                    <input type="number" min="0" name="sort" value="{{ old('sort', $page->sort) }}" class="{{ $input }}">
                    @error('sort')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published)) class="rounded border-slate-300"> Нийтлэгдсэн</label>
                <button type="submit" class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Хадгалах</button>
            </section>
            <section class="{{ $card }}">
                @include('admin.partials.image-field', ['name' => 'hero_image', 'label' => 'Нүүр зураг', 'value' => old('hero_image', $page->hero_image)])
            </section>
        </div>
    </div>
</form>
@endsection
