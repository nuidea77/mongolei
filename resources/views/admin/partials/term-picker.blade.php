{{-- pick terms of one list from a dropdown: @include('admin.partials.term-picker', ['type' => 'activity', 'name' => 'activities', 'label' => '..', 'values' => [..]]) --}}
@php
    $terms = \App\Models\Term::list($type);
    $opts = $terms->map(fn ($t) => ['k' => $t->key, 'n' => $t->trRaw('name', 'en'), 'r' => (bool) $t->is_region])->values();
@endphp
<div class="relative" x-data="{ open: false, q: '', sel: @js(array_values(array_intersect($terms->keys()->all(), $values))), opts: @js($opts),
        name(k) { return (this.opts.find((o) => o.k === k) || {}).n || k },
        toggle(k) { this.sel = this.sel.includes(k) ? this.sel.filter((x) => x !== k) : this.opts.map((o) => o.k).filter((x) => x === k || this.sel.includes(x)) },
        shown() { const q = this.q.trim().toLowerCase(); return this.opts.filter((o) => !q || o.n.toLowerCase().includes(q)) } }"
     @click.outside="open = false" @keydown.escape.window="open = false">
    <div class="mb-1.5 flex items-center justify-between text-sm font-medium text-slate-700">
        <span>{{ $label }}</span>
        <a href="{{ route('admin.terms.index', ['type' => $type]) }}" class="text-xs font-normal text-slate-500 hover:text-slate-900" target="_blank">Edit list ↗</a>
    </div>
    <input type="hidden" name="{{ $name }}[]" value="">
    <template x-for="k in sel" :key="k"><input type="hidden" name="{{ $name }}[]" :value="k"></template>

    <button type="button" @click="open = !open; $nextTick(() => open && $refs.q.focus())" :aria-expanded="open"
            class="flex min-h-10 w-full items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-left text-sm shadow-sm transition hover:border-slate-400"
            :class="open && 'border-slate-500 ring-2 ring-slate-200'">
        <span class="flex min-w-0 flex-1 flex-wrap gap-1">
            <template x-for="k in sel" :key="k">
                <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 px-1.5 py-0.5 text-xs font-medium text-amber-800 ring-1 ring-amber-200">
                    <span x-text="name(k)"></span>
                    <span role="button" tabindex="0" class="text-amber-500 hover:text-amber-900" @click.stop="toggle(k)" @keydown.enter.stop.prevent="toggle(k)" aria-label="Remove">✕</span>
                </span>
            </template>
            <span x-show="!sel.length" class="px-1 text-slate-400">Select…</span>
        </span>
        <svg class="size-4 shrink-0 text-slate-400 transition" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
    </button>

    <div x-show="open" x-cloak x-transition.opacity.duration.100ms
         class="absolute inset-x-0 z-30 mt-1 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-lg">
        <div class="border-b border-slate-100 p-2">
            <input type="search" x-ref="q" x-model="q" placeholder="Search…" class="block w-full rounded-md border border-slate-200 px-2 py-1.5 text-sm" @keydown.enter.prevent>
        </div>
        <ul class="max-h-64 overflow-y-auto py-1" role="listbox" aria-multiselectable="true">
            <template x-for="o in shown()" :key="o.k">
                <li role="option" :aria-selected="sel.includes(o.k)" @click="toggle(o.k)"
                    class="flex cursor-pointer items-center gap-2 px-3 py-1.5 text-sm hover:bg-slate-50" :class="sel.includes(o.k) && 'font-medium text-slate-900'">
                    <span class="grid size-4 shrink-0 place-items-center rounded border" :class="sel.includes(o.k) ? 'border-amber-500 bg-amber-500 text-white' : 'border-slate-300'">
                        <svg x-show="sel.includes(o.k)" class="size-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <span class="flex-1" x-text="o.n"></span>
                    <span x-show="o.r" class="text-[10px] text-sky-600">region</span>
                </li>
            </template>
            <li x-show="!shown().length" class="px-3 py-2 text-sm text-slate-400">{{ $terms->count() ? 'No match' : 'The list is empty' }}</li>
        </ul>
        <a href="{{ route('admin.terms.create', ['type' => $type]) }}" target="_blank" class="block border-t border-slate-100 px-3 py-2 text-xs text-slate-500 hover:bg-slate-50 hover:text-slate-900">+ Add a new one to the list ↗</a>
    </div>
    @if (! empty($help))<p class="mt-1.5 text-xs text-slate-500">{{ $help }}</p>@endif
</div>
