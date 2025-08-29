<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Gateways\Http\Controllers\Api\V1\PaymentConfigController;
use Modules\Gateways\Http\Controllers\MpaisaPaymentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->group(function () {
    Route::get('/Gateways', function (Request $request) {
        return $request->user();
    });

    Route::group(['prefix' => 'v1', 'as' => 'v1.'], function () {
        Route::get('payment-config', [PaymentConfigController::class, 'payment_config_get']);
    });
    Route::get('/payment/mpaisa/initiate', [MpaisaPaymentController::class, 'initiatePayment']);
    Route::get('/payment/mpaisa/status', [MpaisaPaymentController::class, 'Status']);
    Route::get('/payment/mpaisa/getrequest', [MpaisaPaymentController::class, 'getRequestID']);
Route::get('/payment/mpaisa/callback', [MpaisaPaymentController::class, 'paymentCallback']);
});
