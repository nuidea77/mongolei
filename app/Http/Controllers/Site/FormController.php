<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Message;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Mail\InboxNotice;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** booking requests, contact messages and newsletter sign-ups: saved for the admin inbox */
class FormController extends Controller
{
    public function booking(Request $request): RedirectResponse
    {
        if ($this->isBot($request)) {
            return back()->with('sent', __('Thank you! We will get back to you within one working day.'));
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:60'],
            'tour' => ['nullable', 'string', 'max:190'],
            'start' => ['required', 'date', 'after_or_equal:today'],
            'end' => ['nullable', 'date', 'after_or_equal:start'],
            'pax' => ['nullable', 'integer', 'min:1', 'max:40'],
            'msg' => ['nullable', 'string', 'max:5000'],
        ]);
        $tour = ! empty($data['tour']) ? Tour::where('slug', $data['tour'])->first() : null;
        $msg = (string) ($data['msg'] ?? '');
        $option = null;
        if (preg_match('/^Price option: (.{1,40})/', $msg, $m)) {
            $option = $m[1];
        }

        $booking = Booking::create([
            'tour_id' => $tour?->id,
            'tour_name' => $tour ? $tour->tr('title', 'en') : ($data['tour'] ?? null),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'start_date' => $data['start'],
            'end_date' => $data['end'] ?? null,
            'travellers' => $data['pax'] ?? 2,
            'option' => $option,
            'message' => $msg,
            'locale' => App::getLocale(),
            'status' => 'new',
        ]);
        $this->notify($booking);

        return back()->with('sent', __('Thank you! We will get back to you within one working day.'));
    }

    public function contact(Request $request): RedirectResponse
    {
        if ($this->isBot($request)) {
            return back()->with('sent', __('Thank you for your message. We will reply soon.'));
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'subject' => ['nullable', 'string', 'max:190'],
            'message' => ['required', 'string', 'max:5000'],
        ]);
        $message = Message::create([
            'name' => $data['name'], 'email' => $data['email'], 'subject' => $data['subject'] ?? null,
            'body' => $data['message'], 'locale' => App::getLocale(),
        ]);
        $this->notify($message);

        return back()->with('sent', __('Thank you for your message. We will reply soon.'));
    }

    public function newsletter(Request $request): RedirectResponse
    {
        if ($this->isBot($request)) {
            return back()->with('sent', __('Thank you for subscribing!'));
        }
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:190'],
            'country' => ['nullable', 'string', 'max:80'],
        ]);
        Message::create([
            'name' => $data['email'], 'email' => $data['email'], 'subject' => 'Newsletter',
            'body' => 'Newsletter subscription'.(! empty($data['country']) ? "\nCountry / Region: ".$data['country'] : ''),
            'locale' => App::getLocale(),
        ]);

        return back()->with('sent', __('Thank you for subscribing!'));
    }

    /** mail the team; the request is already saved, so a mail problem never fails the form */
    protected function notify(Booking|Message $item): void
    {
        $to = config('site.notify.to');
        if (! $to) {
            return;
        }
        try {
            Mail::mailer(config('site.notify.mailer'))->to($to)->send(new InboxNotice($item));
        } catch (\Throwable $e) {
            Log::error('notification mail failed', ['item' => $item::class.'#'.$item->id, 'error' => $e->getMessage()]);
        }
    }

    /** a hidden field people never see; bots fill it */
    protected function isBot(Request $request): bool
    {
        return filled($request->input('website'));
    }
}
