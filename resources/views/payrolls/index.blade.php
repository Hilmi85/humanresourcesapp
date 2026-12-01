@extends('layouts.dashboard')
@section('content')

<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Payrolls</h3>
                <p class="text-subtitle text-muted">Manage Payroll Data.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Payroll</li>
                        <li class="breadcrumb-item active" aria-current="page">Index</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            {{-- <div class="card-header">
                <h5 class="card-title">Data</h5>
            </div> --}}
            <div class="card-body">


                <div class="d-flex">
                    {{-- @if(session('role') == 'HR') --}}
                    @if(in_array(session('role'), ['HR', 'Admin']))
                        <a href="{{ route('payrolls.create') }}" class="btn btn-primary mb-3 ms-auto">New Payroll</a>
                    @endif
                </div>


                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Salary</th>
                            <th>Bonusses</th>
                            <th>Deductions</th>
                            <th>Net Salary</th>
                            <th>Pay Date</th>
                            <th>Option</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payrolls as $payroll)
                            <tr>
                                <td>{{ $payroll->employee->fullname }}</td>
                                <td>{{ number_format($payroll->salary) }}</td>
                                <td>{{ number_format($payroll->bonuses) }}</td>
                                <td>{{ number_format($payroll->deductions) }}</td>
                                <td>{{ number_format($payroll->net_salary) }}</td>
                                <td>{{ $payroll->pay_date }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('payrolls.show', $payroll->id) }}" class="btn btn-info btn-sm me-1">Salary Slip</a>

                                    {{-- @if(session('role') == 'HR') --}}
                                    @if(in_array(session('role'), ['HR', 'Admin']))
                                        <a href="{{ route('payrolls.edit', $payroll->id) }}" class="btn btn-warning btn-sm me-1">Edit</a>

                                        <form action="{{ route('payrolls.destroy', $payroll->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Sure?')">Delete</button>
                                        </form>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

@endsection
