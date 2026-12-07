<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    public function test_report_can_filter_by_date_range(): void
    {
        $site = Site::factory()->create();
        $employeeA = Employee::factory()->for($site)->create();
        $employeeB = Employee::factory()->for($site)->create();

        Attendance::factory()->for($employeeA)->create([
            'attendance_date' => '2026-12-01',
            'check_in' => '2026-12-01 08:00:00',
            'check_out' => '2026-12-01 17:00:00',
        ]);
        Attendance::factory()->for($employeeB)->create([
            'attendance_date' => '2026-12-05',
            'check_in' => '2026-12-05 08:00:00',
            'check_out' => null,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.attendances.index', [
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-02',
        ]));

        $response->assertOk();
        $response->assertViewHas('attendances', fn ($attendances) => $attendances->total() === 1);
        $response->assertSee($employeeA->name);
        $response->assertDontSee($employeeB->name);
    }

    public function test_report_can_filter_by_site(): void
    {
        $siteA = Site::factory()->create(['name' => 'Site Alpha']);
        $siteB = Site::factory()->create(['name' => 'Site Beta']);
        $employeeA = Employee::factory()->for($siteA)->create();
        $employeeB = Employee::factory()->for($siteB)->create();

        Attendance::factory()->for($employeeA)->create([
            'attendance_date' => '2026-12-01',
            'check_in' => '2026-12-01 08:00:00',
            'check_out' => '2026-12-01 17:00:00',
        ]);
        Attendance::factory()->for($employeeB)->create([
            'attendance_date' => '2026-12-02',
            'check_in' => '2026-12-02 08:00:00',
            'check_out' => '2026-12-02 17:00:00',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.attendances.index', [
            'site_id' => $siteA->id,
        ]));

        $response->assertOk();
        $response->assertViewHas('attendances', fn ($attendances) => $attendances->total() === 1);
        $response->assertSee($employeeA->name);
        $response->assertDontSee($employeeB->name);
    }

    public function test_report_can_combine_date_and_site_filters(): void
    {
        $siteA = Site::factory()->create();
        $siteB = Site::factory()->create();
        $employeeA = Employee::factory()->for($siteA)->create();
        $employeeB = Employee::factory()->for($siteB)->create();

        Attendance::factory()->for($employeeA)->create([
            'attendance_date' => '2026-12-01',
            'check_in' => '2026-12-01 08:00:00',
        ]);
        Attendance::factory()->for($employeeA)->create([
            'attendance_date' => '2026-12-02',
            'check_in' => '2026-12-02 08:00:00',
        ]);
        Attendance::factory()->for($employeeB)->create([
            'attendance_date' => '2026-12-01',
            'check_in' => '2026-12-01 08:00:00',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.attendances.index', [
            'start_date' => '2026-12-02',
            'end_date' => '2026-12-02',
            'site_id' => $siteA->id,
        ]));

        $response->assertOk();
        $response->assertViewHas('attendances', fn ($attendances) => $attendances->total() === 1);
    }

    public function test_attendance_detail_page_is_accessible_to_admin(): void
    {
        $employee = Employee::factory()->create();
        $attendance = Attendance::factory()->for($employee)->create([
            'attendance_date' => '2026-12-01',
            'check_in' => '2026-12-01 08:00:00',
            'check_out' => '2026-12-01 17:00:00',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.attendances.show', $attendance))
            ->assertOk()
            ->assertSee($employee->name)
            ->assertSee('#'.$attendance->id);
    }

    public function test_end_date_before_start_date_fails_validation(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.attendances.index', [
                'start_date' => '2026-12-05',
                'end_date' => '2026-12-01',
            ]))
            ->assertSessionHasErrors('end_date');
    }
}
