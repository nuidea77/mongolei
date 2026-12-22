<?php

namespace App\Support;

/**
 * The Terms and Conditions page was written for Arvaintsatsal LLC. This puts Steppenwind Tour in its
 * place, in English, German and Korean, and opens the page with "Steppenwind Tour, since 2012".
 */
class TermsBrand
{
    public const NAME = 'Steppenwind Tour';

    public const LEAD = [
        'en' => '<p class="lead"><strong>Steppenwind Tour</strong> — since 2012</p>',
        'de' => '<p class="lead"><strong>Steppenwind Tour</strong> — seit 2012</p>',
        'ko' => '<p class="lead"><strong>Steppenwind Tour</strong> — 2012년부터</p>',
    ];

    public static function rename(string $text): string
    {
        $n = self::NAME;

        return strtr($text, [
            'Arvaintsatsal travel LLC' => $n,
            'Arvaintsatsal Travel LLC' => $n,
            'Arvaintsatsal LLC' => $n,
            'Arvaintsatsals’' => $n.'’s',
            'Arvaintsatsal은' => $n.'는',
            'Arvaintsatsal' => $n,
        ]);
    }

    public static function apply(string $html, string $locale): string
    {
        $html = self::rename($html);
        $lead = self::LEAD[$locale] ?? self::LEAD['en'];
        if (! str_contains($html, 'since 2012') && ! str_contains($html, 'seit 2012') && ! str_contains($html, '2012년부터')) {
            $html = $lead."\n".$html;
        }

        return $html;
    }
}
