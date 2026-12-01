@extends('layouts.dashboard')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-7 order-md-1 order-last">
                    <h3>Attendance</h3>
                    <p class="text-subtitle text-muted">Review check-ins and attendance records.</p>
                </div>
                <div class="col-12 col-md-5 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Attendance</li>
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
                    <h4 class="card-title">Attendance records</h4>
                    <p class="card-subtitle mb-0">{{ number_format($presences->count()) }} records</p>
                </div>
                <a href="{{ route('presences.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Record attendance</a>
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle" id="table1">
                    <thead>
                        <tr>
                            <th scope="col">Employee</th>
                            <th scope="col">Check-in</th>
                            <th scope="col">Check-out</th>
                            <th scope="col">Date</th>
                            <th scope="col">Status</th>
                            @if (in_array(session('role'), ['HR', 'Admin'], true))
                                <th scope="col">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($presences as $presence)
                            @php
                                $presenceStatus = strtolower($presence->status ?? '');
                                $statusClass = match ($presenceStatus) {
                                    'present' => 'is-active',
                                    'leave' => 'is-pending',
                                    default => 'is-inactive',
                                };
                            @endphp
                            <tr>
                                <td><strong>{{ optional($presence->employee)->fullname ?? 'Unknown employee' }}</strong></td>
                                <td class="text-nowrap">{{ $presence->check_in ? \Illuminate\Support\Carbon::parse($presence->check_in)->format('M j, Y, H:i') : '-' }}</td>
                                <td class="text-nowrap">{{ $presence->check_out ? \Illuminate\Support\Carbon::parse($presence->check_out)->format('M j, Y, H:i') : '-' }}</td>
                                <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($presence->date)->format('M j, Y') }}</td>
                                <td><span class="status-badge {{ $statusClass }}">{{ ucfirst($presenceStatus) }}</span></td>
                                @if (in_array(session('role'), ['HR', 'Admin'], true))
                                    <td>
                                        <div class="table-actions">
                                            <a href="{{ route('presences.edit', $presence->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                            <form action="{{ route('presences.destroy', $presence->id) }}" method="POST" onsubmit="return confirm('Delete this attendance record?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="{{ in_array(session('role'), ['HR', 'Admin'], true) ? 6 : 5 }}"><div class="table-empty"><i class="bi bi-calendar2-check" aria-hidden="true"></i><span>No attendance records to show yet.</span></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
