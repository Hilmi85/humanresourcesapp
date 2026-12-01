@extends('layouts.dashboard')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-7 order-md-1 order-last">
                    <h3>Employee profile</h3>
                    <p class="text-subtitle text-muted">View employee details and employment information.</p>
                </div>
                <div class="col-12 col-md-5 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employees</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Profile</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="detail-profile-heading">
                    <span class="detail-profile-avatar" aria-hidden="true">{{ strtoupper(substr($employee->fullname, 0, 1)) }}</span>
                    <div class="flex-grow-1">
                        <h4>{{ $employee->fullname }}</h4>
                        <p>{{ optional($employee->role)->title ?? 'Team member' }} · {{ optional($employee->department)->name ?? 'No department' }}</p>
                    </div>
                    <span class="status-badge {{ $employee->status === 'active' ? 'is-active' : 'is-inactive' }}">{{ ucfirst($employee->status) }}</span>
                </div>

                <div class="detail-grid mt-4">
                    <div><span>Email address</span><strong>{{ $employee->email }}</strong></div>
                    <div><span>Phone number</span><strong>{{ $employee->phone_number ?: '—' }}</strong></div>
                    <div><span>Department</span><strong>{{ optional($employee->department)->name ?? '—' }}</strong></div>
                    <div><span>Role</span><strong>{{ optional($employee->role)->title ?? '—' }}</strong></div>
                    <div><span>Date of birth</span><strong>{{ \Illuminate\Support\Carbon::parse($employee->birth_date)->format('M j, Y') }}</strong></div>
                    <div><span>Start date</span><strong>{{ \Illuminate\Support\Carbon::parse($employee->hire_date)->format('M j, Y') }}</strong></div>
                    <div><span>Salary</span><strong>Rp {{ number_format($employee->salary, 0, ',', '.') }}</strong></div>
                    <div class="detail-grid-wide"><span>Address</span><strong>{{ $employee->address ?: '—' }}</strong></div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-primary"><i class="bi bi-pencil" aria-hidden="true"></i>Edit employee</a>
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back to employees</a>
                </div>
            </div>
        </div>
    </section>
@endsection
