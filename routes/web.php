<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about-us', [SiteController::class, 'about'])->name('about');
Route::get('/the-team', [SiteController::class, 'team'])->name('team');
Route::get('/the-team/{slug}', [SiteController::class, 'person'])->name('person');
Route::get('/our-services', [SiteController::class, 'services'])->name('services');
Route::get('/our-services/{slug}', [SiteController::class, 'service'])->name('service');
Route::match(['get', 'post'], '/contact-us', [SiteController::class, 'contact'])->name('contact');
Route::get('/privacy-notice', [SiteController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-disclaimer', [SiteController::class, 'terms'])->name('terms');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');
Route::get('/site.webmanifest', [SiteController::class, 'manifest'])->name('manifest');

Route::permanentRedirect('/index.html', '/');
Route::permanentRedirect('/about.html', '/about-us');
Route::permanentRedirect('/about', '/about-us');
Route::permanentRedirect('/team.html', '/the-team');
Route::permanentRedirect('/team', '/the-team');
Route::permanentRedirect('/people', '/the-team');
Route::permanentRedirect('/services.html', '/our-services');
Route::permanentRedirect('/services', '/our-services');
Route::permanentRedirect('/practice-areas', '/our-services');
Route::permanentRedirect('/contact.html', '/contact-us');
Route::permanentRedirect('/contact', '/contact-us');
Route::permanentRedirect('/privacy.html', '/privacy-notice');
Route::permanentRedirect('/privacy', '/privacy-notice');
Route::permanentRedirect('/terms.html', '/terms-and-disclaimer');
Route::permanentRedirect('/terms', '/terms-and-disclaimer');
