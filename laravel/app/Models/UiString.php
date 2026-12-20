<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class UiString extends Model
{
    protected $fillable = ['key', 'en', 'de', 'ko'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('ui_strings'));
        static::deleted(fn () => Cache::forget('ui_strings'));
    }

    /** [locale => [key => text]] for the texts changed in the admin */
    public static function overrides(): array
    {
        return Cache::rememberForever('ui_strings', function () {
            $out = ['en' => [], 'de' => [], 'ko' => []];
            foreach (static::all() as $s) {
                foreach ($out as $l => $_) {
                    if (($s->{$l} ?? '') !== '') {
                        $out[$l][$s->key] = $s->{$l};
                    }
                }
            }

            return $out;
        });
    }
}
