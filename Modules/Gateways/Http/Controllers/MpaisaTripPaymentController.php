<?php

namespace Modules\Gateways\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Entities\StatusRequest;
use Modules\TripManagement\Entities\TripRequest;

class MpaisaTripPaymentController extends Controller
{
    protected array $mpaisaConfig = [];

    public function __construct()
    {
        $setting = \DB::table('settings')
            ->where('key_name', 'mpaisa')
            ->where('settings_type', 'payment_config')
            ->where('is_active', 1)
            ->first();

        $mpaisa = null;
        if ($setting) {
            $mpaisa = $setting->mode === 'live'
                ? json_decode($setting->live_values ?? '{}')
                : json_decode($setting->test_values ?? '{}');
        }

        $this->mpaisaConfig = [
            'merchantSecret' => $mpaisa->merchantSecret ?? env('MPAISA_SECRET', ''),
            'clientId'       => $mpaisa->clientId ?? env('MPAISA_CLIENT_ID', ''),
            'paymentUrl'     => $mpaisa->paymentUrl ?? env('MPAISA_PAYMENT_URL', ''),
        ];

        Config::set('mpaisa', $this->mpaisaConfig);
    }

    public function initiateTripPayment(Request $request): JsonResponse|\Illuminate\Http\RedirectResponse
    {
    // dd($request);
        $validator = Validator::make($request->all(), [
            'payment_id' => 'required|uuid'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Invalid payment_id'], 422);
        }

        $payment = PaymentRequest::where('id', $request->payment_id)->where('is_paid', 0)->first();

        if (!$payment) {
            return response()->json(['error' => 'Payment not found or already paid'], 404);
        }

        $transactionId = $request->filled('transaction_id') ? $request->transaction_id : random_int(10000, 99999);

        $iDet = "Trip Fare for Ride #{$payment->attribute_id}";
        $params = [
            'tID'        => $transactionId,
            'amt'        => number_format($payment->payment_amount, 2, '.', ''),
            'iDet'       => substr($iDet, 0, 50),
            'payment_id' => $payment->id,
        ];

        $payment->update([
            'transaction_id'    => $transactionId,
            'payment_platform'  => 'web',
        ]);

        Session::put('trip_payment_data', $params);

        $paymentUrl = url('/payment/mpaisa-trip') . '?' . http_build_query($params);

        return redirect()->away($paymentUrl);
    }

    public function getTripPaymentForm(Request $request)
    {
    
        $transactionId = $request->query('tID');
        $iDet = $request->query('iDet', 'Trip Payment');
        $amount = $request->query('amt', '1.00');

        $response = Http::asForm()->post($this->mpaisaConfig['paymentUrl'] . '/API/', [
            'url'  => route('trip.callback'),
            'tID'  => $transactionId,
            'amt'  => $amount,
            'cID'  => $this->mpaisaConfig['clientId'],
            'iDet' => $iDet,
        ]);

        $data = [
            'url'     => route('trip.callback'),
            'tID'     => $transactionId,
            'amt'     => $amount,
            'cID'     => $this->mpaisaConfig['clientId'],
            'iDet'    => $iDet,
            'rID'     => $response['requestID'] ?? null,
            'desturl' => $response['destinationurl'] ?? null,
        ];

        Session::put('mpaisaData', $data);

        return view('mpaisa', compact('data'));
    }

    public function handleTripCallback(Request $request): JsonResponse
    {
   
   
        Log::info('Trip MPaisa Callback', $request->all());

        $transactionID = $request->input('tID');
        $requestID = $request->input('rID');
        $responseCode = $request->input('rCode');

        if (!$transactionID || !$requestID || !$responseCode) {
            return response()->json(['error' => 'Missing required parameters'], 400);
        }

        $payment = PaymentRequest::where('transaction_id', $transactionID)->first();

        if (!$payment) {
            return response()->json(['error' => 'Payment record not found'], 404);
        }

        switch ($responseCode) {
   case '101':
    $payment->update(['is_paid' => 1]);

    // Find the trip by attribute_id (assumed to be trip_id)
    $trip = TripRequest::where('id', $payment->attribute_id)
        ->where('payment_status', 'unpaid')
        ->where('current_status', 'completed')
        ->first();

    if ($trip) {
        $trip->update([
            'payment_status' => 'paid',
            'payment_method' => 'mpaisa',
        ]);
    } else {
        Log::warning("Trip not found or already paid for payment_id: {$payment->id}");
    }

    return response()->json(['message' => 'Payment successful'], 200);

    case '100':
        return response()->json(['error' => 'Pending'], 202);
    case '103':
        return response()->json(['error' => 'No MPaisa account associated'], 404);
    case '104':
        return response()->json(['error' => 'Transaction not found'], 404);
    case '108':
        return response()->json(['error' => 'Insufficient balance'], 402);
    case '111':
        return response()->json(['error' => 'Transaction cancelled'], 400);
    case '113':
        return response()->json(['error' => 'Transaction failed'], 400);
    default:
        return response()->json(['error' => 'Unknown response code'], 400);
}
    }

    public function getRequestID(Request $request): JsonResponse
    {

        try {
            $transactionId = $request->input('tID') ?? $request->query('tID');

            if (!$transactionId) {
                return response()->json([
                    'error' => 'Missing required parameter: tID (transaction_id).'
                ], 400);
            }

            $statusRequest = StatusRequest::where('transaction_id', $transactionId)->first();

            if (!$statusRequest) {
                return response()->json([
                    'error' => 'Status request not found for the given transaction ID.'
                ], 404);
            }

            return response()->json([
                'data' => $statusRequest
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'An exception occurred.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
