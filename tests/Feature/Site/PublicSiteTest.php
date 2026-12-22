<?php

namespace Tests\Feature\Site;

use App\Mail\InboxNotice;
use App\Models\Booking;
use App\Models\Message;
use App\Models\Page;
use App\Models\Tour;
use App\Models\UiString;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // the whole site's content, inside this test's transaction (other test classes may have migrated without it)
        $this->seed();
    }

    public static function pages(): array
    {
        $out = [];
        foreach (['', '/de', '/ko'] as $p) {
            foreach (['/', '/tours', '/tours/naadam-tour', '/stay', '/stay/ger-camp', '/seasons/winter', '/blog',
                '/blog/information-about-the-weather', '/faq', '/contact', '/about-us', '/about-mongolia', '/terms',
                '/privacy', '/refund'] as $u) {
                $url = $p.($u === '/' && $p ? '' : $u);
                $out[$url ?: '/'] = [$url ?: '/'];
            }
        }

        return $out;
    }

    /** @dataProvider pages */
    #[\PHPUnit\Framework\Attributes\DataProvider('pages')]
    public function test_every_page_renders(string $url): void
    {
        $res = $this->get($url);
        $res->assertOk();
        $lang = str_starts_with($url, '/de') ? 'de' : (str_starts_with($url, '/ko') ? 'ko' : 'en');
        $res->assertSee('<html lang="'.$lang.'"', false);
    }

    public function test_tour_page_is_in_the_chosen_language(): void
    {
        $this->get('/ko/tours/naadam-tour')->assertSee('나담 축제 투어')->assertSee('1일차')->assertSee('14일 · 13박');
        $this->get('/de/tours/naadam-tour')->assertSee('Tag 1')->assertSee('14 Tage · 13 Nächte');
        $this->get('/tours/naadam-tour')->assertSee('Day 1')->assertSee('14 days · 13 nights');
    }

    public function test_language_switch_links_point_to_the_same_page(): void
    {
        $this->get('/tours/naadam-tour')
            ->assertSee('data-url-de="'.url('/de/tours/naadam-tour').'"', false)
            ->assertSee('data-url-ko="'.url('/ko/tours/naadam-tour').'"', false);
    }

    public function test_unpublished_and_unknown_pages_are_404(): void
    {
        Tour::where('slug', 'naadam-tour')->update(['is_published' => false]);
        $this->get('/tours/naadam-tour')->assertNotFound();
        $this->get('/tours/does-not-exist')->assertNotFound();
        $this->get('/de/no-such-page')->assertNotFound()->assertSee('Seite nicht gefunden');
        Page::where('slug', 'terms')->update(['is_published' => false]);
        $this->get('/terms')->assertNotFound();
    }

    public function test_edits_in_the_database_show_on_the_site(): void
    {
        $t = Tour::where('slug', 'naadam-tour')->first();
        $t->update(['title' => ['en' => 'Naadam Special', 'de' => 'Naadam Spezial', 'ko' => '나담 스페셜']]);
        $this->get('/de/tours/naadam-tour')->assertSee('Naadam Spezial');
        $this->get('/ko/tours')->assertSee('나담 스페셜');
    }

    public function test_ui_text_override_from_the_admin(): void
    {
        UiString::create(['key' => 'Plan my trip', 'en' => 'Start planning', 'de' => 'Reise planen!', 'ko' => '']);
        $this->get('/')->assertSee('Start planning');
        $this->get('/de')->assertSee('Reise planen!');
        $this->get('/ko')->assertSee(__('Plan my trip', [], 'ko'));
    }

    public function test_booking_request_is_saved(): void
    {
        $this->from('/ko/tours/naadam-tour')->post('/ko/booking', [
            'name' => 'Kim', 'email' => 'kim@example.com', 'tour' => 'naadam-tour',
            'start' => now()->addMonth()->toDateString(), 'pax' => 3, 'msg' => 'Price option: Basic Option',
        ])->assertRedirect('/ko/tours/naadam-tour')->assertSessionHas('sent');

        $b = Booking::first();
        $this->assertSame('Naadam Tour', $b->tour_name);
        $this->assertSame('ko', $b->locale);
        $this->assertSame(3, (int) $b->travellers);
        $this->assertSame('Basic Option', $b->option);
        $this->assertSame('new', $b->status);
    }

    public function test_booking_is_validated(): void
    {
        $this->from('/')->post('/booking', ['name' => '', 'email' => 'nope', 'start' => '2000-01-01'])
            ->assertRedirect('/')->assertSessionHasErrors(['name', 'email', 'start']);
        $this->assertSame(0, Booking::count());
    }

    public function test_bots_filling_the_hidden_field_are_ignored(): void
    {
        $this->post('/contact', ['name' => 'Bot', 'email' => 'b@example.com', 'message' => 'spam', 'website' => 'x'])
            ->assertSessionHas('sent');
        $this->assertSame(0, Message::count());
    }

    public function test_contact_and_newsletter_are_saved(): void
    {
        $this->post('/de/contact', ['name' => 'Anna', 'email' => 'anna@example.com', 'subject' => 'Frage', 'message' => 'Hallo'])
            ->assertSessionHas('sent');
        $this->post('/newsletter', ['email' => 'n@example.com', 'country' => 'Germany'])->assertSessionHas('sent');
        $this->assertSame(2, Message::count());
        $this->assertSame('de', Message::where('email', 'anna@example.com')->value('locale'));
    }

    public function test_html_in_form_fields_is_escaped_on_the_site(): void
    {
        Tour::where('slug', 'naadam-tour')->first()->update(['places' => [['en' => '<script>x</script>', 'de' => 'a', 'ko' => 'b']]]);
        $this->get('/tours/naadam-tour')->assertDontSee('<script>x</script>', false);
    }

    public function test_new_booking_and_message_are_mailed_to_the_team(): void
    {
        Mail::fake();
        $this->post('/booking', [
            'name' => 'Kim', 'email' => 'kim@example.com', 'tour' => 'naadam-tour',
            'start' => now()->addMonth()->toDateString(), 'pax' => 3, 'msg' => 'We are <b>three</b>',
        ])->assertSessionHas('sent');
        $this->post('/contact', ['name' => 'Anna', 'email' => 'anna@example.com', 'subject' => 'Frage', 'message' => 'Hallo'])->assertSessionHas('sent');
        $this->post('/newsletter', ['email' => 'n@example.com'])->assertSessionHas('sent');

        Mail::assertSent(InboxNotice::class, 2);
        Mail::assertSent(InboxNotice::class, function (InboxNotice $mail) {
            return $mail->item instanceof Booking
                && $mail->hasTo('info@mongoleitour.com') && $mail->hasFrom('host@mongoleitour.com') && $mail->hasReplyTo('kim@example.com')
                && str_contains($mail->envelope()->subject, 'Naadam Tour');
        });
        Mail::assertSent(InboxNotice::class, fn (InboxNotice $mail) => $mail->item instanceof Message && $mail->hasReplyTo('anna@example.com'));

        // the mail body renders, with the customer's text escaped
        $html = (new InboxNotice(Booking::first()))->render();
        $this->assertStringContainsString('We are &lt;b&gt;three&lt;/b&gt;', $html);
        $this->assertStringContainsString('/admin/bookings/', $html);
    }

    public function test_a_mail_failure_does_not_fail_the_form(): void
    {
        config(['site.notify.mailer' => 'broken']);
        config(['mail.mailers.broken' => ['transport' => 'smtp', 'host' => '127.0.0.1', 'port' => 1, 'timeout' => 1]]);
        $this->post('/contact', ['name' => 'Anna', 'email' => 'anna@example.com', 'message' => 'Hallo'])->assertSessionHas('sent');
        $this->assertSame(1, Message::count());
    }

    public function test_terms_are_those_of_steppenwind_tour_since_2012(): void
    {
        foreach (['/terms' => 'since 2012', '/de/terms' => 'seit 2012', '/ko/terms' => '2012년부터'] as $url => $since) {
            $this->get($url)->assertOk()->assertSee('Steppenwind Tour')->assertSee($since)->assertDontSee('Arvaintsatsal');
        }

        $html = \App\Support\TermsBrand::apply('<p>Arvaintsatsal LLC and Arvaintsatsal travel LLC</p>', 'en');
        $this->assertSame($html, \App\Support\TermsBrand::apply($html, 'en'), 'running it twice changes nothing');
    }
}
