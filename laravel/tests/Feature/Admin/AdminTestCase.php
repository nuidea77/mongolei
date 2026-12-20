<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\Faq;
use App\Models\Message;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class AdminTestCase extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['is_admin' => true, 'email' => 'boss@example.com', 'password' => 'secret-pass']);
    }

    protected function actingAsAdmin(): static
    {
        return $this->actingAs($this->admin());
    }

    protected function tri(string $en): array
    {
        return ['en' => $en, 'de' => $en.' DE', 'ko' => $en.' KO'];
    }

    /** a small set of content like the seeder makes */
    protected function seedContent(): Tour
    {
        $tour = Tour::query()->create([
            'slug' => 'naadam-tour', 'title' => $this->tri('Naadam Tour'), 'summary' => $this->tri('Summary'),
            'overview' => $this->tri('<p>Overview</p>'), 'details' => $this->tri('<p>Details</p>'),
            'categories' => ['top', 'central'], 'places' => [$this->tri('Ulaanbaatar')], 'activities' => ['naadam'], 'stays' => ['ger'],
            'price_options' => [
                'title' => $this->tri('Price per person'),
                'sizes' => [['n' => 2, 'label' => $this->tri('2 persons')], ['n' => 3, 'label' => $this->tri('3 persons')]],
                'levels' => [['name' => $this->tri('Basic'), 'prices' => ['2' => $this->tri('€2,000'), '3' => $this->tri('€1,800')]]],
            ],
            'price_from' => 900, 'days' => 14, 'nights' => 13, 'hero_image' => '/assets/img/a.jpg', 'gallery' => ['/assets/img/a.jpg', '/assets/img/b.jpg'],
            'is_popular' => true, 'is_published' => true, 'sort' => 1,
        ]);
        $tour->tourDays()->create(['label' => '1', 'title' => $this->tri('Arrival'), 'body' => $this->tri('<p>Hotel</p>'), 'sort' => 1]);

        foreach (array_keys(Page::TYPES) as $i => $type) {
            Page::query()->create(['type' => $type, 'slug' => "$type-one", 'title' => $this->tri(ucfirst($type)), 'excerpt' => $this->tri('Ex'), 'body' => $this->tri('<p>Body</p>'), 'sort' => $i]);
        }
        Faq::query()->create(['group' => $this->tri('General'), 'question' => $this->tri('Why?'), 'answer' => $this->tri('<p>Because</p>'), 'sort' => 1]);
        Booking::query()->create(['tour_id' => $tour->id, 'tour_name' => 'Naadam Tour', 'name' => 'Anna', 'email' => 'anna@example.com', 'travellers' => 2, 'status' => 'new']);
        Message::query()->create(['name' => 'Ben', 'email' => 'ben@example.com', 'subject' => 'Hello', 'body' => 'Question']);
        Setting::put('contact.phone', '+976 1');
        Setting::put('contact.address', $this->tri('Ulaanbaatar'));
        Setting::put('home.hero_title', ['en' => 'The <em>endless</em> sky', 'de' => '', 'ko' => '']);
        Setting::put('home.hero_images', ['/assets/img/a.jpg']);
        Setting::put('home.seasons', [['slug' => 'spring', 'image' => '/assets/img/s.jpg', 'months' => $this->tri('March'), 'text' => $this->tri('Spring')]]);
        Setting::put('home.gallery', [['image' => '/assets/img/g.jpg', 'caption' => $this->tri('Gobi')]]);

        return $tour;
    }
}
