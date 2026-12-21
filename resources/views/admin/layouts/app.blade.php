@php
    $newBookings = \App\Models\Booking::where('status', 'new')->count();
    $unreadMessages = \App\Models\Message::whereNull('read_at')->count();
    $nav = [
        'Overview',
        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h14V10'],
        'Content',
        ['route' => 'admin.tours.index', 'match' => 'admin.tours.*', 'label' => 'Tours', 'icon' => 'M3 20l6-14 4 8 3-5 5 11z'],
        ['route' => 'admin.pages.index', 'match' => 'admin.pages.*', 'label' => 'Pages', 'icon' => 'M6 3h9l4 4v14H6zM14 3v5h5'],
        ['route' => 'admin.terms.index', 'match' => 'admin.terms.*', 'label' => 'Regions & activities', 'icon' => 'M4 6h16M4 12h16M4 18h10'],
        ['route' => 'admin.faqs.index', 'match' => 'admin.faqs.*', 'label' => 'FAQ', 'icon' => 'M9 9a3 3 0 116 0c0 2-3 2-3 5M12 18h.01M12 22a10 10 0 110-20 10 10 0 010 20z'],
        'Inbox',
        ['route' => 'admin.bookings.index', 'match' => 'admin.bookings.*', 'label' => 'Bookings', 'icon' => 'M4 5h16v16H4zM4 10h16M9 3v4M15 3v4', 'badge' => $newBookings],
        ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'label' => 'Messages', 'icon' => 'M3 6h18v12H3zM3 6l9 7 9-7', 'badge' => $unreadMessages],
        'System',
        ['route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'label' => 'Settings', 'icon' => 'M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1.1-1.5 1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1.1 1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3H9a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8V9a1.7 1.7 0 001.5 1H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z'],
        ['route' => 'admin.ui-strings.index', 'match' => 'admin.ui-strings.*', 'label' => 'Interface texts', 'icon' => 'M4 7V4h16v3M9 20h6M12 4v16'],
        ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'label' => 'Admins', 'icon' => 'M9 11a4 4 0 100-8 4 4 0 000 8zM2 21a7 7 0 0114 0M16 3.5a4 4 0 010 7.5M22 21a7 7 0 00-4-6.3'],
        ['route' => 'admin.account.edit', 'match' => 'admin.account.*', 'label' => 'My account', 'icon' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-upload-url" content="{{ route('admin.upload') }}">
    <meta name="app-base" content="{{ rtrim(url('/'), '/') }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') · Mongolei Tour</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="h-full font-sans text-slate-800 antialiased" x-data="{ menu: false }" @keydown.escape="menu = false">
<div class="min-h-full">
    {{-- mobile overlay --}}
    <div x-show="menu" x-cloak x-transition.opacity class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" @click="menu = false"></div>

    <aside class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white text-slate-600 transition-transform duration-200 lg:translate-x-0"
           :class="menu && 'translate-x-0'">
        <div class="flex h-16 items-center gap-3 px-5">
            <img src="{{ asset('assets/img/site/logo.png') }}" alt="Mongolei Tour" width="407" height="239" class="h-11 w-auto shrink-0">
            <div class="leading-tight">
                <div class="font-semibold tracking-tight text-slate-900">Mongolei Tour</div>
                <div class="text-[11px] uppercase tracking-wider text-slate-400">Admin panel</div>
            </div>
            <button type="button" class="ml-auto rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700 lg:hidden" @click="menu = false" aria-label="Close">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <nav class="admin-scroll flex-1 overflow-y-auto px-3 pb-4">
            @foreach ($nav as $item)
                @if (is_string($item))
                    <div class="px-3 pb-1.5 pt-5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">{{ $item }}</div>
                    @continue
                @endif
                @php $on = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}" @if ($on) aria-current="page" @endif
                   class="group relative mb-0.5 flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ $on ? 'bg-amber-50 text-slate-900' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    @if ($on)<span class="absolute inset-y-1.5 left-0 w-1 rounded-r-full bg-amber-500"></span>@endif
                    <svg class="size-5 shrink-0 transition {{ $on ? 'text-amber-600' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"/></svg>
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if (! empty($item['badge']))
                        <span class="min-w-5 rounded-full bg-amber-400 px-1.5 py-0.5 text-center text-[11px] font-bold leading-none text-slate-950">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <div class="border-t border-slate-200 p-3">
            <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                <span class="grid size-9 shrink-0 place-items-center rounded-full bg-amber-100 text-sm font-semibold text-amber-700">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="min-w-0 flex-1 leading-tight">
                    <div class="truncate text-sm font-medium text-slate-900">{{ auth()->user()->name }}</div>
                    <div class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700" title="Log out" aria-label="Log out">
                        <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur sm:px-6">
            <button type="button" class="-ml-1 rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" @click="menu = true" aria-label="Menu">
                <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="min-w-0">
                <h1 class="truncate text-lg font-semibold tracking-tight text-slate-900">@yield('title', 'Dashboard')</h1>
                @hasSection('subtitle')<p class="hidden truncate text-xs text-slate-500 sm:block">@yield('subtitle')</p>@endif
            </div>
            <div class="ml-auto flex items-center gap-2">
                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/></svg>
                    <span class="hidden sm:inline">View site</span>
                </a>
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
                    <button type="button" @click="open = !open" :aria-expanded="open" class="flex items-center gap-2 rounded-lg p-1 pr-2 hover:bg-slate-100" aria-label="Account menu">
                        <span class="grid size-8 place-items-center rounded-full bg-gradient-to-br from-amber-400 to-orange-500 text-sm font-semibold text-slate-950">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="hidden text-sm font-medium text-slate-700 sm:block">{{ auth()->user()->name }}</span>
                        <svg class="hidden size-4 text-slate-400 sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <div x-show="open" x-cloak x-transition.origin.top.right
                         class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-200/80 bg-white py-1 text-sm shadow-lg">
                        <div class="border-b border-slate-100 px-4 py-2.5">
                            <div class="font-medium text-slate-900">{{ auth()->user()->name }}</div>
                            <div class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</div>
                        </div>
                        <a href="{{ route('admin.account.edit') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-50">My account</a>
                        <a href="{{ route('admin.settings.edit') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-50">Settings</a>
                        <form method="POST" action="{{ route('admin.logout') }}" class="border-t border-slate-100">
                            @csrf
                            <button class="block w-full px-4 py-2 text-left text-red-600 hover:bg-red-50">Log out</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="admin-in mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
            @php($pendingDb = \App\Support\Migrations::pending())
            @if ($pendingDb)
                <form method="POST" action="{{ route('admin.database.update') }}" class="mb-4 flex flex-wrap items-center gap-3 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    @csrf
                    <svg class="size-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 9v4M12 17h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
                    <span class="flex-1"><b class="font-semibold">Database update needed.</b> The new version of the site changes the database ({{ count($pendingDb) }} {{ count($pendingDb) === 1 ? 'step' : 'steps' }}). Run it before editing content.</span>
                    <button class="rounded-lg bg-amber-500 px-3 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-amber-600">Update database</button>
                </form>
            @endif
            @include('admin.partials.flash')
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
