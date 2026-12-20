<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourDay extends Model
{
    use HasTranslations;

    protected array $translatable = ['title', 'body'];

    protected $fillable = ['tour_id', 'label', 'title', 'body', 'sort'];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
