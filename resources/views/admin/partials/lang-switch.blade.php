{{-- the [EN | DE | KR] switch; needs an i18nForm() scope (lang, missing) --}}
<div class="inline-flex items-center rounded-lg border border-slate-300 bg-white p-0.5 shadow-sm" role="tablist" aria-label="Choose language" data-lang-switch>
    @foreach (['en' => 'EN', 'de' => 'DE', 'ko' => 'KR'] as $code => $label)
        <button type="button" role="tab" data-lang-tab="{{ $code }}"
                @click="lang = '{{ $code }}'"
                :aria-selected="lang === '{{ $code }}'"
                :class="lang === '{{ $code }}' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'"
                class="relative rounded-md px-3 py-1 text-sm font-semibold tracking-wide">
            {{ $label }}
            <span x-show="missing.{{ $code }} > 0" x-cloak
                  class="absolute -right-0.5 -top-0.5 size-2.5 rounded-full bg-amber-500 ring-2 ring-white"
                  :title="missing.{{ $code }} + ' fields empty'" data-missing-dot></span>
        </button>
    @endforeach
</div>
