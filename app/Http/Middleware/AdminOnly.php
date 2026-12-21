<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            abort_if($request->expectsJson(), 401);

            return redirect()->guest(route('admin.login'));
        }
        abort_unless($user->is_admin, 403);

        return $next($request);
    }
}
