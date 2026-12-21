<?php

namespace App\Providers;

use App\Support\DbTranslationLoader;
use App\View\Composers\SiteComposer;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->extend('translation.loader', fn ($loader) => new DbTranslationLoader($loader));
    }

    public function boot(): void
    {
        Paginator::defaultView('admin.partials.pagination');
        View::composer('site.*', SiteComposer::class);
    }
}
