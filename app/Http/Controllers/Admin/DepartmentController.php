<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('is-admin');

        $search = trim($request->string('search')->toString());
        $counts = Employee::query()->whereNotNull('department')->pluck('department')->countBy();
        $managed = Department::query()->get()->keyBy('name');
        $departments = $managed->keys()->concat($counts->keys())
            ->map(fn ($name) => (string) $name)
            ->filter(fn (string $name) => trim($name) !== '')
            ->uniqueStrict()
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
        $total = $departments->count();
        $departments = $departments->filter(fn (string $name) => $search === '' || mb_stripos($name, $search) !== false);
        [$active, $inactive] = $departments->partition(fn (string $name) => $managed->get($name)?->is_active ?? true);
        $departments = $active->concat($inactive)->values();

        return view('admin.departments.index', compact('departments', 'counts', 'managed', 'search', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('is-admin');

        $name = $this->validateName($request);
        try {
            Department::create(['name' => $name, 'name_key' => Department::keyFor($name)]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => 'Nama divisi ini sudah tersedia.']);
        }

        return redirect()->route('admin.departments.index')->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function adopt(Request $request): RedirectResponse
    {
        Gate::authorize('is-admin');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'required', 'boolean'],
        ]);
        $name = $data['name'];
        if (! Employee::query()->where('department', $name)->pluck('department')->containsStrict($name)) {
            return back()->with('error', 'Divisi lama tidak ditemukan.');
        }

        $department = Department::firstOrCreate(['name_key' => Department::keyFor($name)], ['name' => $name]);
        if ($department->name !== $name) {
            return back()->with('error', 'Sudah ada divisi terkelola dengan nama serupa. Pindahkan pegawai ke divisi tersebut terlebih dahulu.');
        }

        if (array_key_exists('is_active', $data)) {
            return $this->applyStatus($department, (bool) $data['is_active']);
        }

        return redirect()->route('admin.departments.edit', $department);
    }

    public function edit(Department $department): View
    {
        Gate::authorize('is-admin');

        $inUse = $this->isInUse($department);

        return view('admin.departments.edit', compact('department', 'inUse'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        Gate::authorize('is-admin');

        try {
            DB::transaction(function () use ($request, $department) {
                $department = Department::query()->lockForUpdate()->findOrFail($department->id);
                $name = $this->validateName($request, $department->name);
                if ($name === $department->name) {
                    return;
                }

                $employees = Employee::query()->where('department', $department->name)->lockForUpdate()
                    ->get(['id', 'department'])
                    ->filter(fn (Employee $employee) => $employee->department === $department->name);
                Employee::query()->whereKey($employees->modelKeys())->update(['department' => $name]);
                $department->update(['name' => $name, 'name_key' => Department::keyFor($name)]);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => 'Nama divisi ini sudah tersedia.']);
        }

        return redirect()->route('admin.departments.index')->with('success', 'Nama divisi dan pilihan pegawai berhasil diperbarui.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        Gate::authorize('is-admin');

        $deleted = DB::transaction(function () use ($department) {
            $department = Department::query()->lockForUpdate()->findOrFail($department->id);
            if ($this->isInUse($department)) {
                return false;
            }

            return $department->delete();
        });

        return redirect()->route('admin.departments.index')->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Divisi berhasil dihapus.' : 'Divisi masih dipakai. Pindahkan pegawainya sebelum menghapus divisi.',
        );
    }

    public function setStatus(Request $request, Department $department): RedirectResponse
    {
        Gate::authorize('is-admin');

        $request->validate(['is_active' => ['required', 'boolean']]);
        return $this->applyStatus($department, $request->boolean('is_active'));
    }

    private function applyStatus(Department $department, bool $active): RedirectResponse
    {
        DB::transaction(function () use ($department, $active) {
            $locked = Department::query()->lockForUpdate()->findOrFail($department->id);
            $locked->is_active = $active;
            $locked->save();
        });

        return redirect()->route('admin.departments.index')->with(
            'success',
            $active ? 'Divisi kembali tersedia untuk dipilih.' : 'Divisi dinonaktifkan. Data pegawai tetap tersimpan.',
        );
    }

    private function isInUse(Department $department): bool
    {
        return Employee::query()->where('department', $department->name)
            ->pluck('department')->containsStrict($department->name);
    }

    private function validateName(Request $request, ?string $current = null): string
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255']], [], ['name' => 'nama divisi']);
        $name = Str::squish($data['name']);
        $key = Department::keyFor($name);

        if ($name === '') {
            throw ValidationException::withMessages(['name' => 'Nama divisi wajib diisi.']);
        }
        if ($name !== $current && Department::options(includeInactive: true)->contains(fn (string $existing) => $existing !== $current && Department::keyFor($existing) === $key)) {
            throw ValidationException::withMessages(['name' => 'Nama divisi ini sudah tersedia.']);
        }

        return $name;
    }
}
