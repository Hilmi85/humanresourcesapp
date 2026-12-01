@extends('layouts.dashboard')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-7 order-md-1 order-last">
                    <h3>Payroll</h3>
                    <p class="text-subtitle text-muted">Review salary statements and payroll history.</p>
                </div>
                <div class="col-12 col-md-5 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Payroll</li>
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
                    <h4 class="card-title">Payroll records</h4>
                    <p class="card-subtitle mb-0">{{ number_format($payrolls->count()) }} statements</p>
                </div>
                @if (in_array(session('role'), ['HR', 'Admin'], true))
                    <a href="{{ route('payrolls.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Add payroll</a>
                @endif
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle" id="table1">
                    <thead>
                        <tr>
                            <th scope="col">Employee</th>
                            <th scope="col">Salary</th>
                            <th scope="col">Bonus</th>
                            <th scope="col">Deductions</th>
                            <th scope="col">Net salary</th>
                            <th scope="col">Pay date</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payrolls as $payroll)
                            <tr>
                                <td><strong>{{ optional($payroll->employee)->fullname ?? 'Unknown employee' }}</strong></td>
                                <td class="text-nowrap">Rp {{ number_format($payroll->salary, 0, ',', '.') }}</td>
                                <td class="text-nowrap">Rp {{ number_format($payroll->bonuses ?? 0, 0, ',', '.') }}</td>
                                <td class="text-nowrap">Rp {{ number_format($payroll->deductions ?? 0, 0, ',', '.') }}</td>
                                <td class="text-nowrap"><strong>Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</strong></td>
                                <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($payroll->pay_date)->format('M j, Y') }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('payrolls.show', $payroll->id) }}" class="btn btn-info btn-sm">Statement</a>
                                        @if (in_array(session('role'), ['HR', 'Admin'], true))
                                            <a href="{{ route('payrolls.edit', $payroll->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                            <form action="{{ route('payrolls.destroy', $payroll->id) }}" method="POST" onsubmit="return confirm('Delete this payroll record?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><div class="table-empty"><i class="bi bi-wallet2" aria-hidden="true"></i><span>No payroll records to show yet.</span></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
