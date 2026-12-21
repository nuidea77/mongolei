<?php

namespace Tests\Feature\Admin;

use App\Models\Term;

class TermTest extends AdminTestCase
{
    public function test_lists_render_for_each_type(): void
    {
        $this->actingAsAdmin();
        foreach (['category' => 'Northern Mongolia', 'activity' => 'Camel riding', 'stay' => 'ger'] as $type => $see) {
            $this->get(route('admin.terms.index', ['type' => $type]))->assertOk()->assertSee($see);
            $this->get(route('admin.terms.create', ['type' => $type]))->assertOk();
        }
        $this->get(route('admin.terms.edit', Term::where('key', 'north')->first()))->assertOk()->assertSee('Region of Mongolia');
    }

    public function test_add_an_activity_and_pick_it_on_a_tour(): void
    {
        $tour = $this->seedContent();
        $this->actingAsAdmin();

        $this->post(route('admin.terms.store'), ['type' => 'activity', 'name' => ['en' => 'Archery', 'de' => 'Bogenschießen', 'ko' => '궁술'], 'icon' => 'flag', 'sort' => 50])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.terms.index', ['type' => 'activity']));
        $term = Term::where('type', 'activity')->where('key', 'archery')->firstOrFail();
        $this->assertSame('궁술', $term->name['ko']);

        $this->get(route('admin.tours.edit', $tour))->assertOk()->assertSee('value="archery"', false);

        app()->setLocale('de');
        $this->assertSame('Bogenschießen', Term::label('activity', 'archery'));
    }

    public function test_region_shows_in_the_menu_and_the_key_cannot_change(): void
    {
        $this->seedContent();
        $this->actingAsAdmin();
        $this->post(route('admin.terms.store'), ['type' => 'category', 'name' => ['en' => 'Gobi Desert'], 'is_region' => '1', 'image' => '/assets/img/g.jpg'])
            ->assertSessionHasNoErrors();
        $gobi = Term::where('key', 'gobi-desert')->firstOrFail();
        $this->assertTrue($gobi->is_region);
        $this->assertContains('gobi-desert', Term::regionKeys());

        $this->put(route('admin.terms.update', $gobi), ['name' => ['en' => 'Gobi'], 'key' => 'other'])->assertSessionHasErrors('key');
        $this->put(route('admin.terms.update', $gobi), ['name' => ['en' => 'Gobi', 'de' => 'Gobi', 'ko' => '고비']])->assertSessionHasNoErrors();
        $this->assertSame('gobi-desert', $gobi->fresh()->key);
        $this->assertFalse($gobi->fresh()->is_region, 'unticked');
    }

    public function test_duplicate_key_and_missing_name_are_refused(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.terms.store'), ['type' => 'category', 'name' => ['en' => 'X'], 'key' => 'north'])->assertSessionHasErrors('key');
        $this->post(route('admin.terms.store'), ['type' => 'category', 'name' => ['en' => '']])->assertSessionHasErrors('name.en');
        // the same key in another list is fine
        $this->post(route('admin.terms.store'), ['type' => 'activity', 'name' => ['en' => 'North'], 'key' => 'north'])->assertSessionHasNoErrors();
    }

    public function test_deleting_removes_it_from_tours(): void
    {
        $tour = $this->seedContent(); // activities: naadam; stays: ger
        $this->actingAsAdmin();
        $this->delete(route('admin.terms.destroy', Term::where('type', 'activity')->where('key', 'naadam')->first()))->assertRedirect();
        $this->assertSame([], $tour->fresh()->activities);
        $this->assertSame(['ger'], $tour->fresh()->stays);
        $this->get('/tours/naadam-tour')->assertOk();
    }

    public function test_stay_links_to_its_page(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.terms.store'), ['type' => 'stay', 'name' => ['en' => 'Yurt'], 'page' => 'no-such-page'])->assertSessionHasErrors('page');
    }
}
