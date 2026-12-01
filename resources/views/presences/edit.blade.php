@extends('layouts.dashboard')
@section('content')

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit attendance</h3>
                <p class="text-subtitle text-muted">Update the employee attendance record.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('presences.index') }}">Attendance</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Attendance details
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('presences.update', $presence->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="employee_id" class="form-label">Employee</label>
                        <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" id="employee_id" required>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ ($employee->id == $presence->employee_id) ? 'selected' : "" }}>{{ $employee->fullname }}</option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="check_in" class="form-label">Check-in date and time</label>
                        <input id="check_in" type="datetime-local" class="form-control @error('check_in') is-invalid @enderror" name="check_in" value="{{ old('check_in', \Illuminate\Support\Carbon::parse($presence->check_in)->format('Y-m-d\TH:i')) }}" required>
                        @error('check_in')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="check_out" class="form-label">Check-out date and time</label>
                        <input id="check_out" type="datetime-local" class="form-control @error('check_out') is-invalid @enderror" name="check_out" value="{{ old('check_out', \Illuminate\Support\Carbon::parse($presence->check_out)->format('Y-m-d\TH:i')) }}" required>
                        @error('check_out')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Attendance date</label>
                        <input id="date" type="date" class="form-control @error('date') is-invalid @enderror" name="date" value="{{ old('date', $presence->date) }}" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" id="status" required>
                            <option value="present" {{ ($presence->status == 'present') ? 'selected'  : '' }}>Present</option>
                            <option value="absent" {{ ($presence->status == 'absent') ? 'selected'  : '' }}>Absent</option>
                            <option value="leave" {{ ($presence->status == 'leave') ? 'selected'  : '' }}>Leave</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('presences.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
