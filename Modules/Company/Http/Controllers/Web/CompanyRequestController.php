<?php

namespace Modules\Company\Http\Controllers\Web;

use App\Http\Controllers\BaseController;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\UserManagement\Entities\User;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Modules\Company\Entities\Company;
use Modules\Company\Http\Requests\CompanyStoreUpdateRequest;
use Modules\Company\Service\Interface\CompanyServiceInterface;
use Modules\AdminModule\Service\Interface\ActivityLogServiceInterface;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CompanyRequestController extends BaseController
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    protected $companyService;
    protected $activityLogService;
    private const STATUS_PENDING = PENDING;
    private const STATUS_APPROVED = APPROVED;
    private const STATUS_DENIED = DENIED;
    public function __construct(CompanyServiceInterface $companyService, ActivityLogServiceInterface $activityLogService)
    {
        parent::__construct($companyService);
        $this->companyService = $companyService;
        $this->activityLogService = $activityLogService;
    }

 public function index(?Request $request, ?string $type = null): callable|Collection|LengthAwarePaginator|RedirectResponse|View|null
{
    $this->authorize('company_view');

    $query = User::query()->where('user_type', 'company');

    // Search by name, email, or phone
    if ($request->filled('search')) {
        $search = $request->get('search');
        $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
            ->where('last_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    // Filter by status
    if ($request->has('status') && $request->status !== 'all') {
        $query->where('company_request_status', $request->status);
    }

    // Paginate results
    $companies = $query->orderByDesc('updated_at')
                       ->paginate(paginationLimit());

    return view('company::admin.company.index', compact('companies'));

}
    public function create(): Renderable
    {
        $this->authorize('company_add');
        return view('company::admin.company.create');
    }

public function store(CompanyStoreUpdateRequest $request): RedirectResponse
{
    $this->authorize('company_add');

    $data = $request->validated();

    $data['company_request_status'] = APPROVED;
    $data['user_type'] = 'company';

    if (!empty($data['password'])) {
        $data['password'] = bcrypt($data['password']);
    }

    // Handle business document upload
    if ($request->hasFile('other_documents')) {
        $file = $request->file('other_documents');
        $timestamp = time();
        $originalName = str_replace(' ', '_', $file->getClientOriginalName());
        $filename = $timestamp . '_' . $originalName;

        $file->storeAs('public/business/business_registration_document', $filename);

        $data['other_documents'] = $filename; // Save file name to DB
    }

    // Save the user
    User::create($data);

    Toastr::success('Company created successfully');
    return redirect()->route('admin.company.index');
}



    public function show(string $id): Renderable
    {
        $this->authorize('company_view');
        $company = User::where('id', $id)
               ->where('user_type', 'company')
               ->firstOrFail();
        return view('company::admin.company.request.show', compact('company'));
    }

    public function edit(string $id): Renderable
    {
        $this->authorize('company_edit');
        $company = User::where('id', $id)
               ->where('user_type', 'company')
               ->firstOrFail();
        return view('company::admin.company.request.edit', compact('company'));
    }



public function update(CompanyStoreUpdateRequest $request, string $id): RedirectResponse
{
    $this->authorize('company_edit');

    $data = $request->validated();

    $company = User::where('id', $id)->where('user_type', 'company')->firstOrFail();

    // Handle password update if provided
    if (!empty($data['password'])) {
        $data['password'] = bcrypt($data['password']);
    } else {
        unset($data['password']); // Prevent overriding with null
    }

    // Handle business document upload
    if ($request->hasFile('other_documents')) {
        $file = $request->file('other_documents');
        $timestamp = time();
        $originalName = str_replace(' ', '_', $file->getClientOriginalName());
        $filename = $timestamp . '_' . $originalName;

        $file->storeAs('public/business/business_registration_document', $filename);

        $data['other_documents'] = $filename;
    }

    $company->update($data);

    Toastr::success('Company updated successfully');
    return redirect()->route('admin.company.index');
}

    public function destroy(string $id): RedirectResponse
    {
        $this->authorize('company_delete');
        $this->companyService->delete(id: $id);
        Toastr::success('Company deleted successfully');
        return redirect()->route('admin.company.index');
    }

    public function trashed(Request $request): View
    {
        $this->authorize('super-admin');
        $companies = $this->companyService->getBy(criteria: $request->all(), limit: paginationLimit(), onlyTrashed: true);
        return view('company::admin.company.trashed', compact('companies'));
    }

    public function restore(string $id): RedirectResponse
    {
        $this->authorize('super-admin');
        $this->companyService->restoreData(id: $id);
        Toastr::success(DEFAULT_RESTORE_200['message']);
        return redirect()->route('admin.company.index');
    }

    public function approve(string $id): RedirectResponse
    {
        $this->authorize('company_edit');
        $company = User::findOrFail($id);
        
        if ($company->company_request_status !== PENDING) {
            Toastr::warning('Only pending requests can be approved.');
            return back();
        }

       $company->company_request_status = APPROVED;
$company->is_active = true;
$company->save();

        Mail::html("
    <h2>Welcome!</h2>
    <p>Your company <strong>{$company->first_name}</strong> has been <span style='color:green;'>approved</span>.</p>
    <p>You can now log in and begin using our services.</p>
", function ($message) use ($company) {
            $message->to($company->email)
                ->subject('Welcome to Our Platform');
        });

        Toastr::success('Company approved successfully.');
        return back();
    
    }

    public function deny(Request $request, string $id): RedirectResponse
    {
        $this->authorize('company_edit');
        $request->validate(['deny_note' => 'required|string|max:151']);
        $company = User::findOrFail($id);

        if ($company->company_request_status !== PENDING) {
            Toastr::warning('Only pending requests can be denied.');
            return back();
        }

       $company->company_request_status = DENIED;
$company->deny_note = $request->input('deny_note');
$company->save();

        Mail::html("
    <h2>We're Sorry</h2>
    <p>Your company <strong>{$company->first_name}</strong> has been <span style='color:red;'>rejected</span>.</p>
    <p><strong>Reason:</strong> {$company->deny_note}</p>
", function ($message) use ($company) {
            $message->to($company->email)
                ->subject('Company Registration Rejected');
        });

        Toastr::success('Company request denied.');
        return back();
    
    }

    public function log(Request $request): View|Factory|Response|StreamedResponse|string|Application
    {
        $request->merge(['logable_type' => User::class]);
        $logs = $this->activityLogService->log($request->all());
        return logViewerNew($logs, $request['file'] ?? '');
    }

   public function export(Request $request): BinaryFileResponse
{
    $this->authorize('company_export');

    // Determine export format and filters
    $fileType = $request->get('file', 'excel'); // default to Excel
    $status = $request->get('status', 'all');
    $search = $request->get('search');

    $criteria = [];

    // Apply status filter
    if ($status !== 'all') {
        $criteria['company_request_status'] = $status;
    }

    // Search logic
    if (!empty($search)) {
        $criteria['search'] = $search;
    }

    $data = $this->companyService->export(criteria: $criteria, orderBy: ['created_at' => 'desc']);

    return exportData($data, $fileType, 'company::admin.company.print');
}

    public function permanentDelete(string $id): RedirectResponse
    {
        $this->authorize('super-admin');
        $company = User::findOrFail($id);
        $company->forceDelete();
        Toastr::success(DEFAULT_DELETE_200['message']);
        return back();
    }
   public function companylist(Request $request)
{
    $this->authorize('company_view');

    $map = [
        'pending' => self::STATUS_PENDING,
        'approved' => self::STATUS_APPROVED,
        'denied' => self::STATUS_DENIED,
    ];

    $filter = $request->get('company_request_status', 'pending');
    $status = $map[$filter] ?? self::STATUS_PENDING;

    $query = User::query();
    $query->where('user_type', 'company');


    // Filter by request status
    $query->where('company_request_status', $status);

    // Search by name, email, or phone
    if ($request->filled('search')) {
        $search = $request->get('search');
        $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
            ->where('last_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    $companies = $query->orderByDesc('updated_at')
                       ->paginate(paginationLimit())
                       ->withQueryString();
                       

    return view('company::admin.company.request.index', compact('companies'));
}


}
