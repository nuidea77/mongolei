{{--
    A text input in three languages; only the active language is shown.
    @include('admin.partials.tr-input', ['name' => 'title', 'label' => 'Гарчиг', 'values' => [...], 'type' => 'text|textarea', 'required' => true])
--}}
@php
    $type = $type ?? 'text';
    $dot = str_replace(['[', ']'], ['.', ''], $name);
    $values = is_array($values ?? null) ? $values : [];
@endphp
<div class="space-y-1">
    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
        {{ $label }}
        @if (! empty($required))<span class="text-red-500" title="Англи хэл дээр заавал">*</span>@endif
        <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-slate-500" x-text="lang === 'ko' ? 'KR' : lang.toUpperCase()">EN</span>
    </label>
    @foreach (['en', 'de', 'ko'] as $l)
        @php $err = $errors->first("$dot.$l"); $val = old("$dot.$l", $values[$l] ?? ''); @endphp
        <div x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif>
            @if ($type === 'textarea')
                <textarea name="{{ $name }}[{{ $l }}]" rows="{{ $rows ?? 3 }}" lang="{{ $l }}"
                          placeholder="{{ $l !== 'en' && ($values['en'] ?? '') !== '' ? \Illuminate\Support\Str::limit(strip_tags($values['en']), 120) : ($placeholder ?? '') }}"
                          class="block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 {{ $err ? 'border-red-400 focus:ring-red-200' : 'border-slate-300 focus:border-slate-500 focus:ring-slate-200' }}">{{ $val }}</textarea>
            @else
                <input type="text" name="{{ $name }}[{{ $l }}]" value="{{ $val }}" lang="{{ $l }}"
                       placeholder="{{ $l !== 'en' && ($values['en'] ?? '') !== '' ? strip_tags($values['en']) : ($placeholder ?? '') }}"
                       class="block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 {{ $err ? 'border-red-400 focus:ring-red-200' : 'border-slate-300 focus:border-slate-500 focus:ring-slate-200' }}">
            @endif
            @if ($err)<p class="mt-1 text-xs text-red-600">{{ $err }}</p>@endif
        </div>
    @endforeach
    @if (! empty($help))<p class="text-xs text-slate-500">{{ $help }}</p>@endif
</div>
