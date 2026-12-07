<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Site;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $surabaya = Site::where('name', 'Site Surabaya')->firstOrFail();
        $sidoarjo = Site::where('name', 'Site Sidoarjo')->firstOrFail();

        $employees = [
            ['employee_id' => 'OS001', 'name' => 'Andi Saputra', 'site_id' => $surabaya->id],
            ['employee_id' => 'OS002', 'name' => 'Budi Santoso', 'site_id' => $surabaya->id],
            ['employee_id' => 'OS003', 'name' => 'Citra Lestari', 'site_id' => $surabaya->id],
            ['employee_id' => 'OS004', 'name' => 'Deni Pratama', 'site_id' => $sidoarjo->id],
            ['employee_id' => 'OS005', 'name' => 'Eka Putri', 'site_id' => $sidoarjo->id],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['employee_id' => $employee['employee_id']],
                $employee + ['is_active' => true]
            );
        }
    }
}
