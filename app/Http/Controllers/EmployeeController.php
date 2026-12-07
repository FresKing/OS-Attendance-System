<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('site')
            ->orderBy('employee_id')
            ->paginate(10);

        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        $sites = Site::orderBy('name')->get();

        return view('admin.employees.create', compact('sites'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'string', 'max:30', 'unique:employees,employee_id'],
            'name' => ['required', 'string', 'max:150'],
            'site_id' => ['required', 'integer', 'exists:sites,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        Employee::create($validated);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        $sites = Site::orderBy('name')->get();

        return view('admin.employees.edit', compact('employee', 'sites'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'string', 'max:30', Rule::unique('employees', 'employee_id')->ignore($employee->id)],
            'name' => ['required', 'string', 'max:150'],
            'site_id' => ['required', 'integer', 'exists:sites,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        $employee->update($validated);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->attendances()->exists()) {
            return redirect()
                ->route('admin.employees.index')
                ->with('error', 'Karyawan tidak dapat dihapus karena sudah memiliki riwayat absensi. Nonaktifkan karyawan untuk menghentikan absensi.');
        }

        $employee->delete();

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Data karyawan berhasil dihapus.');
    }
}
