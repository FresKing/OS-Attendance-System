<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today()->toDateString();

        $totalEmployees = Employee::where('is_active', true)->count();
        $totalSites = Site::count();
        $checkedIn = Attendance::where('attendance_date', $today)->whereNotNull('check_in')->count();
        $checkedOut = Attendance::where('attendance_date', $today)->whereNotNull('check_out')->count();
        $notCheckedIn = max(0, $totalEmployees - $checkedIn);

        $siteSummary = Site::query()
            ->withCount([
                'employees as active_employees_count' => fn ($query) => $query->where('is_active', true),
                'attendances as checked_in_count' => fn ($query) => $query
                    ->where('attendance_date', $today)
                    ->whereNotNull('check_in'),
                'attendances as checked_out_count' => fn ($query) => $query
                    ->where('attendance_date', $today)
                    ->whereNotNull('check_out'),
            ])
            ->orderBy('name')
            ->get();

        $recentAttendances = Attendance::query()
            ->with(['employee.site'])
            ->orderByDesc('attendance_date')
            ->orderByDesc('check_in')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalEmployees',
            'totalSites',
            'checkedIn',
            'checkedOut',
            'notCheckedIn',
            'siteSummary',
            'recentAttendances',
        ));
    }
}
