<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;

/** validation with Mongolian messages and helpers for the {"en","de","ko"} inputs of the admin forms */
trait AdminHelpers
{
    protected const LANGS = ['en', 'de', 'ko'];

    protected function mnMessages(): array
    {
        return [
            'required' => ':attribute талбарыг бөглөнө үү.',
            'required_with' => ':attribute талбарыг бөглөнө үү.',
            'string' => ':attribute текст байх ёстой.',
            'max' => ':attribute хэт урт байна (дээд тал нь :max).',
            'max.file' => ':attribute файлын хэмжээ :max KB-аас хэтрэхгүй байх ёстой.',
            'min' => ':attribute хамгийн багадаа :min байх ёстой.',
            'integer' => ':attribute бүхэл тоо байх ёстой.',
            'numeric' => ':attribute тоо байх ёстой.',
            'boolean' => ':attribute буруу утгатай байна.',
            'array' => ':attribute буруу хэлбэртэй байна.',
            'email' => ':attribute зөв имэйл хаяг байх ёстой.',
            'unique' => 'Ийм :attribute аль хэдийн бүртгэлтэй байна.',
            'in' => ':attribute буруу утгатай байна.',
            'image' => ':attribute зураг байх ёстой.',
            'mimes' => ':attribute нь :values төрлийн файл байх ёстой.',
            'regex' => ':attribute буруу хэлбэртэй байна.',
            'alpha_dash' => ':attribute зөвхөн латин үсэг, тоо, зураас агуулна.',
            'confirmed' => ':attribute давтан оруулсантай таарахгүй байна.',
            'current_password' => 'Одоогийн нууц үг буруу байна.',
            'url' => ':attribute зөв холбоос байх ёстой.',
            'uploaded' => ':attribute файлыг хуулж чадсангүй.',
            'file' => ':attribute файл байх ёстой.',
        ];
    }

    protected function mnAttributes(): array
    {
        return [
            'slug' => 'Slug (хаяг)', 'title.en' => 'Гарчиг (EN)', 'title.de' => 'Гарчиг (DE)', 'title.ko' => 'Гарчиг (KR)',
            'question.en' => 'Асуулт (EN)', 'answer.en' => 'Хариулт (EN)', 'group.en' => 'Бүлэг (EN)',
            'days' => 'Өдөр', 'nights' => 'Шөнө', 'price_from' => 'Үнэ (-аас)', 'sort' => 'Эрэмбэ',
            'type' => 'Төрөл', 'email' => 'Имэйл', 'name' => 'Нэр', 'password' => 'Шинэ нууц үг',
            'current_password' => 'Одоогийн нууц үг', 'file' => 'Файл', 'status' => 'Төлөв',
            'itinerary.*.label' => 'Өдрийн дугаар', 'hero_image' => 'Нүүр зураг', 'gallery.*' => 'Зураг',
            'contact.email' => 'Имэйл', 'contact.phone' => 'Утас',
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
