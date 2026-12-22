@extends('layouts.app')
@section('title', 'Dashboard - Simple Sales CRM')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <span class="text-muted small">Overview of your leads, follow-ups &amp; pipeline</span>
    </div>
    <div class="d-flex gap-2 d-sm-none">
        <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm rounded-3">+ Lead</a>
        <a href="{{ route('follow-ups.create') }}" class="btn btn-outline-primary btn-sm rounded-3">+ Task</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card stat-card kpi-blue p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-medium">Total Leads</span>
                <span class="badge bg-white text-primary border">All Time</span>
            </div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['total_leads'] }}</div>
            <div class="small text-primary mt-1"><i class="bi bi-stars"></i> {{ $stats['new_leads'] }} New leads</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card kpi-purple p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-medium">Active Pipeline</span>
                <span class="badge bg-white text-secondary border">In Progress</span>
            </div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['active_leads'] }}</div>
            <div class="small text-muted mt-1">Open opportunities</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card kpi-green p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-medium">Converted (Won)</span>
                <span class="badge bg-white text-success border">Won</span>
            </div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['converted_leads'] }}</div>
            <div class="small text-danger mt-1">{{ $stats['lost_leads'] }} Lost</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card kpi-amber p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-medium">Today's Tasks</span>
                <span class="badge bg-white text-warning border">Today</span>
            </div>
            <div class="fs-2 fw-bold text-dark">{{ $stats['todays_followups'] }}</div>
            <div class="small text-danger fw-semibold mt-1">{{ $stats['overdue_followups'] }} Overdue</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-8">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Leads &amp; Completed Follow-ups</h6>
                <span class="badge bg-light text-dark border">Last 7 Days</span>
            </div>
            <div style="height: 240px;">
                <canvas id="activityBarChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card stat-card p-3 h-100">
            <h6 class="fw-bold mb-3">Leads by Source</h6>
            <div style="height: 200px;" class="d-flex justify-content-center">
                <canvas id="sourceDonutChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card stat-card mb-3">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold"><i class="bi bi-calendar-check text-primary me-1"></i> Today's Follow-ups</span>
                <a href="{{ route('follow-ups.index', ['tab' => 'today']) }}" class="btn btn-sm btn-light">View all</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($todaysTasks as $task)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <div>
                            <div class="fw-semibold small">{{ $task->title }}</div>
                            <small class="text-muted">{{ $task->type }} &bull; {{ $task->scheduled_at->format('H:i') }} &bull; {{ $task->subject?->name ?? $task->subject?->primary_contact_name }}</small>
                        </div>
                        <form method="POST" action="{{ route('follow-ups.complete', $task) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-success rounded-3"><i class="bi bi-check-lg"></i></button>
                        </form>
                    </div>
                @empty
                    <div class="list-group-item text-muted text-center py-4 small">No follow-ups scheduled for today.</div>
                @endforelse
            </div>
        </div>

        <div class="card stat-card">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold text-danger"><i class="bi bi-exclamation-triangle me-1"></i> Overdue Follow-ups</span>
                <a href="{{ route('follow-ups.index', ['tab' => 'overdue']) }}" class="btn btn-sm btn-light">View all</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($overdueTasks as $task)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <div>
                            <div class="fw-semibold small text-danger">{{ $task->title }}</div>
                            <small class="text-muted">Due {{ $task->scheduled_at->diffForHumans() }} &bull; {{ $task->subject?->name ?? $task->subject?->primary_contact_name }}</small>
                        </div>
                        <form method="POST" action="{{ route('follow-ups.complete', $task) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-success rounded-3"><i class="bi bi-check-lg"></i></button>
                        </form>
                    </div>
                @empty
                    <div class="list-group-item text-muted text-center py-4 small">No overdue tasks. Great job!</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card stat-card mb-3">
            <div class="card-header bg-white border-bottom fw-bold py-3"><i class="bi bi-lightning-charge text-primary me-1"></i> Quick Actions</div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('leads.create') }}" class="btn btn-light border w-100 text-start p-3 rounded-3">
                            <i class="bi bi-person-plus-fill text-primary fs-5 d-block mb-1"></i>
                            <span class="fw-semibold small d-block">Add New Lead</span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('follow-ups.create') }}" class="btn btn-light border w-100 text-start p-3 rounded-3">
                            <i class="bi bi-calendar-plus-fill text-success fs-5 d-block mb-1"></i>
                            <span class="fw-semibold small d-block">Schedule Follow-up</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card stat-card">
            <div class="card-header bg-white border-bottom fw-bold py-3"><i class="bi bi-clock-history text-secondary me-1"></i> Recent Activities</div>
            <div class="list-group list-group-flush">
                @forelse($recentActivities as $act)
                    <div class="list-group-item py-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold small">{{ $act->title }}</span>
                            <small class="text-muted">{{ $act->created_at->diffForHumans() }}</small>
                        </div>
                        <small class="text-muted">{{ $act->user?->name ?? 'System' }} &bull; {{ $act->description }}</small>
                    </div>
                @empty
                    <div class="list-group-item text-muted text-center py-4 small">No recent activities.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const barCtx = document.getElementById('activityBarChart');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    {
                        label: 'New Leads',
                        data: @json($chartLeads),
                        backgroundColor: '#2563eb',
                        borderRadius: 6,
                        barPercentage: 0.55
                    },
                    {
                        label: 'Completed Tasks',
                        data: @json($chartFollowUps),
                        backgroundColor: '#10b981',
                        borderRadius: 6,
                        barPercentage: 0.55
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', align: 'end' } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    const donutCtx = document.getElementById('sourceDonutChart');
    if (donutCtx) {
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: @json($sourceBreakdown->pluck('name')),
                datasets: [{
                    data: @json($sourceBreakdown->pluck('leads_count')),
                    backgroundColor: ['#2563eb', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } } }
            }
        });
    }
});
</script>
@endpush
