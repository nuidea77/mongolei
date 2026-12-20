<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;

/** validation messages and helpers for the {"en","de","ko"} inputs of the admin forms */
trait AdminHelpers
{
    protected const LANGS = ['en', 'de', 'ko'];

    protected function mnMessages(): array
    {
        return [
            'required' => 'The :attribute field is required.',
            'required_with' => 'The :attribute field is required.',
            'string' => 'The :attribute must be text.',
            'max' => 'The :attribute is too long (max :max).',
            'max.file' => 'The :attribute may not be larger than :max KB.',
            'min' => 'The :attribute must be at least :min.',
            'integer' => 'The :attribute must be a whole number.',
            'numeric' => 'The :attribute must be a number.',
            'boolean' => 'The :attribute has an invalid value.',
            'array' => 'The :attribute has an invalid format.',
            'email' => 'The :attribute must be a valid email address.',
            'unique' => 'This :attribute is already taken.',
            'in' => 'The :attribute has an invalid value.',
            'image' => 'The :attribute must be an image.',
            'mimes' => 'The :attribute must be a file of type: :values.',
            'regex' => 'The :attribute has an invalid format.',
            'alpha_dash' => 'The :attribute may only contain Latin letters, numbers and dashes.',
            'confirmed' => 'The :attribute confirmation does not match.',
            'current_password' => 'The current password is wrong.',
            'url' => 'The :attribute must be a valid URL.',
            'uploaded' => 'The :attribute could not be uploaded.',
            'file' => 'The :attribute must be a file.',
        ];
    }

    protected function mnAttributes(): array
    {
        return [
            'slug' => 'Slug (address)', 'title.en' => 'Title (EN)', 'title.de' => 'Title (DE)', 'title.ko' => 'Title (KR)',
            'question.en' => 'Question (EN)', 'answer.en' => 'Answer (EN)', 'group.en' => 'Group (EN)',
            'days' => 'Days', 'nights' => 'Nights', 'price_from' => 'Price from', 'sort' => 'Order',
            'type' => 'Type', 'email' => 'Email', 'name' => 'Name', 'password' => 'New password',
            'current_password' => 'Current password', 'file' => 'File', 'status' => 'Status',
            'itinerary.*.label' => 'Day number', 'hero_image' => 'Main image', 'gallery.*' => 'Image',
            'contact.email' => 'Email', 'contact.phone' => 'Phone',
        ];
    }

    protected function validateMn(Request $request, array $rules, array $attributes = []): array
    {
        return $request->validate($rules, $this->mnMessages(), $attributes + $this->mnAttributes());
    }

    /** {"en","de","ko"} of plain text from the request */
    protected function tri(mixed $value): array
    {
        $value = is_array($value) ? $value : [];
        $out = [];
        foreach (self::LANGS as $l) {
            $out[$l] = trim((string) ($value[$l] ?? ''));
        }

        return $out;
    }

    /** {"en","de","ko"} of cleaned HTML */
    protected function triHtml(mixed $value): array
    {
        return array_map(fn ($v) => HtmlSanitizer::clean($v), $this->tri($value));
    }

    /** "a, b , c" or ["a","b"] → ["a","b","c"] */
    protected function list(mixed $value): array
    {
        if (is_string($value)) {
            $value = explode(',', $value);
        }

        return array_values(array_unique(array_filter(array_map(fn ($v) => trim((string) $v), (array) $value), fn ($v) => $v !== '')));
    }

    /** image paths from the request (keeps /assets/.., /storage/.. and full URLs) */
    protected function paths(mixed $value): array
    {
        return array_values(array_filter(array_map(fn ($v) => trim((string) $v), (array) $value), fn ($v) => $v !== '' && ! preg_match('/^\s*javascript:/i', $v)));
    }
}
