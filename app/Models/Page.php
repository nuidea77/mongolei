<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasTranslations;

    /** kinds of page and the address each is shown at */
    public const TYPES = [
        'page' => 'Pages',
        'season' => 'Seasons',
        'stay' => 'Where to stay',
        'legal' => 'Legal',
        'blog' => 'Blog',
    ];

    protected array $translatable = ['title', 'excerpt', 'body'];

    protected $fillable = ['type', 'slug', 'title', 'excerpt', 'body', 'hero_image', 'is_published', 'sort'];

    protected $casts = ['is_published' => 'boolean'];

    public function scopeOfType(Builder $q, string $type): Builder
    {
        return $q->where('type', $type)->where('is_published', true)->orderBy('sort')->orderBy('id');
    }

    public function url(): string
    {
        return match ($this->type) {
            'season' => lroute('season', $this->slug),
            'stay' => lroute('stay.show', $this->slug),
            'blog' => lroute('blog.show', $this->slug),
            default => lroute('page', $this->slug),
        };
    }
}
