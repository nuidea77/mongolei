<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Fills the database with the content of the current website
 * (database/data/*.json, made by tools/export-laravel.mjs in the repository root).
 *
 *   php artisan migrate:fresh --seed
 *
 * The admin login comes from ADMIN_EMAIL / ADMIN_PASSWORD in .env.
 */
class DatabaseSeeder extends Seeder
{
    private array $de = [];

    private array $ko = [];

    public function run(): void
    {
        $this->de = json_decode(file_get_contents(lang_path('de.json')), true);
        $this->ko = json_decode(file_get_contents(lang_path('ko.json')), true);
        $data = fn (string $f) => json_decode(file_get_contents(database_path("data/$f")), true);

        User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@mongoleitour.com')],
            ['name' => 'Admin', 'password' => env('ADMIN_PASSWORD', 'change-me-now'), 'is_admin' => true]
        );

        DB::transaction(function () use ($data) {
            foreach ($data('tours.json') as $t) {
                $days = $t['itinerary'];
                unset($t['itinerary']);
                $tour = Tour::query()->updateOrCreate(['slug' => $t['slug']], $t);
                $tour->tourDays()->delete();
                foreach ($days as $i => $d) {
                    $tour->tourDays()->create($d + ['sort' => $i + 1]);
                }
            }

            foreach ($data('pages.json') as $i => $p) {
                unset($p['key']);
                Page::query()->updateOrCreate(['type' => $p['type'], 'slug' => $p['slug']], $p + ['sort' => $p['sort'] ?? $i + 1]);
            }

            Faq::query()->delete();
            foreach ($data('faqs.json')['items'] as $i => $f) {
                Faq::query()->create($f + ['sort' => $i + 1]);
            }

            $c = $data('contact.json');
            $settings = [
                'contact.phone' => '+976 8907 7667',
                'contact.whatsapp' => '+976 8984 8514',
                'contact.email' => 'Info@mongoleitour.com',
                'contact.address' => ['en' => $c['en']['ps'][0], 'de' => $c['de']['ps'][0], 'ko' => $c['ko']['ps'][0]],
                'contact.map' => $c['en']['map'],
                'social.facebook' => '',
                'social.instagram' => '',
                'social.messenger' => '',
                'home.hero_title' => ['en' => 'The land of the <em>endless</em> sky.', 'de' => 'Das Land des <em>endlosen</em> Himmels.', 'ko' => '<em>끝없는</em> 하늘의 땅.'],
                'home.hero_text' => $this->tri('Ride across open steppe, sleep in a nomad’s ger, stand in the roar of Naadam. Every journey is planned and guided by our local team in Ulaanbaatar.'),
                'home.hero_images' => [
                    '/assets/img/header/lnZd6CJf6GAo9To3mRhgKBO0DRZgpuVc6EyONVmB.jpg',
                    '/assets/img/header/H4SRna6UglnuzWLivsELKOoxqFcuaWSNpfNHFKzX.jpg',
                    '/assets/img/imageupload/Yr1lzOJXieIGy6ySJ6NJZOvIKtvmGJouFIcoICwX.jpg',
                    '/assets/img/header/s7ArhKRxbA756cL97Rg1uAtDZjEUoqRcQVMvee56.jpg',
                    '/assets/img/header/Ik3SotG8Naezb9xJQkTgPJe5AeH1TotWyGsAUbQG.jpg',
                ],
                'home.split_image' => '/assets/img/imageupload/mh1OnPCdsczT3M5MsaRD6dvIJyhAwszm0dPw4Ron.jpg',
                'home.seasons' => [
                    ['slug' => 'spring', 'image' => '/assets/img/header/KrGeGOyI5MpsPRDvMO8MKAAXp7fIfnz6rp42VKjS.jpg', 'months' => $this->tri('March – May'), 'text' => $this->tri('The steppe wakes up, young animals arrive, and the roads are still empty.')],
                    ['slug' => 'summer', 'image' => '/assets/img/imageupload/TfHLmAHjg7Njx4pLRnbnnWmUh0IVVAf7e95p8kDF.jpg', 'months' => $this->tri('June – August'), 'text' => $this->tri('Green valleys and Naadam — the high point of the Mongolian year.')],
                    ['slug' => 'autumn', 'image' => '/assets/img/imageupload/z36b49rn1gaYdiJ2TuOMfYpvi8YEbhKxDHn0Uiv9.jpg', 'months' => $this->tri('September – October'), 'text' => $this->tri('Golden light, clear air and the eagle festivals of the west.')],
                    ['slug' => 'winter', 'image' => '/assets/img/imageupload/Yr1lzOJXieIGy6ySJ6NJZOvIKtvmGJouFIcoICwX.jpg', 'months' => $this->tri('November – February'), 'text' => $this->tri('Frozen lakes, ice festivals and a silence you won’t forget.')],
                ],
                'home.gallery' => [
                    ['image' => '/assets/img/header/H4SRna6UglnuzWLivsELKOoxqFcuaWSNpfNHFKzX.jpg', 'caption' => $this->tri('Gobi Desert')],
                    ['image' => '/assets/img/imageupload/mh1OnPCdsczT3M5MsaRD6dvIJyhAwszm0dPw4Ron.jpg', 'caption' => $this->tri('Eagle hunters')],
                    ['image' => '/assets/img/imageupload/Yr1lzOJXieIGy6ySJ6NJZOvIKtvmGJouFIcoICwX.jpg', 'caption' => $this->tri('Ice Festival')],
                    ['image' => '/assets/img/header/Ik3SotG8Naezb9xJQkTgPJe5AeH1TotWyGsAUbQG.jpg', 'caption' => $this->tri('Monasteries')],
                    ['image' => '/assets/img/imageupload/Jd1VjOq8CcHecpwOuPQLGm3SxhW7KcbwyH3qRPlj.jpg', 'caption' => $this->tri('Reindeer herders')],
                    ['image' => '/assets/img/header/lnZd6CJf6GAo9To3mRhgKBO0DRZgpuVc6EyONVmB.jpg', 'caption' => $this->tri('Open steppe')],
                ],
            ];
            foreach ($settings as $k => $v) {
                Setting::put($k, $v);
            }
        });
    }

    /** an English text with its German and Korean from lang/*.json */
    private function tri(string $en): array
    {
        return ['en' => $en, 'de' => $this->de[$en] ?? $en, 'ko' => $this->ko[$en] ?? $en];
    }
}
