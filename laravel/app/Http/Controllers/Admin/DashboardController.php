<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Message;
use App\Models\Page;
use App\Models\Tour;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $tourIcon = 'M3 20l6-14 4 8 3-5 5 11z';
        $stats = [
            ['label' => 'Tours', 'value' => Tour::count(), 'hint' => Tour::where('is_published', true)->count().' published', 'route' => route('admin.tours.index'), 'icon' => $tourIcon, 'tone' => 'amber'],
            ['label' => 'Pages', 'value' => Page::where('type', '!=', 'blog')->count(), 'hint' => 'Stays, legal, about…', 'route' => route('admin.pages.index'), 'icon' => 'M6 3h9l4 4v14H6zM14 3v5h5', 'tone' => 'sky'],
            ['label' => 'Blog posts', 'value' => Page::where('type', 'blog')->count(), 'hint' => 'Travel stories', 'route' => route('admin.pages.index', ['type' => 'blog']), 'icon' => 'M4 20h4L19 9l-4-4L4 16zM13 7l4 4', 'tone' => 'violet'],
            ['label' => 'New bookings', 'value' => Booking::where('status', 'new')->count(), 'hint' => Booking::count().' in total', 'route' => route('admin.bookings.index', ['status' => 'new']), 'icon' => 'M4 5h16v16H4zM4 10h16M9 3v4M15 3v4', 'tone' => 'emerald'],
            ['label' => 'Unread messages', 'value' => Message::whereNull('read_at')->count(), 'hint' => Message::count().' in total', 'route' => route('admin.messages.index'), 'icon' => 'M3 6h18v12H3zM3 6l9 7 9-7', 'tone' => 'rose'],
        ];

        // tours whose German or Korean title is still empty
        $untranslated = Tour::orderBy('sort')->get()->filter(fn ($t) => ! $t->trRaw('title', 'de') || ! $t->trRaw('title', 'ko'))->take(5);

        return view('admin.dashboard', [
            'stats' => $stats,
            'bookings' => Booking::with('tour')->latest()->limit(6)->get(),
            'messages' => Message::latest()->limit(5)->get(),
            'untranslated' => $untranslated,
            'recentTours' => Tour::latest('updated_at')->limit(4)->get(),
        ]);
    }
}
