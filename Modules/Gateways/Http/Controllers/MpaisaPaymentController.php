<?php

namespace Modules\Gateways\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Traits\Processor;
use Modules\Plan\Entities\Plan;
use Modules\Plan\Entities\UserSubscription;
use Carbon\Carbon;
use Modules\Gateways\Entities\StatusRequest;
use PDF;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
class MpaisaPaymentController extends Controller
{
    use Processor;

    private PaymentRequest $payment;
    private User $user;
    private array $mpaisaConfig = [];

    /**
     * Constructor retrieves Mpaisa configuration from settings.
     *
     * @param PaymentRequest $payment
     * @param User $user
     */
    public function __construct(PaymentRequest $payment, User $user)
    {
  

          $this->mpaisaConfig = [
    'merchantSecret' => env('MPAISA_SECRET', '3D10D676A6039B5EE9F81D9381EA3AFA'),
    'clientId'       => env('MPAISA_CLIENT_ID', '26682'),
    'paymentUrl'     => env('MPAISA_PAYMENT_URL', 'https://pay.mpaisa.vodafone.com.fj/live')
];
Config::set('mpaisa', $this->mpaisaConfig);
        

        $this->payment = $payment;
        $this->user = $user;
    }


    /**
     * Initiate a subscription payment via Mpaisa.
     *
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
 
    
public function initiatePayment(Request $request)
{
    try {
        if (!auth()->check() && !$request->has('user_id')) {
            return response()->json(['error' => 'Please login to continue.'], 401);
        }

        $userId = auth()->check() ? auth()->id() : $request->get('user_id');
        $planId = $request->get('plan_id');
        $plan = Plan::findOrFail($planId);

        $min = 10000;
        $max = 99999;
        $transactionId = $request->filled('transaction_id') ? $request->get('transaction_id') : random_int($min, $max);

        // Check existing subscriptions for user
        $existing = UserSubscription::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        if ($existing->isNotEmpty()) {
            $latest = $existing->first();

            if ($latest->status === 'active') {
                return response()->json(['error' => 'Your subscription is already active.'], 400);
            }

            if ($latest->status === 'pending') {
                // ✅ Update all fields of pending subscription
                $latest->update([
                    'transaction_id'      => $transactionId,
                    'amount'              => $plan->price,
                    'plan_id'             => $plan->id,
                    'starts_at'           => now(),
                    'ends_at'             => now()->addDays($plan->duration),
                    'status'              => 'pending',
                    'subscription_status' => 0,
                    'payment_details'     => json_encode([
                        'item_details' => "Subscription for " . $plan->name,
                    ]),
                    'request_id' => null,
                ]);

                $subscription = $latest;

            } elseif ($latest->status === 'expired') {
                // ❌ Delete all expired records
                UserSubscription::where('user_id', $userId)->delete();

                // ✅ Create new subscription
                $subscription = UserSubscription::create([
                    'transaction_id'      => $transactionId,
                    'amount'              => $plan->price,
                    'status'              => 'pending',
                    'user_id'             => $userId,
                    'plan_id'             => $plan->id,
                    'starts_at'           => now(),
                    'ends_at'             => now()->addDays($plan->duration),
                    'payment_details'     => json_encode([
                        'item_details' => "Subscription for " . $plan->name,
                    ]),
                    'request_id'          => null,
                    'subscription_status' => null,
                ]);
            }
        } else {
            // ✅ Create new record (user has no prior subscription)
            $subscription = UserSubscription::create([
                'transaction_id'      => $transactionId,
                'amount'              => $plan->price,
                'status'              => 'pending',
                'user_id'             => $userId,
                'plan_id'             => $plan->id,
                'starts_at'           => now(),
                'ends_at'             => now()->addDays($plan->duration),
                'payment_details'     => json_encode([
                    'item_details' => "Subscription for " . $plan->name,
                ]),
                'request_id'          => null,
                'subscription_status' => null,
            ]);
        }

        // Create or update status request
        StatusRequest::updateOrCreate(
            ['transaction_id' => $transactionId],
            ['client_id' => $this->mpaisaConfig['clientId'], 'request_id' => null]
        );

        // Store session data
        Session::put('payment_data', [
            'transaction_id' => $transactionId,
            'user_id'        => $userId,
            'plan_id'        => $plan->id,
        ]);

        // Prepare payment URL
        $paymentUrl = 'https://ridemai.com.fj/payment/mpaisa?' . http_build_query([
            'tID'  => $transactionId,
            'amt'  => $plan->price,
            'iDet' => "Subscription for " . $plan->name,
        ]);

        return response()->json([
            'paymentUrl' => $paymentUrl,
            'params'     => [
                'tID'  => $transactionId,
                'amt'  => $plan->price,
                'iDet' => "Subscription for " . $plan->name,
            ],
        ]);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json(['error' => 'Plan not found.'], 404);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}



// public function initiatePayment (Request $request)
// {
//     try {
//         if (!auth()->check() && !$request->has('user_id')) {
//             return response()->json(['error' => 'Please login to continue.'], 401);
//         }

//         $userId = auth()->check() ? auth()->id() : $request->get('user_id');
//         $planId = $request->get('plan_id');
//         $plan = Plan::findOrFail($planId);

//         $subscription = UserSubscription::where('user_id', $userId)
//             ->where('plan_id', $planId)
//             ->latest('id')
//             ->first();

//         $transactionId = null;

//         if ($subscription) {
//             if ($subscription->status === 'pending') {
//                 // Reuse pending transaction
//                 $transactionId = $subscription->transaction_id;
//             } elseif ($subscription->status === 'active' && $subscription->ends_at > now()) {
//                 // Active subscription still valid, block repeat
//                 return response()->json(['error' => 'You already have an active subscription.'], 400);
//             } elseif ($subscription->ends_at <= now()) {
//                 // Expired subscription — reuse transaction, reset dates
//                 $transactionId = $subscription->transaction_id;
//                 $subscription->update([
//                     'status' => 'pending',
//                     'starts_at' => now(),
//                     'ends_at' => now()->addDays($plan->duration),
//                 ]);
//             } else {
//                 // Fallback reuse
//                 $transactionId = $subscription->transaction_id;
//             }
//         } 

//         // If no existing subscription, create new
//         if (!$subscription || !$transactionId) {
//             $transactionId = random_int(10000, 99999);
//             $subscription = UserSubscription::create([
//                 'transaction_id'  => $transactionId,
//                 'amount'          => $plan->price,
//                 'status'          => 'pending',
//                 'user_id'         => $userId,
//                 'plan_id'         => $plan->id,
//                 'starts_at'       => now(),
//                 'ends_at'         => now()->addDays($plan->duration),
//                 'payment_details' => json_encode([
//                     'item_details' => "Subscription for " . $plan->name,
//                 ]),
//                 'request_id'      => null,
//             ]);

//             StatusRequest::create([
//                 'transaction_id' => $transactionId,
//                 'client_id'      => $this->mpaisaConfig['clientId'],
//                 'request_id'     => null,
//             ]);
//         }

//         Session::put('payment_data', [
//             'transaction_id' => $transactionId,
//             'user_id'        => $userId,
//             'plan_id'        => $plan->id,
//         ]);

//         $amount = $plan->price;
//         $itemDetails = "Subscription for " . $plan->name;
//         $baseUrl = 'https://ridemai.com.fj/payment/mpaisa';

//         $params = [
//             'tID'  => $transactionId,
//             'amt'  => $amount,
//             'iDet' => $itemDetails,
//         ];

//         $paymentUrl = $baseUrl . '?' . http_build_query($params);

//         return response()->json([
//             'paymentUrl' => $paymentUrl,
//             'params'     => $params,
//         ]);

//     } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
//         return response()->json(['error' => 'Plan not found.'], 404);
//     } catch (\Exception $e) {
//         return response()->json(['error' => $e->getMessage()], 500);
//     }
// }


public function getPaymentForm(Request $request){


 $transactionId = $request->query('tID');

    $statusRequest = StatusRequest::where('transaction_id', $transactionId)->first();
    $uesrsubscription= UserSubscription::where('transaction_id', $transactionId)->first();

   $min = 10000; 
   $max = 99999; 

   $randomInteger = random_int($min, $max);
   $iDet = request()->query('iDet', 'testing');
   $amount = request()->query('amt', '200');

   $response = Http::withHeaders([
           'Content-Type' => 'application/x-www-form-urlencoded',

       ])->get('https://pay.mpaisa.vodafone.com.fj/live/API/', [

           'url' => route('callback'),
           'tID' => $randomInteger,
           'amt' =>  $amount,
           'cID' => '26682',
           'iDet' => $iDet 
       ]);

  $rID =  $response->json()['requestID'] ;


   $data = [

       'url' => route('callback'),
       'tID' => $randomInteger,
       'amt' => $amount,
       'cID' => '26682',
       'iDet' => $iDet,
       'rID' => $response->json()['requestID'],
       'desturl' => $response->json()['destinationurl']

   ];
if ($statusRequest) {
    $statusRequest->request_id = $response->json()['requestID'];
   $statusRequest->transaction_id = $randomInteger;
   $statusRequest->save();
}
if ($uesrsubscription) {
$uesrsubscription->request_id = $response->json()['requestID'];
    $uesrsubscription->transaction_id = $randomInteger;
   $uesrsubscription->save();
}

 Session::put('mpaisaData', $data);
   return view('mpaisa', compact('data'));
}

/**
 * Handle Mpaisa payment callback.
 *
 * @param Request $request
 * @return \Illuminate\Http\JsonResponse
 */


// public function paymentCallback(Request $request)
// {

//     try {

//         $requestID     = $request->input('rID');
//         $responseCode  = $request->input('rCode');
//        $sessionData = Session::get('mpaisaData');
//        $transactionID = isset($sessionData['tID']) 
//                      ? (int)$sessionData['tID'] 
//                      : (int)$request->input('tID');
    
//         // Validate the incoming request data
//         if (!$transactionID || !$requestID || !$responseCode) {
//             return response()->json(['error' => 'Missing required parameters'], 400);
//         }
// // dd($sessionData ,$transactionID ,UserSubscription::get());
//         // Interpret the response code
//         switch ($responseCode) {
//     case '101': // SUCCESS
//         // Retrieve the subscription record based on the transaction ID (cast to string for consistency)
//         $subscription = UserSubscription::where('transaction_id', (string)$transactionID)->first();

//         if (!$subscription) {
//             return response()->json([
//                 'error'  => 'Subscription not found',
//                 'status' => $responseCode
//             ], 404);
//         }
// // Retrieve the plan's duration and free trial from the Plan model.
// $planDuration  = $subscription->plan->duration;    // e.g., 20 days
// $freeTrialDays = $subscription->plan->free_trial;    // e.g., 12 days

// // Parse the subscription's start date.
// $startDate = Carbon::parse($subscription->starts_at);
// $now       = Carbon::now();

// if ($now->greaterThan($startDate)) {
//     // Calculate the number of days elapsed since the subscription started.
//     $elapsedDays = $startDate->diffInDays($now);
    
//     if ($elapsedDays < $freeTrialDays) {
//         // Still in the free trial period.
//         // Remaining days = (free trial days left) + full plan duration.
//         $remainingDays = ($freeTrialDays - $elapsedDays) + $planDuration;
//     } else {
//         // Free trial has fully elapsed.
//         // Extra days past the free trial period.
//         $daysUsedAfterTrial = $elapsedDays - $freeTrialDays;
//         // Remaining days = plan duration minus extra days used beyond free trial.
//         $remainingDays = max($planDuration - $daysUsedAfterTrial, 0);
//     }
    
//     // Set new end date from now, adding the remaining days.
//     $newEndDate = $now->copy()->addDays($remainingDays);
// } else {
//     // If the subscription hasn't started yet, simply add the full period (free trial + plan duration) to the start date.
//     $newEndDate = $startDate->copy()->addDays($freeTrialDays + $planDuration);
// }

//         $subscription->update([
//     'status' => 'active',
//     'subscription_status' => 1,
//     'ends_at'   => $newEndDate ,
// ]);

//         // Clear the session data after successful processing
//         Session::forget('payment_data');

//         return response()->json([
//             'message' => 'Payment successful. Subscription activated.',
//             'status'  => $responseCode
//         ], 200);

//     case '100': // PENDING
//         return response()->json([
//             'error'  => 'Payment is pending',
//             'status' => $responseCode
//         ], 202);

//     case '103': // NO MPAiSA associated to number
//         return response()->json([
//             'error'  => 'No MPaisa account associated with this number',
//             'status' => $responseCode
//         ], 404);

//     case '104': // Transaction not found
//         return response()->json([
//             'error'  => 'Transaction not found',
//             'status' => $responseCode
//         ], 404);

//     case '108': // Customer does not have enough balance
//         return response()->json([
//             'error'  => 'Insufficient balance',
//             'status' => $responseCode
//         ], 402);

//     case '111': // Cancelled transaction
//         return response()->json([
//             'error'  => 'Transaction was cancelled',
//             'status' => $responseCode
//         ], 400);

//     case '113': // Transaction failed
//         return response()->json([
//             'error'  => 'Transaction failed',
//             'status' => $responseCode
//         ], 400);

//     default:
//         return response()->json([
//             'error'  => 'Unknown response code',
//             'status' => $responseCode
//         ], 400);
// }

//     } catch (\Exception $e) {
//         return response()->json(['error' => 'An error occurred', 'message' => $e->getMessage()], 500);
//     }
// }

// // /**
// //      * Retrieve a status request using transaction_id or request_id.
// //      *
// //      * @param Request $request
// //      * @return \Illuminate\Http\JsonResponse
// //      */
    public function getRequestID(Request $request)
    {
        try {
            // Retrieve identifiers from the request.
            $transactionId = $request->input('tID');


            // Validate that at least one identifier is provided.
            if (!$transactionId ) {
                return response()->json([
                    'error' => 'Enter  transaction_id '
                ], 400);
            }

            $statusRequest = null;

            // Prefer transaction_id if provided.
            if ($transactionId) {
                $statusRequest = StatusRequest::where('transaction_id', $transactionId)->first();
            }
  
            // If the status request record is not found, return a 404 response.
            if (!$statusRequest) {
                return response()->json([
                    'error' => 'Status request not found.'
                ], 404);
            }

            // Return the found status request.
            return response()->json([
                'data' => $statusRequest
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'An exception occurred',
                'message' => $e->getMessage(),
            ], 500);
        }
    }


public function paymentCallback(Request $request)
{
    try {
        $requestID     = $request->input('rID');
        $responseCode  = $request->input('rCode');

        $sessionData = Session::get('mpaisaData');
        $transactionID = isset($sessionData['tID']) 
            ? (int)$sessionData['tID'] 
            : (int)$request->input('tID');

        if (!$transactionID || !$requestID || !$responseCode) {
            return response()->json(['error' => 'Missing required parameters'], 400);
        }

        switch ($responseCode) {
            case '101': // SUCCESS
                $subscription = UserSubscription::with(['plan', 'user'])->where('transaction_id', (string)$transactionID)->first();

                if (!$subscription) {
                    return response()->json([
                        'error'  => 'Subscription not found',
                        'status' => $responseCode
                    ], 404);
                }

                // Calculate new end date with trial
                $planDuration  = $subscription->plan->duration;
                $freeTrialDays = $subscription->plan->free_trial ?? 0;

                $startDate = Carbon::parse($subscription->starts_at);
                $now       = Carbon::now();

                if ($now->greaterThan($startDate)) {
                    $elapsedDays = $startDate->diffInDays($now);
                    if ($elapsedDays < $freeTrialDays) {
                        $remainingDays = ($freeTrialDays - $elapsedDays) + $planDuration;
                    } else {
                        $daysUsedAfterTrial = $elapsedDays - $freeTrialDays;
                        $remainingDays = max($planDuration - $daysUsedAfterTrial, 0);
                    }
                    $newEndDate = $now->copy()->addDays($remainingDays);
                } else {
                    $newEndDate = $startDate->copy()->addDays($freeTrialDays + $planDuration);
                }

                $subscription->update([
                    'status'              => 'active',
                    'subscription_status' => 1,
                    'ends_at'             => $newEndDate,
                ]);

                // Send subscription receipt email (once per transaction_id)
                $cacheKey = "receipt_sent_{$subscription->transaction_id}";
                if (!Cache::has($cacheKey)) {
                    $user = $subscription->user;

                    if ($user && $user->email) {
                        $price = (float) ($subscription->amount ?? 0);
                        $discount = (float) ($subscription->discount ?? 0);
                        $taxPercent = (float) ($subscription->tax_percent ?? 0);
                        $tax = ($price * $taxPercent) / 100;
                        $total = $price + $tax - $discount;

                        $pdf = PDF::loadView('plan::subscription_invoice', compact(
                            'subscription', 'price', 'discount', 'tax', 'total', 'user'
                        ));

                        Mail::send([], [], function ($mail) use ($user, $subscription, $pdf) {
                            $htmlBody = "
                                Hello {$user->first_name},<br><br>
                                Thank you for subscribing to our <strong>{$subscription->plan->name}</strong> plan.<br>
                                Please find your subscription receipt attached.<br><br>
                                Regards,<br><strong>RideMai Team</strong>
                            ";

                            $mail->to($user->email)
                                ->subject('Your Subscription Receipt')
                                ->html($htmlBody)
                                ->attachData($pdf->output(), 'subscription_receipt.pdf');
                        });

                        Cache::forever($cacheKey, true);
                    }
                }

                Session::forget('payment_data');

                return response()->json([
                    'message' => 'Payment successful. Subscription activated.',
                    'status'  => $responseCode
                ], 200);

            case '100':
                return response()->json(['error' => 'Payment is pending', 'status' => $responseCode], 202);
            case '103':
                return response()->json(['error' => 'No MPaisa account associated with this number', 'status' => $responseCode], 404);
            case '104':
                return response()->json(['error' => 'Transaction not found', 'status' => $responseCode], 404);
            case '108':
                return response()->json(['error' => 'Insufficient balance', 'status' => $responseCode], 402);
            case '111':
                return response()->json(['error' => 'Transaction was cancelled', 'status' => $responseCode], 400);
            case '113':
                return response()->json(['error' => 'Transaction failed', 'status' => $responseCode], 400);
            default:
                return response()->json(['error' => 'Unknown response code', 'status' => $responseCode], 400);
        }
    } catch (\Exception $e) {
        return response()->json(['error' => 'An error occurred', 'message' => $e->getMessage()], 500);
    }
}
}