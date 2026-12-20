@php
    $newBookings = \App\Models\Booking::where('status', 'new')->count();
    $unreadMessages = \App\Models\Message::whereNull('read_at')->count();
    $nav = [
        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Хянах самбар', 'icon' => 'M3 12l9-9 9 9M5 10v10h14V10'],
        ['route' => 'admin.tours.index', 'match' => 'admin.tours.*', 'label' => 'Аялал', 'icon' => 'M3 20l6-14 4 8 3-5 5 11z'],
        ['route' => 'admin.pages.index', 'match' => 'admin.pages.*', 'label' => 'Хуудас', 'icon' => 'M6 3h9l4 4v14H6zM14 3v5h5'],
        ['route' => 'admin.faqs.index', 'match' => 'admin.faqs.*', 'label' => 'Түгээмэл асуулт', 'icon' => 'M9 9a3 3 0 116 0c0 2-3 2-3 5M12 18h.01M12 22a10 10 0 110-20 10 10 0 010 20z'],
        ['route' => 'admin.bookings.index', 'match' => 'admin.bookings.*', 'label' => 'Захиалга', 'icon' => 'M4 5h16v16H4zM4 10h16M9 3v4M15 3v4', 'badge' => $newBookings],
        ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'label' => 'Мессеж', 'icon' => 'M3 6h18v12H3zM3 6l9 7 9-7', 'badge' => $unreadMessages],
        ['route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'label' => 'Тохиргоо', 'icon' => 'M12 15a3 3 0 100-6 3 3 0 000 6zM19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1.1-1.5 1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1.1 1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3H9a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8V9a1.7 1.7 0 001.5 1H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z'],
        ['route' => 'admin.ui-strings.index', 'match' => 'admin.ui-strings.*', 'label' => 'Интерфейсийн текст', 'icon' => 'M4 7V4h16v3M9 20h6M12 4v16'],
        ['route' => 'admin.account.edit', 'match' => 'admin.account.*', 'label' => 'Миний бүртгэл', 'icon' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0'],
    ];
@endphp
<!DOCTYPE html>
<html lang="mn" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-upload-url" content="{{ route('admin.upload') }}">
    <meta name="app-base" content="{{ rtrim(url('/'), '/') }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Админ') · Mongolei Tour</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="h-full font-sans text-slate-800 antialiased" x-data="{ menu: false }" @keydown.escape="menu = false">
<div class="min-h-full">
    {{-- mobile overlay --}}
    <div x-show="menu" x-cloak x-transition.opacity class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" @click="menu = false"></div>

    <aside class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-slate-900 text-slate-300 transition-transform lg:translate-x-0"
           :class="menu && 'translate-x-0'">
        <div class="flex h-16 items-center gap-2 border-b border-white/10 px-5">
            <span class="grid size-8 place-items-center rounded-lg bg-amber-500 font-bold text-slate-900">M</span>
            <div class="leading-tight">
                <div class="font-semibold text-white">Mongolei Tour</div>
                <div class="text-xs text-slate-400">Удирдлагын хэсэг</div>
            </div>
            <button type="button" class="ml-auto rounded p-1 hover:bg-white/10 lg:hidden" @click="menu = false" aria-label="Хаах">✕</button>
        </div>
        <nav class="flex-1 space-y-1 overflow-y-auto p-3">
            @foreach ($nav as $item)
                @php $on = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ $on ? 'bg-white/10 text-white' : 'hover:bg-white/5 hover:text-white' }}">
                    <svg class="size-5 shrink-0 {{ $on ? 'text-amber-400' : 'text-slate-500' }}" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"/></svg>
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if (! empty($item['badge']))
                        <span class="rounded-full bg-amber-500 px-2 py-0.5 text-xs font-semibold text-slate-900">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <div class="border-t border-white/10 p-4 text-xs text-slate-500">© {{ date('Y') }} Mongolei Tour</div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6">
            <button type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" @click="menu = true" aria-label="Цэс">
                <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="truncate text-lg font-semibold text-slate-900">@yield('title', 'Хянах самбар')</h1>
            <div class="ml-auto flex items-center gap-2 sm:gap-4">
                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/></svg>
                    <span class="hidden sm:inline">Сайт үзэх</span>
                </a>
                <a href="{{ route('admin.account.edit') }}" class="hidden text-sm font-medium text-slate-700 hover:text-slate-900 sm:block">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="rounded-lg bg-slate-900 px-3 py-1.5 text-sm font-medium text-white hover:bg-slate-700">Гарах</button>
                </form>
            </div>
        </header>

        <main class="mx-auto max-w-7xl p-4 sm:p-6">
            @include('admin.partials.flash')
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
