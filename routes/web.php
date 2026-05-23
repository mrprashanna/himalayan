<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ExpeditionController;
use App\Http\Controllers\TrekController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\GalleryController;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// About
Route::get('/about', fn() => view('pages.about'))->name('about');
Route::get('/our-story', fn() => view('pages.about'))->name('our-story');
Route::get('/team', [TeamController::class, 'index'])->name('team');
Route::get('/safety', fn() => view('pages.safety'))->name('safety');
Route::get('/environmental-policy', fn() => view('pages.environmental'))->name('environmental');

// Expeditions
Route::get('/expeditions', [ExpeditionController::class, 'index'])->name('expeditions.index');
Route::get('/expeditions/everest', [ExpeditionController::class, 'everest'])->name('expeditions.everest');
Route::get('/expeditions/k2', [ExpeditionController::class, 'k2'])->name('expeditions.k2');
Route::get('/expeditions/8000m', [ExpeditionController::class, 'eightThousanders'])->name('expeditions.8000m');
Route::get('/expeditions/seven-summits', [ExpeditionController::class, 'sevenSummits'])->name('expeditions.seven-summits');
Route::get('/expeditions/fast-track', [ExpeditionController::class, 'fastTrack'])->name('expeditions.fast-track');
Route::get('/expeditions/combo-packages', [ExpeditionController::class, 'comboPackages'])->name('expeditions.combo');
Route::get('/expeditions/{slug}', [ExpeditionController::class, 'show'])->name('expeditions.show');

// Trekking
Route::get('/trekking', [TrekController::class, 'index'])->name('trekking.index');
Route::get('/trekking/{slug}', [TrekController::class, 'show'])->name('trekking.show');

// Activities
Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/activities/{slug}', [ActivityController::class, 'show'])->name('activities.show');


// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Enquiry
Route::get('/enquiry', fn() => view('enquiry.general'))->name('enquiry.general');
Route::get('/enquiry/expedition', fn() => view('enquiry.expedition'))->name('enquiry.expedition');
Route::post('/enquiry/submit', [EnquiryController::class, 'submit'])->name('enquiry.submit');

// Newsletter
Route::post('/newsletter/subscribe', [EnquiryController::class, 'subscribe'])->name('newsletter.subscribe');

// Static pages
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/faq', fn() => view('pages.faq'))->name('faq');
Route::get('/privacy-policy', fn() => view('pages.privacy'))->name('privacy');
Route::get('/terms', fn() => view('pages.terms'))->name('terms');
