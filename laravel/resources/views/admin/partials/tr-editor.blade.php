{{-- the rich text editor in three languages: @include('admin.partials.tr-editor', ['name' => 'overview', 'label' => '...', 'values' => [...]]) --}}
@php
    $dot = str_replace(['[', ']'], ['.', ''], $name);
    $values = is_array($values ?? null) ? $values : [];
@endphp
<div class="space-y-1">
    <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
        {{ $label }}
        @if (! empty($required))<span class="text-red-500">*</span>@endif
        <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-slate-500" x-text="lang === 'ko' ? 'KR' : lang.toUpperCase()">EN</span>
    </label>
    @foreach (['en', 'de', 'ko'] as $l)
        <div x-show="lang === '{{ $l }}'" @if ($l !== 'en') x-cloak @endif>
            @include('admin.partials.editor', ['name' => "{$name}[{$l}]", 'value' => old("$dot.$l", $values[$l] ?? ''), 'locale' => $l, 'small' => $small ?? false])
            @error("$dot.$l")<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    @endforeach
</div>
