<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Modules\TripManagement\Service\Interface\ParcelRefundServiceInterface;
use Modules\TripManagement\Service\Interface\TripRequestServiceInterface;
use Modules\UserManagement\Entities\DriverDetail;
use Illuminate\Support\Facades\Log;
class GlobalDataServiceProvider extends ServiceProvider
{


    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
 public function boot()
{
    View::composer(
        ['adminmodule::partials._sidebar', 'company::partials._sidebar'],
        function ($view) {
            $tripCount = [];

            if (auth()->guard('company')->check()) {
                $companyUser = auth()->guard('company')->user();
                \Log::info('✅ Company logged in:', ['id' => $companyUser->id, 'email' => $companyUser->email ?? null]);

                $tripCount = $this->getCompanyTripCounts(); // company login

            } elseif (auth()->guard('web')->check()) {
                $adminUser = auth()->guard('web')->user();
                \Log::info('✅ Admin logged in:', ['id' => $adminUser->id, 'email' => $adminUser->email ?? null]);

                $tripCount = $this->getTripCounts();   // admin login
            }

           

            $parcelRefundCount = [];
            $view->with('parcelRefundCount', $this->getParcelRefundCounts());
            $view->with('tripCount', $tripCount);
        }
    );
}



    private function getTripCounts()
    {
        $tripService = app()->make(TripRequestServiceInterface::class);

        return [
            'all' => $tripService->index()->count(),
            'completed' => $tripService->getBy(criteria:['current_status' => COMPLETED])->count(),
            'scheduled' => $tripService->getBy(criteria:['current_status' => SCHEDULED])->count(),
            'pending' => $tripService->getBy(criteria:['current_status' => PENDING])->count(),
            'accepted' => $tripService->getBy(criteria:['current_status' => ACCEPTED])->count(),
            'ongoing' => $tripService->getBy(criteria:['current_status' => ONGOING])->count(),
            'cancelled' => $tripService->getBy(criteria:['current_status' => CANCELLED])->count(),
            'returning' => $tripService->getBy(criteria:['current_status' => RETURNING])->count(),
            'returned' => $tripService->getBy(criteria:['current_status' => RETURNED])->count(),
        ];
    }
   private function getCompanyTripCounts()
{
    $tripService = app()->make(TripRequestServiceInterface::class);
    $companyId = auth()->guard('company')->id();

    $criteria = ['user_id' => $companyId];

    \Log::info('✅ Using company user_id for trip count', ['user_id' => $companyId]);

    return [
        'all'       => $tripService->getBy($criteria)->count(),
        'completed' => $tripService->getBy(array_merge($criteria, ['current_status' => COMPLETED]))->count(),
        'scheduled' => $tripService->getBy(array_merge($criteria, ['current_status' => SCHEDULED]))->count(),
        'pending'   => $tripService->getBy(array_merge($criteria, ['current_status' => PENDING]))->count(),
        'accepted'  => $tripService->getBy(array_merge($criteria, ['current_status' => ACCEPTED]))->count(),
        'ongoing'   => $tripService->getBy(array_merge($criteria, ['current_status' => ONGOING]))->count(),
        'cancelled' => $tripService->getBy(array_merge($criteria, ['current_status' => CANCELLED]))->count(),
        'returning' => $tripService->getBy(array_merge($criteria, ['current_status' => RETURNING]))->count(),
        'returned'  => $tripService->getBy(array_merge($criteria, ['current_status' => RETURNED]))->count(),
    ];
}




    private function getParcelRefundCounts()
    {
        $parcelRefundService = app()->make(ParcelRefundServiceInterface::class);

        return [
            'all' => $parcelRefundService->index()->count(),
            'pending' => $parcelRefundService->getBy(criteria:['status' => PENDING])->count(),
            'approved' => $parcelRefundService->getBy(criteria:['status' => APPROVED])->count(),
            'denied' => $parcelRefundService->getBy(criteria:['status' => DENIED])->count(),
            'refunded' => $parcelRefundService->getBy(criteria:['status' => REFUNDED])->count(),
        ];
    }
}
