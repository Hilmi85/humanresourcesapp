<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Models\Employee;

class TaskController extends Controller
{
    public function index() {

        // if (session('role') == 'HR')
        if(in_array(session('role'), ['HR', 'Admin'])){
            $tasks = Task::all();
        } else {
            $tasks = Task::where('asigned_to', session('employee_id'))->get();
        }

        return view('tasks.index', compact('tasks')); // perbaikan ada di sini
    }

    public function create() {

        $employees = Employee::all();

        return view('tasks.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'asigned_to' => 'required|exists:employees,id',
            'due_date' => 'required|date',
            'status' => 'required|string',
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(Task $task){
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task) {
        $employees = Employee::All();

        return view('tasks.edit', compact('task', 'employees'));
    }

    public function update(Request $request, Task $task){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'asigned_to' => 'required|exists:employees,id',
            'due_date' => 'required|date',
            'status' => 'required|string',
        ]);
        // Jika berhasil validasi, maka update data
        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function done(int $id) {
        $task = Task::Find($id);
        $task->update(['status' => 'done' ]);

        return redirect()->route('tasks.index')->with('success', 'Task marked as done');
    }

    public function pending(int $id) {
        $task = Task::Find($id);
        $task->update(['status' => 'pending' ]);

        return redirect()->route('tasks.index')->with('success', 'Task marked as pending');
    }

    public function destroy(Task $task) {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
    }
}
