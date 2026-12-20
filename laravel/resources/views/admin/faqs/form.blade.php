@extends('admin.layouts.app')
@section('title', $faq->exists ? 'Асуулт засах' : 'Шинэ асуулт')
@section('content')
@php $card = 'rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5'; @endphp
<form method="POST" action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" x-data="i18nForm()" class="space-y-5" novalidate>
    @csrf
    @if ($faq->exists) @method('PUT') @endif
    <div class="sticky top-16 z-10 -mx-4 flex flex-wrap items-center gap-3 border-b border-slate-200 bg-slate-100/95 px-4 py-3 backdrop-blur sm:-mx-6 sm:px-6">
        <a href="{{ route('admin.faqs.index') }}" class="text-sm text-slate-500 hover:text-slate-900">← Түгээмэл асуулт</a>
        <h2 class="min-w-0 flex-1 truncate font-semibold">{{ $faq->trRaw('question', 'en') ?: 'Шинэ асуулт' }}</h2>
        <div class="ml-auto flex items-center gap-3">
            @include('admin.partials.lang-switch')
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Хадгалах</button>
        </div>
    </div>
    <section class="{{ $card }} space-y-4">
        <div class="grid gap-4 md:grid-cols-[1fr_8rem]">
            <div>
                @include('admin.partials.tr-input', ['name' => 'group', 'label' => 'Бүлэг', 'values' => $faq->group, 'required' => true])
                @if (count($groups))
                    <div class="mt-1 flex flex-wrap gap-1 text-xs" x-data>
                        <span class="text-slate-500">Бүлэг сонгох:</span>
                        @foreach ($groups as $g)
                            <button type="button" class="rounded bg-slate-100 px-2 py-0.5 hover:bg-slate-200"
                                    @click="Object.entries(@js($g)).forEach(([l, v]) => { const el = $root.closest('form').querySelector(`[name='group[${l}]']`); if (el) { el.value = v; el.dispatchEvent(new Event('input', { bubbles: true })); } })">{{ $g['en'] ?? '' }}</button>
                        @endforeach
                    </div>
                @endif
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Эрэмбэ</label>
                <input type="number" min="0" name="sort" value="{{ old('sort', $faq->sort) }}" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm">
            </div>
        </div>
        @include('admin.partials.tr-input', ['name' => 'question', 'label' => 'Асуулт', 'values' => $faq->question, 'required' => true])
        @include('admin.partials.tr-editor', ['name' => 'answer', 'label' => 'Хариулт', 'values' => $faq->answer, 'required' => true, 'small' => true])
    </section>
</form>
@endsection
