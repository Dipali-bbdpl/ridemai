<?php

namespace Modules\Plan\Http\Controllers;

use Brian2694\Toastr\Facades\Toastr;
use Carbon\Factory;
use Illuminate\Auth\Access\Response;
use Illuminate\Console\Application;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Modules\Plan\Entities\UserSubscription;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Traits\PdfGenerator;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\RedirectResponse;
use Modules\Plan\Service\SubscriptionService;
use Modules\AdminModule\Service\Interface\ActivityLogServiceInterface;
use Modules\UserManagement\Service\Interface\AppNotificationServiceInterface;
use Illuminate\Contracts\Support\Renderable;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SubscriptionExport;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    use ValidatesRequests;

    protected $subscriptionService;
protected $activityLogService;
    protected $appNotificationService;

    public function __construct(
        SubscriptionService $subscriptionService,
       ActivityLogServiceInterface $activityLogService,
        AppNotificationServiceInterface $appNotificationService
    ) {
        $this->subscriptionService = $subscriptionService;
         $this->activityLogService = $activityLogService;
        $this->appNotificationService = $appNotificationService;
    }

  

   /**
     * Display a listing of all user subscriptions with related user and plan data.
     *
     * Filters:
     * - status: active, pending, cancelled, failed, or trash (soft-deleted).
     * - q: search term for the plan name.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
  

public function index(?Request $request, string $type = null): View|Collection|LengthAwarePaginator|null|callable|RedirectResponse
    {
        
       
        $subscriptions  = $this->subscriptionService->index(criteria: $request?->all(), relations: ['user'], orderBy: ['created_at' => 'desc'], limit: paginationLimit(), offset: $request['page'] ?? 1);

    $userIds = $subscriptions->pluck('user_id')->unique();
    $users = User::whereIn('id', $userIds)->get()->keyBy('id');

        return view('plan::subscription', compact('subscriptions','users'));
    }
      public function show($id, Request $request): Renderable|RedirectResponse
    {
        $subscriptions = $this->subscriptionService->findOne(id: $id, relations: ['user']);
        if (!$subscriptions) {
            Toastr::warning(translate("Subscription not found"));
            return back();
        }
        $user=$subscriptions->user_id;
        $finduser = User::find($user);
        $data = $this->subscriptionService->show(id: $id, data: $request->all());
        $commonData = $data['commonData'];
        $otherData = $data['otherData'];

        return view('plan::subscription_show', compact('subscriptions', 'commonData', 'otherData','finduser'));

    }

    



    public function edit(UserSubscription $subscription)
    {
        return view('plan::subscription_edit', compact('subscription'));
    }

    public function update(Request $request, UserSubscription $subscription)
    {
        $validated = $request->validate([
            'plan_name'          => "required|string|unique:subscriptions,plan_name,{$subscription->id}",
            'description'        => 'nullable|string',
            'price'              => 'required|numeric|min:0',
            'duration'           => 'required|in:daily,monthly,yearly',
            'status'             => 'nullable|boolean',
            'service_categories' => 'nullable|array',
        ]);

        $subscription->update([
            'plan_name'          => $validated['plan_name'],
            'description'        => $validated['description'] ?? null,
            'price'              => $validated['price'],
            'duration'           => $validated['duration'],
            'status'             => $request->has('status') ? 1 : 0,
            'service_categories' => json_encode($validated['service_categories'] ?? []),
        ]);

        return redirect()->route('module.plan.subscription.index')
                         ->with('success', 'Subscription updated successfully!');
    }

   



    public function forceDelete($subscriptionId)
    {
        $subscription = UserSubscription::withTrashed()->findOrFail($subscriptionId);
        if (!$subscription->trashed()) {
            return redirect()->route('module.plan.subscription.index')
                             ->with('warning', 'Subscription is not in trash.');
        }
        $subscription->forceDelete();
        return redirect()->route('module.plan.subscription.index')
                         ->with('success', 'Subscription permanently deleted!');
    }

    public function activate(Request $request): JsonResponse
    {
        $subscription = UserSubscription::findOrFail($request->id);
        $subscription->update(['status' => 1]);
        return response()->json(['message' => 'Subscription activated successfully!']);
    }

    public function deactivate(Request $request): JsonResponse
    {
        $subscription = UserSubscription::findOrFail($request->id);
        $subscription->update(['status' => 0]);
        return response()->json(['message' => 'Subscription deactivated successfully!']);
    }

   
   


     public function destroy($id): RedirectResponse
    {
        $this->authorize('user_delete');
        $driver = $this->subscriptionService->findOne($id);
        if(count($driver->getDriverLastTrip())!=0|| $driver?->userAccount->payable_balance>0 || $driver?->userAccount->pending_balance>0 || $driver?->userAccount->receivable_balance>0){
            Toastr::success(translate("Sorry you can't delete this driver, because there are ongoing rides or payment due this driver."));
            return back();
        }
        $this->subscriptionService->delete(id: $id);
        Toastr::success(DRIVER_DELETE_200['message']);
        return back();
    }
    public function updateStatus(Request $request): JsonResponse
    {
        $driver = $this->subscriptionService->statusChange(id: $request->id, data: $request->all());
        $driverNotification = $this->appNotificationService->getBy(criteria: ['user_id' => $request->id, 'action' => 'account_approved']);
        if (count($driverNotification) == 0) {
            $push = getNotification('registration_approved');
            if ($request->status && $driver?->fcm_token) {
                sendDeviceNotification(
                    fcm_token: $driver?->fcm_token,
                    title: translate($push['title']),
                    description: translate(textVariableDataFormat(value: $push['description'])),
                    status: $push['status'],
                    action: $push['action'],
                    user_id: $driver?->id
                );
            }
        }
        if ($driver?->is_active == 0) {
            foreach ($driver?->tokens as $token) {
                $token->revoke();
            }
        }
        return response()->json($driver);
    }

    public function getAllAjax(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => 'sometimes'
        ]);
        $drivers = $this->subscriptionService->getDriverWithoutVehicle(criteria:$request->all(),limit: 100, offset:$request['page']??1);
        $mapped = $drivers->map(function ($items) {
            return [
                'text' => $items['first_name'] . ' ' . $items['last_name'] . ' ' . '(' . $items['phone'] . ')',
                'id' => $items['id']
            ];
        });
        if ($request->all_driver) {
            $all_driver = (object)['id' => 0, 'text' => translate('all_driver')];
            $mapped->prepend($all_driver);
        }

        return response()->json($mapped);
    }
public function statistics(Request $request)
{
    $analytics = $this->subscriptionService->getStatisticsData($request->all());

    return response()->json(
        view('plan::subscription_statistics', $analytics)->render()
    );
}
  public function invoice(Request $request, $id)
{
     
    try {
        $type = $request->get('file', 'pdf');
        $subscription = UserSubscription::with(['user', 'plan'])->findOrFail($id);
   
        $userId = $subscription->user_id;
        $user=User::findOrFail($userId);
        $price = (float) ($subscription->amount ?? 0);
        $discount = (float) ($subscription->discount ?? 0);
        $taxPercent = (float) ($subscription->tax_percent ?? 0);
        $tax = ($price * $taxPercent) / 100;
        $total = $price + $tax - $discount;

        if ($type !== 'pdf') {
            return exportData($subscription, $type, 'plan::admin.subscription.invoice');
        }

        $view = view('plan::subscription_invoice', compact('subscription',  'price', 'discount', 'tax', 'total','user'));

        // This will download the PDF instead of showing it
        return \PDF::loadHTML($view->render())
            ->setPaper('a4')
            ->download('subscription_invoice_' . $subscription->id . '.pdf');

    } catch (\Throwable $e) {
        return response()->json([
            'error' => 'PDF generation failed',
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile()
        ], 500);
    }
}
  public function export(Request $request): View|Factory|Response|StreamedResponse|string|Application
    {
        
        $criteria = array_merge($request->all());
        $data = $this->subscriptionService->export(criteria: $criteria, relations: ['user'], orderBy: ['created_at' => 'desc']);
      
        return exportData($data, $request['file'], 'plan::subscription.print');
    }
   public function log(Request $request): View|Factory|Response|StreamedResponse|string|Application
    {
        $request->merge([
            'logable_type' => UserSubscription::class,
        ]);
       
        $logs = $this->activityLogService->log($request->all());
        DB::table('activity_logs')->where('logable_type', 'Modules\Plan\Entities\UserSubscription')->count();

        $file = array_key_exists('file', $request->all()) ? $request['file'] : '';
       
        return logViewerNew($logs,$file);
    }




       public function trash(Request $request)
    {
        
        $plans = $this->subscriptionService->trashedData(criteria: $request->all(), relations: [], limit: paginationLimit(), offset:$request['page']??1);
        return view('plan::trashed', compact('plans'));
    }
    public function restore($id): RedirectResponse
    {
     
        
        $this->subscriptionService->restoreData(id: $id);
       
        Toastr::success(DEFAULT_RESTORE_200['message']);
        return redirect()->route('module.plan.index');
    }

    public function permanentDelete($id)
    {
        
        $this->subscriptionService->permanentDelete(id: $id);
        Toastr::success(PLAN_DELETE_200['message']);
        return back();
    }


    /**
     * Show the form for creating a new plan.
     *
     * @return Renderable
     */
    public function create()
    {
        return view('plan::create');
    }

    /**
     * Store a newly created plan in storage.
     *
     * @param  Request  $request
     * @return Renderable
     */
