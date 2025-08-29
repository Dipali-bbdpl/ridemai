<?php

use Illuminate\Support\Facades\Route;
use Modules\AuthManagement\Http\Controllers\Web\New\Admin\Auth\LoginController;
use Modules\Company\Http\Controllers\Web\DashboardController as CompanyDashboardController;
use Modules\AdminModule\Http\Controllers\Web\New\Admin\DashboardController as AdminDashboardController;


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::prefix('auth')->name('auth.')->middleware('admin.guest')->group(function () {
        Route::controller(LoginController::class)->group(function () {
            Route::get('/code/captcha/{tmp}', 'captcha')->name('default-captcha');
            Route::get('login', 'loginView')->name('login');
            Route::post('login', 'login');
            Route::post('external-login-from-mart', 'externalLoginFromMart');
        });
    });

    Route::middleware('auth:web')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('logout', [LoginController::class, 'logout'])->name('auth.logout');
    });
});

/*
|--------------------------------------------------------------------------
| Company Routes
|--------------------------------------------------------------------------
*/
Route::prefix('company')->name('company.')->group(function () {

    // Guest-only routes
    Route::middleware('company.guest')->prefix('auth')->name('auth.')->group(function () {
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [LoginController::class, 'companyLogin'])->name('login.submit');
        Route::get('register', [LoginController::class, 'showRegisterForm'])->name('register');
        Route::post('register', [LoginController::class, 'register'])->name('register.submit');
        Route::post('otp-verify', [LoginController::class, 'verifyOtp'])->name('otp-verify');
            Route::get('otp-form', [LoginController::class, 'showOtpForm'])->name('otp.form');
    
    Route::get('otp-resend', [LoginController::class, 'resendOtp'])->name('resend-otp');
    });

    // OTP & reset routes
    Route::get('/login/reset', function () {
        session()->forget(['show_otp_form', 'otp_email']);
        return redirect()->route('company.auth.login');
    })->name('auth.login.reset');
Route::get('/register/reset', function () {
        session()->forget(['show_otp_form', 'otp_email']);
        return redirect()->route('company.auth.register');
    })->name('auth.register.reset');


    // Authenticated company user routes
    Route::middleware('auth:company')->group(function () {
    Route::get('dashboard', [CompanyDashboardController::class, 'index'])->name('dashboard');
        
    });
});
Route::prefix('company')->name('company.')->group(function () {
Route::get('logout', [LoginController::class, 'companyLogout'])->name('logout');
});