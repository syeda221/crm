@extends('layouts.app')
@section('title', 'Reports')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="page-title">Sales Reports</h4>
        <div class="page-subtitle">Analytics, conversion rates, and team performance</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.export-csv') }}" class="btn btn-success btn-sm px-3 py-2 fw-semibold"><i class="bi bi-file-earmark-excel me-1"></i> Export CSV</a>
        <button onclick="window.print()" class="btn btn-light border btn-sm px-3 py-2 fw-semibold"><i class="bi bi-printer me-1"></i> Print / PDF</button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <span class="kpi-icon kpi-blue mb-2"><i class="bi bi-people-fill"></i></span>
            <div class="small text-muted fw-medium">Total Leads</div>
            <div class="fs-2 fw-bold text-dark lh-1 mt-1">{{ $totalLeads }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <span class="kpi-icon kpi-green mb-2"><i class="bi bi-trophy-fill"></i></span>
            <div class="small text-muted fw-medium">Won Deals</div>
            <div class="fs-2 fw-bold text-success lh-1 mt-1">{{ $wonLeads }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <span class="kpi-icon kpi-amber mb-2"><i class="bi bi-x-circle-fill"></i></span>
            <div class="small text-muted fw-medium">Lost Deals</div>
            <div class="fs-2 fw-bold text-danger lh-1 mt-1">{{ $lostLeads }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="kpi-card">
            <span class="kpi-icon kpi-purple mb-2"><i class="bi bi-graph-up-arrow"></i></span>
            <div class="small text-muted fw-medium">Conversion Rate</div>
            <div class="fs-2 fw-bold text-primary lh-1 mt-1">{{ $conversionRate }}%</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="crm-card overflow-hidden">
            <div class="crm-card-header">Sales Performance by Rep</div>
            <div class="table-responsive">
                <table class="table crm-table">
                    <thead><tr><th>Representative</th><th>Leads</th><th>Won</th><th>Conv %</th><th>Done Tasks</th><th>Overdue</th></tr></thead>
                    <tbody>
                        @foreach($repPerformance as $r)
                        <tr>
                            <td class="fw-semibold">{{ $r['name'] }}</td>
                            <td>{{ $r['assigned'] }}</td>
                            <td class="text-success fw-semibold">{{ $r['won'] }}</td>
                            <td><span class="crm-pill bg-primary bg-opacity-10 text-primary">{{ $r['conversion'] }}%</span></td>
                            <td>{{ $r['completed_tasks'] }}</td>
                            <td class="text-danger fw-semibold">{{ $r['overdue_tasks'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="crm-card overflow-hidden">
            <div class="crm-card-header">Lead Source Breakdown</div>
            <div class="table-responsive">
                <table class="table crm-table">
                    <thead><tr><th>Source</th><th class="text-end">Total Leads</th></tr></thead>
                    <tbody>
                        @foreach($sourceReport as $s)
                        <tr>
                            <td><span class="crm-pill bg-light text-dark border">{{ $s->name }}</span></td>
                            <td class="text-end fw-bold">{{ $s->leads_count }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
