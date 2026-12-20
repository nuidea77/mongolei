@extends('admin.layouts.app')
@section('title', 'My account')
@section('content')
@php $input = 'block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200'; @endphp
<form method="POST" action="{{ route('admin.account.update') }}" class="max-w-xl space-y-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm" novalidate>
    @csrf @method('PUT')
    @foreach ([
        ['name', 'Name', 'text', $user->name, 'name'],
        ['email', 'Email', 'email', $user->email, 'username'],
    ] as [$f, $label, $type, $val, $ac])
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
            <input type="{{ $type }}" name="{{ $f }}" value="{{ old($f, $val) }}" autocomplete="{{ $ac }}" class="{{ $input }} {{ $errors->has($f) ? 'border-red-400' : 'border-slate-300' }}">
            @error($f)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    @endforeach
    <hr class="border-slate-100">
    <p class="text-sm text-slate-500">Leave empty to keep your password.</p>
    @foreach ([['password', 'New password'], ['password_confirmation', 'Repeat new password']] as [$f, $label])
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
            <input type="password" name="{{ $f }}" autocomplete="new-password" class="{{ $input }} {{ $errors->has($f) ? 'border-red-400' : 'border-slate-300' }}">
            @error($f)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    @endforeach
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Current password <span class="font-normal text-slate-500">(required to change email or password)</span></label>
        <input type="password" name="current_password" autocomplete="current-password" class="{{ $input }} {{ $errors->has('current_password') ? 'border-red-400' : 'border-slate-300' }}">
        @error('current_password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <button class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">Save</button>
</form>
@endsection
