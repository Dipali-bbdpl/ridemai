<?php

namespace Modules\Plan\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Plan\Entities\Plan;

class PlanFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Plan::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'label'             => $this->faker->unique()->word,
            'description'       => $this->faker->paragraph,
            'price'             => $this->faker->randomFloat(2, 10, 100),
            'duration'          => $this->faker->numberBetween(30, 365), // Subscription period in days
            'commission_rate'   => $this->faker->randomFloat(2, 0, 10),  // Discount rate on commission
            'priority_dispatch' => $this->faker->boolean,
            'recommended'       => $this->faker->boolean,
            'frontend_show'     => $this->faker->boolean,
            'status'            => $this->faker->boolean,
        ];
    }
}
