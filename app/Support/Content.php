<?php

namespace App\Support;

/** small markup helpers for the text pages (same rules as the static site's build script) */
class Content
{
    /** images with data-w="NN" get their width */
    public static function body(?string $html): string
    {
        return preg_replace_callback('/<img([^>]*?) data-w="(\d+)"([^>]*)>/', function ($m) {
            return preg_match('/class="f[lr]"/', $m[1].$m[3])
                ? "<img{$m[1]}{$m[3]} style=\"--w:{$m[2]}%\">"
                : "<img{$m[1]}{$m[3]} style=\"width:{$m[2]}%\">";
        }, (string) $html);
    }

    /** About Mongolia / blog: pull quote, photo rows, fact tiles, paired cards */
    public static function aboutMarkup(string $html): string
    {
        $html = preg_replace('/<p>&gt;\s*([\s\S]*?)<\/p>/', '<blockquote class="pq"><p>$1</p></blockquote>', $html, 1);
        $html = preg_replace_callback('/(?:<img[^>]*? style="width:\d+%">\s*){2,4}/', function ($m) {
            preg_match_all('/<img[^>]*>/', $m[0], $im);
            $im = array_map(fn ($x) => preg_replace('/ style="width:\d+%"/', '', $x), $im[0]);

            return '<figure class="pics n'.count($im).'">'.implode('', $im)."</figure>\n";
        }, $html);
        $html = preg_replace_callback('/<ul>((?:\s*<li>[^<:]{2,24}: [^<]+<\/li>)+\s*)<\/ul>/', fn ($m) => '<ul class="facts">'.preg_replace('/<li>([^<:]+): ([^<]+)<\/li>/', '<li><span>$1</span><b>$2</b></li>', $m[1]).'</ul>', $html);

        return preg_replace('/(<div class="c c6">(?:(?!<div)[\s\S])*?<\/div>\s*<div class="c c6">(?:(?!<div)[\s\S])*?<\/div>)\s*$/', "<div class=\"r\">\n$1\n</div>", $html);
    }

    /** headings get ids so a contents list can link to them; [html, [titles]] (no list under 4 headings) */
    public static function toc(string $html, string $prefix = 'sec'): array
    {
        $pick = function (string $re) use ($html, $prefix) {
            $list = [];
            $out = preg_replace_callback($re, function ($m) use (&$list, $prefix) {
                $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($m[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                if ($text === '') {
                    return $m[0];
                }
                $list[] = $text;

                return "<{$m[1]} id=\"{$prefix}-".count($list)."\">{$m[2]}</{$m[1]}>";
            }, $html);

            return [$out, $list];
        };
        [$out, $list] = $pick('/<(h[23])>([\s\S]*?)<\/\1>/');
        if (count($list) < 4) {
            [$out, $list] = $pick('/<(h[2-4])>([\s\S]*?)<\/\1>/');
        }

        return count($list) < 4 ? [$html, []] : [$out, $list];
    }

    public static function firstText(?string $html, int $len = 155): string
    {
        $t = html_entity_decode(strip_tags(preg_replace('/<[^>]+>/', ' ', (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return mb_substr(trim(preg_replace('/\s+/u', ' ', $t)), 0, $len);
    }

    /** the first image of a text */
    public static function firstImage(?string $html): ?string
    {
        return preg_match('/<img[^>]*? src="([^"]+)"/', (string) $html, $m) ? $m[1] : null;
    }

    /** About Us: the pieces of the old page (intro paragraphs, team photo, name, role, company, address) */
    public static function aboutUs(string $html): array
    {
        $parts = explode('<h2>', $html, 2);
        $after = $parts[1] ?? '';
        preg_match_all('/<p>([\s\S]*?)<\/p>/', $after, $ps);
        $info = preg_match('/<p><strong>[^<]*<\/strong><br>([\s\S]*?)<\/p>/', $html, $m) ? preg_split('/<br>\s*/', $m[1]) : [];
        $address = '';
        foreach ($info as $line) {
            if (preg_match('/^\s*(Address|Adresse|주소)\s*:\s*(.*)$/s', trim($line), $mm)) {
                $address = trim($mm[2]);
            }
        }
        $g = fn ($re) => preg_match($re, $html, $m) ? trim($m[1]) : '';

        return [
            'h2' => $g('/<h2>([^<]*)<\/h2>/'),
            'ps' => array_values(array_map('trim', $ps[1])),
            'img' => $g('/<img src="([^"]+)"/'),
            'name' => $g('/<h3>([^<]*)<\/h3>/'),
            'role' => $g('/<p><strong>([^<]*)<\/strong><\/p>/'),
            'company' => $g('/<p><strong>([^<]*)<\/strong><br>/'),
            'address' => $address,
        ];
    }
}
