<?php

use Illuminate\Support\Facades\Route;
use Modules\Plan\Http\Controllers\PlanController;
use Modules\Plan\Http\Controllers\SubscriptionController;

/*
|--------------------------------------------------------------------------
| Web Routes for Plan Module
|--------------------------------------------------------------------------
|
| These routes are loaded by the RouteServiceProvider within the "web"
| middleware group. You can register resource and admin-specific routes here.
|
*/

// // Resource routes (for example, if you need public access to plan resources)
// Route::resource('plan', PlanController::class)->names('plan');

// Admin routes for managing plans (requires 'admin' middleware)

Route::group(['prefix' => 'admin', 'middleware' => 'admin'], function () {
    Route::prefix('plan')->name('module.plan.')->group(function () {
        // Main CRUD and listing
        Route::get('/', [PlanController::class, 'index'])->name('index');
        Route::get('/create', [PlanController::class, 'create'])->name('create');
        Route::post('/store', [PlanController::class, 'store'])->name('store');
        Route::get('/edit/{plan}', [PlanController::class, 'edit'])->name('edit');
        Route::put('/update/{plan}', [PlanController::class, 'update'])->name('update');
        Route::get('/trash', [PlanController::class, 'trash'])->name('trash');
        Route::get('/log', [PlanController::class, 'log'])->name('log');
        Route::get('/export', [PlanController::class, 'export'])->name('export');
        Route::get('/show/{id}', [PlanController::class, 'show'])->name('show');

Route::get('statistics', [PlanController::class, 'statistics'])->name('statistics');
        


        // Actions via GET to match your Blade links (not ideal for production)
        Route::delete('/delete/{plan}', [PlanController::class, 'destroy'])->name('delete');
        Route::get('/restore/{plan}', [PlanController::class, 'restore'])->name('restore');
        Route::get('/force/{plan}', [PlanController::class, 'forceDelete'])->name('forceDelete');

        // Additional functionalities
        Route::post('/recommended', [PlanController::class, 'markRecommended'])->name('recommended');
        Route::post('/default', [PlanController::class, 'markDefault'])->name('default');
        Route::any('/toggle-status/{id}', [PlanController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/bulk-action', [PlanController::class, 'bulkAction'])->name('bulk_action');
    });
    
    Route::prefix('subscriptions')->name('module.plan.subscription.')->group(function () {
    Route::get('/', [SubscriptionController::class, 'index'])->name('index'); // ✅ This ensures the correct naming
    Route::get('/create', [SubscriptionController::class, 'create'])->name('create');
    Route::post('/store', [SubscriptionController::class, 'store'])->name('store');
    Route::get('/edit/{subscription}', [SubscriptionController::class, 'edit'])->name('edit');
    Route::put('/update/{subscription}', [SubscriptionController::class, 'update'])->name('update');

    Route::delete('/delete/{subscription}', [SubscriptionController::class, 'destroy'])->name('delete');
    Route::post('/restore/{subscription}', [SubscriptionController::class, 'restore'])->name('restore');
    Route::delete('/force-delete/{subscription}', [SubscriptionController::class, 'forceDelete'])->name('forceDelete');
        Route::get('statistics', [SubscriptionController::class, 'statistics'])->name('statistics');

    Route::post('/activate', [SubscriptionController::class, 'activate'])->name('activate');
    Route::post('/deactivate', [SubscriptionController::class, 'deactivate'])->name('deactivate');
  
    Route::post('/bulk-action', [SubscriptionController::class, 'bulkAction'])->name('bulk_action');
    Route::get('{id}/invoice', [SubscriptionController::class, 'invoice'])->name('invoice');
     Route::get('/trash', [SubscriptionController::class, 'trash'])->name('trash');
        Route::get('/log', [SubscriptionController::class, 'log'])->name('log');
        Route::get('/export', [SubscriptionController::class, 'export'])->name('export');
        Route::get('/show/{id}', [SubscriptionController::class, 'show'])->name('show');
          Route::get('{id}/invoice', [SubscriptionController::class, 'invoice'])->name('invoice');
  Route::any('/toggle-status/{id}', [SubscriptionController::class, 'toggleStatus'])->name('toggle-status');

});

});


