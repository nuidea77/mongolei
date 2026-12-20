@extends('admin.layouts.app')
@section('title', 'Захиалга')
@section('content')
<div class="mb-4 flex flex-wrap items-center gap-2 border-b border-slate-200">
    <a href="{{ route('admin.bookings.index') }}" class="-mb-px border-b-2 px-3 py-2 text-sm font-medium {{ ! $status ? 'border-slate-900 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800' }}">Бүгд <span class="ml-1 rounded-full bg-slate-200 px-1.5 text-xs">{{ $counts->sum() }}</span></a>
    @foreach ($labels as $st => $label)
        <a href="{{ route('admin.bookings.index', ['status' => $st]) }}" class="-mb-px border-b-2 px-3 py-2 text-sm font-medium {{ $status === $st ? 'border-slate-900 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800' }}">{{ $label }} <span class="ml-1 rounded-full bg-slate-200 px-1.5 text-xs">{{ $counts[$st] ?? 0 }}</span></a>
    @endforeach
</div>
<form method="GET" class="mb-4 flex gap-2">
    @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
    <input type="search" name="q" value="{{ $q }}" placeholder="Нэр, имэйл, аяллаар хайх…" class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm">
    <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm hover:bg-slate-50">Хайх</button>
</form>
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">Огноо</th><th class="px-4 py-3">Захиалагч</th><th class="px-4 py-3">Аялал</th><th class="px-4 py-3">Хугацаа</th><th class="px-4 py-3">Хүн</th><th class="px-4 py-3">Төлөв</th><th class="px-4 py-3 text-right">Үйлдэл</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bookings as $b)
                    <tr class="{{ $b->status === 'new' ? 'font-medium' : '' }} hover:bg-slate-50">
                        <td class="whitespace-nowrap px-4 py-2 text-slate-500">{{ $b->created_at?->format('Y-m-d H:i') }}</td>
                        <td class="px-4 py-2"><a href="{{ route('admin.bookings.show', $b) }}" class="hover:underline">{{ $b->name }}</a><div class="text-xs font-normal text-slate-500">{{ $b->email }} {{ $b->phone }}</div></td>
                        <td class="px-4 py-2">{{ $b->tour?->trRaw('title', 'en') ?: $b->tour_name }}</td>
                        <td class="whitespace-nowrap px-4 py-2 text-xs">{{ $b->start_date?->format('Y-m-d') }}{{ $b->end_date ? ' – '.$b->end_date->format('Y-m-d') : '' }}</td>
                        <td class="px-4 py-2">{{ $b->travellers }}</td>
                        <td class="px-4 py-2">
                            <form method="POST" action="{{ route('admin.bookings.update', $b) }}">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="rounded-md border border-slate-300 px-2 py-1 text-xs" aria-label="Төлөв">
                                    @foreach ($labels as $st => $label)
                                        <option value="{{ $st }}" @selected($b->status === $st)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="whitespace-nowrap px-4 py-2 text-right">
                            <a href="{{ route('admin.bookings.show', $b) }}" class="rounded-md px-2 py-1 font-normal hover:bg-slate-200">Харах</a>
                            <form method="POST" action="{{ route('admin.bookings.destroy', $b) }}" class="inline" data-confirm="Энэ захиалгыг устгах уу?">
                                @csrf @method('DELETE')
                                <button class="rounded-md px-2 py-1 font-normal text-red-600 hover:bg-red-50">Устгах</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Захиалга алга байна.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $bookings->links() }}
@endsection
