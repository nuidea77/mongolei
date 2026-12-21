<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    protected $casts = ['value' => 'array'];

    public static function all_(): array
    {
        return Cache::rememberForever('settings', fn () => static::query()->get()->pluck('value', 'key')->all());
    }

    /** a setting; translated values ({"en":..,"de":..,"ko":..}) come back in the current language */
    public static function get(string $key, mixed $default = null): mixed
    {
        $v = static::all_()[$key] ?? null;
        if (is_array($v) && array_key_exists('en', $v)) {
            $l = App::getLocale();

            return ($v[$l] ?? '') !== '' ? $v[$l] : ($v['en'] ?? $default);
        }

        return $v ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('settings');
    }
}
