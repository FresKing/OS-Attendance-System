<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'employee_id' => 'OS'.fake()->unique()->numerify('###'),
            'name' => fake()->name(),
            'site_id' => Site::factory(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
