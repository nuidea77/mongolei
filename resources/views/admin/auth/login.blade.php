@extends('admin.layouts.guest')
@section('title', 'Log in')
@section('content')
<div class="grid min-h-screen lg:grid-cols-2">
    <div class="relative hidden overflow-hidden bg-slate-950 lg:block">
        <img src="{{ img_url(\App\Http\Controllers\Site\PageController::DEFAULT_HERO) }}" alt="" class="absolute inset-0 size-full object-cover opacity-60">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-slate-950/10"></div>
        <div class="relative flex h-full flex-col justify-between p-10 text-white">
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/img/site/logo.png') }}" alt="" width="407" height="239" class="h-14 w-auto drop-shadow-lg">
                <span class="text-lg font-semibold tracking-tight">Mongolei Tour</span>
            </div>
            <div>
                <p class="max-w-md text-3xl font-semibold leading-tight tracking-tight">The land of the endless sky — managed from one place.</p>
                <p class="mt-3 text-sm text-slate-300">Tours, pages and translations in English, German and Korean.</p>
            </div>
        </div>
    </div>
    <div class="flex items-center justify-center bg-slate-50 p-6 sm:p-10">
        <div class="w-full max-w-sm">
            <div class="mb-8">
                <img src="{{ asset('assets/img/site/logo.png') }}" alt="Mongolei Tour" width="407" height="239" class="mb-6 h-16 w-auto lg:hidden">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Welcome back</h1>
                <p class="mt-1 text-sm text-slate-500">Log in to the Mongolei Tour admin</p>
            </div>
            <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-5">
                @csrf
                @if (session('error'))
                    <div class="rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-800 ring-1 ring-amber-200">{{ session('error') }}</div>
                @endif
                @if (session('success'))
                    <div class="rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-800 ring-1 ring-emerald-200">{{ session('success') }}</div>
                @endif
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com"
                           class="block w-full rounded-lg border px-3 py-2.5 text-sm shadow-sm {{ $errors->has('email') ? 'border-red-400' : 'border-slate-300' }}">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div x-data="{ show: false }">
                    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                    <div class="relative">
                        <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password"
                               class="block w-full rounded-lg border px-3 py-2.5 pr-16 text-sm shadow-sm {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }}">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 px-3 text-xs font-medium text-slate-500 hover:text-slate-900" x-text="show ? 'Hide' : 'Show'">Show</button>
                    </div>
                    @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300"> Remember me</label>
                <button class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 active:scale-[.99]">Log in</button>
            </form>
            <p class="mt-8 text-center text-xs text-slate-500"><a href="{{ url('/') }}" class="hover:text-slate-900">← Back to the site</a></p>
        </div>
    </div>
</div>
@endsection
