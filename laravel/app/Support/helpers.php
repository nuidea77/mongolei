<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

if (! function_exists('lroute')) {
    /** a public route in the given (or current) language: en has no prefix, de/ko have /de, /ko */
    function lroute(string $name, mixed $params = [], ?string $locale = null): string
    {
        $locale ??= App::getLocale();
        $full = $locale === 'en' ? $name : $locale.'.'.$name;

        return route(Route::has($full) ? $full : $name, $params);
    }
}

if (! function_exists('switch_url')) {
    /** the address of the current page in another language */
    function switch_url(string $locale): string
    {
        $route = request()->route();
        $name = $route?->getName();
        if (! $name || str_starts_with($name, 'admin.')) {
            return lroute('home', [], $locale);
        }
        $base = preg_replace('/^(de|ko)\./', '', $name);
        try {
            return lroute($base, $route->parameters(), $locale);
        } catch (Throwable) {
            return lroute('home', [], $locale);
        }
    }
}

if (! function_exists('img_url')) {
    /** image paths are stored as /assets/img/... or storage/uploads/...; full URLs stay as they are */
    function img_url(?string $path): string
    {
        if (! $path) {
            return '';
        }
        if (preg_match('#^(https?:)?//#', $path)) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }
}

if (! function_exists('tr_arr')) {
    /** a {"en","de","ko"} array in the current language, falling back to English */
    function tr_arr(mixed $v, ?string $locale = null): string
    {
        if (! is_array($v)) {
            return (string) $v;
        }
        $locale ??= App::getLocale();

        return (string) ((($v[$locale] ?? '') !== '') ? $v[$locale] : ($v['en'] ?? ''));
    }
}
