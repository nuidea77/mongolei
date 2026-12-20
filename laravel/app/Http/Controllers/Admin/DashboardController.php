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
        $stats = [
            ['label' => 'Tours', 'value' => Tour::count(), 'route' => route('admin.tours.index')],
            ['label' => 'Published tours', 'value' => Tour::where('is_published', true)->count(), 'route' => route('admin.tours.index', ['status' => 'published'])],
            ['label' => 'Pages', 'value' => Page::where('type', '!=', 'blog')->count(), 'route' => route('admin.pages.index')],
            ['label' => 'Blog posts', 'value' => Page::where('type', 'blog')->count(), 'route' => route('admin.pages.index', ['type' => 'blog'])],
            ['label' => 'New bookings', 'value' => Booking::where('status', 'new')->count(), 'route' => route('admin.bookings.index', ['status' => 'new'])],
            ['label' => 'Unread messages', 'value' => Message::whereNull('read_at')->count(), 'route' => route('admin.messages.index')],
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'bookings' => Booking::with('tour')->latest()->limit(8)->get(),
            'messages' => Message::latest()->limit(6)->get(),
        ]);
    }
}
