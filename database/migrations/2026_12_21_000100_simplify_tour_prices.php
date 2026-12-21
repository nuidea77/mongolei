<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tour prices become one number per person for each group size 1–6:
 * prices = {"1": 1900, "2": 1500, ...} in euro. The old table (group size × comfort level,
 * text per language) keeps its first level; price_from is the lowest of the prices.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->json('prices')->nullable()->after('price_from');
        });

        foreach (DB::table('tours')->select('id', 'price_options', 'price_from')->get() as $t) {
            $po = json_decode((string) $t->price_options, true) ?: [];
            $level = $po['levels'][0]['prices'] ?? [];
            $prices = [];
            foreach (range(1, 6) as $n) {
                $cell = $level[$n] ?? $level[(string) $n] ?? null;
                $text = is_array($cell) ? ($cell['en'] ?? '') : (string) $cell;
                $value = (int) preg_replace('/\D/', '', $text);
                if ($value > 0) {
                    $prices[(string) $n] = $value;
                }
            }
            DB::table('tours')->where('id', $t->id)->update([
                'prices' => $prices ? json_encode($prices) : null,
                'price_from' => $prices ? min($prices) : $t->price_from,
            ]);
        }

        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn('price_options');
        });
    }

    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->json('price_options')->nullable()->after('stays');
        });
        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn('prices');
        });
    }
};
