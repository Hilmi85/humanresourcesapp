@extends('layouts.dashboard')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-7 order-md-1 order-last">
                    <h3>Leave requests</h3>
                    <p class="text-subtitle text-muted">Submit and review time-off requests.</p>
                </div>
                <div class="col-12 col-md-5 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Leave requests</li>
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
                    <h4 class="card-title">Request history</h4>
                    <p class="card-subtitle mb-0">{{ number_format($leaveRequests->count()) }} requests</p>
                </div>
                <a href="{{ route('leave-requests.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>New request</a>
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle" id="table1">
                    <thead>
                        <tr>
                            <th scope="col">Employee</th>
                            <th scope="col">Leave type</th>
                            <th scope="col">Start date</th>
                            <th scope="col">End date</th>
                            <th scope="col">Status</th>
                            @if (in_array(session('role'), ['HR', 'Admin'], true))
                                <th scope="col">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leaveRequests as $leaveRequest)
                            @php
                                $leaveStatus = strtolower($leaveRequest->status ?? 'pending');
                                $statusClass = match ($leaveStatus) {
                                    'confirm', 'confirmed', 'approved' => 'is-active',
                                    'reject', 'rejected' => 'is-inactive',
                                    default => 'is-pending',
                                };
                            @endphp
                            <tr>
                                <td><strong>{{ optional($leaveRequest->employee)->fullname ?? 'Unknown employee' }}</strong></td>
                                <td>{{ ucfirst($leaveRequest->leave_type) }}</td>
                                <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($leaveRequest->start_date)->format('M j, Y') }}</td>
                                <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($leaveRequest->end_date)->format('M j, Y') }}</td>
                                <td><span class="status-badge {{ $statusClass }}">{{ ucfirst($leaveStatus) }}</span></td>
                                @if (in_array(session('role'), ['HR', 'Admin'], true))
                                    <td>
                                        <div class="table-actions">
                                            @if ($leaveStatus === 'pending')
                                                <form action="{{ route('leave-requests.confirm', $leaveRequest->id) }}" method="POST" onsubmit="return confirm('Approve this leave request?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                                </form>
                                                <form action="{{ route('leave-requests.reject', $leaveRequest->id) }}" method="POST" onsubmit="return confirm('Reject this leave request?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                                </form>
                                            @endif
                                            <a href="{{ route('leave-requests.edit', $leaveRequest->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                            <form action="{{ route('leave-requests.destroy', $leaveRequest->id) }}" method="POST" onsubmit="return confirm('Delete this leave request?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="{{ in_array(session('role'), ['HR', 'Admin'], true) ? 6 : 5 }}"><div class="table-empty"><i class="bi bi-calendar2-minus" aria-hidden="true"></i><span>No leave requests to show yet.</span></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
