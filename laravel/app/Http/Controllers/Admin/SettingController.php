<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use AdminHelpers;

    public const SEASONS = ['spring' => 'Хавар', 'summer' => 'Зун', 'autumn' => 'Намар', 'winter' => 'Өвөл'];

    public function edit()
    {
        $s = Setting::query()->pluck('value', 'key')->all();
        $tri = fn ($k) => $this->tri($s[$k] ?? []);

        $seasons = collect($s['home.seasons'] ?? [])->keyBy('slug');
        $seasonRows = [];
        foreach (self::SEASONS as $slug => $label) {
            $row = $seasons[$slug] ?? [];
            $seasonRows[] = ['slug' => $slug, 'label' => $label, 'image' => (string) ($row['image'] ?? ''), 'months' => $this->tri($row['months'] ?? []), 'text' => $this->tri($row['text'] ?? [])];
        }
        // seasons with other slugs are kept
        foreach ($seasons as $slug => $row) {
            if (! isset(self::SEASONS[$slug])) {
                $seasonRows[] = ['slug' => $slug, 'label' => $slug, 'image' => (string) ($row['image'] ?? ''), 'months' => $this->tri($row['months'] ?? []), 'text' => $this->tri($row['text'] ?? [])];
            }
        }

        return view('admin.settings.edit', [
            's' => $s,
            'address' => $tri('contact.address'),
            'heroTitle' => $tri('home.hero_title'),
            'heroText' => $tri('home.hero_text'),
            'heroImages' => $this->paths($s['home.hero_images'] ?? []),
            'seasons' => $seasonRows,
            'gallery' => array_map(fn ($g) => ['image' => (string) ($g['image'] ?? ''), 'caption' => $this->tri($g['caption'] ?? [])], (array) ($s['home.gallery'] ?? [])),
        ]);
    }

    public function update(Request $request)
    {
        $this->validateMn($request, [
            'contact.phone' => ['nullable', 'string', 'max:100'],
            'contact.whatsapp' => ['nullable', 'string', 'max:100'],
            'contact.email' => ['nullable', 'email', 'max:255'],
            'contact.address.*' => ['nullable', 'string', 'max:1000'],
            'contact.map' => ['nullable', 'string', 'max:2000'],
            'social.*' => ['nullable', 'string', 'max:500'],
            'home.hero_title.*' => ['nullable', 'string', 'max:500'],
            'home.hero_text.*' => ['nullable', 'string', 'max:2000'],
            'home.hero_images' => ['nullable', 'array'],
            'home.split_image' => ['nullable', 'string', 'max:500'],
            'home.seasons' => ['nullable', 'array'],
            'home.gallery' => ['nullable', 'array'],
        ], [
            'contact.whatsapp' => 'WhatsApp', 'contact.map' => 'Газрын зураг', 'social.*' => 'Сошиал холбоос',
            'contact.address.*' => 'Хаяг', 'home.hero_title.*' => 'Нүүрний гарчиг', 'home.hero_text.*' => 'Нүүрний текст',
        ]);

        $put = [
            'contact.phone' => trim((string) $request->input('contact.phone')),
            'contact.whatsapp' => trim((string) $request->input('contact.whatsapp')),
            'contact.email' => trim((string) $request->input('contact.email')),
            'contact.address' => $this->tri($request->input('contact.address')),
            'contact.map' => trim((string) $request->input('contact.map')),
            'social.facebook' => trim((string) $request->input('social.facebook')),
            'social.instagram' => trim((string) $request->input('social.instagram')),
            'social.messenger' => trim((string) $request->input('social.messenger')),
            // the title may contain <em> for the highlighted word
            'home.hero_title' => array_map(fn ($v) => HtmlSanitizer::clean($v), $this->tri($request->input('home.hero_title'))),
            'home.hero_text' => $this->tri($request->input('home.hero_text')),
            'home.hero_images' => $this->paths($request->input('home.hero_images', [])),
            'home.split_image' => trim((string) $request->input('home.split_image')),
            'home.seasons' => array_values(array_map(fn ($r) => [
                'slug' => (string) ($r['slug'] ?? ''),
                'image' => trim((string) ($r['image'] ?? '')),
                'months' => $this->tri($r['months'] ?? []),
                'text' => $this->tri($r['text'] ?? []),
            ], array_filter((array) $request->input('home.seasons', []), fn ($r) => ($r['slug'] ?? '') !== ''))),
            'home.gallery' => array_values(array_map(fn ($r) => [
                'image' => trim((string) ($r['image'] ?? '')),
                'caption' => $this->tri($r['caption'] ?? []),
            ], array_filter((array) $request->input('home.gallery', []), fn ($r) => trim((string) ($r['image'] ?? '')) !== ''))),
        ];

        foreach ($put as $k => $v) {
            Setting::put($k, $v);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Тохиргоо хадгалагдлаа.');
    }
}
