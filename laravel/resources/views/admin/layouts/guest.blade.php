<!DOCTYPE html>
<html lang="mn" class="h-full bg-slate-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Нэвтрэх') · Mongolei Tour</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="flex min-h-full items-center justify-center p-4 font-sans text-slate-800 antialiased">
    @yield('content')
</body>
</html>
