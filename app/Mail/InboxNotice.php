<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Message;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** "a new booking request / message arrived" mail for the team */
class InboxNotice extends Mailable
{
    public function __construct(public Booking|Message $item) {}

    public function envelope(): Envelope
    {
        $item = $this->item;
        $subject = $item instanceof Booking
            ? 'New booking request: '.($item->tour_name ?: 'tour not chosen').' — '.$item->name
            : 'New message: '.($item->subject ?: 'no subject').' — '.$item->name;

        return new Envelope(
            from: new Address(config('site.notify.from'), config('site.notify.from_name')),
            replyTo: [new Address($item->email, $item->name)],
            subject: $subject,
        );
    }

    public function content(): Content
    {
        $item = $this->item;
        if ($item instanceof Booking) {
            $rows = [
                'Tour' => $item->tour_name ?: '—',
                'Name' => $item->name,
                'Email' => $item->email,
                'Phone' => $item->phone ?: '—',
                'Start date' => $item->start_date?->format('d M Y') ?: '—',
                'End date' => $item->end_date?->format('d M Y') ?: '—',
                'Travellers' => (string) $item->travellers,
                'Language' => strtoupper((string) $item->locale),
            ];
            $text = (string) $item->message;
            $link = route('admin.bookings.show', $item);
            $title = 'New booking request';
        } else {
            $rows = [
                'Name' => $item->name,
                'Email' => $item->email,
                'Subject' => $item->subject ?: '—',
                'Language' => strtoupper((string) $item->locale),
            ];
            $text = (string) $item->body;
            $link = route('admin.messages.show', $item);
            $title = 'New message';
        }

        return new Content(view: 'mail.inbox-notice', text: 'mail.inbox-notice-text', with: compact('rows', 'text', 'link', 'title'));
    }
}
