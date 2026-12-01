@extends('layouts.dashboard')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-7 order-md-1 order-last">
                    <h3>Employees</h3>
                    <p class="text-subtitle text-muted">Manage employee records and team details.</p>
                </div>
                <div class="col-12 col-md-5 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Employees</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div>
                    <h4 class="card-title">Employee directory</h4>
                    <p class="card-subtitle mb-0">{{ number_format($employees->count()) }} team members</p>
                </div>
                <a href="{{ route('employees.create') }}" class="btn btn-primary"><i class="bi bi-person-plus" aria-hidden="true"></i>Add employee</a>
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle" id="table1">
                    <thead>
                        <tr>
                            <th scope="col">Employee</th>
                            <th scope="col">Department</th>
                            <th scope="col">Role</th>
                            <th scope="col">Status</th>
                            <th scope="col">Salary</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $employee)
                            <tr>
                                <td>
                                    <div class="table-person">
                                        <span class="table-person-avatar" aria-hidden="true">{{ strtoupper(substr($employee->fullname, 0, 1)) }}</span>
                                        <span><strong>{{ $employee->fullname }}</strong><small>{{ $employee->email }}</small></span>
                                    </div>
                                </td>
                                <td>{{ optional($employee->department)->name ?? '—' }}</td>
                                <td>{{ optional($employee->role)->title ?? '—' }}</td>
                                <td><span class="status-badge {{ $employee->status === 'active' ? 'is-active' : 'is-inactive' }}">{{ ucfirst($employee->status) }}</span></td>
                                <td class="text-nowrap">Rp {{ number_format($employee->salary, 0, ',', '.') }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-info btn-sm">View</a>
                                        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Delete this employee record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="table-empty"><i class="bi bi-people" aria-hidden="true"></i><span>No employees to show yet.</span></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
