@extends('layouts.app')
@section('title', 'Reports')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Sales Reports</h4>
        <span class="text-muted small">Analytics, conversion rates, and team performance</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.export-csv') }}" class="btn btn-success btn-sm px-3 py-2 fw-semibold"><i class="bi bi-file-earmark-excel me-1"></i> Export CSV</a>
        <button onclick="window.print()" class="btn btn-light border btn-sm px-3 py-2 fw-semibold"><i class="bi bi-printer me-1"></i> Print / PDF</button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="crm-card kpi-blue p-3"><div class="small text-muted">Total Leads</div><div class="fs-2 fw-bold">{{ $totalLeads }}</div></div></div>
    <div class="col-6 col-md-3"><div class="crm-card kpi-green p-3"><div class="small text-muted">Won Deals</div><div class="fs-2 fw-bold text-success">{{ $wonLeads }}</div></div></div>
    <div class="col-6 col-md-3"><div class="crm-card kpi-amber p-3"><div class="small text-muted">Lost Deals</div><div class="fs-2 fw-bold text-danger">{{ $lostLeads }}</div></div></div>
    <div class="col-6 col-md-3"><div class="crm-card kpi-purple p-3"><div class="small text-muted">Conversion Rate</div><div class="fs-2 fw-bold text-primary">{{ $conversionRate }}%</div></div></div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="crm-card overflow-hidden">
            <div class="crm-card-header">Sales Performance by Rep</div>
            <div class="table-responsive">
                <table class="table crm-table mb-0">
                    <thead><tr><th>Rep</th><th>Leads</th><th>Won</th><th>Conv %</th><th>Done Tasks</th><th>Overdue</th></tr></thead>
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
            <div class="crm-card-header">Lead Source Report</div>
            <div class="table-responsive">
                <table class="table crm-table mb-0">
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
