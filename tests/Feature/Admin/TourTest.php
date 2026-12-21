<?php

namespace Tests\Feature\Admin;

use App\Models\Tour;

class TourTest extends AdminTestCase
{
    protected function payload(array $over = []): array
    {
        return array_replace_recursive([
            'slug' => '',
            'title' => ['en' => 'Gobi Adventure', 'de' => 'Gobi Abenteuer', 'ko' => '고비 모험'],
            'summary' => ['en' => 'Sand', 'de' => 'Sand DE', 'ko' => '모래'],
            'overview' => ['en' => '<p>Hello <strong>Gobi</strong></p><script>alert(1)</script>', 'de' => '<p onclick="x()">Hallo</p>', 'ko' => '<p>안녕</p>'],
            'details' => ['en' => '<p><a href="javascript:alert(1)">bad</a> <a href="https://ok.example">ok</a></p>', 'de' => '', 'ko' => ''],
            'categories' => ['south', 'top', 'unknown', ''],
            'activities' => 'camel, hiking',
            'stays' => ['ger'],
            'places' => [['en' => 'Dalanzadgad', 'de' => 'Dalandsadgad', 'ko' => '달란자드가드'], ['en' => '', 'de' => '', 'ko' => '']],
            'itinerary' => [
                ['label' => '1', 'title' => ['en' => 'Arrive', 'de' => 'Ankunft', 'ko' => '도착'], 'body' => ['en' => '<p>Day one</p>', 'de' => '<p>Tag eins</p>', 'ko' => '<p>첫날</p>']],
                ['label' => '2-3', 'title' => ['en' => 'Dunes', 'de' => 'Dünen', 'ko' => '사구'], 'body' => ['en' => '<p style="color:red" class="x">Dunes</p>', 'de' => '', 'ko' => '']],
            ],
            'prices' => ['1' => '', '2' => '2000', '3' => '', '4' => '1500', '5' => '', '6' => ''],
            'days' => '8', 'nights' => '7',
            'hero_image' => '', 'gallery' => ['/storage/uploads/a.jpg', '/assets/img/b.jpg', ''],
            'is_published' => '1', 'sort' => '3',
        ], $over);
    }

    public function test_create_tour_with_three_languages_and_itinerary(): void
    {
        $this->actingAsAdmin();
        $res = $this->post(route('admin.tours.store'), $this->payload());
        $res->assertSessionHasNoErrors();

        $tour = Tour::where('slug', 'gobi-adventure')->firstOrFail();
        $res->assertRedirect(route('admin.tours.edit', $tour));

        $this->assertSame(['en' => 'Gobi Adventure', 'de' => 'Gobi Abenteuer', 'ko' => '고비 모험'], $tour->title);
        $this->assertSame(['top', 'south'], $tour->categories, 'only listed keys, in the list order');
        $this->assertSame(['hiking', 'camel'], $tour->activities);
        $this->assertCount(1, $tour->places);
        $this->assertSame('/storage/uploads/a.jpg', $tour->hero_image, 'first gallery image becomes the hero');
        $this->assertSame(['/storage/uploads/a.jpg', '/assets/img/b.jpg'], $tour->gallery);
        $this->assertFalse($tour->is_popular);
        $this->assertTrue($tour->is_published);

        // html is cleaned
        $this->assertStringNotContainsString('<script', $tour->overview['en']);
        $this->assertStringContainsString('<strong>Gobi</strong>', $tour->overview['en']);
        $this->assertStringNotContainsString('onclick', $tour->overview['de']);
        $this->assertStringNotContainsString('javascript:', $tour->details['en']);
        $this->assertStringContainsString('href="https://ok.example"', $tour->details['en']);

        // one price per person by group size; "from" is the lowest
        $this->assertSame([2 => 2000, 4 => 1500], $tour->perPerson());
        $this->assertSame(1500, $tour->price_from);

        $days = $tour->tourDays()->get();
        $this->assertCount(2, $days);
        $this->assertSame('2-3', $days[1]->label);
        $this->assertSame('사구', $days[1]->title['ko']);
        $this->assertSame('<p>Dunes</p>', $days[1]->body['en']);
    }

    public function test_update_tour_replaces_itinerary_and_can_clear_prices(): void
    {
        $tour = $this->seedContent();
        $this->actingAsAdmin();

        $payload = $this->payload(['slug' => 'naadam-tour', 'title' => ['en' => 'Naadam Festival', 'de' => 'Naadam Fest', 'ko' => '나담']]);
        $payload['itinerary'] = [['label' => '1', 'title' => ['en' => 'Only day', 'de' => 'Einziger Tag', 'ko' => '하루'], 'body' => ['en' => '<p>x</p>', 'de' => '<p>y</p>', 'ko' => '<p>z</p>']]];
        $payload['prices'] = array_fill_keys(['1', '2', '3', '4', '5', '6'], '');

        $this->put(route('admin.tours.update', $tour), $payload)->assertSessionHasNoErrors()->assertRedirect(route('admin.tours.edit', 'naadam-tour'));

        $tour->refresh();
        $this->assertSame('Naadam Fest', $tour->title['de']);
        $this->assertNull($tour->prices);
        $this->assertSame(900, $tour->price_from, 'without prices the old "from" figure stays');
        $this->assertCount(1, $tour->tourDays);
        $this->assertSame('하루', $tour->tourDays[0]->title['ko']);
    }

