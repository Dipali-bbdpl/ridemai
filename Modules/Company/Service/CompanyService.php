<?php

namespace Modules\Company\Service;

use App\Service\BaseService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Company\Repository\CompanyRepositoryInterface;
use Modules\Company\Service\Interface\CompanyServiceInterface;
use Illuminate\Http\JsonResponse;
use Modules\Company\Repositories\CompanyRepository;

class CompanyService extends BaseService implements CompanyServiceInterface
{
    protected $companyRepository;

    public function __construct(CompanyRepositoryInterface $companyRepository)
    {
        parent::__construct($companyRepository);
        $this->companyRepository = $companyRepository;
    }

    public function index(array $criteria = [], array $relations = [], array $whereHasRelations = [], array $orderBy = [], int $limit = null, int $offset = null, array $withCountQuery = [], array $appends = [], array $groupBy = []): Collection|LengthAwarePaginator
    {
        $data = [];
        if (array_key_exists('status', $criteria) && $criteria['status'] !== 'all') {
            $data['is_active'] = $criteria['status'] == 'active' ? 1 : 0;
        }
        if (array_key_exists('company_request_status', $criteria)) {
            $data['company_request_status'] = $criteria['company_request_status'];
        }
        // if (array_key_exists('draft', $criteria) && $criteria['draft']) {
        //     $data[] = ['draft', '!=', null];
        // }
        $searchData = [];
        if (array_key_exists('search', $criteria) && $criteria['search'] != '') {
            $searchData['fields'] = ['business_name', 'business_email', 'business_phone'];
            $searchData['value'] = $criteria['search'];
        }

        return $this->baseRepository->getBy(criteria: $data, searchCriteria: $searchData, relations: $relations, orderBy: $orderBy, limit: $limit, offset: $offset, withCountQuery: $withCountQuery);
    }

   public function create(array $data): ?Model
{
    // Handle password
    if (!empty($data['password'])) {
        $data['password'] = bcrypt($data['password']);
    }

    // Handle document upload
    if (!empty($data['business_registration_document']) && $data['business_registration_document'] instanceof \Illuminate\Http\UploadedFile) {
        $ext = $data['business_registration_document']->getClientOriginalExtension();
        $data['business_registration_document'] = fileUploader('business_registration_document/', $ext, $data['business_registration_document']);
    }

    return $this->companyRepository->store($data);
}

public function update(int|string $id, array $data = []): Model|null
{
    // Handle password encryption
    if (!empty($data['password'])) {
        $data['password'] = bcrypt($data['password']);
    } else {
        unset($data['password']);
    }

    // Handle document upload
    if (!empty($data['business_registration_document']) && $data['business_registration_document'] instanceof \Illuminate\Http\UploadedFile) {
        $ext = $data['business_registration_document']->getClientOriginalExtension();
        $data['business_registration_document'] = fileUploader('business_registration_document/', $ext, $data['business_registration_document']);
    }

    return $this->companyRepository->update($id, $data);
}


    public function updatedByAdmin(int|string $id, array $data = []): ?Model
    {
        $updateData = [
            'business_name' => $data['business_name'],
            'business_email' => $data['business_email'],
            'business_phone' => $data['business_phone'],
            'business_address' => $data['business_address'],
            'tin_number' => $data['tin_number'],
            'contact_person_name' => $data['contact_person_name'],
            'fleet_type' => $data['fleet_type'],
        ];

        if (!empty($data['type']) && $data['type'] === 'update_and_approve') {
            $updateData['company_request_status'] = APPROVED;
            $updateData['is_active'] = 1;
        }

        if (!empty($data['type']) && $data['type'] === 'draft') {
            $updateData['draft'] = null;
        }

        // Document handling
        $existingDocuments = $data['existing_documents'] ?? [];
        $deletedDocuments = isset($data['deleted_documents']) ? explode(',', $data['deleted_documents']) : [];
        $documents = array_diff($existingDocuments, $deletedDocuments);

        if (!empty($data['other_documents'])) {
            foreach ($data['other_documents'] as $doc) {
                $ext = $doc->getClientOriginalExtension();
                $documents[] = fileUploader('company/document/', $ext, $doc);
            }
        }

        $updateData['business_registration_document'] = $documents;

        return $this->companyRepository->update($id, $updateData);
    }

    public function updatedByDriver(int|string $id, array $data): ?Model
    {
        $company = $this->companyRepository->find($id);
        $draftData = null;

        $updateCompanyFields = ['business_name', 'business_email', 'business_phone', 'business_address', 'tin_number', 'contact_person_name', 'fleet_type'];

        foreach ($updateCompanyFields as $field) {
            if (!empty($company[$field]) && $company[$field] !== $data[$field]) {
                $draftData[$field] = $company[$field];
            }
        }

        $updateData = array_merge($data, ['draft' => $draftData]);

        if ($company->company_request_status == DENIED) {
            $updateData['company_request_status'] = PENDING;
        }

        return $this->companyRepository->update($id, $updateData);
    }

    public function deniedVehicleUpdateByAdmin(int|string $id, array $data = []): ?Model
    {
        $draftData = [];
        foreach ($data as $value) {
            $draftData = $value;
        }

        $updateData = ['draft' => null];
        $finalData = array_merge($updateData, $draftData);

        return $this->companyRepository->update($id, $finalData);
    }

    public function export(array $criteria = [], array $relations = [], array $orderBy = [], int $limit = null, int $offset = null, array $withCountQuery = []): Collection|LengthAwarePaginator|\Illuminate\Support\Collection
    {
       
        return $this->index($criteria, $relations, [], $orderBy, $limit, $offset, $withCountQuery)->map(function ($item) {
            return [
                'ID' => $item->id,
                'Business Name' => $item->business_name,
                'Email' => $item->business_email,
                'Phone' => $item->business_phone,
                'TIN Number' => $item->tin_number,
                'Contact Person Name' => $item->contact_person_name,
                'Fleet Type' => ucfirst($item->fleet_type),
                'Company Request Status' => $item->company_request_status,
        
                'Status' => $item->is_active ? 'Active' : 'Inactive',
            ];
        });
    }

    public function exportUpdateVehicle(array $criteria = [], array $relations = [], array $orderBy = [], int $limit = null, int $offset = null, array $withCountQuery = []): Collection|LengthAwarePaginator|\Illuminate\Support\Collection
    {
        return $this->index($criteria, $relations, [], $orderBy, $limit, $offset, $withCountQuery)->map(function ($item) {
            $afterEdit = [];

            $editableFields = ['business_name', 'business_email', 'business_phone', 'business_address', 'tin_number', 'contact_person_name', 'fleet_type'];

            foreach ($editableFields as $field) {
                if (isset($item->draft[$field])) {
                    $afterEdit[$field] = $item->{$field};
                }
            }

            return [
                'Id' => $item->id,
                'Business Name' => $item->business_name,
                'Date & Time' => date('d/m/Y h:i A', strtotime($item->updated_at)),
                'Before Edit' => json_encode($item->draft),
                'After Edit' => json_encode($afterEdit),
            ];
        });
    }
}
