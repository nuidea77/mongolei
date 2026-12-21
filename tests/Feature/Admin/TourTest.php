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
            'categories' => ['gobi', 'top', ''],
            'activities' => 'camel, hiking',
            'stays' => ['ger'],
            'places' => [['en' => 'Dalanzadgad', 'de' => 'Dalandsadgad', 'ko' => '달란자드가드'], ['en' => '', 'de' => '', 'ko' => '']],
            'itinerary' => [
                ['label' => '1', 'title' => ['en' => 'Arrive', 'de' => 'Ankunft', 'ko' => '도착'], 'body' => ['en' => '<p>Day one</p>', 'de' => '<p>Tag eins</p>', 'ko' => '<p>첫날</p>']],
                ['label' => '2-3', 'title' => ['en' => 'Dunes', 'de' => 'Dünen', 'ko' => '사구'], 'body' => ['en' => '<p style="color:red" class="x">Dunes</p>', 'de' => '', 'ko' => '']],
            ],
            'price_enabled' => '1',
            'price_options' => [
                'title' => ['en' => 'Price per person', 'de' => 'Preis pro Person', 'ko' => '1인당'],
                'sizes' => [['n' => '2', 'label' => ['en' => '2 persons', 'de' => '2 Personen', 'ko' => '2명']], ['n' => '4', 'label' => ['en' => '4 persons', 'de' => '4 Personen', 'ko' => '4명']]],
                'levels' => [['name' => ['en' => 'Basic', 'de' => 'Basis', 'ko' => '기본'], 'prices' => [['en' => '€2,000', 'de' => '€2.000', 'ko' => '€2,000'], ['en' => '€1,500', 'de' => '€1.500', 'ko' => '€1,500']]]],
            ],
            'price_from' => '1500', 'days' => '8', 'nights' => '7',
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
        $this->assertSame(['gobi', 'top'], $tour->categories);
        $this->assertSame(['camel', 'hiking'], $tour->activities);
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

        // price table stored by group size
        $this->assertSame('€1.500', $tour->price_options['levels'][0]['prices']['4']['de']);
        $this->assertSame(4, $tour->price_options['sizes'][1]['n']);

        $days = $tour->tourDays()->get();
        $this->assertCount(2, $days);
        $this->assertSame('2-3', $days[1]->label);
        $this->assertSame('사구', $days[1]->title['ko']);
        $this->assertSame('<p>Dunes</p>', $days[1]->body['en']);
    }

    public function test_update_tour_replaces_itinerary_and_can_disable_prices(): void
    {
        $tour = $this->seedContent();
        $this->actingAsAdmin();

        $payload = $this->payload(['slug' => 'naadam-tour', 'title' => ['en' => 'Naadam Festival', 'de' => 'Naadam Fest', 'ko' => '나담']]);
        $payload['itinerary'] = [['label' => '1', 'title' => ['en' => 'Only day', 'de' => 'Einziger Tag', 'ko' => '하루'], 'body' => ['en' => '<p>x</p>', 'de' => '<p>y</p>', 'ko' => '<p>z</p>']]];
        unset($payload['price_enabled']);

        $this->put(route('admin.tours.update', $tour), $payload)->assertSessionHasNoErrors()->assertRedirect(route('admin.tours.edit', 'naadam-tour'));

        $tour->refresh();
        $this->assertSame('Naadam Fest', $tour->title['de']);
        $this->assertNull($tour->price_options);
        $this->assertCount(1, $tour->tourDays);
        $this->assertSame('하루', $tour->tourDays[0]->title['ko']);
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
}
