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
use Modules\Plan\Repository\SubscriptionRepositoryInterface;
use Modules\Plan\Repositories\SubscriptionServiceRepository;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SubscriptionExport;
use Modules\Plan\Service\Interface\SubscriptionServiceInterface;

class SubscriptionService extends BaseService implements SubscriptionServiceInterface
{
    protected SubscriptionRepositoryInterface $subscriptionRepository;

    public function __construct(SubscriptionRepositoryInterface $subscriptionRepository)
    {
        $this->subscriptionRepository = $subscriptionRepository;
        parent::__construct($subscriptionRepository);
    }


 
    public function index(array $criteria = [], array $relations = ['user'], array $whereHasRelations = [], array $orderBy = [], int $limit = null, int $offset = null, array $withCountQuery = [], array $appends = [], array $groupBy = []): Collection|LengthAwarePaginator
    {
       $data = [];

  // ✅ Status filtering (active/pending/expire), skip if 'all'
    if (!empty($criteria['status']) && $criteria['status'] !== 'all') {
        $data['status'] = $criteria['status']; // use as-is
    }

    // ✅ Searchable fields

    // ✅ Relation fields to search
    $searchData['relations'] = [
        'user' => ['first_name', 'last_name'],
    ];
     $searchData = [];

if (array_key_exists('search', $criteria) && $criteria['search'] != '') {
    $searchData['value'] = $criteria['search'];

    // ✅ Direct fields in subscriptions table
    $searchData['fields'] = ['amount', 'starts_at', 'ends_at', 'transaction_id'];

    // ✅ Relational fields (plan.name, user.first_name/last_name)
    $searchData['relations'] = [
        'plan' => ['name'],
        'user' => ['first_name', 'last_name'],
    ];
}


        return $this->subscriptionRepository->getBy(criteria: $data, searchCriteria: $searchData, relations: $relations, orderBy: $orderBy, limit: $limit, offset: $offset, withCountQuery: $withCountQuery);
    }





   public function show(int|string $id, array $data = []): array
{
    $plan = $this->subscriptionRepository->findOne(id: $id);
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

    $total = $this->subscriptionRepository->getBy(whereBetweenCriteria: $whereBetweenCriteria)->count();

    $active = $this->subscriptionRepository->getBy(
        criteria: ['status' => 'active'],
        whereBetweenCriteria: $whereBetweenCriteria
    )->count();

    $pending = $this->subscriptionRepository->getBy(
        criteria: ['status' => 'pending'],
        whereBetweenCriteria: $whereBetweenCriteria
    )->count();

    $expired = $this->subscriptionRepository->getBy(
        criteria: ['status' => 'expired'], // or 'expired' depending on your value
        whereBetweenCriteria: $whereBetweenCriteria
    )->count();

    return [
        'total' => $total,
        'active' => $active,
        'pending' => $pending,
        'expired' => $expired,
    ];
}



    public function export(array $criteria = [], array $relations = ['user'], array $orderBy = [], int $limit = null, int $offset = null, array $withCountQuery = []): Collection|LengthAwarePaginator|\Illuminate\Support\Collection
    {
        return $this->index(criteria: $criteria, relations: $relations, orderBy: $orderBy)->map(function ($item) {
            $count = 0;
            if (!is_null($item?->user)) {
                $count++;
            }
            
            if (!is_null($item->plan)) {
                $count++;
            }
            if (!is_null($item->transaction_id)) {
                $count++;
            }
            if (!is_null($item->amount)) {
                $count++;
            }
            if (!is_null($item->status)) {
                $count++;
            }
            if (!is_null($item->starts_at)) {
                $count++;
            }
            if (!is_null($item->ends_at)) {
                $count++;
            }
            if (!is_null($item->created_at)) {
                $count++;
            }
            if (!is_null($item->updated_at)) {
                $count++;
            }
            if (!is_null($item->request_id)) {
                $count++;
            }
             if (!is_null($item->subscription_status)) {
                $count++;
            }


            return [
                'Id' => $item['id'],
                'User ' => $item['user'],
                'Plan' => $item['plan'],
                'Transaction_id' => $item['transaction_id'],
                'Amount' => $item['amount'],
                'Status' => $item?->status ,
                'Starts_at' => $item->starts_at,
                'Ends_at' => $item->ends_at,
                'subscription_status' => $item->subscription_status,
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
        return $this->subscriptionRepository->getBy( searchCriteria: $searchData, relations: $relations, orderBy: $orderBy, limit: $limit, offset: $offset, onlyTrashed: true, withCountQuery: $withCountQuery);
    }


}
