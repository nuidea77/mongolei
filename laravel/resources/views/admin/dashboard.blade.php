@extends('admin.layouts.app')
@section('title', 'Хянах самбар')
@section('content')
<div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">
    @foreach ($stats as $s)
        <a href="{{ $s['route'] }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-slate-300 hover:shadow">
            <div class="text-xs font-medium text-slate-500">{{ $s['label'] }}</div>
            <div class="mt-1 text-2xl font-bold text-slate-900">{{ $s['value'] }}</div>
        </a>
    @endforeach
</div>

<div class="mt-6 flex flex-wrap gap-2">
    <a href="{{ route('admin.tours.create') }}" class="rounded-lg bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-slate-700">+ Шинэ аялал</a>
    <a href="{{ route('admin.pages.create', ['type' => 'blog']) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium hover:bg-slate-50">+ Блог нийтлэл</a>
    <a href="{{ route('admin.pages.create') }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium hover:bg-slate-50">+ Хуудас</a>
    <a href="{{ route('admin.faqs.create') }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium hover:bg-slate-50">+ Асуулт</a>
    <a href="{{ route('admin.settings.edit') }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium hover:bg-slate-50">Тохиргоо</a>
    <a href="{{ route('admin.ui-strings.index') }}" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium hover:bg-slate-50">Интерфейсийн текст</a>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <section class="rounded-xl border border-slate-200 bg-white shadow-sm xl:col-span-2">
        <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
            <h2 class="font-semibold">Сүүлийн захиалгууд</h2>
            <a href="{{ route('admin.bookings.index') }}" class="text-sm text-slate-500 hover:text-slate-900">Бүгдийг харах →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                    <tr><th class="px-4 py-2">Огноо</th><th class="px-4 py-2">Нэр</th><th class="px-4 py-2">Аялал</th><th class="px-4 py-2">Хүн</th><th class="px-4 py-2">Төлөв</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($bookings as $b)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-4 py-2 text-slate-500">{{ $b->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-2"><a href="{{ route('admin.bookings.show', $b) }}" class="font-medium hover:underline">{{ $b->name }}</a><div class="text-xs text-slate-500">{{ $b->email }}</div></td>
                            <td class="px-4 py-2">{{ $b->tour?->tr('title', 'en') ?? $b->tour_name }}</td>
                            <td class="px-4 py-2">{{ $b->travellers }}</td>
                            <td class="px-4 py-2">@include('admin.partials.status-badge', ['status' => $b->status])</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Захиалга алга байна.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
            <h2 class="font-semibold">Сүүлийн мессежүүд</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-sm text-slate-500 hover:text-slate-900">Бүгд →</a>
        </div>
        <ul class="divide-y divide-slate-100">
            @forelse ($messages as $m)
                <li>
                    <a href="{{ route('admin.messages.show', $m) }}" class="block px-4 py-3 hover:bg-slate-50">
                        <div class="flex items-center gap-2">
                            @unless ($m->read_at)<span class="size-2 rounded-full bg-amber-500"></span>@endunless
                            <span class="{{ $m->read_at ? '' : 'font-semibold' }}">{{ $m->name }}</span>
                            <span class="ml-auto text-xs text-slate-400">{{ $m->created_at?->diffForHumans() }}</span>
                        </div>
                        <div class="truncate text-sm text-slate-500">{{ $m->subject ?: \Illuminate\Support\Str::limit($m->body, 80) }}</div>
                    </a>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-sm text-slate-500">Мессеж алга байна.</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection
