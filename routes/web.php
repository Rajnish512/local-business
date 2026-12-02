<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\FaviconController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Public site
Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('about', 'about')->name('about');
    Route::get('gallery', 'gallery')->name('gallery');
    Route::get('contact', 'contact')->name('contact');
    Route::get('privacy', 'privacy')->name('privacy');
    Route::get('terms', 'terms')->name('terms');
});

Route::get('services', [ServiceController::class, 'index'])->name('services.index');
Route::get('services/{service}', [ServiceController::class, 'show'])->name('services.show');

Route::post('contact', [EnquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('robots.txt', [SeoController::class, 'robots'])->name('robots');

// Favicons drawn in the brand colours (no static files, so a rebrand updates them).
Route::get('favicon.svg', [FaviconController::class, 'svg'])->name('favicon.svg');
Route::get('favicon.ico', [FaviconController::class, 'ico'])->name('favicon.ico');
Route::get('apple-touch-icon.png', [FaviconController::class, 'appleTouch'])->name('favicon.apple');
Route::get('og-image.png', [FaviconController::class, 'shareImage'])->name('og-image');

// Admin (login only, registration is disabled)
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('services', Admin\ServiceController::class)->except('show');
    Route::resource('testimonials', Admin\TestimonialController::class)->except('show');

    Route::get('gallery', [Admin\GalleryController::class, 'index'])->name('gallery.index');
    Route::post('gallery', [Admin\GalleryController::class, 'store'])->name('gallery.store');
    Route::put('gallery/{galleryItem}', [Admin\GalleryController::class, 'update'])->name('gallery.update');
    Route::delete('gallery/{galleryItem}', [Admin\GalleryController::class, 'destroy'])->name('gallery.destroy');

    Route::get('enquiries', [Admin\EnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('enquiries/{enquiry}', [Admin\EnquiryController::class, 'show'])->name('enquiries.show');
    Route::patch('enquiries/{enquiry}/unread', [Admin\EnquiryController::class, 'markUnread'])->name('enquiries.unread');
    Route::delete('enquiries/{enquiry}', [Admin\EnquiryController::class, 'destroy'])->name('enquiries.destroy');

    Route::get('settings', [Admin\SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
});

// Starter kit's dashboard route name, kept so its components keep working.
Route::redirect('dashboard', '/admin')->middleware('auth')->name('dashboard');

require __DIR__.'/settings.php';
