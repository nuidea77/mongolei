<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

/** an entry of a list tours pick from: a category (or region), an activity or a kind of stay */
class Term extends Model
{
    use HasTranslations;

    public const TYPES = [
        'category' => ['Regions & categories', 'categories'],
        'activity' => ['Activities', 'activities'],
        'stay' => ['Where to stay', 'stays'],
    ];

    protected array $translatable = ['name'];

    protected $fillable = ['type', 'key', 'name', 'is_region', 'icon', 'image', 'page', 'sort'];

    protected $casts = ['is_region' => 'boolean', 'sort' => 'integer'];

    /** @var array<string, Collection> one query per type and request */
    protected static array $lists = [];

    protected static function booted(): void
    {
        static::saved(fn () => static::$lists = []);
        static::deleted(fn () => static::$lists = []);
    }

    public function scopeSorted(Builder $q): Builder
    {
        return $q->orderBy('sort')->orderBy('id');
    }

    /** every term of a type, keyed by key, in their order */
    public static function list(string $type): Collection
    {
        if (! isset(static::$lists[$type])) {
            try {
                static::$lists[$type] = static::query()->where('type', $type)->sorted()->get()->keyBy('key');
            } catch (Throwable) {
                static::$lists[$type] = new Collection; // before the database update has run
            }
        }

        return static::$lists[$type];
    }

    public static function flush(): void
    {
        static::$lists = [];
    }

    /** the name of a key in the current language (the key itself when the list lacks it) */
    public static function label(string $type, ?string $key, ?string $locale = null): string
    {
        if ($key === null || $key === '') {
            return '';
        }
        $t = static::list($type)->get($key);

        return $t ? $t->tr('name', $locale) : $key;
    }

    /** region keys, in their order */
    public static function regionKeys(): array
    {
        return static::list('category')->filter(fn (Term $t) => $t->is_region)->keys()->all();
    }

    /** how many tours use this term */
    public function tourCount(): int
    {
        $col = static::TYPES[$this->type][1];

        return Tour::query()->whereJsonContains($col, $this->key)->count();
    }
}
