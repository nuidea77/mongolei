<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Cleans HTML written in the admin editor: only a small set of tags and attributes survive,
 * scripts/styles are dropped with their content, event handlers and javascript: links are removed.
 */
class HtmlSanitizer
{
    /** tag => allowed attributes */
    public const ALLOWED = [
        'p' => [], 'br' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [],
        'h2' => [], 'h3' => [], 'h4' => [], 'ul' => [], 'ol' => [], 'li' => [],
        'a' => ['href', 'target', 'rel'], 'img' => ['src', 'alt'], 'blockquote' => [],
        'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan'],
        'figure' => [], 'figcaption' => [], 'span' => [], 'div' => [],
    ];

    /** removed together with everything inside them */
    public const DROP = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'noscript', 'template', 'svg', 'math', 'link', 'meta', 'head', 'title', 'base', 'frame', 'frameset', 'applet', 'audio', 'video', 'canvas'];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $doc->loadHTML('<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="__root">'.$html.'</div></body></html>', LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $doc->getElementById('__root');
        if (! $root) {
            return '';
        }
        static::walk($root);

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim($out);
    }

    /** clean a {"en","de","ko"} array */
    public static function cleanAll(?array $values): array
    {
        $out = [];
        foreach ((array) $values as $l => $v) {
            $out[$l] = static::clean(is_string($v) ? $v : '');
        }

        return $out;
    }

    protected static function walk(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE || $child->nodeType === XML_CDATA_SECTION_NODE) {
                $node->removeChild($child);

                continue;
            }
            if (! $child instanceof DOMElement) {
                continue;
            }
            $tag = strtolower($child->tagName);

            if (in_array($tag, static::DROP, true)) {
                $node->removeChild($child);

                continue;
            }

            static::walk($child);

            if (! array_key_exists($tag, static::ALLOWED)) {
                // keep the text, lose the tag
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            static::cleanAttributes($child, static::ALLOWED[$tag]);

            if ($tag === 'img' && ! $child->hasAttribute('src')) {
                $node->removeChild($child);
            }
        }
    }

    protected static function cleanAttributes(DOMElement $el, array $allowed): void
    {
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->nodeName);
            if (! in_array($name, $allowed, true)) {
                $el->removeAttribute($attr->nodeName);

                continue;
            }
            $value = trim($attr->nodeValue ?? '');
            if (in_array($name, ['href', 'src'], true) && ! static::safeUrl($value, $name === 'href')) {
                $el->removeAttribute($attr->nodeName);

                continue;
            }
            if ($name === 'target' && ! in_array($value, ['_blank', '_self'], true)) {
                $el->removeAttribute($attr->nodeName);
            }
            if (in_array($name, ['colspan', 'rowspan'], true) && ! ctype_digit($value)) {
                $el->removeAttribute($attr->nodeName);
            }
        }
        if ($el->getAttribute('target') === '_blank') {
            $el->setAttribute('rel', 'noopener noreferrer');
        }
    }

    public static function safeUrl(string $url, bool $isLink): bool
    {
        // remove control characters and whitespace a browser would ignore ("java\nscript:")
        $plain = strtolower(preg_replace('/[\x00-\x20\x7f]+/', '', html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($plain === '') {
            return false;
        }
        if (preg_match('/^([a-z][a-z0-9+.-]*):/', $plain, $m)) {
            $allowed = $isLink ? ['http', 'https', 'mailto', 'tel'] : ['http', 'https'];

            return in_array($m[1], $allowed, true);
        }

        return true; // relative address, /path, #anchor, //host
    }
}
