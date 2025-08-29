<?php

namespace Modules\Plan\Service;

use App\Service\BaseService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Modules\Plan\Entities\Plan;
use Modules\Plan\Repository\PlanRepositoryInterface;
use Modules\Plan\Repositories\PlanRepository;


class PlanService extends BaseService implements Interface\PlanServiceInterface
{ 
   protected PlanRepositoryInterface $planRepository;

public function __construct(PlanRepositoryInterface $planRepository)
{
    $this->planRepository = $planRepository;
    parent::__construct($planRepository);
}
    public function index(array $criteria = [], array $relations = [], array $whereHasRelations = [], array $orderBy = [], int $limit = null, int $offset = null, array $withCountQuery = [], array $appends = [], array $groupBy = []): Collection|LengthAwarePaginator
    {
        $data = [];
        if (array_key_exists('status', $criteria) && $criteria['status'] !== 'all') {
            $data['status'] = $criteria['status'] == 'active' ? 1 : 0;
        }
       
      
        $searchData = [];
        if (array_key_exists('search', $criteria) && $criteria['search'] != '') {
            $searchData['fields'] = ['description', 'name', 'price', 'duration', 'free_trial'];
            $searchData['value'] = $criteria['search'];
        }
      
        return $this->planRepository->getBy(criteria: $data, searchCriteria: $searchData, relations: $relations, orderBy: $orderBy, limit: $limit, offset: $offset, withCountQuery: $withCountQuery);
    }





   public function show(int|string $id, array $data = []): array
{
    $plan = $this->planRepository->findOne(id: $id);
    $tab = $data['tab'] ?? 'overview';

    if (!$plan) {
        throw new \Exception("Plan not found");
    }

    $commonData = [
        'label' => $plan->label,
        'name' => $plan->name,
        'description' => $plan->description,
        'price' => $plan->price,
        'duration' => $plan->duration,
        'free_trial' => $plan->free_trial,
        'commission_rate' => $plan->commission_rate,
        'priority_dispatch' => $plan->priority_dispatch,
        'recommended' => $plan->recommended,
        'frontend_show' => $plan->frontend_show,
        'status' => $plan->status,
        'service_categories' => $plan->service_categories ? json_decode($plan->service_categories, true) : [],
    ];

    $otherData = [];

    // Optionally extend this to include tab-based logic in future
    switch ($tab) {
        case 'history':
            // Example if you store plan assignment history to users
            $otherData['subscriptions'] = $plan->subscriptions()->latest()->paginate(10);
            break;

        case 'statistics':
            // Dummy data or actual logic depending on app needs
            $otherData['subscribed_user_count'] = $plan->subscriptions()->count();
            break;
    }

    return [
        'plan' => $plan,
        'commonData' => $commonData,
        'otherData' => $otherData,
        'tab' => $tab
    ];
}


    public function getStatisticsData(array $data)
{
    $whereBetweenCriteria = [];

    if (!empty($data['date_range']) && $data['date_range'] !== 'all_time') {
        $dateRange = getDateRange($data['date_range']);
        $whereBetweenCriteria = [
            'created_at' => [$dateRange['start'], $dateRange['end']],
        ];
    }

    $total = $this->planRepository->getBy(whereBetweenCriteria: $whereBetweenCriteria)->count();
    $active = $this->planRepository->getBy(criteria: ['status' => true], whereBetweenCriteria: $whereBetweenCriteria)->count();
    $inactive = $this->planRepository->getBy(criteria: ['status' => false], whereBetweenCriteria: $whereBetweenCriteria)->count();

    return [
        'total' => $total,
        'active' => $active,
        'inactive' => $inactive
    ];
}

    public function export(array $criteria = [], array $relations = [], array $orderBy = [], int $limit = null, int $offset = null, array $withCountQuery = []): Collection|LengthAwarePaginator|\Illuminate\Support\Collection
    {
        return $this->index(criteria: $criteria, relations: $relations, orderBy: $orderBy)->map(function ($item) {
            $count = 0;
            if (!is_null($item?->label )) {
                $count++;
            }
            
            if (!is_null($item->description)) {
                $count++;
            }
            if (!is_null($item->name)) {
                $count++;
            }
            if (!is_null($item->price)) {
                $count++;
            }
            if (!is_null($item->duration)) {
                $count++;
            }
            if (!is_null($item->free_trial)) {
                $count++;
            }
            if (!is_null($item->commission_rate)) {
                $count++;
            }
            if (!is_null($item->priority_dispatch)) {
                $count++;
            }
            if (!is_null($item->recommended)) {
                $count++;
            }
            if (!is_null($item->frontend_show)) {
                $count++;
            }
             if (!is_null($item->service_categories)) {
                $count++;
            }


            return [
                'Id' => $item['id'],
                'Label ' => $item['label'],
                'Description' => $item['description'],
                'Name' => $item['name'],
                'Price' => $item['price'],
                'Duration' => $item?->duration ,
                'Free_trial' => $item->free_trial,
                
                'Status' => $item['status'] ? 'Active' : 'Inactive',
            ];
        });
    }

   
    public function trashedData(array $criteria = [], array $relations = [], array $orderBy = [], int $limit = null, int $offset = null, array $withCountQuery = []): Collection|LengthAwarePaginator
    {
       
        $searchData = [];
        if (array_key_exists('search', $criteria) && $criteria['search'] != '') {
            $searchData['fields'] = ['label ', 'description', 'name', 'price', 'duration'];
            $searchData['value'] = $criteria['search'];
        }
        return $this->planRepository->getBy( searchCriteria: $searchData, relations: $relations, orderBy: $orderBy, limit: $limit, offset: $offset, onlyTrashed: true, withCountQuery: $withCountQuery);
    }


}
