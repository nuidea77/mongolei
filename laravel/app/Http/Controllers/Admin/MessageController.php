<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter');
        $messages = Message::query()
            ->when($filter === 'unread', fn ($q) => $q->whereNull('read_at'))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.messages.index', ['messages' => $messages, 'filter' => $filter, 'unread' => Message::whereNull('read_at')->count()]);
    }

    public function show(Message $message)
    {
        if (! $message->read_at) {
            $message->forceFill(['read_at' => now()])->save();
        }

        return view('admin.messages.show', ['message' => $message]);
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Мессеж устгагдлаа.');
    }
}
