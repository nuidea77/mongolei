<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;

class Tour extends Model
{
    use HasTranslations;

    protected array $translatable = ['title', 'summary', 'overview', 'details'];

    protected $fillable = [
        'slug', 'title', 'summary', 'overview', 'details', 'categories', 'places', 'activities', 'stays',
        'prices', 'price_from', 'days', 'nights', 'hero_image', 'gallery', 'is_popular', 'is_published', 'sort',
    ];

    protected $casts = [
        'categories' => 'array', 'places' => 'array', 'activities' => 'array', 'stays' => 'array',
        'prices' => 'array', 'gallery' => 'array', 'is_popular' => 'boolean', 'is_published' => 'boolean',
    ];

    public function tourDays(): HasMany
    {
        return $this->hasMany(TourDay::class)->orderBy('sort');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->orderBy('sort')->orderBy('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** place names in the current language */
    public function placeNames(?string $locale = null): array
    {
        $locale ??= App::getLocale();

        return array_map(fn ($p) => is_array($p) ? (($p[$locale] ?? '') ?: ($p['en'] ?? '')) : (string) $p, $this->places ?? []);
    }

    /** the first category that is a region (not "top" or "signature") */
    public function regions(): array
    {
        $regions = Term::regionKeys();
        $r = array_values(array_filter($this->categories ?? [], fn ($c) => in_array($c, $regions, true)));

        return $r ?: array_slice($this->categories ?? [], 0, 1);
    }

    public function durationLabel(): string
    {
        return $this->nights
            ? __(':d days · :n nights', ['d' => $this->days, 'n' => $this->nights])
            : __(':d days', ['d' => $this->days]);
    }

    /** group sizes that have a price per person */
    public const GROUP_SIZES = [1, 2, 3, 4, 5, 6];

    /** price per person (euro) by group size, only the sizes that have one: [2 => 2820, 3 => 2230, …] */
    public function perPerson(): array
    {
        $out = [];
        foreach (self::GROUP_SIZES as $n) {
            $v = (int) (($this->prices ?? [])[$n] ?? ($this->prices ?? [])[(string) $n] ?? 0);
            if ($v > 0) {
                $out[$n] = $v;
            }
        }

        return $out;
    }

    /** "Prices from 900€" in the current language */
    public function priceLabel(): string
    {
        return $this->price_from ? __('Prices from :p€', ['p' => $this->price_from]) : '';
    }

    /** the tag on a tour card: its first category */
    public function tagLabel(): string
    {
        return Term::label('category', $this->categories[0] ?? '');
    }

    public function regionLabels(): array
    {
        return array_map(fn ($c) => Term::label('category', $c), $this->regions());
    }

    /** [key => place] for the destination filter, one name per place */
    public function destinations(): array
    {
        $out = [];
        foreach ($this->places ?? [] as $p) {
            $en = is_array($p) ? ($p['en'] ?? '') : (string) $p;
            $en = config('site.place_alias.'.$en, $en);
            if ($en !== '') {
                $out[\Illuminate\Support\Str::slug($en)] = $p;
            }
        }

        return $out;
    }

    public function images(): array
    {
        return array_values(array_unique(array_filter([$this->hero_image, ...($this->gallery ?? [])])));
    }
}
