@extends('layouts.app')
@section('title', 'Sales Pipeline')

@push('styles')
<style>
    .pipeline-board {
        display: flex;
        gap: 16px;
        overflow-x: auto;
        padding: 4px 2px 18px;
        align-items: flex-start;
        scroll-snap-type: x proximity;
        -webkit-overflow-scrolling: touch;
    }
    .pipeline-board::-webkit-scrollbar {
        height: 8px;
    }
    .pipeline-board::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 999px;
    }
    .pipeline-board::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .pipeline-board::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    .pipeline-col {
        flex: 0 0 296px;
        width: 296px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-height: 420px;
        max-height: calc(100vh - 250px);
        scroll-snap-align: start;
    }
    .pipeline-col-accent {
        height: 4px;
        width: 100%;
    }
    .pipeline-col-header {
        background: #ffffff;
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
    }
    .pipeline-col-body {
        padding: 12px;
        overflow-y: auto;
        flex: 1 1 auto;
    }
    .pipeline-col-body::-webkit-scrollbar {
        width: 5px;
    }
    .pipeline-col-body::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }
    .deal-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 13px;
        margin-bottom: 10px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
    }
    .deal-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
    }
    .deal-card:last-child {
        margin-bottom: 0;
    }
    .deal-avatar {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        font-size: 0.7rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #dbeafe;
    }
    .deal-action-btn {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        text-decoration: none;
        font-size: 0.8rem;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .deal-action-btn:hover {
        background: #ecfdf5;
        color: #059669;
        border-color: #a7f3d0;
    }
    .deal-stage-select {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 4px 28px 4px 8px;
        border-radius: 8px;
        background-color: #f8fafc;
        border-color: #e2e8f0;
        color: #334155;
        cursor: pointer;
    }
    .pipeline-empty {
        border: 1.5px dashed #cbd5e1;
        border-radius: 12px;
        padding: 28px 14px;
        text-align: center;
        color: #94a3b8;
        font-size: 0.8rem;
        background: rgba(255, 255, 255, 0.45);
    }
    .pipeline-stat-pill {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .pipeline-stat-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }
    @media (max-width: 576px) {
        .pipeline-col {
            flex: 0 0 85vw;
            width: 85vw;
            max-height: none;
        }
    }
</style>
@endpush

@section('content')
@php
    $allLeads = $leads->flatten();
    $totalDeals = $allLeads->count();
    $totalValue = $allLeads->sum('estimated_budget');
    $wonStatusIds = $statuses->where('is_won', true)->pluck('id');
    $wonLeads = $allLeads->whereIn('lead_status_id', $wonStatusIds);
    $wonValue = $wonLeads->sum('estimated_budget');
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <h4 class="fw-bold mb-0">Sales Pipeline</h4>
        <span class="text-muted small">Track deals across stages and update progress in one click</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('leads.index') }}" class="btn btn-light border btn-sm px-3 py-2 fw-semibold">
            <i class="bi bi-list-ul me-1"></i> List View
        </a>
        <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Add Lead
        </a>
    </div>
</div>

