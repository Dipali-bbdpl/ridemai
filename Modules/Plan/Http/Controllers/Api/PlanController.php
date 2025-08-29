<?php

namespace Modules\Plan\Http\Controllers\Api;

use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Plan\Entities\Plan;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class PlanController extends Controller
{
      /**
     * Get all plans.
     */
    public function index(): JsonResponse
    {
         $plans = Plan::all();
        return response()->json([
            'success' => true,
            'message' => 'Plans retrieved successfully',
            'data'    => $plans
        ], 200);
    }

    /**
     * Store a newly created plan.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'label'             => 'required|string|unique:plans,label',
                'description'       => 'required|string',
                'price'             => 'required|numeric',
                'duration'          => 'required|integer',
                'commission_rate'   => 'required|numeric',
                'priority_dispatch' => 'sometimes|boolean',
                'frontend_show'     => 'required|boolean',
            ]);

            $plan = Plan::create($validated + ['recommended' => false, 'status' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Plan created successfully',
                'data'    => $plan
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $e->errors()
            ], 422);
        }
    }

    /**
     * Show a single plan.
     */
    public function show($id): JsonResponse
    {
        $plan = Plan::find($id);

        if (!$plan) {
            return response()->json([
                'success' => false,
                'message' => 'Plan not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Plan retrieved successfully',
            'data'    => $plan
        ], 200);
    }

    /**
     * Update the specified plan.
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $plan = Plan::find($id);

            if (!$plan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Plan not found',
                ], 404);
            }

            $validated = $request->validate([
                'label'             => "required|string|unique:plans,label,{$id}",
                'description'       => 'required|string',
                'price'             => 'required|numeric',
                'duration'          => 'required|integer',
                'commission_rate'   => 'required|numeric',
                'priority_dispatch' => 'sometimes|boolean',
                'frontend_show'     => 'required|boolean',
            ]);

            $plan->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Plan updated successfully',
                'data'    => $plan
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors'  => $e->errors()
            ], 422);
        }
    }

    /**
     * Remove the specified plan.
     */
    public function destroy($id): JsonResponse
    {
        $plan = Plan::find($id);

        if (!$plan) {
            return response()->json([
                'success' => false,
                'message' => 'Plan not found',
            ], 404);
        }

        $plan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Plan deleted successfully',
        ], 200);
    }
           public function genrateToken(Request $request)
    {  // Validate the request
$request->validate([
    'login'    => 'required',
    'password' => 'required'
]);

$loginInput = $request->input('login');

if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
    // Input is an email; use it directly for authentication.
    $credentials = [
        'email'    => $loginInput,
        'password' => $request->input('password'),
    ];
} else {

    $lastNineDigits = substr($loginInput, -9);

    $user = \App\Models\User::whereRaw('RIGHT(phone, 9) = ?', [$lastNineDigits])->first();

    if (!$user) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    
    // Use the user's email for authentication.
    $credentials = [
        'email'    => $user->email,
        'password' => $request->input('password'),
    ];
}

// Attempt authentication
if (!Auth::attempt($credentials)) {
    return response()->json(['error' => 'Unauthorized'], 401);
}

        $user = $request->user();

        // Create a new token for the user
        $tokenResult = $user->createToken('Personal Access Token');
        $token = $tokenResult->accessToken;

        // Optionally, you can set token expiration if needed:
        $tokenResult->token->expires_at = Carbon::now()->addWeeks(1);
        $tokenResult->token->save();

        return response()->json([
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'expires_at'   => Carbon::parse($tokenResult->token->expires_at)->toDateTimeString()
        ]);
    } 
        }
