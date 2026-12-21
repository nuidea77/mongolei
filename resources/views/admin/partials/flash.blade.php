{{-- floating messages: fixed in the corner, so sticky page toolbars never cover them --}}
@if (session('success') || session('error') || $errors->any())
    <div class="pointer-events-none fixed inset-x-4 top-20 z-50 flex flex-col items-end gap-3 sm:left-auto sm:right-6 sm:w-full sm:max-w-md">
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition.opacity.duration.300ms
                 class="pointer-events-auto flex w-full items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-lg shadow-slate-900/10" role="status">
                <svg class="mt-0.5 size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                <div class="flex-1">{{ session('success') }}</div>
                <button type="button" class="text-emerald-600 hover:text-emerald-900" @click="show = false" aria-label="Close">✕</button>
            </div>
        @endif
        @if (session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition.opacity
                 class="pointer-events-auto flex w-full items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-lg shadow-slate-900/10" role="alert">
                <div class="flex-1">{{ session('error') }}</div>
                <button type="button" class="text-red-600 hover:text-red-900" @click="show = false" aria-label="Close">✕</button>
            </div>
        @endif
        @if ($errors->any())
            <div x-data="{ show: true }" x-show="show" x-transition.opacity
                 class="pointer-events-auto flex max-h-[60vh] w-full items-start gap-3 overflow-auto rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-lg shadow-slate-900/10" role="alert">
                <div class="flex-1">
                    <div class="font-semibold">Could not save. Please fix the following:</div>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="text-red-600 hover:text-red-900" @click="show = false" aria-label="Close">✕</button>
            </div>
        @endif
    </div>
@endif
