@extends('admin.layouts.app')
@section('title', 'Түгээмэл асуулт')
@section('content')
<div class="mb-4 flex flex-wrap items-center gap-3">
    <form method="GET" class="flex flex-1 items-center gap-2">
        <input type="search" name="q" value="{{ $q }}" placeholder="Асуулт хайх…" class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm hover:bg-slate-50">Хайх</button>
    </form>
    <a href="{{ route('admin.faqs.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">+ Шинэ асуулт</a>
</div>
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr><th class="px-4 py-3">#</th><th class="px-4 py-3">Асуулт</th><th class="px-4 py-3">Бүлэг</th><th class="px-4 py-3 text-right">Үйлдэл</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($faqs as $faq)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-2 text-slate-500">{{ $faq->sort }}</td>
                    <td class="px-4 py-2"><a href="{{ route('admin.faqs.edit', $faq) }}" class="font-medium hover:underline">{{ $faq->trRaw('question', 'en') }}</a>
                        <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit(strip_tags($faq->trRaw('answer', 'en')), 110) }}</div></td>
                    <td class="px-4 py-2 text-xs text-slate-600">{{ $faq->trRaw('group', 'en') }}</td>
                    <td class="whitespace-nowrap px-4 py-2 text-right">
                        <a href="{{ route('admin.faqs.edit', $faq) }}" class="rounded-md px-2 py-1 hover:bg-slate-200">Засах</a>
                        <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="inline" data-confirm="Энэ асуултыг устгах уу?">
                            @csrf @method('DELETE')
                            <button class="rounded-md px-2 py-1 text-red-600 hover:bg-red-50">Устгах</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">Асуулт алга байна.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $faqs->links() }}
@endsection
