@php
    $colors = ['new' => 'bg-amber-100 text-amber-800', 'contacted' => 'bg-sky-100 text-sky-800', 'confirmed' => 'bg-emerald-100 text-emerald-800', 'cancelled' => 'bg-slate-200 text-slate-600'];
    $labels = \App\Http\Controllers\Admin\BookingController::STATUS_LABELS;
@endphp
<span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $colors[$status] ?? 'bg-slate-100 text-slate-700' }}">{{ $labels[$status] ?? $status }}</span>
