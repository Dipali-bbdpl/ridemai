<?php

use Illuminate\Support\Facades\Route;
use Modules\Plan\Http\Controllers\Api\PlanController;
use Modules\Plan\Http\Controllers\SubscriptionController;

/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register API routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * is assigned the "api" middleware group. Enjoy building your API!
 *
*/
Route::post('genrateToken', [PlanController::class, 'genrateToken']);
Route::middleware('auth:api')->group(function () {
Route::get('/subscription/{id}', [SubscriptionController::class, 'show']);
    // This route is now protected by auth:api
    Route::get('/plan', function (Request $request) {
        return $request->user();
    });

    Route::prefix('plans')->group(function () {
        // Public endpoints are now protected by auth:api, so only authenticated users can access them.
        Route::get('/', [PlanController::class, 'index']); 
        Route::get('/{id}', [PlanController::class, 'show'])->where('id', '[0-9]+');

        // Admin endpoints: user must be authenticated and also pass the admin check.
        Route::middleware('admin')->group(function () {
            Route::post('/', [PlanController::class, 'store']); 
            Route::put('/{id}', [PlanController::class, 'update'])->where('id', '[0-9]+'); 
            Route::delete('/{id}', [PlanController::class, 'destroy'])->where('id', '[0-9]+');
        });
    });
});
