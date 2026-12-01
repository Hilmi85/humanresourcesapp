@extends('layouts.dashboard')

@push('styles')
<style>
    .payroll-slip { max-width: 52rem; margin: 0 auto; }
    .payroll-slip-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; padding-bottom: 1.2rem; border-bottom: 1px solid #edf1f7; }
    .payroll-slip-brand { display: flex; align-items: center; gap: .7rem; }
    .payroll-slip-brand img { width: 2.5rem; height: 2.5rem; }
    .payroll-slip-brand strong, .payroll-slip-brand span { display: block; }
    .payroll-slip-brand strong { color: #26364f; font-size: .9rem; }
    .payroll-slip-brand span, .payroll-slip-period { color: #8795aa; font-size: .75rem; }
    .payroll-slip-period { text-align: right; }
    .payroll-slip-period strong { display: block; margin-top: .2rem; color: #34445d; font-size: .82rem; }
    .payroll-slip-section { margin-top: 1.35rem; }
    .payroll-slip-section h5 { margin-bottom: .9rem; color: #52647e; font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .payroll-slip-row { display: flex; justify-content: space-between; gap: 1rem; padding: .65rem 0; border-bottom: 1px solid #f0f3f7; color: #6f7f96; font-size: .84rem; }
    .payroll-slip-row strong { color: #34445d; font-weight: 600; text-align: right; }
    .payroll-slip-total { margin-top: 1rem; }
    body.dark .payroll-slip-header, body.dark .payroll-slip-row { border-color: var(--workspace-border); }
    body.dark .payroll-slip-brand strong, body.dark .payroll-slip-period strong, body.dark .payroll-slip-row strong { color: var(--workspace-text); }
    body.dark .payroll-slip-brand span, body.dark .payroll-slip-period, body.dark .payroll-slip-row { color: var(--workspace-muted); }
    @media print {
        .payroll-slip { max-width: none; }
        .payroll-slip-header { border-color: #ddd; }
        .payroll-slip-brand strong, .payroll-slip-period strong, .payroll-slip-row strong { color: #222 !important; }
        .payroll-slip-brand span, .payroll-slip-period, .payroll-slip-row { color: #555 !important; }
    }
</style>
@endpush

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-7 order-md-1 order-last">
                    <h3>Pay statement</h3>
                    <p class="text-subtitle text-muted">Review the salary details for this payment.</p>
                </div>
                <div class="col-12 col-md-5 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('payrolls.index') }}">Payroll</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Statement</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="payroll-slip" id="print-area">
                    <div class="payroll-slip-header">
                        <div class="payroll-slip-brand">
                            <img src="{{ asset('hr-system-mark.svg') }}" alt="">
                            <div><strong>HR System</strong><span>Pay statement</span></div>
                        </div>
                        <div class="payroll-slip-period">Pay date<strong>{{ \Illuminate\Support\Carbon::parse($payroll->pay_date)->format('M j, Y') }}</strong></div>
                    </div>

                    <div class="payroll-slip-section">
                        <h5>Employee</h5>
                        <div class="payroll-slip-row"><span>Full name</span><strong>{{ optional($payroll->employee)->fullname ?? 'Unknown employee' }}</strong></div>
                    </div>

                    <div class="payroll-slip-section">
                        <h5>Pay breakdown</h5>
                        <div class="payroll-slip-row"><span>Base salary</span><strong>Rp {{ number_format($payroll->salary, 0, ',', '.') }}</strong></div>
                        <div class="payroll-slip-row"><span>Bonus</span><strong>Rp {{ number_format($payroll->bonuses ?? 0, 0, ',', '.') }}</strong></div>
                        <div class="payroll-slip-row"><span>Deductions</span><strong>Rp {{ number_format($payroll->deductions ?? 0, 0, ',', '.') }}</strong></div>
                    </div>

                    <div class="payroll-net payroll-slip-total">
                        <span>Net salary</span>
                        <strong>Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="print-actions d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('payrolls.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i>Back to payroll</a>
                    <button type="button" class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i>Print statement</button>
                </div>
            </div>
        </div>
    </section>
@endsection
