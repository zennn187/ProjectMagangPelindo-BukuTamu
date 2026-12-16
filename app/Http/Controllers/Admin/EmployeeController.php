<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the employees (admin only).
     */
    public function index(Request $request): View
    {
        Gate::authorize('operate-kiosk');

        $query = Employee::query();
        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status', 'all');
        $department = trim((string) $request->input('department', ''));

        if ($search !== '') {
            $query->where(function ($inner) use ($search) {
                $inner->where('name', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($status !== 'all') {
            $query->where('is_active', $status === 'active');
        }

        if ($department !== '') {
            $query->where('department', 'like', "%{$department}%");
        }

        $employees = $query->orderBy('name')->paginate(10)->appends($request->query());

        return view('admin.employees.index', compact('employees', 'search', 'status', 'department'));
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create(): View
    {
        Gate::authorize('is-admin');

        return view('admin.employees.create', ['departments' => Department::options()]);
    }

    /**
     * Store a newly created employee.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('is-admin');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255', Rule::in(Department::options()->all())],
            'position' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'string' => 'Kolom :attribute harus berupa teks.',
            'max.string' => 'Kolom :attribute maksimal :max karakter.',
            'department.in' => 'Pilih divisi yang tersedia dalam daftar.',
            'is_active.boolean' => 'Pilih status pegawai yang valid.',
        ], [
            'name' => 'nama',
            'department' => 'divisi',
            'position' => 'jabatan',
            'phone_number' => 'nomor telepon',
        ]);

        try {
            DB::transaction(function () use ($data) {
                $this->lockDepartment($data['department']);
                Employee::create($data + ['is_active' => true]);
            });
        } catch (QueryException) {
            return back()->withInput()->with('error', 'Data pegawai gagal ditambahkan.');
        }

        return redirect()->route('admin.employees.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(Employee $employee): View
    {
        Gate::authorize('is-admin');

        $departments = Department::options();

        return view('admin.employees.edit', compact('employee', 'departments'));
    }

    /**
     * Update the specified employee.
     */
    public function update(Request $request, Employee $employee): RedirectResponse
    {
        Gate::authorize('is-admin');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255', Rule::in(Department::options()->push($employee->department)->all())],
            'position' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'string' => 'Kolom :attribute harus berupa teks.',
            'max.string' => 'Kolom :attribute maksimal :max karakter.',
            'department.in' => 'Pilih divisi yang tersedia dalam daftar.',
            'is_active.boolean' => 'Pilih status pegawai yang valid.',
        ], [
            'name' => 'nama',
            'department' => 'divisi',
            'position' => 'jabatan',
            'phone_number' => 'nomor telepon',
        ]);

        try {
            $updated = DB::transaction(function () use ($employee, $data) {
                $this->lockDepartment($data['department'], $employee);

                return $employee->update($data);
            });
            if (! $updated) {
                return back()->withInput()->with('error', 'Data atau status pegawai gagal diperbarui.');
            }
        } catch (QueryException) {
            return back()->withInput()->with('error', 'Data atau status pegawai gagal diperbarui.');
        }

        $message = $employee->wasChanged('is_active')
            ? ($employee->is_active ? 'Pegawai berhasil diaktifkan kembali.' : 'Pegawai berhasil ditandai nonaktif atau cuti.')
            : 'Data pegawai berhasil diperbarui.';

        return redirect()->route('admin.employees.index')->with('success', $message);
    }

    /**
     * Remove the specified employee (visits keep history with null employee_id).
     */
    public function destroy(Employee $employee): RedirectResponse
    {
        Gate::authorize('is-admin');

        try {
            if (! $employee->delete()) {
                return back()->with('error', 'Pegawai gagal dihapus. Data mungkin masih terhubung dengan catatan lain.');
            }
        } catch (QueryException) {
            return back()->with('error', 'Pegawai gagal dihapus. Data mungkin masih terhubung dengan catatan lain.');
        }

        return redirect()->route('admin.employees.index')->with('success', 'Pegawai dihapus.');
    }

    private function lockDepartment(string $name, ?Employee $employee = null): void
    {
        Department::query()->where('name_key', Department::keyFor($name))->lockForUpdate()->first();
        if (Department::options()->containsStrict($name)) {
            return;
        }

        // An inactive division may only be kept on the employee already assigned to it.
        if ($employee && Employee::query()->whereKey($employee->id)->lockForUpdate()->value('department') === $name) {
            return;
        }

        throw ValidationException::withMessages(['department' => 'Pilihan divisi sudah berubah. Pilih kembali divisi pegawai.']);
    }
}
