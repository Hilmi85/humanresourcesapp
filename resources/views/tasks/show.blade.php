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
                <h3>Tasks</h3>
                <p class="text-subtitle text-muted">Manage Tasks Data.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Task</li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Detail</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <p>{{ $task->title }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Employee</label>
                    <p>{{ optional($task->employee)->fullname }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Due Date</label>
                    <p>{{ \Carbon\Carbon::parse($task->due_date)->translatedFormat('d F Y') }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <p>{{ ucfirst($task->status) }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <p>{{ $task->description }}</p>
                </div>
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary mt-4">Back to Task List</a>
            </div>
        </div>
    </section>
</div>

@endsection
