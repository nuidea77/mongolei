{{-- single image: @include('admin.partials.image-field', ['name' => 'hero_image', 'label' => '..', 'value' => '/assets/..']) --}}
<div x-data="imageField(@js((string) ($value ?? '')))" class="space-y-2" data-image-field="{{ $name }}">
    @if (! empty($label))<label class="block text-sm font-medium text-slate-700">{{ $label }}</label>@endif
    <div class="flex items-start gap-3">
        <div class="grid size-24 shrink-0 place-items-center overflow-hidden rounded-lg border border-slate-200 bg-slate-100 text-xs text-slate-400">
            <template x-if="path"><img :src="src(path)" alt="" class="size-full object-cover"></template>
            <span x-show="!path">Зураггүй</span>
        </div>
        <div class="min-w-0 flex-1 space-y-2">
            <input type="text" name="{{ $name }}" x-model="path" placeholder="/assets/img/... эсвэл /storage/uploads/..." class="block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs shadow-sm">
            <div class="flex flex-wrap gap-2">
                <label class="cursor-pointer rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium hover:bg-slate-50">
                    <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden" @change="upload($event)">
                    <span x-text="uploading ? 'Хуулж байна…' : 'Зураг хуулах'"></span>
                </label>
                <button type="button" x-show="path" class="rounded-lg px-3 py-1.5 text-xs text-red-600 hover:bg-red-50" @click="path = ''">Арилгах</button>
            </div>
            <p x-show="error" x-text="error" class="text-xs text-red-600"></p>
        </div>
    </div>
</div>
