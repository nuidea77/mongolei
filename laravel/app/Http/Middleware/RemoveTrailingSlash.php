<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** one address per page: /tours/ → 301 → /tours (avoids duplicate content in search engines) */
class RemoveTrailingSlash
{
    public function handle(Request $request, Closure $next)
    {
        $uri = $request->getRequestUri();
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        if ($request->isMethod('GET') && $path !== '/' && str_ends_with($path, '/')) {
            $query = parse_url($uri, PHP_URL_QUERY);

            return redirect()->to(rtrim($path, '/').($query ? '?'.$query : ''), 301);
        }

        return $next($request);
    }
}
