<?php
namespace Modules\Plan\Http\Controllers;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Plan\Entities\Plan;
use Illuminate\Http\JsonResponse;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Modules\Plan\Service\Interface\PlanServiceInterface;
use Modules\AdminModule\Service\Interface\ActivityLogServiceInterface;


class PlanController extends Controller
{
    protected $planServiceInterface;
    protected $appNotificationService;
    protected $activityLogService;
    public function __construct(private PlanServiceInterface $planService ,  ActivityLogServiceInterface $activityLogService,) {
        $this->planServiceInterface = $planService;
        $this->activityLogService = $activityLogService;
     
    }
    /**
     * Display a listing of the plans.
     *
     * @param  Request  $request
     * @return Renderable
     */
    

    public function index(?Request $request, string $type = null): View|Collection|LengthAwarePaginator|null|callable|RedirectResponse
    {
        
        $plans = $this->planServiceInterface->index(criteria: $request?->all(), relations: [], orderBy: ['created_at' => 'desc'], limit: paginationLimit(), offset: $request['page'] ?? 1);
         
        return view('plan::index', compact('plans'));
    }
      public function show($id, Request $request): Renderable|RedirectResponse
    {
        $plan = $this->planServiceInterface->findOne(id: $id, relations: []);
        if (!$plan) {
            Toastr::warning(translate("Plan not found"));
            return back();
        }
        $data = $this->planServiceInterface->show(id: $id, data: $request->all());
        $commonData = $data['commonData'];
        $otherData = $data['otherData'];

        return view('plan::details', compact('plan', 'commonData', 'otherData'));

    }
    
  public function destroy(Plan $plan)
{
    $plan->delete();
    return back()->with('success', 'Plan deleted successfully');
}


    // public function updateStatus(Request $request): JsonResponse
    // {
    //     $driver = $this->planServiceInterface->statusChange(id: $request->id, data: $request->all());
    
    //     $driverNotification = $this->appNotificationService->getBy(criteria: ['user_id' => $request->id, 'action' => 'account_approved']);
    //     if (count($driverNotification) == 0) {
    //         $push = getNotification('registration_approved');
    //         if ($request->subscription_status && $driver?->fcm_token) {
    //             sendDeviceNotification(
    //                 fcm_token: $driver?->fcm_token,
    //                 title: translate($push['title']),
    //                 description: translate(textVariableDataFormat(value: $push['description'])),
    //                 status: $push['subscription_status'],
    //                 action: $push['action'],
    //                 user_id: $driver?->id
    //             );
    //         }
    //     }
    //     if ($driver?->is_active == 0) {
    //         foreach ($driver?->tokens as $token) {
    //             $token->revoke();
    //         }
    //     }
    //     return response()->json($driver);
    // }

    // public function getAllAjax(Request $request): JsonResponse
    // {
       
    //     $validated = $request->validate([
    //         'search' => 'sometimes'
    //     ]);
    //     $plans = $this->planServiceInterface->getDriverWithoutVehicle(criteria:$request->all(),limit: 100, offset:$request['page']??1);
    //     $mapped = $plans->map(function ($items) {
    //         return [
    //             'text' => $items['first_name'] . ' ' . $items['last_name'] . ' ' . '(' . $items['phone'] . ')',
    //             'id' => $items['id']
    //         ];
    //     });
    //     if ($request->all_driver) {
    //         $all_driver = (object)['id' => 0, 'text' => translate('all_driver')];
    //         $mapped->prepend($all_driver);
    //     }

    //     return response()->json($mapped);
    // }
public function statistics(Request $request)
{
    $analytics = $this->planService->getStatisticsData($request->all());

    return response()->json(
        view('plan::_statistics', $analytics)->render()
    );
}

  public function export(Request $request): View|Factory|Response|StreamedResponse|string|Application
    {
        $attributes = [
          
            'query' => $request['query'],
            'value' => $request['value'],
        ];

        !is_null($request['search']) ? $attributes['search'] = $request['search'] : '';
        !is_null($request['query']) ? $attributes['query'] = $request['query'] : '';
        !is_null($request['value']) ? $attributes['value'] = $request['value'] : '';

        $request->merge(['relations' => ['level', 'driverTrips', 'driverTripsStatus', 'lastLocations.zone']]);

        $data = $this->planServiceInterface->export(criteria: $request->all(), relations: [], orderBy: ['created_at' => 'desc']);
        return exportData($data, $request['file'], 'plan::print');
    }
   public function log(Request $request): View|Factory|Response|StreamedResponse|string|Application
    {
        $request->merge([
            'logable_type' => Plan::class,
        ]);
        $logs = $this->activityLogService->log($request->all());

        $file = array_key_exists('file', $request->all()) ? $request['file'] : '';
        return logViewerNew($logs,$file);
    }

    

