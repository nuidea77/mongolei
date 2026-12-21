<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin forms send their fields packed into one base64 "_payload" field
 * (resources/js/admin/packed-form.js), so hosting firewalls that block posts
 * containing HTML let the save through. This puts the fields back.
 */
class UnpackFormPayload
{
    public function handle(Request $request, Closure $next): Response
    {
        $packed = $request->request->get('_payload');
        if (is_string($packed) && $packed !== '') {
            $pairs = json_decode((string) base64_decode($packed, true), true);
            if (is_array($pairs)) {
                $input = $request->request->all();
                unset($input['_payload']);
                foreach ($pairs as $pair) {
                    if (is_array($pair) && isset($pair[0], $pair[1]) && is_string($pair[0]) && is_string($pair[1])) {
                        self::put($input, $pair[0], $pair[1]);
                    }
                }
                $request->request->replace($input);
            }
        }

        return $next($request);
    }

    /** Set "a[b][]" style names the way PHP itself reads a form post. */
    private static function put(array &$input, string $name, string $value): void
    {
        if (! preg_match('/^([^\[]+)((?:\[[^\]]*\])*)$/', $name, $m)) {
            return;
        }
        $keys = [$m[1]];
        if ($m[2] !== '') {
            preg_match_all('/\[([^\]]*)\]/', $m[2], $parts);
            $keys = array_merge($keys, $parts[1]);
        }
        $ref = &$input;
        $last = count($keys) - 1;
        foreach ($keys as $i => $key) {
            if ($key === '') {
                if (! is_array($ref)) {
                    $ref = [];
                }
                if ($i === $last) {
                    $ref[] = $value;

                    return;
                }
                $ref[] = [];
                $key = array_key_last($ref);
            } elseif (! is_array($ref)) {
                $ref = [];
            }
            if ($i === $last) {
                $ref[$key] = $value;

                return;
            }
            if (! isset($ref[$key]) || ! is_array($ref[$key])) {
                $ref[$key] = [];
            }
            $ref = &$ref[$key];
        }
    }
}
