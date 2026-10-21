<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiUserController;
use App\Http\Controllers\Api\ApiBannerController;
use App\Http\Controllers\Api\ApiMessageController;
use App\Http\Controllers\Api\ApiProgramController;
use App\Http\Controllers\Api\ApiFavoriteController;
use App\Http\Controllers\Api\ApiScheduleController;
use App\Http\Controllers\Api\ApiTrackRequestController;
use App\Http\Controllers\Api\ApiAdvertisementController;
use App\Http\Controllers\Api\ApiSocialMediaLinkController;

// User routes (requires authentication)
Route::apiResource('user', ApiUserController::class)->middleware('auth:sanctum');

// Public API routes for mobile app
// Programs
Route::get('/programs', [ApiProgramController::class, 'index']);
Route::get('/programs/{id}', [ApiProgramController::class, 'show']);

// Schedules (specific routes must come before general routes)
Route::get('/schedules/upcoming', [ApiScheduleController::class, 'upcoming']);
Route::get('/schedules/current', [ApiScheduleController::class, 'current']);
Route::get('/schedules', [ApiScheduleController::class, 'index']);

// Banners
Route::get('/banners', [ApiBannerController::class, 'index']);
Route::get('/banners/{programId}', [ApiBannerController::class, 'show']);

// Advertisements
Route::get('/advertisements', [ApiAdvertisementController::class, 'index']);
Route::get('/advertisements/{programId}', [ApiAdvertisementController::class, 'show']);

// Social Media Links
Route::get('/social-links', [ApiSocialMediaLinkController::class, 'index']);
Route::get('/social-links/program/{programId}', [ApiSocialMediaLinkController::class, 'show']);

// Track Requests
Route::post('/track-requests', [ApiTrackRequestController::class, 'store']);
Route::get('/track-requests/{id}/status', [ApiTrackRequestController::class, 'status']);

// Messages
Route::post('/messages', [ApiMessageController::class, 'store']);
Route::get('/messages/{id}/status', [ApiMessageController::class, 'status']);

// Program Favorites
Route::get('/favorites', [ApiFavoriteController::class, 'index']);
Route::post('/favorites', [ApiFavoriteController::class, 'store']);
Route::delete('/favorites/{programId}', [ApiFavoriteController::class, 'destroy']);
Route::patch('/favorites/{programId}', [ApiFavoriteController::class, 'update']);
Route::get('/favorites/{programId}', [ApiFavoriteController::class, 'show']);