    public function trash(Request $request)
    {
        $plans = $this->planServiceInterface->trashedData(criteria: $request->all(), relations: [], limit: paginationLimit(), offset:$request['page']??1);
        return view('plan::trashed', compact('plans'));
    }

    public function restore($id): RedirectResponse
    {
        $this->planServiceInterface->restoreData(id: $id);
        Toastr::success(DEFAULT_RESTORE_200['message']);
        return redirect()->route('module.plan.index');
    }

    public function permanentDelete($id)
    {
        $this->planServiceInterface->permanentDelete(id: $id);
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
     * Show the form for editing the specified plan.
     *
     * @param  Plan  $plan
     * @return Renderable
     */
    public function edit(Plan $plan)
    {
        return view('plan::edit', compact('plan'));
    }

    /**
     * Update the specified plan in storage.
     *
     * @param  Request  $request
     * @param  Plan     $plan
     * @return Renderable
     */
public function update(Request $request, Plan $plan)
{
    $validated = $request->validate([
        'label'               => 'string|unique:plans,label,' . $plan->id,
        'name'                => 'string|unique:plans,name,' . $plan->id,
        'descriptions'        => 'required|array|min:1',
        'descriptions.*'      => 'required|string',
        'price'               => 'required|numeric|min:0',
        'duration'            => 'required|integer|min:1',
        'service_categories'  => 'nullable|array',
        'service_categories.*'=> 'string|in:ride,intercity,package,schedule,rental',
        'commission_rate'     => 'nullable|numeric|min:0',
        'priority_dispatch'   => 'nullable|boolean',
        'status'              => 'nullable|boolean',
        'free_trial' => 'required|integer|min:0',

    ]);

    // Update the plan fields.
    $plan->update([
        'label'             => $validated['label'] ?? $validated['name'],
        'price'             => $validated['price'],
        'duration'          => $validated['duration'], // Corrected: use duration value
        'commission_rate'   => $validated['commission_rate'] ?? 0,
        'priority_dispatch' => $validated['priority_dispatch'] ?? false,
        'frontend_show'     => true,  // Always true by default.
        'recommended'       => false, // Default value.
        'name'              => $validated['name'] ?? $validated['label'],
        'status'            => $validated['status'] ?? false, 
        'free_trial' =>$validated['free_trial'] 
    ]);

    // Remove existing descriptions and recreate them.
    $plan->descriptions()->delete();
    foreach ($validated['descriptions'] as $desc) {
        $plan->descriptions()->create(['description' => $desc]);
    }

    return redirect()
        ->route('module.plan.index')
        ->with('success', 'Plan updated successfully!');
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
    $plan = Plan::find($id); // ✅ use route param, not request param

    if (!$plan) {
        return response()->json(['message' => 'Plan not found'], 404);
    }

    $plan->status = !$plan->status;
    $plan->save();

    return response()->json([
        'message' => 'Plan status updated successfully',
        'status' => $plan->status
    ]);
}




  /**
     * Restore a soft-deleted plan.
     *
     * @param  int  $planId
     * @return Renderable
     */
    // public function restore($planId)
    // {
    //     $plan = Plan::withTrashed()->findOrFail($planId);
    //     if (!$plan->trashed()) {
    //         return redirect()->route('module.plan.index')
    //                          ->with('warning', 'Plan is not in trash.');
    //     }
    //     if ($plan->restore()) {
    //         return redirect()->route('module.plan.index')
    //                          ->with('success', 'Plan restored successfully.');
    //     }
    //     return redirect()->back()->with('error', 'Failed to restore plan.');
    // }
    /**
     * Perform a bulk action on selected plans.
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    // public function bulkAction(Request $request)
    // {
    //     $request->validate([
    //         'action'    => 'required|string|in:activate,deactivate,delete',
    //         'plan_ids'  => 'required|array',
    //         'plan_ids.*'=> 'exists:plans,id',
    //     ]);

    //     $action = $request->action;
    //     $planIds = $request->plan_ids;

    //     if ($action === 'activate') {
    //         Plan::whereIn('id', $planIds)->update(['status' => 1]);
    //     } elseif ($action === 'deactivate') {
    //         Plan::whereIn('id', $planIds)->update(['status' => 0]);
    //     } elseif ($action === 'delete') {
    //         Plan::whereIn('id', $planIds)->delete();
    //     }

    //     return back()->with('success', 'Plan updated successfully');
    // }

}
