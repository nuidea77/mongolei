<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The lists tours pick from, edited in the admin: categories (regions among them), activities and
 * kinds of stay. They were fixed in config/site.php; this moves them, with their German and Korean
 * names, into the database. Tours keep referring to them by key ("north", "camel", "ger").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);           // category | activity | stay
            $table->string('key', 60);            // what tours store
            $table->json('name');                 // {"en": .., "de": .., "ko": ..}
            $table->boolean('is_region')->default(false); // categories: a region of Mongolia (Destinations menu)
            $table->string('icon', 40)->nullable();       // activities: icon on the tour page
            $table->string('image', 500)->nullable();     // regions: photo in the Destinations menu
            $table->string('page', 190)->nullable();      // stays: slug of the "Where to stay" page
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
            $table->unique(['type', 'key']);
        });

        $lang = fn (string $l) => is_file(lang_path("$l.json")) ? (json_decode(file_get_contents(lang_path("$l.json")), true) ?: []) : [];
        [$de, $ko] = [$lang('de'), $lang('ko')];
        $name = fn (string $en) => json_encode(['en' => $en, 'de' => $de[$en] ?? '', 'ko' => $ko[$en] ?? ''], JSON_UNESCAPED_UNICODE);
        $now = now();
        $rows = [];

        $regions = ['central', 'north', 'south', 'east', 'west'];
        $images = [
            'central' => '/assets/img/travels/5uobQEGPK9Xn3vcVe9GA1F10AJs9dyIQvvYdQ0tz.jpg',
            'north' => '/assets/img/travels/IbJlr2RIz4NWvMsS4UBSrdBY65lW1e5HyNdjR5w8.jpg',
            'south' => '/assets/img/travels/1ctCk2CBTp0wHMslI1IZ3K47N4VZwTjTcnImWqtS.jpg',
            'east' => '/assets/img/travels/xwXXsh6VMfAlMy2GTO9ow2KfXrEV5z2OQ6KCz25u.jpg',
            'west' => '/assets/img/travels/utoXQ7heRpgS6dxdV5fPUmaZznBAOofKJkV3vbhF.jpg',
        ];
        $categories = [
            'top' => 'Top Tour', 'signature' => 'Signature Tours', 'central' => 'Central Mongolia', 'north' => 'Northern Mongolia',
            'south' => 'Southern Mongolia & Gobi', 'east' => 'Eastern Mongolia', 'west' => 'Western Mongolia', 'city' => 'City VIP Tour',
        ];
        $i = 0;
        foreach ($categories as $k => $en) {
            $rows[] = ['type' => 'category', 'key' => $k, 'name' => $name($en), 'is_region' => in_array($k, $regions, true),
                'icon' => null, 'image' => $images[$k] ?? null, 'page' => null, 'sort' => ++$i];
        }

        $activities = [
            'naadam' => ['Naadam festival', 'flag'], 'eagle' => ['Eagle Festival', 'bird'], 'ice' => ['Ice Festival', 'snow'],
            'city' => ['City tour', 'city'], 'monastery' => ['Monastery visits', 'temple'], 'museum' => ['Museum visits', 'museum'],
            'folklore' => ['Folklore performance', 'music'], 'hiking' => ['Hiking', 'mountain'], 'horse' => ['Horse riding', 'paw'],
            'camel' => ['Camel riding', 'paw'], 'nomads' => ['Visiting nomadic families', 'ger'],
            'reindeer' => ['Visiting reindeer herders', 'ger'], 'wildlife' => ['Wildlife watching', 'paw'],
            'birds' => ['Birdwatching', 'bird'], 'hotsprings' => ['Hot springs', 'waves'], 'swim' => ['Swimming', 'waves'],
            'boat' => ['Boat trips', 'boat'], 'photo' => ['Photography', 'camera'], 'skate' => ['Ice skating', 'snow'],
            'sled' => ['Dog sledding', 'snow'],
        ];
        $i = 0;
        foreach ($activities as $k => [$en, $icon]) {
            $rows[] = ['type' => 'activity', 'key' => $k, 'name' => $name($en), 'is_region' => false,
                'icon' => $icon, 'image' => null, 'page' => null, 'sort' => ++$i];
        }

        // kinds of stay: named after their "Where to stay" page
        $stays = ['ger' => 'ger-camp', 'nomadic' => 'nomadic-family-stay', 'tent' => 'tent-camping', 'guest' => 'guest-house', 'hotel' => 'hotels'];
        $titles = DB::table('pages')->where('type', 'stay')->pluck('title', 'slug');
        $i = 0;
        foreach ($stays as $k => $slug) {
            $t = json_decode((string) ($titles[$slug] ?? ''), true);
            $rows[] = ['type' => 'stay', 'key' => $k, 'name' => $t ? json_encode($t, JSON_UNESCAPED_UNICODE) : $name(ucfirst($k)),
                'is_region' => false, 'icon' => null, 'image' => null, 'page' => $slug, 'sort' => ++$i];
        }

        // anything tours already use that the lists above miss
        $have = [];
        foreach ($rows as $r) {
            $have[$r['type']][$r['key']] = true;
        }
        $cols = ['categories' => 'category', 'activities' => 'activity', 'stays' => 'stay'];
        foreach (DB::table('tours')->get(array_keys($cols)) as $t) {
            foreach ($cols as $col => $type) {
                foreach ((array) json_decode((string) $t->{$col}, true) as $k) {
                    if (is_string($k) && $k !== '' && empty($have[$type][$k])) {
                        $have[$type][$k] = true;
                        $rows[] = ['type' => $type, 'key' => $k, 'name' => $name(ucfirst($k)), 'is_region' => false,
                            'icon' => $type === 'activity' ? 'flag' : null, 'image' => null, 'page' => null, 'sort' => 100];
                    }
                }
            }
        }

        DB::table('terms')->insert(array_map(fn ($r) => $r + ['created_at' => $now, 'updated_at' => $now], $rows));
    }

    public function down(): void
    {
        Schema::dropIfExists('terms');
    }
};
