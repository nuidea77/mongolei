@extends('admin.layouts.app')
@section('title', 'Аялал')
@section('content')
@php
    $sortLink = function (string $col, string $label) use ($sort, $dir) {
        $next = $sort === $col && $dir === 'asc' ? 'desc' : 'asc';
        $arrow = $sort === $col ? ($dir === 'asc' ? '↑' : '↓') : '';
        return '<a class="hover:text-slate-900" href="'.e(request()->fullUrlWithQuery(['sort' => $col, 'dir' => $next, 'page' => null])).'">'.e($label).' '.$arrow.'</a>';
    };
@endphp
<div class="mb-4 flex flex-wrap items-center gap-3">
    <form method="GET" class="flex flex-1 flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ $q }}" placeholder="Нэр эсвэл slug-аар хайх…" class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" onchange="this.form.submit()">
            <option value="">Бүгд</option>
            <option value="published" @selected($status === 'published')>Нийтлэгдсэн</option>
            <option value="draft" @selected($status === 'draft')>Ноорог</option>
            <option value="popular" @selected($status === 'popular')>Онцлох</option>
        </select>
        <input type="hidden" name="sort" value="{{ $sort }}"><input type="hidden" name="dir" value="{{ $dir }}">
        <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm hover:bg-slate-50">Хайх</button>
        @if ($q || $status)<a href="{{ route('admin.tours.index') }}" class="text-sm text-slate-500 hover:underline">Цэвэрлэх</a>@endif
    </form>
    <a href="{{ route('admin.tours.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">+ Шинэ аялал</a>
</div>

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">{!! $sortLink('sort', '#') !!}</th>
                    <th class="px-4 py-3">{!! $sortLink('title', 'Аялал') !!}</th>
                    <th class="px-4 py-3">{!! $sortLink('days', 'Хугацаа') !!}</th>
                    <th class="px-4 py-3">{!! $sortLink('price_from', 'Үнэ') !!}</th>
                    <th class="px-4 py-3">Нийтлэгдсэн</th>
                    <th class="px-4 py-3">Онцлох</th>
                    <th class="px-4 py-3">{!! $sortLink('updated_at', 'Шинэчилсэн') !!}</th>
                    <th class="px-4 py-3 text-right">Үйлдэл</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($tours as $tour)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-2 text-slate-500">{{ $tour->sort }}</td>
                        <td class="px-4 py-2">
                            <div class="flex items-center gap-3">
                                @if ($tour->hero_image)
                                    <img src="{{ img_url($tour->hero_image) }}" alt="" loading="lazy" class="size-12 shrink-0 rounded-lg object-cover">
                                @else
                                    <div class="size-12 shrink-0 rounded-lg bg-slate-200"></div>
                                @endif
                                <div class="min-w-0">
                                    <a href="{{ route('admin.tours.edit', $tour) }}" class="font-medium text-slate-900 hover:underline">{{ $tour->trRaw('title', 'en') ?: '(нэргүй)' }}</a>
                                    <div class="truncate text-xs text-slate-500">{{ $tour->slug }} · {{ implode(', ', $tour->categories ?? []) }}</div>
                                    @if (! $tour->trRaw('title', 'de') || ! $tour->trRaw('title', 'ko'))
                                        <div class="text-xs text-amber-600">Орчуулга дутуу</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-2">{{ $tour->days }} өдөр / {{ $tour->nights }} шөнө<div class="text-xs text-slate-500">{{ $tour->tour_days_count }} хөтөлбөр</div></td>
                        <td class="whitespace-nowrap px-4 py-2">€{{ number_format($tour->price_from) }}</td>
                        @foreach (['is_published', 'is_popular'] as $field)
                            <td class="px-4 py-2">
                                <form method="POST" action="{{ route('admin.tours.update', $tour) }}">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="toggle" value="{{ $field }}">
                                    <button class="relative inline-flex h-6 w-11 items-center rounded-full transition {{ $tour->{$field} ? 'bg-emerald-500' : 'bg-slate-300' }}"
                                            title="{{ $tour->{$field} ? 'Унтраах' : 'Асаах' }}" aria-pressed="{{ $tour->{$field} ? 'true' : 'false' }}" data-toggle="{{ $field }}">
                                        <span class="inline-block size-5 rounded-full bg-white shadow transition {{ $tour->{$field} ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                    </button>
                                </form>
                            </td>
                        @endforeach
                        <td class="whitespace-nowrap px-4 py-2 text-xs text-slate-500">{{ $tour->updated_at?->format('Y-m-d') }}</td>
                        <td class="whitespace-nowrap px-4 py-2 text-right">
                            <div class="inline-flex items-center gap-1">
                                <a href="{{ route('admin.tours.edit', $tour) }}" class="rounded-md px-2 py-1 text-slate-700 hover:bg-slate-200">Засах</a>
                                <form method="POST" action="{{ route('admin.tours.duplicate', $tour) }}">
                                    @csrf
                                    <button class="rounded-md px-2 py-1 text-slate-700 hover:bg-slate-200">Хуулах</button>
                                </form>
                                <form method="POST" action="{{ route('admin.tours.destroy', $tour) }}" data-confirm="&quot;{{ $tour->trRaw('title', 'en') }}&quot; аяллыг устгах уу? Энэ үйлдлийг буцаах боломжгүй.">
                                    @csrf @method('DELETE')
                                    <button class="rounded-md px-2 py-1 text-red-600 hover:bg-red-50">Устгах</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-10 text-center text-slate-500">Аялал олдсонгүй.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $tours->links() }}
@endsection
