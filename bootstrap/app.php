<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'locale' => \App\Http\Middleware\SetLocale::class,
            'admin' => \App\Http\Middleware\AdminOnly::class,
        ]);
        $middleware->prepend(\App\Http\Middleware\RemoveTrailingSlash::class);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // an expired form (old tab, new APP_KEY, long idle): back to the form instead of a 419 page
        // (Laravel turns it into a 419 HttpException before render callbacks run)
        $exceptions->render(function (HttpException $e, Request $request) {
            if (! $e->getPrevious() instanceof TokenMismatchException || $request->expectsJson()) {
                return null;
            }
            $input = $request->except('password', 'password_confirmation', '_token', '_method');
            if ($request->is('admin', 'admin/*')) {
                $to = $request->is('admin/logout') ? redirect()->route('admin.login') : back();

                return $to->withInput($input)->with('error', 'Your session expired. Please try again.');
            }

            return back()->withInput($input)->withErrors(['session' => __('Your session expired. Please try again.')]);
        });

        // a URL that only takes form posts was opened directly (refresh, back button, bookmark)
        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return null;
            }
            if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
                if ($request->is('admin', 'admin/*')) {
                    // a form post the hosting firewall turned away arrives here as a GET (its error page)
                    $blocked = (int) $request->server('REDIRECT_STATUS') >= 400;
                    if (auth()->check() && $blocked) {
                        Log::warning('admin form post blocked by the server', ['path' => $request->path(), 'status' => $request->server('REDIRECT_STATUS')]);

                        return back()->with('error', 'The server blocked this save (hosting firewall). Reload the page with Ctrl+F5 and try again; if it keeps happening, ask your host to whitelist /admin in ModSecurity.');
                    }

                    return redirect()->route(auth()->check() ? 'admin.dashboard' : 'admin.login');
                }
                $first = $request->segment(1);

                return redirect(in_array($first, ['de', 'ko'], true) ? '/'.$first : '/');
            }
            // a form arrived without its method field: the server cut the request short
            Log::warning('405 on form post', [
                'method' => $request->method(), 'path' => $request->path(),
                'content_length' => $request->header('Content-Length'), 'inputs' => count($request->all(), COUNT_RECURSIVE),
                'max_input_vars' => ini_get('max_input_vars'), 'post_max_size' => ini_get('post_max_size'),
            ]);
            $msg = 'The form could not be saved: the server cut it short. Please try again; if it keeps happening, raise max_input_vars in cPanel → Select PHP Version → Options.';

            return back()->withInput($request->except('password', 'password_confirmation', '_token', '_method'))->with('error', $msg);
        });
    })->create();
