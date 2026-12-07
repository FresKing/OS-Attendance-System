<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('-14 days', 'now');
        $checkIn = (clone $date)->setTime(8, fake()->numberBetween(0, 30));
        $checkOut = fake()->boolean(75)
            ? (clone $checkIn)->modify('+'.fake()->numberBetween(8, 10).' hours')
            : null;

        return [
            'employee_id' => Employee::factory(),
            'attendance_date' => $date->format('Y-m-d'),
            'check_in' => $checkIn,
            'check_out' => $checkOut,
        ];
    }
}
