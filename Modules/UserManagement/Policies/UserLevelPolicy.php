<?php

namespace Modules\UserManagement\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Modules\UserManagement\Entities\User;

class UserLevelPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     * @return bool
     */

    public function view(){
        return $this->checkAccess(module_name: 'customer_setup', action: 'view');
    }
    public function add(){
        return $this->checkAccess(module_name: 'customer_setup', action: 'add');
    }
    public function edit(){
        return $this->checkAccess(module_name: 'customer_setup', action: 'edit');
    }
    public function delete(){
        return $this->checkAccess(module_name: 'customer_setup', action: 'delete');
    }
    public function log(){
        return $this->checkAccess(module_name: 'customer_setup', action: 'log');
    }
    public function export(){
        return $this->checkAccess(module_name: 'customer_setup', action: 'export');
    }

   private function checkAccess($module_name, $action)
{
    $user = auth('company')->check() ? auth('company')->user() : auth()->user();

    if (!$user) {
        return false;
    }

    // Super-admins always have full access
    if ($user->user_type === 'super-admin') {
        return true;
    }

    // For companies — implement separate logic or shared if role/modules exist
    if ($user->user_type === 'company') {
        if (!$user->role || !is_array($user->role->modules ?? [])) {
            return false;
        }

        return in_array($module_name, $user->role->modules)
            && optional($user->moduleAccess->where('module_name', $module_name)->first())->$action === true;
    }

    return false;
}


}
