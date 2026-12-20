{{--
    Rich text editor (resources/js/admin/editor.js).
    Static:  ['name' => 'body[en]', 'value' => '<p>..</p>']
    In an x-for: ['nameExpr' => "`itinerary[${i}][body][en]`", 'model' => 'day.body.en']
--}}
@php
    $btn = 'inline-flex h-8 min-w-8 items-center justify-center rounded px-1.5 text-sm text-slate-700 hover:bg-slate-200 disabled:opacity-40';
    $tools = [
        ['cmd("bold")', 'bold', '<b>B</b>', 'Тод (Ctrl+B)'],
        ['cmd("italic")', 'italic', '<i class="font-serif">I</i>', 'Налуу (Ctrl+I)'],
        ['block("h2")', 'h2', 'H2', 'Гарчиг 2'],
        ['block("h3")', 'h3', 'H3', 'Гарчиг 3'],
        ['block("p")', 'p', '¶', 'Энгийн догол мөр'],
        ['cmd("insertUnorderedList")', 'ul', '<svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/></svg>', 'Цэгтэй жагсаалт'],
        ['cmd("insertOrderedList")', 'ol', '<svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 6h10M10 12h10M10 18h10M4 4v4M3 16h2l-2 3h2"/></svg>', 'Дугаартай жагсаалт'],
        ['block("blockquote")', 'blockquote', '❝', 'Ишлэл'],
    ];
@endphp
<div x-data="editor()" class="overflow-hidden rounded-lg border border-slate-300 bg-white shadow-sm focus-within:border-slate-500 focus-within:ring-2 focus-within:ring-slate-200" data-editor>
    <div class="relative flex flex-wrap items-center gap-0.5 border-b border-slate-200 bg-slate-50 px-1.5 py-1" @mousedown="if ($event.target.closest('button')) $event.preventDefault()">
        @foreach ($tools as [$action, $state, $icon, $title])
            <button type="button" class="{{ $btn }}" :class="active.{{ $state }} && 'bg-slate-300'" @click="{{ $action }}" :disabled="source" title="{{ $title }}">{!! $icon !!}</button>
        @endforeach
        <span class="mx-1 h-5 w-px bg-slate-300"></span>
        <button type="button" class="{{ $btn }}" @click="openLink()" :disabled="source" title="Холбоос оруулах (Ctrl+K)">
            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 14a5 5 0 007 0l3-3a5 5 0 00-7-7l-1 1M14 10a5 5 0 00-7 0l-3 3a5 5 0 007 7l1-1"/></svg>
        </button>
        <button type="button" class="{{ $btn }}" @click="unlink()" :disabled="source" title="Холбоос арилгах">
            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 14a5 5 0 007 0l3-3a5 5 0 00-7-7l-1 1M14 10a5 5 0 00-7 0l-3 3a5 5 0 007 7l1-1M4 4l16 16"/></svg>
        </button>
        <button type="button" class="{{ $btn }}" @click="openImage()" :disabled="source || uploading" title="Зураг оруулах">
            <svg x-show="!uploading" class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 5h16v14H4zM4 16l5-5 4 4 2-2 5 5M15 9h.01"/></svg>
            <span x-show="uploading" x-cloak class="text-xs">…</span>
        </button>
        <span class="mx-1 h-5 w-px bg-slate-300"></span>
        <button type="button" class="{{ $btn }}" @click="cmd('undo')" :disabled="source" title="Буцаах (Ctrl+Z)">↶</button>
        <button type="button" class="{{ $btn }}" @click="cmd('redo')" :disabled="source" title="Дахин хийх (Ctrl+Y)">↷</button>
        <button type="button" class="{{ $btn }}" @click="clear()" :disabled="source" title="Хэлбэржүүлэлт арилгах">
            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 4h12M12 4l-4 16M4 20l16-16"/></svg>
        </button>
        <button type="button" class="{{ $btn }} ml-auto font-mono text-xs" :class="source && 'bg-slate-800 text-white hover:bg-slate-700'" @click="toggleSource()" title="HTML код харах / засах">&lt;/&gt;</button>

        {{-- link popover --}}
        <div x-show="linkOpen" x-cloak @click.outside="linkOpen = false" @keydown.escape.stop="linkOpen = false"
             class="absolute left-1 top-full z-20 mt-1 w-80 max-w-[90vw] space-y-2 rounded-lg border border-slate-200 bg-white p-3 shadow-lg">
            <label class="block text-xs font-medium text-slate-600">Холбоосын хаяг</label>
            <input type="text" x-ref="linkInput" x-model="linkUrl" @keydown.enter.prevent="applyLink()" class="block w-full rounded border border-slate-300 px-2 py-1 text-sm">
            <label class="flex items-center gap-2 text-xs text-slate-600"><input type="checkbox" x-model="linkBlank"> Шинэ цонхонд нээх</label>
            <div class="flex justify-end gap-2">
                <button type="button" class="rounded px-2 py-1 text-xs text-slate-600 hover:bg-slate-100" @click="linkOpen = false">Болих</button>
                <button type="button" class="rounded bg-slate-900 px-3 py-1 text-xs font-medium text-white" @click="applyLink()">Оруулах</button>
            </div>
        </div>
        {{-- image popover --}}
        <div x-show="imageOpen" x-cloak @click.outside="imageOpen = false" @keydown.escape.stop="imageOpen = false"
             class="absolute left-1 top-full z-20 mt-1 w-80 max-w-[90vw] space-y-2 rounded-lg border border-slate-200 bg-white p-3 shadow-lg">
            <label class="block cursor-pointer rounded border border-dashed border-slate-300 px-3 py-3 text-center text-xs text-slate-600 hover:bg-slate-50">
                <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden" @change="upload($event)">
                Компьютерээс зураг хуулах
            </label>
            <div class="text-center text-[11px] text-slate-400">эсвэл хаягаар</div>
            <input type="text" x-model="imageUrl" placeholder="https://... эсвэл /storage/uploads/..." @keydown.enter.prevent="insertImage(imageUrl)" class="block w-full rounded border border-slate-300 px-2 py-1 text-sm">
            <input type="text" x-model="imageAlt" placeholder="Тайлбар (alt)" class="block w-full rounded border border-slate-300 px-2 py-1 text-sm">
            <div class="flex justify-end gap-2">
                <button type="button" class="rounded px-2 py-1 text-xs text-slate-600 hover:bg-slate-100" @click="imageOpen = false">Болих</button>
                <button type="button" class="rounded bg-slate-900 px-3 py-1 text-xs font-medium text-white" @click="insertImage(imageUrl)">Оруулах</button>
            </div>
        </div>
    </div>
    <div x-ref="area" x-show="!source" contenteditable="true" @if (! empty($locale)) lang="{{ $locale }}" @endif
         class="admin-prose {{ ! empty($small) ? 'min-h-28' : 'min-h-48' }} max-h-[70vh] overflow-y-auto px-4 py-3 text-sm focus:outline-none"></div>
    <textarea x-ref="src" x-show="source" x-cloak
              @if (! empty($nameExpr)) :name="{{ $nameExpr }}" @else name="{{ $name }}" @endif
              @if (! empty($model)) x-model="{{ $model }}" @endif
              spellcheck="false"
              class="block {{ ! empty($small) ? 'min-h-28' : 'min-h-48' }} w-full resize-y border-0 bg-slate-900 px-4 py-3 font-mono text-xs leading-relaxed text-emerald-200 focus:outline-none">@if (empty($model)){{ $value ?? '' }}@endif</textarea>
</div>
