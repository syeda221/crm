@extends('layouts.app')
@section('title', 'Dashboard - Simple Sales CRM')

@section('content')
@php
    $conversionRate = $stats['total_leads'] > 0
        ? round(($stats['converted_leads'] / $stats['total_leads']) * 100, 1)
        : 0;
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="page-title">Welcome back, {{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</h4>
        <div class="page-subtitle">{{ now()->format('l, F j, Y') }} &bull; Here's what's happening with your sales today</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('pipeline.index') }}" class="btn btn-light border btn-sm px-3 py-2 fw-semibold d-none d-md-inline-flex align-items-center gap-1">
            <i class="bi bi-kanban text-muted"></i> View Pipeline
        </a>
        <a href="{{ route('follow-ups.create') }}" class="btn btn-outline-primary btn-sm px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1">
            <i class="bi bi-calendar-plus"></i> Schedule Task
        </a>
        <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1">
            <i class="bi bi-plus-lg"></i> Add Lead
        </a>
    </div>
</div>

<!-- Enterprise KPI Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="kpi-icon kpi-blue"><i class="bi bi-people-fill"></i></span>
                <span class="crm-pill bg-primary bg-opacity-10 text-primary">{{ $stats['new_leads'] }} New</span>
            </div>
            <div class="text-muted small fw-medium mb-1">Total Leads</div>
            <div class="fs-2 fw-bold text-dark lh-1" style="letter-spacing:-0.02em;">{{ number_format($stats['total_leads']) }}</div>
            <div class="small text-muted mt-2">All captured leads</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="kpi-icon kpi-purple"><i class="bi bi-funnel-fill"></i></span>
                <span class="crm-pill bg-light text-secondary border">Open</span>
            </div>
            <div class="text-muted small fw-medium mb-1">Active Pipeline</div>
            <div class="fs-2 fw-bold text-dark lh-1" style="letter-spacing:-0.02em;">{{ number_format($stats['active_leads']) }}</div>
            <div class="small text-muted mt-2">Deals in progress</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="kpi-icon kpi-green"><i class="bi bi-trophy-fill"></i></span>
                <span class="crm-pill bg-success bg-opacity-10 text-success">{{ $conversionRate }}% Conv.</span>
            </div>
            <div class="text-muted small fw-medium mb-1">Converted Leads</div>
            <div class="fs-2 fw-bold text-dark lh-1" style="letter-spacing:-0.02em;">{{ number_format($stats['converted_leads']) }}</div>
            <div class="small text-danger mt-2"><i class="bi bi-x-circle me-1"></i>{{ $stats['lost_leads'] }} Lost</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="kpi-icon kpi-amber"><i class="bi bi-clock-fill"></i></span>
                @if($stats['overdue_followups'] > 0)
                    <span class="crm-pill bg-danger bg-opacity-10 text-danger">{{ $stats['overdue_followups'] }} Overdue</span>
                @else
                    <span class="crm-pill bg-success bg-opacity-10 text-success">On Track</span>
                @endif
            </div>
            <div class="text-muted small fw-medium mb-1">Today's Follow-ups</div>
            <div class="fs-2 fw-bold text-dark lh-1" style="letter-spacing:-0.02em;">{{ number_format($stats['todays_followups']) }}</div>
            <div class="small text-muted mt-2">Scheduled for today</div>
        </div>
    </div>
</div>

<!-- Analytics Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-8">
        <div class="crm-card p-3 p-md-4 h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Lead &amp; Task Performance</h6>
                    <span class="text-muted small">Daily new leads vs completed follow-ups</span>
                </div>
                <span class="crm-pill bg-light text-dark border"><i class="bi bi-calendar-week"></i> Last 7 Days</span>
            </div>
            <div style="height: 255px;">
                <canvas id="activityBarChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="crm-card p-3 p-md-4 h-100 d-flex flex-column">
            <div class="mb-3">
                <h6 class="fw-bold mb-0 text-dark">Leads by Source</h6>
                <span class="text-muted small">Channel acquisition breakdown</span>
            </div>
            <div class="flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 220px;">
                <div style="position:relative; width:100%; height:220px;">
                    <canvas id="sourceDonutChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Actionable Panels -->
