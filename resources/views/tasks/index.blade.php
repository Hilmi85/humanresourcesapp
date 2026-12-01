@extends('layouts.dashboard')

@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-7 order-md-1 order-last">
                    <h3>Tasks</h3>
                    <p class="text-subtitle text-muted">Keep track of work, owners, and due dates.</p>
                </div>
                <div class="col-12 col-md-5 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tasks</li>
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
                    <h4 class="card-title">Task board</h4>
                    <p class="card-subtitle mb-0">{{ number_format($tasks->count()) }} tasks</p>
                </div>
                @if (in_array(session('role'), ['HR', 'Admin'], true))
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>New task</a>
                @endif
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle" id="table1">
                    <thead>
                        <tr>
                            <th scope="col">Task</th>
                            <th scope="col">Assigned to</th>
                            <th scope="col">Due date</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tasks as $task)
                            @php
                                $taskStatus = strtolower($task->status ?? '');
                                $statusClass = match ($taskStatus) {
                                    'done' => 'is-active',
                                    'pending' => 'is-pending',
                                    default => 'is-info',
                                };
                            @endphp
                            <tr>
                                <td><strong>{{ $task->title }}</strong></td>
                                <td>{{ optional($task->employee)->fullname ?? 'Unassigned' }}</td>
                                <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($task->due_date)->format('M j, Y') }}</td>
                                <td><span class="status-badge {{ $statusClass }}">{{ ucfirst($taskStatus) }}</span></td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-info btn-sm">View</a>
                                        @if ($taskStatus === 'done')
                                            <form action="{{ route('tasks.pending', $task->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-warning btn-sm">Reopen</button>
                                            </form>
                                        @else
                                            <form action="{{ route('tasks.done', $task->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">Mark done</button>
                                            </form>
                                        @endif
                                        @if (in_array(session('role'), ['HR', 'Admin'], true))
                                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="table-empty"><i class="bi bi-check2-square" aria-hidden="true"></i><span>No tasks to show yet.</span></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
