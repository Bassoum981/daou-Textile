<?php

use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WhatsappRedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

/*
 * Lien de commande : compte le clic puis redirige vers wa.me. Limité pour ne pas fausser les statistiques.
 */
Route::get('/commander/{product:slug?}', WhatsappRedirectController::class)
    ->middleware('throttle:30,1')
    ->name('whatsapp.order');

Route::get('/catalogue', [CatalogueController::class, 'index'])->name('catalogue.index');
Route::get('/catalogue/{slug}', [CatalogueController::class, 'category'])->name('catalogue.category');
Route::get('/produit/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/livraison', [PageController::class, 'delivery'])->name('delivery');
Route::get('/a-propos', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/videos', [PageController::class, 'videos'])->name('videos');
Route::get('/mentions-legales', [PageController::class, 'legal'])->name('legal');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/robots.txt', fn () => response(implode("\n", [
    'User-agent: *',
    'Disallow: /admin',
    'Disallow: /commander',
    '',
    'Sitemap: '.route('sitemap'),
    '',
]), 200, ['Content-Type' => 'text/plain; charset=UTF-8']))->name('robots');
