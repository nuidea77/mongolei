@extends('admin.layouts.app')
@section('title', 'Мессеж')
@section('content')
<div class="mb-4 flex gap-2 border-b border-slate-200">
    <a href="{{ route('admin.messages.index') }}" class="-mb-px border-b-2 px-3 py-2 text-sm font-medium {{ $filter !== 'unread' ? 'border-slate-900' : 'border-transparent text-slate-500' }}">Бүгд</a>
    <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}" class="-mb-px border-b-2 px-3 py-2 text-sm font-medium {{ $filter === 'unread' ? 'border-slate-900' : 'border-transparent text-slate-500' }}">Уншаагүй <span class="ml-1 rounded-full bg-slate-200 px-1.5 text-xs">{{ $unread }}</span></a>
</div>
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <ul class="divide-y divide-slate-100">
        @forelse ($messages as $m)
            <li class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 {{ $m->read_at ? '' : 'bg-amber-50/40' }}" data-message="{{ $m->read_at ? 'read' : 'unread' }}">
                <span class="mt-1.5 size-2 shrink-0 rounded-full {{ $m->read_at ? 'bg-transparent' : 'bg-amber-500' }}"></span>
                <a href="{{ route('admin.messages.show', $m) }}" class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-baseline gap-2">
                        <span class="{{ $m->read_at ? 'text-slate-700' : 'font-bold text-slate-900' }}">{{ $m->name }}</span>
                        <span class="text-xs text-slate-500">{{ $m->email }}</span>
                        <span class="ml-auto text-xs text-slate-400">{{ $m->created_at?->format('Y-m-d H:i') }}</span>
                    </div>
                    <div class="truncate text-sm {{ $m->read_at ? 'text-slate-500' : 'font-semibold text-slate-800' }}">{{ $m->subject ?: '(гарчиггүй)' }} — <span class="font-normal text-slate-500">{{ \Illuminate\Support\Str::limit($m->body, 120) }}</span></div>
                </a>
                <form method="POST" action="{{ route('admin.messages.destroy', $m) }}" data-confirm="Энэ мессежийг устгах уу?">
                    @csrf @method('DELETE')
                    <button class="rounded-md px-2 py-1 text-xs text-red-600 hover:bg-red-50">Устгах</button>
                </form>
            </li>
        @empty
            <li class="px-4 py-10 text-center text-sm text-slate-500">Мессеж алга байна.</li>
        @endforelse
    </ul>
</div>
{{ $messages->links() }}
@endsection
