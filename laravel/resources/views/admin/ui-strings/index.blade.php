@extends('admin.layouts.app')
@section('title', 'Интерфейсийн текст')
@section('content')
<div class="mb-4 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-900">
    Сайтын товч, гарчиг зэрэг богино текстүүд. Саарал текст нь файлд байгаа анхны орчуулга; талбарт бичвэл тэр нь давуу эрхтэй болно.
    Бүх талбарыг хоосолбол анхны текст рүү буцна.
</div>
<form method="GET" class="mb-4 flex flex-wrap items-center gap-2">
    <input type="search" name="q" value="{{ $q }}" placeholder="Түлхүүр эсвэл орчуулгаар хайх…" class="w-full max-w-sm rounded-lg border border-slate-300 px-3 py-2 text-sm">
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="filter" value="changed" @checked($only) onchange="this.form.submit()"> Зөвхөн өөрчилсөн ({{ $changedCount }})</label>
    <button class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm hover:bg-slate-50">Хайх</button>
</form>

<form method="POST" action="{{ route('admin.ui-strings.update') }}" x-data="i18nForm()" novalidate>
    @csrf @method('PUT')
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" data-tr-ignore>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="w-1/4 px-3 py-3">Англи (түлхүүр)</th><th class="px-3 py-3">EN өөрчлөлт</th><th class="px-3 py-3">DE</th><th class="px-3 py-3">KR</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rows as $i => $row)
                        <tr class="{{ implode('', $row['db']) !== '' ? 'bg-amber-50/50' : '' }} align-top">
                            <td class="px-3 py-2 text-slate-700">
                                <input type="hidden" name="rows[{{ $i }}][key]" value="{{ $row['key'] }}">
                                <span class="break-words">{{ $row['key'] }}</span>
                            </td>
                            @foreach (['en', 'de', 'ko'] as $l)
                                <td class="min-w-48 px-3 py-2">
                                    <textarea name="rows[{{ $i }}][{{ $l }}]" rows="1" placeholder="{{ $row['file'][$l] }}"
                                              class="block w-full resize-y rounded-md border px-2 py-1 text-sm {{ $row['db'][$l] !== '' ? 'border-amber-400 bg-white' : 'border-slate-200' }}">{{ $row['db'][$l] }}</textarea>
                                    @if ($l !== 'en')<div class="mt-0.5 text-xs text-slate-400">{{ \Illuminate\Support\Str::limit($row['file'][$l], 140) }}</div>@endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">Текст олдсонгүй.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
        <div class="flex-1">{{ $rows->links() }}</div>
        <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-700">Хадгалах</button>
    </div>
</form>
@endsection