<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="crm-card mb-3 overflow-hidden">
            <div class="crm-card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-check text-primary me-2"></i>Today's Follow-ups</span>
                <a href="{{ route('follow-ups.index', ['tab' => 'today']) }}" class="btn btn-sm btn-light border">View All</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($todaysTasks as $task)
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-2 py-3 px-3">
                        <div class="min-w-0">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="crm-pill bg-primary bg-opacity-10 text-primary" style="font-size:0.68rem;">{{ $task->type }}</span>
                                <span class="fw-semibold small text-dark text-truncate">{{ $task->title }}</span>
                            </div>
                            <div class="small text-muted">
                                <i class="bi bi-clock me-1"></i>{{ $task->scheduled_at->format('H:i') }}
                                &bull; {{ $task->subject?->name ?? $task->subject?->primary_contact_name ?? 'Record' }}
                            </div>
                        </div>
                        <form method="POST" action="{{ route('follow-ups.complete', $task) }}" class="flex-shrink-0">
                            @csrf
                            <button class="btn btn-sm btn-outline-success" title="Mark completed"><i class="bi bi-check-lg"></i></button>
                        </form>
                    </div>
                @empty
                    <div class="empty-state py-4">
                        <i class="bi bi-check2-circle"></i>
                        <div class="small">All clear! No pending follow-ups for today.</div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="crm-card overflow-hidden">
            <div class="crm-card-header d-flex justify-content-between align-items-center">
                <span class="text-danger"><i class="bi bi-exclamation-triangle me-2"></i>Overdue Follow-ups</span>
                <a href="{{ route('follow-ups.index', ['tab' => 'overdue']) }}" class="btn btn-sm btn-light border">View All</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($overdueTasks as $task)
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-2 py-3 px-3" style="background:#fffafa;">
                        <div class="min-w-0">
                            <div class="fw-semibold small text-danger text-truncate">{{ $task->title }}</div>
                            <div class="small text-muted mt-1">
                                Due {{ $task->scheduled_at->diffForHumans() }}
                                &bull; {{ $task->subject?->name ?? $task->subject?->primary_contact_name ?? 'Record' }}
                            </div>
                        </div>
                        <form method="POST" action="{{ route('follow-ups.complete', $task) }}" class="flex-shrink-0">
                            @csrf
                            <button class="btn btn-sm btn-success" title="Mark completed"><i class="bi bi-check-lg"></i></button>
                        </form>
                    </div>
                @empty
                    <div class="empty-state py-4">
                        <i class="bi bi-shield-check text-success"></i>
                        <div class="small">No overdue tasks. Great execution!</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="crm-card mb-3">
            <div class="crm-card-header"><i class="bi bi-lightning-charge text-primary me-2"></i>Quick Actions</div>
            <div class="card-body p-3">
                <div class="row g-2">
                    <div class="col-6 col-sm-4">
                        <a href="{{ route('leads.create') }}" class="d-block text-decoration-none p-3 rounded-3 border bg-light bg-opacity-50 text-center h-100">
                            <span class="kpi-icon kpi-blue mx-auto mb-2" style="width:36px;height:36px;font-size:1rem;"><i class="bi bi-person-plus-fill"></i></span>
                            <div class="fw-semibold small text-dark">Add Lead</div>
                        </a>
                    </div>
                    <div class="col-6 col-sm-4">
                        <a href="{{ route('follow-ups.create') }}" class="d-block text-decoration-none p-3 rounded-3 border bg-light bg-opacity-50 text-center h-100">
                            <span class="kpi-icon kpi-green mx-auto mb-2" style="width:36px;height:36px;font-size:1rem;"><i class="bi bi-calendar-plus-fill"></i></span>
                            <div class="fw-semibold small text-dark">New Task</div>
                        </a>
                    </div>
                    <div class="col-12 col-sm-4">
                        <a href="{{ route('reports.index') }}" class="d-block text-decoration-none p-3 rounded-3 border bg-light bg-opacity-50 text-center h-100">
                            <span class="kpi-icon kpi-purple mx-auto mb-2" style="width:36px;height:36px;font-size:1rem;"><i class="bi bi-bar-chart-fill"></i></span>
                            <div class="fw-semibold small text-dark">Reports</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="crm-card overflow-hidden">
            <div class="crm-card-header"><i class="bi bi-clock-history text-secondary me-2"></i>Recent Activities</div>
            <div class="list-group list-group-flush">
                @forelse($recentActivities as $act)
                    <div class="list-group-item py-3 px-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="d-flex gap-2 min-w-0">
                                <span class="rounded-circle bg-primary flex-shrink-0 mt-1" style="width:8px;height:8px;"></span>
                                <div class="min-w-0">
                                    <div class="fw-semibold small text-dark text-truncate">{{ $act->title }}</div>
                                    <div class="small text-muted">{{ $act->user?->name ?? 'System' }}{{ $act->description ? ' • ' . $act->description : '' }}</div>
                                </div>
                            </div>
                            <small class="text-muted flex-shrink-0" style="font-size:0.72rem;">{{ $act->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                @empty
                    <div class="empty-state py-4">
                        <i class="bi bi-activity"></i>
                        <div class="small">No recent activities yet.</div>
                    </div>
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
                        hoverBackgroundColor: '#1d4ed8',
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.65
                    },
                    {
                        label: 'Completed Tasks',
                        data: @json($chartFollowUps),
                        backgroundColor: '#10b981',
                        hoverBackgroundColor: '#059669',
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.65
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: { usePointStyle: true, boxWidth: 8, font: { family: 'Inter', size: 12 } }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, color: '#64748b', font: { family: 'Inter', size: 11 } },
                        grid: { color: '#f1f5f9' },
                        border: { display: false }
                    },
                    x: {
                        ticks: { color: '#64748b', font: { family: 'Inter', size: 11 } },
                        grid: { display: false },
                        border: { display: false }
                    }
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
                    backgroundColor: ['#2563eb', '#10b981', '#f59e0b', '#7c3aed', '#ef4444', '#06b6d4'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 8, usePointStyle: true, padding: 14, font: { family: 'Inter', size: 12 } }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8
                    }
                }
            }
        });
    }
});
</script>
@endpush
