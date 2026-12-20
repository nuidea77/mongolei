{{--
    several images: @include('admin.partials.image-list', ['name' => 'gallery', 'values' => [...], 'hero' => '/..', 'heroName' => 'hero_image'])
    without 'heroName' there is no hero choice.
--}}
@php $withHero = ! empty($heroName); @endphp
<div x-data="imageList(@js(array_values($values ?? [])), {!! $withHero ? \Illuminate\Support\Js::from((string) ($hero ?? '')) : 'null' !!})" class="space-y-3" data-image-list="{{ $name }}">
    @if ($withHero)
        <input type="hidden" name="{{ $heroName }}" :value="hero">
        <div class="flex items-center gap-3 rounded-lg bg-slate-50 p-2">
            <div class="size-16 shrink-0 overflow-hidden rounded-md bg-slate-200">
                <template x-if="hero"><img :src="src(hero)" alt="" class="size-full object-cover"></template>
            </div>
            <div class="min-w-0 text-xs">
                <div class="font-medium text-slate-700">Main image</div>
                <div class="truncate text-slate-500" x-text="hero || 'Not chosen (the first photo is used)'"></div>
                <div class="text-slate-400">Choose with the ★ button on a photo below.</div>
            </div>
        </div>
    @endif
    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
        <template x-for="(item, i) in items" :key="item.key">
            <div class="group relative overflow-hidden rounded-lg border bg-slate-100"
                 :class="{{ $withHero ? 'hero === item.path ? \'border-amber-500 ring-2 ring-amber-400\' : \'border-slate-200\'' : '\'border-slate-200\'' }}"
                 draggable="true" @dragstart="dragIndex = i" @dragover.prevent @drop.prevent="drop(i)">
                <input type="hidden" name="{{ $name }}[]" :value="item.path">
                <img :src="src(item.path)" alt="" class="aspect-[4/3] w-full object-cover" loading="lazy">
                <div class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-0.5 bg-slate-900/70 p-1 text-white">
                    <button type="button" class="rounded px-1.5 py-0.5 text-xs hover:bg-white/20" @click="move(i, -1)" title="Earlier">←</button>
                    <button type="button" class="rounded px-1.5 py-0.5 text-xs hover:bg-white/20" @click="move(i, 1)" title="Later">→</button>
                    @if ($withHero)
                        <button type="button" class="rounded px-1.5 py-0.5 text-xs hover:bg-white/20" :class="hero === item.path && 'text-amber-400'" @click="hero = item.path" title="Make main image">★</button>
                    @endif
                    <button type="button" class="rounded px-1.5 py-0.5 text-xs hover:bg-red-500" @click="remove(i)" title="Remove">✕</button>
                </div>
            </div>
        </template>
        <label class="grid aspect-[4/3] cursor-pointer place-items-center rounded-lg border-2 border-dashed border-slate-300 text-center text-xs text-slate-500 hover:border-slate-400 hover:bg-slate-50">
            <input type="file" multiple accept="image/jpeg,image/png,image/webp,image/gif" class="hidden" @change="upload($event)">
            <span x-text="uploading ? 'Uploading… (' + uploading + ')' : '+ Upload image'"></span>
        </label>
    </div>
    <div class="flex gap-2">
        <input type="text" x-model="newPath" @keydown.enter.prevent="addPath()" placeholder="or image address…" class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
        <button type="button" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs hover:bg-slate-50" @click="addPath()">Add</button>
    </div>
    <p x-show="error" x-text="error" class="text-xs text-red-600"></p>
    <input type="hidden" name="{{ $name }}[]" value="">
</div>