    public function test_prices_must_be_whole_euros(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.tours.store'), $this->payload(['prices' => ['2' => 'abc', '3' => '-5']]))
            ->assertSessionHasErrors(['prices.2', 'prices.3']);
    }

    public function test_validation_errors_are_in_mongolian(): void
    {
        $tour = $this->seedContent();
        $this->actingAsAdmin();

        $this->post(route('admin.tours.store'), $this->payload(['slug' => 'naadam-tour']))->assertSessionHasErrors('slug');
        $this->post(route('admin.tours.store'), $this->payload(['title' => ['en' => '']]))->assertSessionHasErrors('title.en');
        $this->assertStringContainsString('is required', session('errors')->first('title.en'));

        // the form shows the old input again
        $this->get(route('admin.tours.create'))->assertOk()->assertSee('Dalanzadgad');
    }

    public function test_slug_is_made_unique_from_the_title(): void
    {
        $this->seedContent();
        $this->actingAsAdmin();
        $this->post(route('admin.tours.store'), $this->payload(['title' => ['en' => 'Naadam Tour']]))->assertSessionHasNoErrors();
        $this->assertTrue(Tour::where('slug', 'naadam-tour-2')->exists());
    }

    public function test_toggle_duplicate_and_delete(): void
    {
        $tour = $this->seedContent();
        $this->actingAsAdmin();

        $this->put(route('admin.tours.update', $tour), ['toggle' => 'is_published'])->assertRedirect();
        $this->assertFalse($tour->fresh()->is_published);

        $this->post(route('admin.tours.duplicate', $tour))->assertRedirect(route('admin.tours.edit', 'naadam-tour-copy'));
        $copy = Tour::where('slug', 'naadam-tour-copy')->firstOrFail();
        $this->assertFalse($copy->is_published);
        $this->assertCount(1, $copy->tourDays);

        $this->delete(route('admin.tours.destroy', $tour))->assertRedirect(route('admin.tours.index'));
        $this->assertDatabaseMissing('tours', ['id' => $tour->id]);
        $this->assertDatabaseMissing('tour_days', ['tour_id' => $tour->id]);
    }

    public function test_packed_form_post_is_unpacked_before_saving(): void
    {
        $tour = $this->seedContent();
        $this->actingAsAdmin();

        $payload = $this->payload(['slug' => 'naadam-tour', 'title' => ['en' => 'Packed', 'de' => 'Gepackt', 'ko' => '포장']]);
        $payload['itinerary'] = [['label' => '1', 'title' => $this->tri('Day'), 'body' => ['en' => '<p style="color:red"><img src="/a.jpg"></p>', 'de' => '', 'ko' => '']]];
        $payload['prices'] = ['1' => '', '2' => '2100', '3' => '', '4' => '', '5' => '', '6' => ''];
        $pairs = [];
        foreach (explode('&', http_build_query($payload)) as $part) {
            [$k, $v] = array_pad(explode('=', $part, 2), 2, '');
            $pairs[] = [urldecode($k), urldecode($v)];
        }

        $this->put(route('admin.tours.update', $tour), ['_payload' => base64_encode(json_encode($pairs))])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.tours.edit', 'naadam-tour'));

        $tour->refresh();
        $this->assertSame('포장', $tour->title['ko']);
        $this->assertSame([2 => 2100], $tour->perPerson());
        $this->assertStringContainsString('<img src="/a.jpg"', $tour->tourDays()->first()->body['en']);
    }

    public function test_packed_names_unpack_like_php(): void
    {
        $pairs = [['a[]', '1'], ['a[]', '2'], ['b[x][y]', 'z'], ['c', 'd'], ['e[0][n]', 'p'], ['e[0][m]', 'q']];
        $req = \Illuminate\Http\Request::create('/admin/x', 'POST', ['_token' => 't', '_payload' => base64_encode(json_encode($pairs))]);
        (new \App\Http\Middleware\UnpackFormPayload)->handle($req, fn () => response('ok'));
        $this->assertSame(['_token' => 't', 'a' => ['1', '2'], 'b' => ['x' => ['y' => 'z']], 'c' => 'd', 'e' => [['n' => 'p', 'm' => 'q']]], $req->request->all());
    }
}
