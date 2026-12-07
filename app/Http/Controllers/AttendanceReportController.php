<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Site;
use Illuminate\Http\Request;

class AttendanceReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
        ]);

        $attendances = Attendance::query()
            ->with(['employee.site'])
            ->filter($filters)
            ->orderByDesc('attendance_date')
            ->orderByDesc('check_in')
            ->paginate(15)
            ->withQueryString();

        $sites = Site::orderBy('name')->get();

        return view('admin.attendances.index', [
            'attendances' => $attendances,
            'sites' => $sites,
            'filters' => $filters,
        ]);
    }

    public function show(Attendance $attendance)
    {
        $attendance->load(['employee.site']);

        return view('admin.attendances.show', compact('attendance'));
    }
}
