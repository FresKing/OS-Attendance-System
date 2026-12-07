<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::orderBy('id')->get();

        if ($employees->isEmpty()) {
            return;
        }

        foreach (range(1, 5) as $daysAgo) {
            $date = today()->subDays($daysAgo);

            if ($date->isWeekend()) {
                continue;
            }

            foreach ($employees as $index => $employee) {
                $checkIn = $date->copy()->setTime(8, 5 + $index * 4);
                $hasCheckedOut = ! ($daysAgo === 1 && $index === $employees->count() - 1);
                $checkOut = $hasCheckedOut ? $date->copy()->setTime(17, 2 + $index * 3) : null;

                Attendance::updateOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'attendance_date' => $date->toDateString(),
                    ],
                    [
                        'check_in' => $checkIn,
                        'check_out' => $checkOut,
                    ]
                );
            }
        }
    }
}