<div class="row g-2 mb-3">
    <div class="col-6 col-lg-3">
        <div class="pipeline-stat-pill">
            <span class="pipeline-stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-kanban"></i></span>
            <div>
                <div class="text-muted" style="font-size:0.72rem;">Total Deals</div>
                <div class="fw-bold fs-6 lh-1">{{ $totalDeals }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pipeline-stat-pill">
            <span class="pipeline-stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-cash-stack"></i></span>
            <div>
                <div class="text-muted" style="font-size:0.72rem;">Pipeline Value</div>
                <div class="fw-bold fs-6 lh-1">${{ number_format($totalValue, 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pipeline-stat-pill">
            <span class="pipeline-stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-trophy"></i></span>
            <div>
                <div class="text-muted" style="font-size:0.72rem;">Won Deals</div>
                <div class="fw-bold fs-6 lh-1 text-success">{{ $wonLeads->count() }} <span class="text-muted fw-normal small">(${{ number_format($wonValue, 0) }})</span></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pipeline-stat-pill">
            <span class="pipeline-stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-layers"></i></span>
            <div>
                <div class="text-muted" style="font-size:0.72rem;">Stages</div>
                <div class="fw-bold fs-6 lh-1">{{ $statuses->count() }}</div>
            </div>
        </div>
    </div>
</div>

<div class="pipeline-board">
    @foreach($statuses as $status)
        @php
            $stageLeads = $leads->get($status->id, collect());
            $stageValue = $stageLeads->sum('estimated_budget');
        @endphp
        <div class="pipeline-col">
            <div class="pipeline-col-accent" style="background-color: {{ $status->color }};"></div>
            <div class="pipeline-col-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <span class="rounded-circle flex-shrink-0" style="width:9px;height:9px;background-color:{{ $status->color }};"></span>
                        <span class="fw-bold small text-dark text-truncate">{{ $status->name }}</span>
                    </div>
                    <span class="badge rounded-pill" style="background-color: #f1f5f9; color: #334155; font-size:0.72rem;">
                        {{ $stageLeads->count() }}
                    </span>
                </div>
                <div class="small text-muted mt-1" style="font-size:0.74rem;">
                    @if($stageValue > 0)
                        <i class="bi bi-currency-dollar"></i>{{ number_format($stageValue, 0) }} total value
                    @else
                        No estimated value
                    @endif
                </div>
            </div>

            <div class="pipeline-col-body">
                @forelse($stageLeads as $lead)
                    <div class="deal-card">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <a href="{{ route('leads.show', $lead) }}" class="fw-semibold text-dark text-decoration-none lh-sm" style="font-size:0.88rem;">
                                {{ $lead->name }}
                            </a>
                            @if($lead->is_inactive)
                                <span class="badge bg-warning bg-opacity-25 text-dark flex-shrink-0" style="font-size:0.62rem;">Inactive</span>
                            @endif
                        </div>

                        <div class="text-muted mb-2 text-truncate" style="font-size:0.76rem;">
                            <i class="bi bi-building me-1"></i>{{ $lead->company ?: ($lead->city ?: $lead->phone) }}
                        </div>

                        <div class="d-flex flex-wrap gap-1 mb-2">
                            @if($lead->source)
                                <span class="crm-pill bg-light text-secondary border" style="font-size:0.68rem;padding:2px 8px;">
                                    {{ $lead->source->name }}
                                </span>
                            @endif
                            @if($lead->service)
                                <span class="crm-pill bg-primary bg-opacity-10 text-primary" style="font-size:0.68rem;padding:2px 8px;">
                                    {{ $lead->service->name }}
                                </span>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between align-items-center py-2 border-top border-bottom mb-2" style="border-color:#f1f5f9 !important;">
                            <div class="fw-bold text-success" style="font-size:0.86rem;">
                                {{ $lead->estimated_budget ? '$'.number_format($lead->estimated_budget, 0) : '—' }}
                            </div>
                            <div class="d-flex align-items-center gap-1" title="{{ $lead->assignee?->name ?? 'Unassigned' }}">
                                @if($lead->assignee)
                                    <span class="deal-avatar">{{ strtoupper(substr($lead->assignee->name, 0, 1)) }}</span>
                                    <span class="text-muted" style="font-size:0.72rem;">{{ \Illuminate\Support\Str::words($lead->assignee->name, 1, '') }}</span>
                                @else
                                    <span class="text-muted" style="font-size:0.72rem;">Unassigned</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex gap-1 flex-shrink-0">
                                <a href="tel:{{ $lead->phone }}" class="deal-action-btn" title="Call {{ $lead->phone }}">
                                    <i class="bi bi-telephone"></i>
                                </a>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->phone) }}" target="_blank" class="deal-action-btn" title="WhatsApp">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                            </div>

                            <form method="POST" action="{{ route('pipeline.move', $lead) }}" class="flex-grow-1">
                                @csrf
                                @method('PATCH')
                                <select name="lead_status_id" class="form-select form-select-sm deal-stage-select" aria-label="Move stage" onchange="if(this.options[this.selectedIndex].dataset.lost==='1'){ let r=prompt('Enter lost reason:'); if(!r){this.value='{{ $lead->lead_status_id }}'; return;} let inp=document.createElement('input'); inp.type='hidden'; inp.name='lost_reason'; inp.value=r; this.form.appendChild(inp); } this.form.submit();">
                                    @foreach($statuses as $st)
                                        <option value="{{ $st->id }}" data-lost="{{ $st->is_lost ? '1' : '0' }}" {{ $lead->lead_status_id == $st->id ? 'selected' : '' }}>
                                            {{ $st->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="pipeline-empty">
                        <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                        No deals in {{ $status->name }}
                    </div>
                @endforelse
            </div>
        </div>
    @endforeach
</div>
@endsection
