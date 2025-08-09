<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lease>
 */
class LeaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tenant = Tenant::select(['id'])->doesntHave('leases')->first();

        return [
            'tenant_id' => $tenant->id,
            'amount' => fake()->numberBetween(1000, 9999),
            'due_date' => fake()->numberBetween(1, 10),
            'grace_days' => 5,
            'started_at' => now(),
            'ended_at' => now()->addYear(),
            'active' => true
        ];
    }
}
