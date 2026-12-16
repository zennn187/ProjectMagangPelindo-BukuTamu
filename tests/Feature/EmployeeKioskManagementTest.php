<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeKioskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_availability_follows_admin_status_and_rejects_stale_selection(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $data = ['name' => 'Pegawai Uji', 'department' => 'IT', 'position' => 'Staf', 'is_active' => '1'];

        $this->post(route('admin.employees.store'), $data)->assertSessionHasErrors('department');
        $this->post(route('admin.departments.store'), ['name' => 'IT'])->assertRedirect(route('admin.departments.index'));
        $this->get(route('admin.employees.create'))->assertOk()->assertSee('value="IT"', false);
        $this->post(route('admin.employees.store'), $data)->assertSessionHas('success');
        $employee = Employee::where('name', $data['name'])->firstOrFail();

        $this->getJson(route('kiosk.employees'))->assertOk()->assertJsonPath('employees.0.id', $employee->id);

        $data['is_active'] = '0';
        $this->put(route('admin.employees.update', $employee), $data)->assertSessionHas('success');
        $this->assertFalse($employee->refresh()->is_active);
        $this->getJson(route('kiosk.employees'))->assertOk()->assertJsonCount(0, 'employees');

        $this->postJson(route('kiosk.store'), [
            'visitor_name' => 'Tamu Uji',
            'visitor_phone' => '081234567890',
            'visitor_institution' => 'Instansi Uji',
            'purpose' => 'Pertemuan uji',
            'visit_type' => 'meet',
            'consent' => true,
            'employee_id' => $employee->id,
        ])->assertUnprocessable()->assertJsonValidationErrors('employee_id');
        $this->assertDatabaseCount('visits', 0);

        $data['is_active'] = '1';
        $this->put(route('admin.employees.update', $employee), $data)->assertSessionHas('success');
        $this->getJson(route('kiosk.employees'))->assertOk()->assertJsonPath('employees.0.id', $employee->id);

        $this->delete(route('admin.employees.destroy', $employee))->assertSessionHas('success');
        $this->assertModelMissing($employee);
    }

    public function test_division_management_preserves_existing_choices_and_is_admin_only(): void
    {
        Employee::create(['name' => 'Pegawai Lama', 'department' => 'Divisi Operasi', 'position' => 'Staf']);

        $this->actingAs(User::factory()->create(['role' => 'receptionist']))
            ->get(route('admin.departments.index'))->assertForbidden();
        $this->post(route('admin.departments.store'), ['name' => 'Divisi Baru'])->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.departments.index'))->assertOk()->assertSee('Divisi Operasi');
        $this->post(route('admin.departments.store'), ['name' => 'DIVISI   OPERASI'])->assertSessionHasErrors('name');
        $this->post(route('admin.departments.store'), ['name' => 'Divisi Baru'])->assertSessionHas('success');
        $this->post(route('admin.departments.store'), ['name' => 'divisi  baru'])->assertSessionHasErrors('name');
        $this->assertDatabaseCount('departments', 1);
    }

    public function test_admin_can_manage_a_legacy_division_and_delete_it_only_when_unused(): void
    {
        $employee = Employee::create(['name' => 'Pegawai Lama', 'department' => 'Divisi Operasi', 'position' => 'Staf']);
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->post(route('admin.departments.adopt'), ['name' => 'Divisi Operasi'])->assertRedirect();
        $department = Department::where('name', 'Divisi Operasi')->firstOrFail();
        $this->get(route('admin.departments.edit', $department))->assertOk();
        $this->put(route('admin.departments.update', $department), ['name' => 'Operasi Terminal'])->assertSessionHas('success');
        $this->assertSame('Operasi Terminal', $employee->fresh()->department);
        $this->get(route('admin.departments.index', ['search' => 'Terminal']))
            ->assertOk()->assertSee('Operasi Terminal')->assertSee('1 pegawai')->assertDontSee('Divisi Operasi');
        $this->get(route('admin.employees.create'))->assertOk()
            ->assertSee('value="Operasi Terminal"', false)->assertDontSee('value="Divisi Operasi"', false);

        $this->delete(route('admin.departments.destroy', $department))->assertSessionHas('error');
        $this->assertModelExists($department);

        $this->post(route('admin.departments.store'), ['name' => 'Divisi Cadangan'])->assertSessionHas('success');
        $this->put(route('admin.employees.update', $employee), [
            'name' => $employee->name,
            'department' => 'Divisi Cadangan',
            'position' => $employee->position,
        ])->assertSessionHas('success');
        $this->delete(route('admin.departments.destroy', $department))->assertSessionHas('success');
        $this->assertModelMissing($department);
        $this->assertSame('Divisi Cadangan', $employee->fresh()->department);
    }

    public function test_inactive_division_can_be_kept_only_by_employees_already_assigned_to_it(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->post(route('admin.departments.store'), ['name' => 'Divisi Operasi'])->assertSessionHas('success');
        $department = Department::where('name', 'Divisi Operasi')->firstOrFail();
        $data = ['name' => 'Pegawai Uji', 'department' => $department->name, 'position' => 'Staf'];
        $this->post(route('admin.employees.store'), $data)->assertSessionHas('success');
        $employee = Employee::where('name', $data['name'])->firstOrFail();

        $this->patch(route('admin.departments.status', $department), ['is_active' => '0'])->assertSessionHas('success');
        $this->assertFalse($department->fresh()->is_active);
        $this->get(route('admin.employees.create'))->assertOk()->assertDontSee('value="Divisi Operasi"', false);
        $this->post(route('admin.employees.store'), $data)->assertSessionHasErrors('department');
        $this->post(route('admin.departments.store'), ['name' => 'DIVISI OPERASI'])->assertSessionHasErrors('name');
        $this->get(route('admin.employees.edit', $employee))->assertOk()->assertSee('Divisi Operasi (nonaktif)');
        $this->put(route('admin.employees.update', $employee), $data)->assertSessionHas('success');
        $this->assertSame($department->name, $employee->fresh()->department);

        $this->patch(route('admin.departments.status', $department), ['is_active' => '1'])->assertSessionHas('success');
        $this->get(route('admin.employees.create'))->assertOk()->assertSee('value="Divisi Operasi"', false);
    }

    public function test_blacklist_rejects_duplicates_and_confirms_mutations(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $data = ['name_or_institution' => 'Instansi Uji', 'reason' => 'Alasan uji'];

        $this->post(route('admin.blacklists.store'), $data)->assertSessionHas('success');
        $this->post(route('admin.blacklists.store'), $data)->assertSessionHasErrors('name_or_institution');
        $this->assertDatabaseCount('blacklists', 1);

        $entry = \App\Models\Blacklist::firstOrFail();
        $this->put(route('admin.blacklists.update', $entry), $data)->assertSessionHas('success');
        $this->delete(route('admin.blacklists.destroy', $entry))->assertSessionHas('success');
        $this->assertModelMissing($entry);
    }
}
