<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AwardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\SpeakerController;
use App\Http\Controllers\Admin\SponsorController;
use App\Http\Controllers\ConferenceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConferenceController::class, 'home'])->name('home');
Route::get('/about', [ConferenceController::class, 'about'])->name('about');
Route::get('/speakers', [ConferenceController::class, 'speakers'])->name('speakers');
Route::get('/agenda', [ConferenceController::class, 'agenda'])->name('agenda');
Route::get('/events/{slug}', [ConferenceController::class, 'eventShow'])->name('events.show');
Route::get('/expo', [ConferenceController::class, 'expo'])->name('expo');
Route::get('/awards', [ConferenceController::class, 'awards'])->name('awards');
Route::get('/gallery', [ConferenceController::class, 'gallery'])->name('gallery');
Route::get('/register', [ConferenceController::class, 'registerForm'])->name('register');
Route::post('/register', [ConferenceController::class, 'registerStore'])->middleware('throttle:10,1')->name('register.store');
Route::get('/contact', [ConferenceController::class, 'contactForm'])->name('contact');
Route::post('/contact', [ConferenceController::class, 'contactStore'])->middleware('throttle:10,1')->name('contact.store');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::post('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
        Route::delete('/settings/image/{key}', [SiteSettingController::class, 'deleteImage'])->name('settings.image.delete');

        Route::resource('speakers', SpeakerController::class)->except(['show']);
        Route::resource('events', EventController::class)->except(['show']);
        Route::delete('/events/{event}/gallery/{image}', [EventController::class, 'destroyGalleryImage'])->name('events.gallery.destroy');
        Route::resource('sponsors', SponsorController::class)->except(['show']);
        Route::resource('sessions', SessionController::class)->except(['show']);
        Route::resource('awards', AwardController::class)->except(['show']);

        Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
        Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
        Route::put('/gallery/{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

        Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
        Route::get('/registrations/export', [RegistrationController::class, 'exportCsv'])->name('registrations.export');
        Route::patch('/registrations/{registration}/status', [RegistrationController::class, 'updateStatus'])->name('registrations.status');
        Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');

        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::patch('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');
    });
});