public function store(Request $request)
{
    // Validate incoming request data.
    $validated = $request->validate([
        'label'               => 'string|unique:plans,label',
        'name'                => 'string|unique:plans,label',
        // If you plan to store a default description in the plans table,
        // you can keep this field. Otherwise, you can remove it.
        'description'         => 'string',
        // New field to accept multiple descriptions as an array.
        'descriptions'        => 'nullable|array',
        'descriptions.*'      => 'required|string',
        'price'               => 'required|numeric|min:0',
        'duration'            => 'required|integer|min:1',
        'service_categories'  => 'nullable|array',
        'commission_rate'     => 'nullable|numeric|min:0',
        'free_trial' => 'required|integer|min:0',
        'priority_dispatch'   => 'nullable|boolean',
        'status'              => 'nullable|boolean',
    ]);

    // Create the plan record.
    $plan = Plan::create([
        'label'             => $validated['label'] ?? $validated['name'],
        'description'       => $validated['descriptions'][0],
        'price'             => $validated['price'],
        'duration'          => $validated['duration'],
        'commission_rate'   => $validated['commission_rate'] ?? 0,
        'priority_dispatch' => $validated['priority_dispatch'] ?? false,
        'frontend_show'     => true,  // Always true by default.
        'recommended'       => false, // Default value.
        'name'              => $validated['name'] ?? $validated['label'],
        'status'            => $validated['status'] ?? false, 
        'free_trial' =>$validated['free_trial'] ,

    ]);

    // If the request includes multiple descriptions, create them
    if (isset($validated['descriptions']) && is_array($validated['descriptions'])) {
        foreach ($validated['descriptions'] as $desc) {
            // Using the relationship to create a new description record
            $plan->descriptions()->create([
                'description' => $desc,
            ]);
        }
    }

    return redirect()
        ->route('module.plan.index')
        ->with('success', translate('Plan created successfully!'));
}

 




    /**
     * Remove the specified plan from storage.
     *
     * @param  Plan  $plan
     * @return Renderable
     */
    // public function destroy(Plan $plan)
    // {
    //     $plan->delete();
    //     return back()->with('success', 'Plan deleted successfully');
    // }

    /**
     * Mark a plan as recommended.
     *
     * @param  Request  $request
     * @return Renderable
     */
    public function markRecommended(Request $request)
    {
        // Remove recommended flag from all plans.
        Plan::query()->update(['recommended' => false]);

        // Set recommended flag for the selected plan.
        $plan = Plan::findOrFail($request->plan_id);
        $plan->update(['recommended' => true]);

        return back()->with('success', 'Plan updated successfully');
    }

    /**
     * Toggle the status of a plan (active/inactive).
     *
     * @param  Request  $request
     * @return JsonResponse
     */
public function toggleStatus(Request $request, $id)
{
    $plan = UserSubscription::find($id); // ✅ use route param, not request param

    if (!$plan) {
        return response()->json(['message' => 'Plan not found'], 404);
    }

    $plan->subscription_status = !$plan->subscription_status;
    $plan->save();

    return response()->json([
        'message' => 'Plan status updated successfully',
        'status' => $plan->subscription_status
    ]);
}



  /**
     * Restore a soft-deleted plan.
     *
     * @param  int  $planId
     * @return Renderable
     */
 
    /**
     * Perform a bulk action on selected plans.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action'    => 'required|string|in:activate,deactivate,delete',
            'plan_ids'  => 'required|array',
            'plan_ids.*'=> 'exists:plans,id',
        ]);

        $action = $request->action;
        $planIds = $request->plan_ids;

        if ($action === 'activate') {
            Plan::whereIn('id', $planIds)->update(['status' => 1]);
        } elseif ($action === 'deactivate') {
            Plan::whereIn('id', $planIds)->update(['status' => 0]);
        } elseif ($action === 'delete') {
            Plan::whereIn('id', $planIds)->delete();
        }

        return back()->with('success', 'Plan updated successfully');
    }

}


