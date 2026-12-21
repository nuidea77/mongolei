<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\Faq;
use App\Models\Message;
use App\Models\Page;

class PagesRenderTest extends AdminTestCase
{
    public function test_every_admin_page_renders(): void
    {
        $tour = $this->seedContent();
        $this->actingAsAdmin();

        $urls = [
            route('admin.dashboard'), route('admin.users.index'), route('admin.users.create'),
            route('admin.tours.index'),
            route('admin.tours.index', ['q' => 'naadam', 'status' => 'published', 'sort' => 'title', 'dir' => 'desc']),
            route('admin.tours.create'),
            route('admin.tours.edit', $tour),
            route('admin.pages.create'),
            route('admin.pages.create', ['type' => 'blog']),
            route('admin.faqs.index'),
            route('admin.faqs.create'),
            route('admin.faqs.edit', Faq::first()),
            route('admin.settings.edit'),
            route('admin.ui-strings.index'),
            route('admin.ui-strings.index', ['q' => 'tour', 'page' => 2]),
            route('admin.bookings.index'),
            route('admin.bookings.index', ['status' => 'new']),
            route('admin.bookings.show', Booking::first()),
            route('admin.messages.index'),
            route('admin.messages.index', ['filter' => 'unread']),
            route('admin.account.edit'),
        ];
        foreach (array_keys(Page::TYPES) as $type) {
            $urls[] = route('admin.pages.index', ['type' => $type]);
        }
        foreach (Page::all() as $page) {
            $urls[] = route('admin.pages.edit', $page);
        }

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }

        $this->get(route('admin.dashboard'))->assertSee('Bookings')->assertSee('Anna')->assertSee('View site');
        $this->get(route('admin.tours.edit', $tour))->assertSee('Naadam Tour KO')->assertSee('data-lang-switch', false);
    }

    public function test_message_show_marks_read_and_delete(): void
    {
        $this->seedContent();
        $this->actingAsAdmin();
        $m = Message::first();
        $this->assertNull($m->read_at);

        $this->get(route('admin.messages.show', $m))->assertOk()->assertSee('Question');
        $this->assertNotNull($m->fresh()->read_at);

        $this->delete(route('admin.messages.destroy', $m))->assertRedirect(route('admin.messages.index'));
        $this->assertDatabaseMissing('messages', ['id' => $m->id]);
    }

    public function test_booking_status_update_and_delete(): void
    {
        $this->seedContent();
        $this->actingAsAdmin();
        $b = Booking::first();

        $this->patch(route('admin.bookings.update', $b), ['status' => 'confirmed'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('confirmed', $b->fresh()->status);

        $this->patch(route('admin.bookings.update', $b), ['status' => 'bogus'])->assertSessionHasErrors('status');
        $this->assertSame('confirmed', $b->fresh()->status);

        $this->delete(route('admin.bookings.destroy', $b))->assertRedirect(route('admin.bookings.index'));
        $this->assertDatabaseMissing('bookings', ['id' => $b->id]);
    }
}
