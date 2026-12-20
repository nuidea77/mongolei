{{-- tag input: @include('admin.partials.tags', ['name' => 'categories', 'label' => '..', 'values' => [], 'suggestions' => []]) --}}
@php $listId = 'tags-'.$name.'-'.\Illuminate\Support\Str::random(4); @endphp
<div x-data="tagInput(@js(array_values($values ?? [])), @js(array_values($suggestions ?? [])))" class="space-y-1" data-tags="{{ $name }}">
    <label class="block text-sm font-medium text-slate-700">{{ $label }}</label>
    <div class="flex min-h-10 flex-wrap items-center gap-1 rounded-lg border border-slate-300 bg-white px-2 py-1.5 shadow-sm focus-within:ring-2 focus-within:ring-slate-200" @click="$refs.input.focus()">
        <template x-for="(tag, i) in tags" :key="tag">
            <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700">
                <span x-text="tag"></span>
                <input type="hidden" name="{{ $name }}[]" :value="tag">
                <button type="button" class="text-slate-400 hover:text-red-600" @click.stop="remove(i)" title="Хасах">✕</button>
            </span>
        </template>
        <input x-ref="input" type="text" x-model="text" list="{{ $listId }}" @keydown="key($event)" @change="if (options.includes(text)) add()" @blur="add()"
               class="min-w-24 flex-1 border-0 p-0.5 text-sm focus:outline-none focus:ring-0" placeholder="нэмэх…">
        {{-- an empty value so the field is sent even with no tags --}}
        <input type="hidden" name="{{ $name }}[]" value="">
    </div>
    <datalist id="{{ $listId }}"><template x-for="o in options" :key="o"><option :value="o"></option></template></datalist>
    @if (! empty($help))<p class="text-xs text-slate-500">{{ $help }}</p>@endif
</div>
