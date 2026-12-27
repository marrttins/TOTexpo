<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AwardController;
use App\Http\Controllers\Admin\BroadcastController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\SpeakerController;
use App\Http\Controllers\Admin\SponsorController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\ConferenceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [ConferenceController::class, 'sitemap'])->name('sitemap');
Route::get('/llms.txt', [ConferenceController::class, 'llmsTxt'])->name('llms');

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
Route::get('/gate-pass/{reference}', [ConferenceController::class, 'gatePass'])->name('gate-pass.show');
Route::get('/contact', [ConferenceController::class, 'contactForm'])->name('contact');
Route::post('/contact', [ConferenceController::class, 'contactStore'])->middleware('throttle:10,1')->name('contact.store');

Route::get('/reset-password/{token}', fn (Request $request, string $token) => redirect()->route('admin.password.reset', ['token' => $token, 'email' => $request->query('email')]))->name('password.reset');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::get('/forgot-password', [AdminAuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AdminAuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AdminAuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AdminAuthController::class, 'resetPassword'])->name('password.update');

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
        Route::post('/gallery/categories', [GalleryController::class, 'storeCategory'])->name('gallery.categories.store');
        Route::put('/gallery/categories/{category}', [GalleryController::class, 'updateCategory'])->name('gallery.categories.update');
        Route::delete('/gallery/categories/{category}', [GalleryController::class, 'destroyCategory'])->name('gallery.categories.destroy');

        Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
        Route::post('/videos', [VideoController::class, 'store'])->name('videos.store');
        Route::delete('/videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');

        Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
        Route::get('/registrations/export', [RegistrationController::class, 'exportCsv'])->name('registrations.export');
        Route::patch('/registrations/{registration}/status', [RegistrationController::class, 'updateStatus'])->name('registrations.status');
        Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');

        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::patch('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('/broadcast', [BroadcastController::class, 'index'])->name('broadcast.index');
        Route::post('/broadcast', [BroadcastController::class, 'send'])->name('broadcast.send');

        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
    });
});
