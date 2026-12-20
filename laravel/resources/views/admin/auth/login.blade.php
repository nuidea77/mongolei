@extends('admin.layouts.guest')
@section('title', 'Нэвтрэх')
@section('content')
<div class="w-full max-w-sm">
    <div class="mb-6 text-center">
        <span class="inline-grid size-12 place-items-center rounded-xl bg-amber-500 text-xl font-bold text-slate-900">M</span>
        <h1 class="mt-3 text-xl font-semibold text-white">Mongolei Tour</h1>
        <p class="text-sm text-slate-400">Удирдлагын хэсэгт нэвтрэх</p>
    </div>
    <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-4 rounded-2xl bg-white p-6 shadow-xl">
        @csrf
        @if (session('success'))
            <div class="rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Имэйл</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="block w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-200 {{ $errors->has('email') ? 'border-red-400' : 'border-slate-300' }}">
            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Нууц үг</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="block w-full rounded-lg border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-200 {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }}">
            @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Намайг сана</label>
        <button class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">Нэвтрэх</button>
    </form>
    <p class="mt-4 text-center text-xs text-slate-500"><a href="{{ url('/') }}" class="hover:text-slate-300">← Сайт руу буцах</a></p>
</div>
@endsection
