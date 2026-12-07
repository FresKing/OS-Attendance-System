<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    public function test_admin_can_create_a_site(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.sites.store'), [
            'name' => 'Site Gresik',
            'address' => 'Jl. Raya Gresik No. 1',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.sites.index'));
        $this->assertDatabaseHas('sites', ['name' => 'Site Gresik', 'is_active' => true]);
    }

    public function test_site_name_must_be_unique(): void
    {
        Site::factory()->create(['name' => 'Site Gresik']);

        $this->actingAs($this->admin)->post(route('admin.sites.store'), [
            'name' => 'Site Gresik',
            'is_active' => '1',
        ])->assertSessionHasErrors('name');
    }

    public function test_admin_can_update_a_site(): void
    {
        $site = Site::factory()->create(['name' => 'Site Lama']);

        $this->actingAs($this->admin)->put(route('admin.sites.update', $site), [
            'name' => 'Site Baru',
            'address' => 'Alamat baru',
            'is_active' => '1',
        ])->assertRedirect(route('admin.sites.index'));

        $this->assertDatabaseHas('sites', ['id' => $site->id, 'name' => 'Site Baru']);
    }

    public function test_site_with_employees_cannot_be_deleted(): void
    {
        $site = Site::factory()->create();
        Employee::factory()->for($site)->create();

        $response = $this->actingAs($this->admin)->delete(route('admin.sites.destroy', $site));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('sites', ['id' => $site->id]);
    }

    public function test_site_without_employees_can_be_deleted(): void
    {
        $site = Site::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('admin.sites.destroy', $site))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('sites', ['id' => $site->id]);
    }

    public function test_admin_can_create_an_employee(): void
    {
        $site = Site::factory()->create();

        $response = $this->actingAs($this->admin)->post(route('admin.employees.store'), [
            'employee_id' => 'OS010',
            'name' => 'Fajar Nugraha',
            'site_id' => $site->id,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.employees.index'));
        $this->assertDatabaseHas('employees', [
            'employee_id' => 'OS010',
            'name' => 'Fajar Nugraha',
            'site_id' => $site->id,
        ]);
    }

    public function test_employee_id_must_be_unique(): void
    {
        $site = Site::factory()->create();
        Employee::factory()->for($site)->create(['employee_id' => 'OS010']);

        $this->actingAs($this->admin)->post(route('admin.employees.store'), [
            'employee_id' => 'OS010',
            'name' => 'Duplikat',
            'site_id' => $site->id,
            'is_active' => '1',
        ])->assertSessionHasErrors('employee_id');
    }

    public function test_admin_can_update_an_employee(): void
    {
        $site = Site::factory()->create();
        $newSite = Site::factory()->create();
        $employee = Employee::factory()->for($site)->create();

        $this->actingAs($this->admin)->put(route('admin.employees.update', $employee), [
            'employee_id' => $employee->employee_id,
            'name' => 'Nama Diperbarui',
            'site_id' => $newSite->id,
            'is_active' => '0',
        ])->assertRedirect(route('admin.employees.index'));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'name' => 'Nama Diperbarui',
            'site_id' => $newSite->id,
            'is_active' => false,
        ]);
    }

    public function test_employee_with_attendance_history_cannot_be_deleted(): void
    {
        $employee = Employee::factory()->create();
        Attendance::factory()->for($employee)->create();

        $response = $this->actingAs($this->admin)->delete(route('admin.employees.destroy', $employee));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('employees', ['id' => $employee->id]);
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}
