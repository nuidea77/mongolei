<?php

use Illuminate\Support\Facades\Route;

// the admin first, so /admin is never read as a page address
Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\UnpackFormPayload::class)->group(base_path('routes/admin.php'));

// search engines
Route::get('/sitemap.xml', [\App\Http\Controllers\Site\SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [\App\Http\Controllers\Site\SeoController::class, 'robots'])->name('robots');

// the public site in three languages: / (English), /de, /ko
foreach (['de', 'ko', 'en'] as $locale) {
    $group = Route::middleware('locale:'.$locale);
    if ($locale !== 'en') {
        $group = $group->prefix($locale)->name($locale.'.');
    }
    $group->group(base_path('routes/site.php'));
}
