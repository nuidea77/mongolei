<?php

namespace Tests\Feature\Admin;

use App\Support\Migrations;
use Illuminate\Support\Facades\DB;

class DatabaseUpdateTest extends AdminTestCase
{
    public function test_pending_migration_shows_a_banner_and_the_button_runs_it(): void
    {
        $tour = $this->seedContent();
        $this->actingAsAdmin();
        $this->assertSame([], Migrations::pending());
        $this->get(route('admin.dashboard'))->assertOk()->assertDontSee('Database update needed');

        // pretend the price change has not run yet
        DB::table('migrations')->where('migration', '2026_12_21_000100_simplify_tour_prices')->delete();
        DB::statement('ALTER TABLE tours ADD price_options JSON NULL');
        DB::statement('ALTER TABLE tours DROP COLUMN prices');
        $old = ['title' => ['en' => 'Price per person'], 'sizes' => [['n' => 2], ['n' => 3], ['n' => 8]], 'levels' => [
            ['name' => ['en' => 'Basic'], 'prices' => ['2' => ['en' => '€2,820', 'de' => '€2.820'], '3' => ['en' => 'on request'], '8' => ['en' => '€900']]],
            ['name' => ['en' => 'Comfort'], 'prices' => ['2' => ['en' => '€3,760']]],
        ]];
        DB::table('tours')->where('id', $tour->id)->update(['price_options' => json_encode($old), 'price_from' => 900]);
        $this->assertSame(['2026_12_21_000100_simplify_tour_prices'], Migrations::pending());
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Database update needed');

        $this->from(route('admin.dashboard'))->post(route('admin.database.update'))
            ->assertRedirect(route('admin.dashboard'))->assertSessionHas('success');
        $this->assertSame([], Migrations::pending());
        $this->assertTrue(\Schema::hasColumn('tours', 'prices'));
        $this->assertFalse(\Schema::hasColumn('tours', 'price_options'));

        // the first level's prices for 1–6 travellers carry over, "from" is the lowest
        $tour->refresh();
        $this->assertSame([2 => 2820], $tour->perPerson());
        $this->assertSame(2820, $tour->price_from);
    }

    public function test_guests_cannot_run_it(): void
    {
        $this->post(route('admin.database.update'))->assertRedirect(route('admin.login'));
    }
}
