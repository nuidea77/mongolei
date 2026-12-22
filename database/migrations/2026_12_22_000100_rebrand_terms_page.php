<?php

use App\Support\TermsBrand;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Terms and Conditions: Arvaintsatsal LLC becomes Steppenwind Tour, "since 2012" on top. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('pages')->where('slug', 'terms')->get() as $page) {
            $body = json_decode($page->body ?? '{}', true) ?: [];
            foreach ($body as $locale => $html) {
                if (is_string($html) && $html !== '') {
                    $body[$locale] = TermsBrand::apply($html, $locale);
                }
            }
            $excerpt = json_decode($page->excerpt ?? '{}', true) ?: [];
            foreach ($excerpt as $locale => $text) {
                if (is_string($text)) {
                    $excerpt[$locale] = TermsBrand::rename($text);
                }
            }
            $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
            DB::table('pages')->where('id', $page->id)->update([
                'body' => json_encode($body, $flags),
                'excerpt' => json_encode($excerpt, $flags),
            ]);
        }
    }

    public function down(): void {}
};
