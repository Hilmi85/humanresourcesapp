@extends('layouts.dashboard')

@push('styles')
<style>
    .dashboard-hero { position: relative; display: flex; min-height: 10rem; align-items: center; justify-content: space-between; gap: 1.5rem; overflow: hidden; margin-bottom: 1.25rem; padding: 1.45rem 1.75rem; border-radius: 1.15rem; background: linear-gradient(115deg, #111a49 0%, #172b68 54%, #28539b 100%); color: #fff; box-shadow: 0 18px 42px -28px rgba(17, 26, 73, .65); }
    .dashboard-hero::before, .dashboard-hero::after { position: absolute; right: -2rem; border: 1px solid rgba(255,255,255,.12); border-radius: 50%; content: ''; pointer-events: none; }
    .dashboard-hero::before { top: -8rem; width: 21rem; height: 21rem; }
    .dashboard-hero::after { top: -5rem; right: 4.5rem; width: 15rem; height: 15rem; }
    .dashboard-hero-copy, .dashboard-hero-meta { position: relative; z-index: 1; }
    .dashboard-eyebrow { display: inline-flex; align-items: center; gap: .5rem; margin-bottom: .8rem; color: #d8e3ff; font-size: .68rem; font-weight: 700; letter-spacing: .15em; text-transform: uppercase; }
    .dashboard-eyebrow::before { width: .42rem; height: .42rem; border-radius: 50%; background: #f5a66c; content: ''; }
    .dashboard-hero h1 { margin: 0; color: #fff; font-size: clamp(1.45rem, 2.2vw, 1.9rem); font-weight: 600; letter-spacing: -.035em; }
    .dashboard-hero p { max-width: 34rem; margin: .5rem 0 0; color: rgba(236, 242, 255, .78); font-size: .86rem; line-height: 1.55; }
    .dashboard-hero-meta { flex: 0 0 auto; text-align: right; }
    .dashboard-date-label { color: rgba(236, 242, 255, .64); font-size: .7rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .dashboard-date { margin: .3rem 0 .7rem; color: #fff; font-size: .85rem; font-weight: 600; }
    .dashboard-hero-link { display: inline-flex; align-items: center; gap: .4rem; padding: .55rem .8rem; border: 1px solid rgba(255,255,255,.25); border-radius: .7rem; background: rgba(255,255,255,.1); color: #fff; font-size: .75rem; font-weight: 700; box-shadow: 0 4px 14px rgba(10, 20, 55, .12); transition: background .18s ease, border-color .18s ease, transform .18s ease; }
    .dashboard-hero-link:hover { transform: translateY(-1px); border-color: rgba(255,255,255,.42); background: rgba(255,255,255,.18); color: #fff; }
    .dashboard-hero-link:focus-visible, .dashboard-view-all:focus-visible { outline: 3px solid #f5a66c; outline-offset: 3px; }
    .dashboard-section-label { margin: 0 0 .85rem; color: #7b8aa3; font-size: .72rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .dashboard-stat { display: flex; min-height: 8.2rem; align-items: center; gap: 1rem; padding: 1.2rem; border: 1px solid #e9eef5; border-radius: 1rem; background: #fff; box-shadow: 0 7px 20px rgba(33, 55, 93, .035); }
    .dashboard-stat-icon { display: grid; width: 3.1rem; height: 3.1rem; flex: 0 0 auto; place-items: center; border-radius: 1rem; font-size: 1.25rem; }
    .dashboard-stat-icon.blue { background: #edf3ff; color: #28539b; }
    .dashboard-stat-icon.orange { background: #fff2e8; color: #bd6e32; }
    .dashboard-stat-icon.green { background: #e8f7f0; color: #278260; }
    .dashboard-stat-icon.violet { background: #f2edff; color: #7558bb; }
    .dashboard-stat-label { margin: 0 0 .25rem; color: #8190a6; font-size: .77rem; font-weight: 600; }
    .dashboard-stat-value { margin: 0; color: #1e2b42; font-size: 1.65rem; font-weight: 700; letter-spacing: -.04em; line-height: 1.1; }
    .dashboard-panel { height: 100%; overflow: hidden; border: 1px solid #e9eef5; border-radius: 1.05rem; background: #fff; box-shadow: 0 7px 20px rgba(33, 55, 93, .035); }
    .dashboard-panel-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; padding: 1.3rem 1.4rem .8rem; }
    .dashboard-panel-title { margin: 0; color: #23334d; font-size: 1rem; font-weight: 700; }
    .dashboard-panel-subtitle { margin: .25rem 0 0; color: #91a0b4; font-size: .77rem; }
    .dashboard-panel-body { padding: .5rem 1.4rem 1.35rem; }
    .dashboard-chart-wrap { position: relative; height: 16rem; }
    .dashboard-view-all { display: inline-flex; align-items: center; gap: .35rem; color: #28539b; font-size: .78rem; font-weight: 700; white-space: nowrap; }
    .dashboard-view-all:hover { color: #172b68; }
    .dashboard-task { display: flex; align-items: center; gap: .85rem; padding: .9rem 0; border-bottom: 1px solid #eff2f7; }
    .dashboard-task:last-child { border-bottom: 0; }
    .dashboard-task-avatar { display: grid; width: 2.55rem; height: 2.55rem; flex: 0 0 auto; place-items: center; border-radius: .85rem; background: #eef3fb; color: #45618f; font-size: .8rem; font-weight: 700; }
    .dashboard-task-copy { min-width: 0; flex: 1; }
    .dashboard-task-title { display: block; overflow: hidden; color: #34445d; font-size: .84rem; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .dashboard-task-person { display: block; margin-top: .22rem; color: #93a0b3; font-size: .72rem; }
    .dashboard-task-meta { display: flex; flex: 0 0 auto; flex-direction: column; align-items: flex-end; gap: .38rem; }
    .dashboard-task-date { color: #93a0b3; font-size: .68rem; }
    .dashboard-status { display: inline-flex; align-items: center; gap: .3rem; padding: .28rem .5rem; border-radius: 99px; font-size: .65rem; font-weight: 700; }
    .dashboard-status.pending { background: #fff5df; color: #a36c13; }
    .dashboard-status.done { background: #e6f6ed; color: #287a52; }
    .dashboard-status.other { background: #edf3ff; color: #426292; }
    .dashboard-empty { padding: 2.2rem 1rem; color: #91a0b4; text-align: center; }
    .dashboard-empty i { display: block; margin-bottom: .65rem; color: #b5c2d4; font-size: 1.6rem; }
    .dashboard-empty p { margin: 0; font-size: .82rem; }
    body.dark .dashboard-section-label { color: var(--workspace-muted); }
    body.dark .dashboard-stat-value, body.dark .dashboard-panel-title, body.dark .dashboard-task-title { color: var(--workspace-text); }
    body.dark .dashboard-stat-label, body.dark .dashboard-panel-subtitle, body.dark .dashboard-task-person, body.dark .dashboard-task-date { color: var(--workspace-muted); }
    body.dark .dashboard-stat-icon.blue, body.dark .dashboard-task-avatar { background: #2b3850; color: #c7d4ff; }
    body.dark .dashboard-stat-icon.orange { background: #493824; color: #f2c17d; }
    body.dark .dashboard-stat-icon.green { background: #213d34; color: #9ed8bd; }
    body.dark .dashboard-stat-icon.violet { background: #392f51; color: #cbb9ff; }
    body.dark .dashboard-stat, body.dark .dashboard-panel { border-color: var(--workspace-border); background: var(--workspace-surface); box-shadow: var(--workspace-shadow); }
    body.dark .dashboard-task { border-color: var(--workspace-border); }
    body.dark .dashboard-status.pending { background: #403723; color: #f1d28e; }
    body.dark .dashboard-status.done { background: #213a30; color: #a6dfbd; }
    body.dark .dashboard-status.other { background: #25344c; color: #bdd0f7; }
    body.dark .dashboard-empty { color: var(--workspace-muted); }
    body.dark .dashboard-empty i { color: #70819a; }
    @media (max-width: 767px) {
        .dashboard-hero { min-height: 0; align-items: flex-start; flex-direction: column; gap: 1rem; padding: 1.2rem; }
        .dashboard-hero-meta { text-align: left; }
        .dashboard-date { margin-bottom: .65rem; }
        .dashboard-panel-header { padding-right: 1rem; padding-left: 1rem; }
        .dashboard-panel-body { padding-right: 1rem; padding-left: 1rem; }
    }
</style>
@endpush

@section('content')
    @php
        $userName = auth()->user()->name ?: 'there';
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    @endphp

    <section class="dashboard-hero">
        <div class="dashboard-hero-copy">
            <div class="dashboard-eyebrow">HR System</div>
            <h1>{{ $greeting }}, {{ $userName }}</h1>
            <p>Here is a clear view of your people workspace. Keep up with attendance, payroll, and the tasks that need your attention.</p>
        </div>
        <div class="dashboard-hero-meta">
            <div class="dashboard-date-label">Today</div>
            <div class="dashboard-date">{{ now()->format('l, F j, Y') }}</div>
            <a href="{{ route('tasks.index') }}" class="dashboard-hero-link">View tasks <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
        </div>
    </section>

    <section class="mb-4" aria-labelledby="workspace-overview-heading">
        <h2 class="dashboard-section-label" id="workspace-overview-heading">Workspace overview</h2>
        <div class="row g-3">
            <div class="col-6 col-xl-3">
                <article class="dashboard-stat">
                    <span class="dashboard-stat-icon blue"><i class="bi bi-people" aria-hidden="true"></i></span>
                    <div><p class="dashboard-stat-label">Team members</p><p class="dashboard-stat-value">{{ number_format($employee) }}</p></div>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="dashboard-stat">
                    <span class="dashboard-stat-icon orange"><i class="bi bi-diagram-3" aria-hidden="true"></i></span>
                    <div><p class="dashboard-stat-label">Departments</p><p class="dashboard-stat-value">{{ number_format($department) }}</p></div>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="dashboard-stat">
                    <span class="dashboard-stat-icon green"><i class="bi bi-calendar2-check" aria-hidden="true"></i></span>
                    <div><p class="dashboard-stat-label">Attendance records</p><p class="dashboard-stat-value">{{ number_format($presence) }}</p></div>
                </article>
            </div>
            <div class="col-6 col-xl-3">
                <article class="dashboard-stat">
                    <span class="dashboard-stat-icon violet"><i class="bi bi-wallet2" aria-hidden="true"></i></span>
                    <div><p class="dashboard-stat-label">Payroll records</p><p class="dashboard-stat-value">{{ number_format($payroll) }}</p></div>
                </article>
            </div>
        </div>
    </section>

    <div class="row g-3 align-items-stretch">
        <section class="col-12 col-xl-7" aria-labelledby="attendance-heading">
            <article class="dashboard-panel">
                <div class="dashboard-panel-header">
                    <div>
                        <h2 class="dashboard-panel-title" id="attendance-heading">Attendance trend</h2>
                        <p class="dashboard-panel-subtitle">Present check-ins over the last six months</p>
                    </div>
                    <span class="dashboard-stat-icon blue" style="width:2.45rem;height:2.45rem;border-radius:.75rem;font-size:1rem"><i class="bi bi-activity" aria-hidden="true"></i></span>
                </div>
                <div class="dashboard-panel-body">
                    <div class="dashboard-chart-wrap"><canvas id="presence" role="img" aria-label="Monthly attendance trend"></canvas></div>
                </div>
            </article>
        </section>

        <section class="col-12 col-xl-5" aria-labelledby="tasks-heading">
            <article class="dashboard-panel">
                <div class="dashboard-panel-header">
                    <div>
                        <h2 class="dashboard-panel-title" id="tasks-heading">Recent tasks</h2>
                        <p class="dashboard-panel-subtitle">The latest items in your workspace</p>
                    </div>
                    <a href="{{ route('tasks.index') }}" class="dashboard-view-all">View all <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>
                <div class="dashboard-panel-body pt-0">
                    @forelse ($tasks as $task)
                        @php
                            $employeeName = optional($task->employee)->fullname ?: 'Unassigned';
                            $status = strtolower($task->status ?: 'pending');
                            $statusClass = $status === 'pending' ? 'pending' : ($status === 'done' ? 'done' : 'other');
                        @endphp
                        <div class="dashboard-task">
                            <span class="dashboard-task-avatar" aria-hidden="true">{{ strtoupper(substr($employeeName, 0, 1)) }}</span>
                            <div class="dashboard-task-copy">
                                <span class="dashboard-task-title" title="{{ $task->title }}">{{ $task->title }}</span>
                                <span class="dashboard-task-person">{{ $employeeName }}</span>
                            </div>
                            <div class="dashboard-task-meta">
                                <span class="dashboard-status {{ $statusClass }}"><i class="bi {{ $status === 'done' ? 'bi-check-circle-fill' : ($status === 'pending' ? 'bi-clock-fill' : 'bi-circle-fill') }}" aria-hidden="true"></i>{{ ucfirst($status) }}</span>
                                @if ($task->due_date)
                                    <span class="dashboard-task-date">Due {{ \Illuminate\Support\Carbon::parse($task->due_date)->format('M j') }}</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="dashboard-empty">
                            <i class="bi bi-check2-circle" aria-hidden="true"></i>
                            <p>No tasks to show yet.</p>
                        </div>
                    @endforelse
                </div>
            </article>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('presence');
        if (!canvas || !window.Chart) return;

        const chartContext = canvas.getContext('2d');
        const fill = chartContext.createLinearGradient(0, 0, 0, 260);
        fill.addColorStop(0, 'rgba(40, 83, 155, .2)');
        fill.addColorStop(1, 'rgba(40, 83, 155, 0)');

        fetch(@json(route('dashboard.presence')), { headers: { 'Accept': 'application/json' } })
            .then(response => {
                if (!response.ok) throw new Error('Attendance data could not be loaded.');
                return response.json();
            })
            .then(data => {
                new Chart(chartContext, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Present check-ins',
                            data: data.values,
                            borderColor: '#28539b',
                            backgroundColor: fill,
                            borderWidth: 2.5,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#28539b',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 5,
                            fill: true,
                            tension: .38
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        interaction: { intersect: false, mode: 'index' },
                        plugins: {
                            legend: { display: false },
                            tooltip: { backgroundColor: '#172b68', padding: 10, displayColors: false }
                        },
                        scales: {
                            x: { grid: { display: false }, border: { display: false }, ticks: { color: '#91a0b4', font: { family: 'Figtree' } } },
                            y: { beginAtZero: true, suggestedMax: 4, grid: { color: 'rgba(145, 160, 180, .15)' }, border: { display: false }, ticks: { precision: 0, color: '#91a0b4', font: { family: 'Figtree' } } }
                        }
                    }
                });
            })
            .catch(() => {
                canvas.closest('.dashboard-chart-wrap').innerHTML = '<div class="dashboard-empty"><i class="bi bi-bar-chart" aria-hidden="true"></i><p>Attendance trend is unavailable right now.</p></div>';
            });
    });
</script>
@endpush
