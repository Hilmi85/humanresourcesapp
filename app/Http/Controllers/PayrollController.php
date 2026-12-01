<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payroll;
use App\Models\Employee;

class PayrollController extends Controller
{
    public function index() {
        // if (session('role') == 'HR') {
        if(in_array(session('role'), ['HR', 'Admin'])){
            $payrolls = Payroll::all();
        } else {
            $payrolls = Payroll::where('employee_id', session('employee_id'))->get();
        }

        return view('payrolls.index', compact('payrolls'));
    }

    public function create() {
        $employees = Employee::all();

        return view('payrolls.create', compact('employees'));
    }

    public function store(Request $request) {
        $request->validate([
            'employee_id' => 'required',
            'salary' => 'required|numeric',
            'bonuses' => 'required|numeric',
            'deductions' => 'required|numeric',
            'pay_date' => 'required|date',
        ]);

        $net_salary = $request->input('salary') + $request->input('bonuses') - $request->input('deductions');
        $request->merge(['net_salary' => $net_salary]);

        Payroll::create($request->all());

        return redirect()->route('payrolls.index')->with('success', 'Payroll created successfully.');
    }

    public function edit($id) {
        $payroll = Payroll::findOrFail($id);
        $employees = Employee::all();

        return view('payrolls.edit', compact('payroll', 'employees'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'employee_id' => 'required',
            'salary' => 'required|numeric',
            'bonuses' => 'required|numeric',
            'deductions' => 'required|numeric',
            'pay_date' => 'required|date',
        ]);

        $net_salary = $request->input('salary') + $request->input('bonuses') - $request->input('deductions');
        $request->merge(['net_salary' => $net_salary]);

        $payroll = Payroll::findOrFail($id);
        $payroll->update($request->all());

        return redirect()->route('payrolls.index')->with('success', 'Payroll updated successfully.');
    }

    public function show($id) {
        $payroll = Payroll::findOrFail($id);

        return view('payrolls.show', compact('payroll'));
    }

    public function destroy($id) {
        $payroll = Payroll::findOrFail($id);
        $payroll->delete();

        return redirect()->route('payrolls.index')->with('success', 'Payroll deleted successfully.');
    }
}
