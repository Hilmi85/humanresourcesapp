<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\LeaveRequestController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Handle Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware(['role:HR,Developer,Sales,Admin,Kaprodi,Dosen']);
    Route::get('/dashboard/presence', [DashboardController::class, 'presence'])->name('dashboard.presence');

    // Handle Employee
    Route::resource('/employees', EmployeeController::class)->middleware(['role:HR,Admin']);

    // Handle Department
    Route::resource('/departments', DepartmentController::class)->middleware(['role:HR,Admin']);

    // Handle  Role
    Route::resource('/roles', RoleController::class)->middleware(['role:HR,Admin']);

    // Handle  Presences
    Route::resource('/presences', PresenceController::class)->middleware(['role:HR,Developer,Sales,Admin,Kaprodi,Dosen']);

    // Handle  Payroll
    Route::resource('/payrolls', PayrollController::class)->middleware(['role:HR,Developer,Sales,Admin,Kaprodi,Dosen']);

    // Handle  LeaveRequest
    Route::resource('/leave-requests', LeaveRequestController::class)->middleware(['role:HR,Developer,Sales,Admin,Kaprodi,Dosen']);
    Route::post('/leave-requests/confirm/{id}', [LeaveRequestController::class, 'confirm'])->name('leave-requests.confirm')->middleware(['role:HR,Admin']);
    Route::post('/leave-requests/reject/{id}', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject')->middleware(['role:HR,Admin']);

    // Handle task
    Route::resource('/tasks', TaskController::class)->middleware(['role:HR,Developer,Sales,Admin,Kaprodi,Dosen']);
    Route::post('tasks/done/{id}', [TaskController::class, 'done'])->name('tasks.done')->middleware(['role:HR,Developer,Sales,Admin,Kaprodi,Dosen']);
    Route::post('tasks/pending/{id}', [TaskController::class, 'pending'])->name('tasks.pending')->middleware(['role:HR,Developer,Sales,Admin,Kaprodi,Dosen']);

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
