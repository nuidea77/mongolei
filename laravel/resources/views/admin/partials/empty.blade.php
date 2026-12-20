{{-- empty state: ['text' => ..., 'icon' => svg path (optional), 'action' => url (optional), 'actionLabel' => ...] --}}
<div class="flex flex-col items-center justify-center px-4 py-12 text-center">
    <span class="grid size-12 place-items-center rounded-full bg-slate-100 text-slate-400">
        <svg class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $icon ?? 'M4 7h16M4 12h16M4 17h10' }}"/></svg>
    </span>
    <p class="mt-3 text-sm font-medium text-slate-600">{{ $text }}</p>
    @isset($action)
        <a href="{{ $action }}" class="mt-3 text-sm font-semibold text-amber-600 hover:text-amber-700">{{ $actionLabel ?? 'Add new' }} →</a>
    @endisset
</div>
