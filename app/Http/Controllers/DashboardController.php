<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use App\Models\Employee;
use App\Models\Task;
use App\Models\Department;
use App\Models\Payroll;
use App\Models\Presence;

class DashboardController extends Controller
{
    public function index()
    {
        $isPeopleAdmin = in_array(session('role'), ['HR', 'Admin'], true);

        $employee = Employee::count();
        $department = Department::count();
        $payrollQuery = Payroll::query();
        $presenceQuery = Presence::query();
        $tasksQuery = Task::with('employee')->latest();

        if (! $isPeopleAdmin) {
            $payrollQuery->where('employee_id', session('employee_id'));
            $presenceQuery->where('employee_id', session('employee_id'));
            $tasksQuery->where('asigned_to', session('employee_id'));
        }

        $payroll = $payrollQuery->count();
        $presence = $presenceQuery->count();
        $tasks = $tasksQuery->take(4)->get();

        return view('dashboard.index', compact('tasks', 'employee', 'department', 'payroll', 'presence'));
    }

    public function presence()
    {
        $start = now()->startOfMonth()->subMonths(5);
        $end = now()->toDateString();
        $query = Presence::query()
            ->where('status', 'present')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

        if (! in_array(session('role'), ['HR', 'Admin'], true)) {
            $query->where('employee_id', session('employee_id'));
        }

        $recordsByMonth = $query->get(['date'])
            ->groupBy(fn (Presence $presence) => Carbon::parse($presence->date)->format('Y-m'));

        $months = collect(range(5, 0))->map(fn (int $offset) => now()->startOfMonth()->subMonths($offset));

        return response()->json([
            'labels' => $months->map(fn (Carbon $month) => $month->format('M'))->values(),
            'values' => $months->map(fn (Carbon $month) => $recordsByMonth->get($month->format('Y-m'), collect())->count())->values(),
        ]);
    }
}
