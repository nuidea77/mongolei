@extends('admin.layouts.app')
@section('title', 'Messages')
@section('content')
<a href="{{ route('admin.messages.index') }}" class="text-sm text-slate-500 hover:text-slate-900">← Messages</a>
<article class="mt-3 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
    <div class="flex flex-wrap items-start gap-3 border-b border-slate-100 pb-4">
        <div class="flex-1">
            <h2 class="text-lg font-semibold">{{ $message->subject ?: '(no subject)' }}</h2>
            <div class="text-sm text-slate-600">{{ $message->name }} &lt;<a href="mailto:{{ $message->email }}" class="hover:underline">{{ $message->email }}</a>&gt; · {{ strtoupper($message->locale) }}</div>
        </div>
        <div class="text-sm text-slate-500">{{ $message->created_at?->format('Y-m-d H:i') }}</div>
    </div>
    <div class="whitespace-pre-line py-4 text-sm leading-relaxed">{{ $message->body }}</div>
    <div class="flex flex-wrap gap-2 border-t border-slate-100 pt-4">
        <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.($message->subject ?? '')) }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-800 active:scale-[.98]">Reply</a>
        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Delete this message?">
            @csrf @method('DELETE')
            <button class="rounded-lg border border-red-200 px-4 py-2 text-sm text-red-600 hover:bg-red-50">Delete</button>
        </form>
    </div>
</article>
@endsection
