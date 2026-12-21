<?php

use App\Http\Controllers\Site\FormController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\TourController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/{tour:slug}', [TourController::class, 'show'])->name('tours.show');
Route::get('/stay', [PageController::class, 'stays'])->name('stay.index');
Route::get('/stay/{slug}', [PageController::class, 'stay'])->name('stay.show');
Route::get('/seasons/{slug}', [PageController::class, 'season'])->name('season');
Route::get('/blog', [PageController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [PageController::class, 'post'])->name('blog.show');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/contact', [FormController::class, 'contact'])->name('contact.send');
    Route::post('/booking', [FormController::class, 'booking'])->name('booking.store');
    Route::post('/newsletter', [FormController::class, 'newsletter'])->name('newsletter');
});

// about-us, about-mongolia, terms, privacy, refund ... (last, so it never hides the routes above)
Route::get('/{slug}', [PageController::class, 'page'])->name('page')
    ->where('slug', '(?!de$|ko$|admin$|up$)[a-z0-9-]+');
