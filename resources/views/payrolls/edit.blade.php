@extends('layouts.dashboard')
@section('content')

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit payroll</h3>
                <p class="text-subtitle text-muted">Update the salary statement and payment date.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('payrolls.index') }}">Payroll</a></li>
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
                    Payroll details
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('payrolls.update', $payroll->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <p class="small text-muted mb-4">All amounts are entered in Indonesian rupiah (IDR).</p>

                    <div class="mb-3">
                        <label for="employee_id" class="form-label">Employee</label>
                        <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" id="employee_id" required>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ ($employee->id == $payroll->employee_id) ? 'selected' : "" }}>{{ $employee->fullname }}</option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="salary" class="form-label">Salary</label>
                        <input id="salary" type="number" min="0" step="0.01" class="form-control @error('salary') is-invalid @enderror" name="salary" value="{{ old('salary', $payroll->salary) }}" required>
                        @error('salary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deductions" class="form-label">Deductions</label>
                        <input id="deductions" type="number" min="0" step="0.01" class="form-control @error('deductions') is-invalid @enderror" name="deductions" value="{{ old('deductions', $payroll->deductions) }}" required>
                        @error('deductions')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="bonuses" class="form-label">Bonuses</label>
                        <input id="bonuses" type="number" min="0" step="0.01" class="form-control @error('bonuses') is-invalid @enderror" name="bonuses" value="{{ old('bonuses', $payroll->bonuses) }}" required>
                        @error('bonuses')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="pay_date" class="form-label">Pay date</label>
                        <input id="pay_date" type="date" class="form-control @error('pay_date') is-invalid @enderror" name="pay_date" value="{{ old('pay_date', $payroll->pay_date) }}" required>
                        @error('pay_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary"><i class="bi bi-check2" aria-hidden="true"></i>Save changes</button>
                    <a href="{{ route('payrolls.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
