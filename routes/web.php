<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureUserIsApproved;
use App\Http\Controllers\TrackRequestController;
use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\TestOneSignalController;
use App\Http\Controllers\SocialMediaLinkController;

// Redirect root to login if not authenticated, dashboard if authenticated
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified', EnsureUserIsApproved::class])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');

    // Programs
    Route::resource('programs', ProgramController::class);

    // Schedules
    Route::get('/schedules/calendar', [ScheduleController::class, 'calendar'])->name('schedules.calendar');
    Route::resource('schedules', ScheduleController::class);

    // Users
    Route::resource('users', UserController::class);
    Route::post('/users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
    Route::post('/users/{user}/reject', [UserController::class, 'reject'])->name('users.reject');

    // Social Media Links
    Route::resource('social-media-links', SocialMediaLinkController::class);

    // Advertisements
    Route::resource('advertisements', AdvertisementController::class);

    // Banners
    Route::resource('banners', BannerController::class);

    // Track Requests
    Route::get('/track-requests/latest', [TrackRequestController::class, 'latest'])->name('track-requests.latest');
    Route::post('/track-requests/{trackRequest}/approve', [TrackRequestController::class, 'approve'])->name('track-requests.approve');
    Route::post('/track-requests/{trackRequest}/reject', [TrackRequestController::class, 'reject'])->name('track-requests.reject');
    Route::post('/track-requests/{trackRequest}/mark-as-played', [TrackRequestController::class, 'markAsPlayed'])->name('track-requests.mark-as-played');
    Route::resource('track-requests', TrackRequestController::class)->only(['index', 'show']);

    // Messages
    Route::get('/messages/latest', [MessageController::class, 'latest'])->name('messages.latest');
    Route::post('/messages/{message}/update-status', [MessageController::class, 'updateStatus'])->name('messages.update-status');
    Route::post('/messages/{message}/assign', [MessageController::class, 'assign'])->name('messages.assign');
    Route::post('/messages/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');
    Route::resource('messages', MessageController::class)->only(['index', 'show']);

    // Test OneSignal (only in non-production)
    if (! app()->environment('production')) {
        Route::get('/test/onesignal', TestOneSignalController::class)->name('test.onesignal');
        Route::get('/test/onesignal/template', [TestOneSignalController::class, 'testTemplate'])->name('test.onesignal.template');
    }
});
