@extends('layouts.dashboard')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-7 order-md-1 order-last">
                    <h3>Departments</h3>
                    <p class="text-subtitle text-muted">Group and manage your organization’s teams.</p>
                </div>
                <div class="col-12 col-md-5 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Departments</li>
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
                    <h4 class="card-title">Department directory</h4>
                    <p class="card-subtitle mb-0">{{ number_format($departments->count()) }} departments</p>
                </div>
                <a href="{{ route('departments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Add department</a>
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle" id="table1">
                    <thead>
                        <tr>
                            <th scope="col">Department</th>
                            <th scope="col">Description</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($departments as $department)
                            <tr>
                                <td><strong>{{ $department->name }}</strong></td>
                                <td>{{ $department->description ?: '—' }}</td>
                                <td><span class="status-badge {{ $department->status === 'active' ? 'is-active' : 'is-inactive' }}">{{ ucfirst($department->status) }}</span></td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('departments.destroy', $department->id) }}" method="POST" onsubmit="return confirm('Delete this department?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="table-empty"><i class="bi bi-diagram-3" aria-hidden="true"></i><span>No departments to show yet.</span></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
