<?php

use Illuminate\Support\Facades\Route;
use Modules\Company\Http\Controllers\Web\Auth\LoginController;
use Modules\Company\Http\Controllers\Web\CompanyRequestController;
use Illuminate\Support\Facades\View;

// Route::prefix('company')->name('company.')->group(function () {
//     Route::prefix('auth')->name('auth.')->group(function () {
//         Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
   
//         Route::post('login', [LoginController::class, 'login'])->name('login.submit');

//         Route::get('register', [LoginController::class, 'showRegisterForm'])->name('register');
//         Route::post('register', [LoginController::class, 'register'])->name('register.submit');
//     });
// });
// Route::post('otp-verify', [LoginController::class, 'verifyOtp'])->name('otp.verify');
// Route::get('otp-resend', [LoginController::class, 'resendOtp'])->name('otp.resend');
//      Route::get('/company/login/reset', function () {
//     session()->forget(['show_otp_form', 'otp_email']);
//     return redirect()->route('company.auth.login');
// })->name('company.auth.login.reset');
// Route::get('otp-form', [LoginController::class, 'showOtpForm'])->name('otp.form');

// // Protected Routes (Require company authentication)
// Route::middleware(['auth:company'])->prefix('company')->name('company.')->group(function () {
//     Route::get('dashboard', function () {
//         return view('company::auth.dashboard');
//     })->name('auth.dashboard');
// });
//  Route::post('logout', [LoginController::class, 'logout'])->name('logout');



// Route::prefix('admin')->name('admin.')->group(function () {

   
//     // Vehicle Request Group
//     Route::get('vehicle/request/new', fn () => View::make('dummy'))->name('vehicle.request.new');
//     Route::get('vehicle/request/update', fn () => View::make('dummy'))->name('vehicle.request.update');

//     // Vehicle Management Group
//     Route::get('vehicle/list', fn () => View::make('dummy'))->name('vehicle.list');
//     Route::get('vehicle/add', fn () => View::make('dummy'))->name('vehicle.add');
// });




   Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['admin']], function () {
    Route::group(['prefix' => 'company', 'as' => 'company.'], function () {
        Route::group(['prefix' => 'requests', 'as' => 'requests.'], function () {
         Route::get('list', [CompanyRequestController::class, 'companylist'])->name('list');
        Route::get('{id}', [CompanyRequestController::class, 'show'])->name('show');
         Route::get('edit/{id}', [CompanyRequestController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [CompanyRequestController::class, 'update'])->name('update');
        Route::delete('{id}', [CompanyRequestController::class, 'destroy'])->name('destroy');
        
        Route::put('restore/{id}', [CompanyRequestController::class, 'restore'])->name('restore');
        Route::put('{id}/approve', [CompanyRequestController::class, 'approve'])->name('approve');
        Route::put('{id}/deny', [CompanyRequestController::class, 'deny'])->name('deny');
        Route::get('log', [CompanyRequestController::class, 'log'])->name('log');
       
        Route::delete('permanent-delete/{id}', [CompanyRequestController::class, 'permanentDelete'])->name('permanent-delete');
        });
      
         Route::get('list', [CompanyRequestController::class, 'index'])->name('index');
        Route::get('create', [CompanyRequestController::class, 'create'])->name('create');
        Route::post('create', [CompanyRequestController::class, 'store'])->name('store');
        Route::get('trashed', [CompanyRequestController::class, 'trashed'])->name('trashed');
        Route::get('export', [CompanyRequestController::class, 'export'])->name('export');
    });

});

