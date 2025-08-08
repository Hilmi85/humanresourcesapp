<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Task;
use App\Models\Department;
use App\Models\Payroll;
use App\Models\Presence;

class DashboardController extends Controller
{
    public function index()
    {

        $employee = Employee::count();
        $department = Department::count();
        $payroll = Payroll::count();
        $presence = Presence::count();

        $tasks = Task::latest()->take(3)->get();

        return view('dashboard.index', compact('tasks', 'employee', 'department', 'payroll', 'presence'));
    }

    public function presence() {
        $data = Presence::where('status', 'present')
                -> selectRaw('MONTH(date) as month, YEAR(date) as year, COUNT(*) as total_presence')
                -> groupBy('year', 'month')
                -> orderBy('month', 'asc')
                -> get();

            $temp = [];
            $i = 0;

            foreach ($data as $item) {
                $temp[$i] = $item->total_presence;
                $i++;
            }

            return response()->json($temp);
    }

}
