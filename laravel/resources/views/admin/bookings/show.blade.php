@extends('admin.layouts.app')
@section('title', 'Booking #'.$booking->id)
@section('content')
<a href="{{ route('admin.bookings.index') }}" class="text-sm text-slate-500 hover:text-slate-900">← Bookings</a>
<div class="mt-3 grid gap-5 lg:grid-cols-3">
    <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm lg:col-span-2">
        <div class="mb-4 flex items-center gap-3">
            <h2 class="text-lg font-semibold">{{ $booking->name }}</h2>
            @include('admin.partials.status-badge', ['status' => $booking->status])
        </div>
        <dl class="grid gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
            @foreach ([
                'Email' => $booking->email,
                'Phone' => $booking->phone,
                'Tours' => $booking->tour?->trRaw('title', 'en') ?: $booking->tour_name,
                'Option' => $booking->option,
                'Start date' => $booking->start_date?->format('Y-m-d'),
                'End date' => $booking->end_date?->format('Y-m-d'),
                'Travellers' => $booking->travellers,
                'Language' => strtoupper($booking->locale),
                'Sent' => $booking->created_at?->format('Y-m-d H:i'),
            ] as $label => $value)
                <div><dt class="text-xs text-slate-500">{{ $label }}</dt><dd class="font-medium">{{ $value ?: '—' }}</dd></div>
            @endforeach
        </dl>
        @if ($booking->message)
            <div class="mt-5"><div class="text-xs text-slate-500">Messages</div><div class="mt-1 whitespace-pre-line rounded-lg bg-slate-50 p-3 text-sm">{{ $booking->message }}</div></div>
        @endif
        <div class="mt-5 flex flex-wrap gap-2">
            <a href="mailto:{{ $booking->email }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm hover:bg-slate-50">Write email</a>
            @if ($booking->tour)<a href="{{ route('admin.tours.edit', $booking->tour) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm hover:bg-slate-50">Open tour</a>@endif
        </div>
    </section>
    <section class="space-y-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
        <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="space-y-2">
            @csrf @method('PATCH')
            <label class="block text-sm font-medium">Change status</label>
            <select name="status" class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach ($labels as $st => $label)
                    <option value="{{ $st }}" @selected($booking->status === $st)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">Save</button>
        </form>
        <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" data-confirm="Delete this booking?">
            @csrf @method('DELETE')
            <button class="w-full rounded-lg border border-red-200 px-4 py-2 text-sm text-red-600 hover:bg-red-50">Delete</button>
        </form>
    </section>
</div>
@endsection
