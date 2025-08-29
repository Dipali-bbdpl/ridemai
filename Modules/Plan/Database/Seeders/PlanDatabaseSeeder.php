<?php

namespace Modules\Plan\Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Modules\Plan\Entities\Plan;

class PlanDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        // Only seed if there are no existing plans
        if (Plan::count() === 0) {
            $plans = [
                [
                    'label'             => 'Basic Driver Plan',
                    'description'       => 'Entry-level plan offering essential benefits such as a standard commission rate.',
                    'price'             => 0.00,
                    'duration'          => 30, // Duration in days
                    'commission_rate'   => 5.0, // Commission rate as a percentage
                    'priority_dispatch' => false,
                    'recommended'       => false,
                    'frontend_show'     => true,
                    'status'            => true,
                ],
                [
                    'label'             => 'Advanced Driver Plan',
                    'description'       => 'Advanced plan with reduced commission rate and priority dispatch services.',
                    'price'             => 29.99,
                    'duration'          => 90,
                    'commission_rate'   => 3.5,
                    'priority_dispatch' => true,
                    'recommended'       => true,
                    'frontend_show'     => true,
                    'status'            => true,
                ],
                [
                    'label'             => 'Premium Driver Plan',
                    'description'       => 'Premium plan offering the lowest commission rate, full priority dispatch, and additional benefits.',
                    'price'             => 59.99,
                    'duration'          => 180,
                    'commission_rate'   => 2.5,
                    'priority_dispatch' => true,
                    'recommended'       => false,
                    'frontend_show'     => true,
                    'status'            => true,
                ],
            ];

            foreach ($plans as $plan) {
                Plan::create($plan);
            }
        }
    }
}
