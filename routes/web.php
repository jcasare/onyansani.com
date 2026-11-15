<?php

use App\Http\Controllers\CollectionController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PreviewController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/preview/{token}', PreviewController::class)->name('preview');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::get('/collections', [CollectionController::class, 'index'])->name('collections.index');
Route::get('/collections/{category}', [CollectionController::class, 'show'])->name('collections.show');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::middleware('feature:journal')->group(function () {
    Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
    Route::get('/journal/{post}', [JournalController::class, 'show'])->name('journal.show');
});

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::middleware('throttle:forms')->group(function () {
    Route::post('/newsletter', [FormController::class, 'subscribe'])->name('newsletter.subscribe');
});
