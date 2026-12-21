<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    use AdminHelpers;

    public const STATUS_LABELS = ['new' => 'New', 'contacted' => 'Contacted', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'];

    public function index(Request $request)
    {
        $status = in_array($request->query('status'), Booking::STATUSES, true) ? $request->query('status') : null;
        $q = trim((string) $request->query('q'));

        $bookings = Booking::with('tour')
            ->when($status, fn ($b) => $b->where('status', $status))
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%")->orWhere('tour_name', 'like', "%$q%")))
            ->latest()->paginate(25)->withQueryString();

        $counts = Booking::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');

        return view('admin.bookings.index', ['bookings' => $bookings, 'status' => $status, 'counts' => $counts, 'labels' => self::STATUS_LABELS, 'q' => $q]);
    }

    public function show(Booking $booking)
    {
        return view('admin.bookings.show', ['booking' => $booking->load('tour'), 'labels' => self::STATUS_LABELS]);
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $this->validateMn($request, ['status' => ['required', Rule::in(Booking::STATUSES)]]);
        $booking->update($data);

        return back()->with('success', 'Booking status changed to "'.self::STATUS_LABELS[$data['status']].'".');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted.');
    }
}
