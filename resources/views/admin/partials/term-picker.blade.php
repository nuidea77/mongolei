{{-- pick terms of one list: @include('admin.partials.term-picker', ['type' => 'activity', 'name' => 'activities', 'label' => '..', 'values' => [..]]) --}}
@php($terms = \App\Models\Term::list($type))
<fieldset>
    <legend class="mb-1.5 flex w-full items-center justify-between text-sm font-medium text-slate-700">
        <span>{{ $label }}</span>
        <a href="{{ route('admin.terms.index', ['type' => $type]) }}" class="text-xs font-normal text-slate-500 hover:text-slate-900" target="_blank">Edit list ↗</a>
    </legend>
    <input type="hidden" name="{{ $name }}[]" value="">
    <div class="flex flex-wrap gap-1.5">
        @forelse ($terms as $k => $t)
            <label class="cursor-pointer">
                <input type="checkbox" name="{{ $name }}[]" value="{{ $k }}" @checked(in_array($k, $values, true)) class="peer sr-only">
                <span class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-2.5 py-1 text-xs text-slate-600 transition hover:border-slate-400 peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:font-medium peer-checked:text-amber-800 peer-focus-visible:ring-2 peer-focus-visible:ring-amber-300">
                    {{ $t->trRaw('name', 'en') }}@if ($t->is_region)<span class="text-[10px] text-sky-600">region</span>@endif
                </span>
            </label>
        @empty
            <p class="text-xs text-slate-500">The list is empty: <a class="underline" href="{{ route('admin.terms.create', ['type' => $type]) }}">add one</a>.</p>
        @endforelse
    </div>
    @if (! empty($help))<p class="mt-1.5 text-xs text-slate-500">{{ $help }}</p>@endif
</fieldset>
