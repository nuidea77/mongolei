@extends('admin.layouts.app')
@section('title', 'Хуудас')
@section('content')
<div class="mb-4 flex flex-wrap items-center gap-2 border-b border-slate-200">
    @foreach ($labels as $t => $label)
        <a href="{{ route('admin.pages.index', ['type' => $t]) }}"
           class="-mb-px border-b-2 px-3 py-2 text-sm font-medium {{ $type === $t ? 'border-slate-900 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
            {{ $label }} <span class="ml-1 rounded-full bg-slate-200 px-1.5 text-xs text-slate-600">{{ $counts[$t] ?? 0 }}</span>
        </a>
    @endforeach
</div>
<div class="mb-4 flex flex-wrap items-center gap-3">
    <form method="GET" class="flex flex-1 items-center gap-2">
        <input type="hidden" name="type" value="{{ $type }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Хайх…" class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm hover:bg-slate-50">Хайх</button>
    </form>
    <a href="{{ route('admin.pages.create', ['type' => $type]) }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">+ Шинэ {{ mb_strtolower($labels[$type]) }}</a>
</div>
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <tr><th class="px-4 py-3">#</th><th class="px-4 py-3">Гарчиг</th><th class="px-4 py-3">Хаяг</th><th class="px-4 py-3">Төлөв</th><th class="px-4 py-3">Шинэчилсэн</th><th class="px-4 py-3 text-right">Үйлдэл</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pages as $page)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-2 text-slate-500">{{ $page->sort }}</td>
                        <td class="px-4 py-2">
                            <div class="flex items-center gap-3">
                                @if ($page->hero_image)<img src="{{ img_url($page->hero_image) }}" alt="" loading="lazy" class="size-10 rounded-md object-cover">@endif
                                <div>
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="font-medium hover:underline">{{ $page->trRaw('title', 'en') ?: '(нэргүй)' }}</a>
                                    <div class="text-xs text-slate-500">{{ $page->trRaw('title', 'de') }} · {{ $page->trRaw('title', 'ko') }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-2 text-xs text-slate-500">{{ $page->slug }}</td>
                        <td class="px-4 py-2">
                            @if ($page->is_published)<span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">Нийтлэгдсэн</span>
                            @else<span class="rounded-full bg-slate-200 px-2 py-0.5 text-xs font-semibold text-slate-600">Ноорог</span>@endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-2 text-xs text-slate-500">{{ $page->updated_at?->format('Y-m-d') }}</td>
                        <td class="whitespace-nowrap px-4 py-2 text-right">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="rounded-md px-2 py-1 hover:bg-slate-200">Засах</a>
                            <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="inline" data-confirm="Энэ хуудсыг устгах уу?">
                                @csrf @method('DELETE')
                                <button class="rounded-md px-2 py-1 text-red-600 hover:bg-red-50">Устгах</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Хуудас алга байна.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $pages->links() }}
@endsection
