<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasTranslations;

    protected array $translatable = ['group', 'question', 'answer'];

    protected $fillable = ['group', 'question', 'answer', 'sort'];
}
