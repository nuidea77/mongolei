@extends('admin.layouts.app')
@section('title', 'Admins')
@section('subtitle', 'People who can log in to this admin panel')
@section('content')
<div class="mb-4 flex flex-wrap items-center gap-3">
    <p class="flex-1 text-sm text-slate-500">{{ $users->count() }} {{ $users->count() === 1 ? 'admin' : 'admins' }}</p>
    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">
        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg> Add admin
    </a>
</div>
<div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
    <ul class="divide-y divide-slate-100">
        @foreach ($users as $u)
            @php $me = $u->is(auth()->user()); @endphp
            <li class="flex items-center gap-4 px-5 py-4" data-admin-row>
                <span class="grid size-10 shrink-0 place-items-center rounded-full {{ $me ? 'bg-gradient-to-br from-amber-400 to-orange-500 text-slate-950' : 'bg-slate-100 text-slate-600' }} text-sm font-semibold">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2">
                        <span class="truncate font-medium text-slate-900">{{ $u->name }}</span>
                        @if ($me)<span class="rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-800">You</span>@endif
                    </div>
                    <div class="truncate text-sm text-slate-500">{{ $u->email }}</div>
                </div>
                <div class="hidden text-right text-xs text-slate-400 sm:block">Added {{ $u->created_at?->format('Y-m-d') }}</div>
                <div class="flex items-center gap-0.5">
                    <a href="{{ $me ? route('admin.account.edit') : route('admin.users.edit', $u) }}" class="grid size-8 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900" title="Edit" aria-label="Edit">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16zM13 7l4 4"/></svg>
                    </a>
                    @unless ($me || $users->count() <= 1)
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" data-confirm="Remove admin &quot;{{ $u->name }}&quot;? They will no longer be able to log in.">
                            @csrf @method('DELETE')
                            <button class="grid size-8 place-items-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600" title="Remove" aria-label="Remove">
                                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                            </button>
                        </form>
                    @endunless
                </div>
            </li>
        @endforeach
    </ul>
</div>
@endsection
