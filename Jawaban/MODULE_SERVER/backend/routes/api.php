<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ImageController;
use App\Http\Controllers\Api\ItineraryBlockController;
use App\Http\Controllers\Api\ItineraryController;
use App\Http\Controllers\Api\TemplateController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - TripPlanner Phase 1 (REST API)
|--------------------------------------------------------------------------
| All routes below are prefixed with /api automatically by Laravel.
*/

// A. Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public sample image assets (not part of the documented contract,
// kept outside auth so seeded <img> values render without a token).
Route::get('/images/{folder}/{file}', [ImageController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // B. Itinerary Management
    Route::get('/itineraries', [ItineraryController::class, 'index']);
    Route::post('/itineraries', [ItineraryController::class, 'store']);
    Route::get('/itineraries/{itinerary:slug}', [ItineraryController::class, 'show']);
    Route::put('/itineraries/{itinerary:slug}', [ItineraryController::class, 'update']);
    Route::delete('/itineraries/{itinerary:slug}', [ItineraryController::class, 'destroy']);

    // C. Template Management
    Route::get('/templates', [TemplateController::class, 'index']);
    Route::get('/templates/{template:slug}', [TemplateController::class, 'show']);

    // D. Itinerary Block Management
    Route::post('/itineraries/{itinerary:slug}/blocks', [ItineraryBlockController::class, 'store']);
    Route::put('/itineraries/{itinerary:slug}/blocks/reorder', [ItineraryBlockController::class, 'reorder']);
    Route::put('/itineraries/{itinerary:slug}/blocks/{block}/fields', [ItineraryBlockController::class, 'updateFields']);
    Route::delete('/itineraries/{itinerary:slug}/blocks/{block}', [ItineraryBlockController::class, 'destroy']);
});
