<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::query()
            ->with('site')
            ->where('is_active', true)
            ->whereHas('site', fn ($query) => $query->where('is_active', true))
            ->orderBy('name')
            ->get();

        $selectedId = $request->input('employee', old('employee_id'));
        $selected = $selectedId
            ? $employees->firstWhere('id', (int) $selectedId)
            : null;

        $selectedAttendance = $selected?->attendanceToday();
        $selectedCanAttend = (bool) $selected?->canAttend();

        return view('attendance.index', compact(
            'employees',
            'selected',
            'selectedAttendance',
            'selectedCanAttend',
        ));
    }

    public function status(Employee $employee)
    {
        $employee->load('site');

        if (! $employee->is_active || ! $employee->site?->is_active) {
            abort(404);
        }

        $attendance = $employee->attendanceToday();
        $canAttend = $employee->canAttend();

        $checkIn = $attendance?->check_in;
        $checkOut = $attendance?->check_out;

        $statusLabel = match (true) {
            $checkIn !== null && $checkOut !== null => 'Absensi selesai',
            $checkIn !== null => 'Sudah absen masuk',
            ! $canAttend => 'Tidak dapat absen',
            default => 'Belum absen',
        };

        $statusColor = match (true) {
            $checkIn !== null && $checkOut !== null => 'success',
            $checkIn !== null => 'warning',
            ! $canAttend => 'danger',
            default => 'secondary',
        };

        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'employee_id' => $employee->employee_id,
                'name' => $employee->name,
                'is_active' => $employee->is_active,
                'site' => [
                    'name' => $employee->site?->name,
                    'address' => $employee->site?->address,
                    'is_active' => (bool) $employee->site?->is_active,
                ],
            ],
            'date' => today()->translatedFormat('l, d F Y'),
            'check_in' => $checkIn?->format('H:i'),
            'check_out' => $checkOut?->format('H:i'),
            'status' => $statusLabel,
            'status_color' => $statusColor,
            'can_check_in' => $canAttend && $checkIn === null,
            'can_check_out' => $canAttend && $checkIn !== null && $checkOut === null,
        ]);
    }

    public function checkIn(Request $request)
    {
        $employee = $this->validatedEmployee($request);
        $this->ensureCanAttend($employee);

        $now = now();

        try {
            DB::transaction(function () use ($employee, $now) {
                $attendance = Attendance::query()
                    ->where('employee_id', $employee->id)
                    ->where('attendance_date', $now->toDateString())
                    ->lockForUpdate()
                    ->first();

                if ($attendance?->check_in !== null) {
                    throw ValidationException::withMessages([
                        'employee_id' => 'Karyawan ini sudah melakukan absen masuk hari ini.',
                    ]);
                }

                if ($attendance) {
                    $attendance->update(['check_in' => $now]);

                    return;
                }

                Attendance::create([
                    'employee_id' => $employee->id,
                    'attendance_date' => $now->toDateString(),
                    'check_in' => $now,
                ]);
            }, 3);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'employee_id' => 'Absen masuk hari ini sudah tercatat. Absensi ganda tidak diperbolehkan.',
            ]);
        }

        return redirect()
            ->route('attendance.index', ['employee' => $employee->id])
            ->with('success', "Absen masuk berhasil dicatat pukul {$now->format('H:i')} WIB.");
    }

    public function checkOut(Request $request)
    {
        $employee = $this->validatedEmployee($request);
        $this->ensureCanAttend($employee);

        $now = now();

        DB::transaction(function () use ($employee, $now) {
            $attendance = Attendance::query()
                ->where('employee_id', $employee->id)
                ->where('attendance_date', $now->toDateString())
                ->lockForUpdate()
                ->first();

            if (! $attendance || $attendance->check_in === null) {
                throw ValidationException::withMessages([
                    'employee_id' => 'Absen pulang ditolak. Anda belum melakukan absen masuk hari ini.',
                ]);
            }

            if ($attendance->check_out !== null) {
                throw ValidationException::withMessages([
                    'employee_id' => 'Absen pulang hari ini sudah tercatat. Absensi ganda tidak diperbolehkan.',
                ]);
            }

            if ($now->lt($attendance->check_in)) {
                throw ValidationException::withMessages([
                    'employee_id' => 'Jam pulang tidak boleh lebih awal dari jam masuk.',
                ]);
            }

            $attendance->update(['check_out' => $now]);
        }, 3);

        return redirect()
            ->route('attendance.index', ['employee' => $employee->id])
            ->with('success', "Absen pulang berhasil dicatat pukul {$now->format('H:i')} WIB.");
    }

    private function validatedEmployee(Request $request): Employee
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
        ]);

        return Employee::with('site')->findOrFail($validated['employee_id']);
    }

    private function ensureCanAttend(Employee $employee): void
    {
        if (! $employee->is_active) {
            throw ValidationException::withMessages([
                'employee_id' => 'Karyawan nonaktif tidak dapat melakukan absensi.',
            ]);
        }

        if (! $employee->site?->is_active) {
            throw ValidationException::withMessages([
                'employee_id' => 'Site penempatan karyawan sedang tidak aktif. Absensi tidak dapat dilakukan.',
            ]);
        }
    }
}
