<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private function makeEmployee(array $attributes = []): Employee
    {
        $site = Site::factory()->create();

        return Employee::factory()->for($site)->create($attributes);
    }

    private function travelToJakarta(string $dateTime): void
    {
        $this->travelTo(Carbon::parse($dateTime, 'Asia/Jakarta'));
    }

    public function test_employee_can_check_in_once(): void
    {
        $this->travelToJakarta('2026-12-07 08:15:00');
        $employee = $this->makeEmployee();

        $response = $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);

        $response->assertRedirect(route('attendance.index', ['employee' => $employee->id]));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'attendance_date' => '2026-12-07',
        ]);

        $attendance = Attendance::first();
        $this->assertNotNull($attendance->check_in);
        $this->assertSame('08:15', $attendance->check_in->format('H:i'));
        $this->assertNull($attendance->check_out);
    }

    public function test_duplicate_check_in_is_rejected(): void
    {
        $this->travelToJakarta('2026-12-07 08:15:00');
        $employee = $this->makeEmployee();

        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);
        $second = $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);

        $second->assertSessionHasErrors('employee_id');
        $this->assertDatabaseCount('attendances', 1);
    }

    public function test_multiple_check_in_requests_do_not_create_duplicate_records(): void
    {
        $this->travelToJakarta('2026-12-07 08:15:00');
        $employee = $this->makeEmployee();

        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);
        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);
        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);

        $this->assertDatabaseCount('attendances', 1);
        $this->assertSame(1, Attendance::where('employee_id', $employee->id)->count());
    }

    public function test_employee_can_check_out_after_check_in(): void
    {
        $this->travelToJakarta('2026-12-07 08:00:00');
        $employee = $this->makeEmployee();

        $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);

        $this->travelToJakarta('2026-12-07 17:05:00');
        $response = $this->post(route('attendance.check-out'), ['employee_id' => $employee->id]);

        $response->assertSessionHas('success');

        $attendance = Attendance::first();
        $this->assertNotNull($attendance->check_out);
        $this->assertSame('17:05', $attendance->check_out->format('H:i'));
    }

    public function test_check_out_without_check_in_is_rejected(): void
    {
        $this->travelToJakarta('2026-12-07 17:00:00');
        $employee = $this->makeEmployee();

        $response = $this->post(route('attendance.check-out'), ['employee_id' => $employee->id]);

        $response->assertSessionHasErrors('employee_id');
        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_duplicate_check_out_is_rejected(): void
    {
        $this->travelToJakarta('2026-12-07 17:00:00');
        $employee = $this->makeEmployee();
        $attendance = Attendance::factory()->for($employee)->create([
            'attendance_date' => today()->toDateString(),
            'check_in' => today()->setTime(8, 0),
            'check_out' => today()->setTime(17, 0),
        ]);

        $response = $this->post(route('attendance.check-out'), ['employee_id' => $employee->id]);

        $response->assertSessionHasErrors('employee_id');
        $this->assertSame(
            '17:00',
            $attendance->fresh()->check_out->format('H:i')
        );
    }

    public function test_check_out_before_check_in_time_is_rejected(): void
    {
        $this->travelToJakarta('2026-12-07 09:00:00');
        $employee = $this->makeEmployee();
        Attendance::factory()->for($employee)->create([
            'attendance_date' => today()->toDateString(),
            'check_in' => today()->setTime(10, 0),
            'check_out' => null,
        ]);

        $response = $this->post(route('attendance.check-out'), ['employee_id' => $employee->id]);

        $response->assertSessionHasErrors('employee_id');
        $this->assertNull(Attendance::first()->check_out);
    }

    public function test_inactive_employee_cannot_check_in(): void
    {
        $this->travelToJakarta('2026-12-07 08:00:00');
        $employee = $this->makeEmployee(['is_active' => false]);

        $response = $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);

        $response->assertSessionHasErrors('employee_id');
        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_employee_at_inactive_site_cannot_check_in(): void
    {
        $this->travelToJakarta('2026-12-07 08:00:00');
        $site = Site::factory()->inactive()->create();
        $employee = Employee::factory()->for($site)->create();

        $response = $this->post(route('attendance.check-in'), ['employee_id' => $employee->id]);

        $response->assertSessionHasErrors('employee_id');
        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_attendance_status_endpoint_returns_today_status(): void
    {
        $this->travelToJakarta('2026-12-07 08:15:00');
        $employee = $this->makeEmployee();

        $this->getJson(route('attendance.status', $employee))
            ->assertOk()
            ->assertJsonPath('can_check_in', true)
            ->assertJsonPath('can_check_out', false)
            ->assertJsonPath('check_in', null);
    }

    public function test_attendance_status_endpoint_hides_inactive_employees(): void
    {
        $inactiveEmployee = Employee::factory()->create(['is_active' => false]);
        $inactiveSiteEmployee = Employee::factory()->for(Site::factory()->inactive())->create();

        $this->getJson(route('attendance.status', $inactiveEmployee))->assertNotFound();
        $this->getJson(route('attendance.status', $inactiveSiteEmployee))->assertNotFound();
    }

    public function test_attendance_page_only_lists_active_employees_of_active_sites(): void
    {
        $activeEmployee = $this->makeEmployee();
        $inactiveEmployee = Employee::factory()->create(['is_active' => false]);
        $inactiveSiteEmployee = Employee::factory()->for(Site::factory()->inactive())->create();

        $this->get(route('attendance.index'))
            ->assertOk()
            ->assertSee($activeEmployee->name)
            ->assertDontSee($inactiveEmployee->name)
            ->assertDontSee($inactiveSiteEmployee->name);
    }
}
