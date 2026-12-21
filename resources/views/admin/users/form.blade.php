@extends('admin.layouts.app')
@section('title', $user->exists ? 'Edit admin' : 'Add admin')
@section('content')
@php $input = 'block w-full rounded-lg border px-3 py-2 text-sm shadow-sm'; @endphp
<a href="{{ route('admin.users.index') }}" class="mb-4 inline-block text-sm text-slate-500 hover:text-slate-900">← Admins</a>
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="max-w-xl space-y-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6" novalidate>
    @csrf
    @if ($user->exists) @method('PUT') @endif
    @foreach ([['name', 'Name', 'text', 'name'], ['email', 'Email', 'email', 'off']] as [$f, $label, $type, $ac])
        <div>
            <label for="{{ $f }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
            <input id="{{ $f }}" type="{{ $type }}" name="{{ $f }}" value="{{ old($f, $user->{$f}) }}" autocomplete="{{ $ac }}" class="{{ $input }} {{ $errors->has($f) ? 'border-red-400' : 'border-slate-300' }}">
            @error($f)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    @endforeach
    <hr class="border-slate-100">
    @if ($user->exists)<p class="text-sm text-slate-500">Leave empty to keep the current password.</p>@endif
    @foreach ([['password', 'Password'], ['password_confirmation', 'Repeat password']] as [$f, $label])
        <div>
            <label for="{{ $f }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
            <input id="{{ $f }}" type="password" name="{{ $f }}" autocomplete="new-password" class="{{ $input }} {{ $errors->has($f) ? 'border-red-400' : 'border-slate-300' }}">
            @error($f)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    @endforeach
    <p class="text-xs text-slate-500">At least 8 characters. Share the password with the new admin securely; they can change it under “My account”.</p>
    <div class="flex items-center gap-3 pt-1">
        <button class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">{{ $user->exists ? 'Save' : 'Add admin' }}</button>
        <a href="{{ route('admin.users.index') }}" class="text-sm text-slate-500 hover:text-slate-900">Cancel</a>
    </div>
</form>
@endsection
