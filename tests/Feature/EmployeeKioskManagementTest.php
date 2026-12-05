<?php

namespace Tests\Feature;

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
