@extends('layouts.dashboard')

@section('content')
    @php
        $taskStatus = strtolower($task->status ?? '');
        $statusClass = $taskStatus === 'done' ? 'is-active' : ($taskStatus === 'pending' ? 'is-pending' : 'is-info');
    @endphp

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-7 order-md-1 order-last">
                    <h3>Task details</h3>
                    <p class="text-subtitle text-muted">Review the owner, due date, and current status.</p>
                </div>
                <div class="col-12 col-md-5 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('tasks.index') }}">Tasks</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header"><h4 class="card-title">{{ $task->title }}</h4><span class="status-badge {{ $statusClass }}">{{ ucfirst($taskStatus) }}</span></div>
            <div class="card-body">
                <div class="detail-grid">
                    <div><span>Assigned to</span><strong>{{ optional($task->employee)->fullname ?? 'Unassigned' }}</strong></div>
                    <div><span>Due date</span><strong>{{ \Illuminate\Support\Carbon::parse($task->due_date)->format('M j, Y') }}</strong></div>
                    <div class="detail-grid-wide"><span>Description</span><strong class="detail-description">{{ $task->description ?: 'No description provided.' }}</strong></div>
                </div>
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary mt-4">Back to tasks</a>
            </div>
        </div>
    </section>
@endsection
