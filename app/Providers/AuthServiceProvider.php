<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Modules\UserManagement\Entities\UserLevel;
use Modules\UserManagement\Policies\UserLevelPolicy;
use Laravel\Passport\Passport;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        UserLevel::class => UserLevelPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
       // Passport::routes();

        Gate::define('super-admin', fn () => auth()->user()->user_type == 'super-admin');
         Gate::define('company_driver_add', fn () => $this->checkAccess('company', 'view'));
        Gate::define('dashboard', fn () => $this->checkAccess('dashboard', 'view'));

        Gate::define('zone_view', fn () => $this->checkAccess('zone_management', 'view'));
        Gate::define('zone_add', fn () => $this->checkAccess('zone_management', 'add'));
        Gate::define('zone_edit', fn () => $this->checkAccess('zone_management', 'update'));
        Gate::define('zone_delete', fn () => $this->checkAccess('zone_management', 'delete'));
        Gate::define('zone_log', fn () => $this->checkAccess('zone_management', 'log'));
        Gate::define('zone_export', fn () => $this->checkAccess('zone_management', 'export'));

        Gate::define('trip_view', fn () => $this->checkAccess('trip_management', 'view'));
        Gate::define('trip_edit', fn () => $this->checkAccess('trip_management', 'update'));
        Gate::define('trip_delete', fn () => $this->checkAccess('trip_management', 'delete'));
        Gate::define('trip_log', fn () => $this->checkAccess('trip_management', 'log'));
        Gate::define('trip_export', fn () => $this->checkAccess('trip_management', 'export'));

        Gate::define('parcel_view', fn () => $this->checkAccess('parcel_management', 'view'));
        Gate::define('parcel_add', fn () => $this->checkAccess('parcel_management', 'add'));
        Gate::define('parcel_edit', fn () => $this->checkAccess('parcel_management', 'update'));
        Gate::define('parcel_delete', fn () => $this->checkAccess('parcel_management', 'delete'));
        Gate::define('parcel_log', fn () => $this->checkAccess('parcel_management', 'log'));
        Gate::define('parcel_export', fn () => $this->checkAccess('parcel_management', 'export'));

        Gate::define('promotion_view', fn () => $this->checkAccess('promotion_management', 'view'));
        Gate::define('promotion_add', fn () => $this->checkAccess('promotion_management', 'add'));
        Gate::define('promotion_edit', fn () => $this->checkAccess('promotion_management', 'update'));
        Gate::define('promotion_delete', fn () => $this->checkAccess('promotion_management', 'delete'));
        Gate::define('promotion_log', fn () => $this->checkAccess('promotion_management', 'log'));
        Gate::define('promotion_export', fn () => $this->checkAccess('promotion_management', 'export'));

        Gate::define('vehicle_view', fn () => $this->checkAccess('vehicle_management', 'view'));
        Gate::define('vehicle_add', fn () => $this->checkAccess('vehicle_management', 'add'));
        Gate::define('vehicle_edit', fn () => $this->checkAccess('vehicle_management', 'update'));
        Gate::define('vehicle_delete', fn () => $this->checkAccess('vehicle_management', 'delete'));
        Gate::define('vehicle_log', fn () => $this->checkAccess('vehicle_management', 'log'));
        Gate::define('vehicle_export', fn () => $this->checkAccess('vehicle_management', 'export'));

        Gate::define('fare_view', fn () => $this->checkAccess('fare_management', 'view'));
        Gate::define('fare_add', fn () => $this->checkAccess('fare_management', 'add'));

        Gate::define('user_view', fn () => $this->checkAccess('user_management', 'view'));
        Gate::define('user_add', fn () => $this->checkAccess('user_management', 'add'));
        Gate::define('user_edit', fn () => $this->checkAccess('user_management', 'update'));
        Gate::define('user_delete', fn () => $this->checkAccess('user_management', 'delete'));
        Gate::define('user_log', fn () => $this->checkAccess('user_management', 'log'));
        Gate::define('user_export', fn () => $this->checkAccess('user_management', 'export'));

        Gate::define('transaction_view', fn () => $this->checkAccess('transaction_management', 'view'));
        Gate::define('transaction_export', fn () => $this->checkAccess('transaction_management', 'export'));

        Gate::define('chatting_view', fn () => $this->checkAccess('help_and_support', 'view'));

        Gate::define('business_view', fn () => $this->checkAccess('business_management', 'view'));
        Gate::define('business_edit', fn () => $this->checkAccess('business_management', 'update'));
        Gate::define('business_delete', fn () => $this->checkAccess('business_management', 'delete'));

        Gate::define('company_view', fn () => $this->checkAccess('company_management', 'view'));
        Gate::define('company_edit', fn () => $this->checkAccess('company_management', 'update'));
        Gate::define('company_delete', fn () => $this->checkAccess('company_management', 'delete'));
        Gate::define('company_export', fn () => $this->checkAccess('company_management', 'export'));
        Gate::define('company_add', fn () => $this->checkAccess('company_management', 'add'));
        Gate::define('company_log', fn () => $this->checkAccess('company_management', 'log'));

        
       
        
        
    }

private function checkAccess($module_name, $action)
{
    $user = auth()->user();

    // If user is not logged in
    if (!$user) {
        return false;
    }

    // Super-admins always have full access
    if ($user->user_type === 'super-admin') {
        return true;
    }

    // If no role or modules found, deny access
    if (!$user->role || !is_array($user->role->modules ?? [])) {
        return false;
    }

    // Check if the module exists in user's assigned modules
    return in_array($module_name, $user->role->modules)
        && optional($user->moduleAccess->where('module_name', $module_name)->first())->$action === true;
}

}
