@extends('layouts.app')
@section('title', 'Sales Pipeline')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Sales Pipeline</h4>
        <span class="text-muted small">Track deals across stages and update progress</span>
    </div>
    <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold"><i class="bi bi-plus-lg me-1"></i> Add Lead</a>
</div>

<div class="d-flex gap-3 overflow-auto pb-3">
    @foreach($statuses as $status)
        @php $stageLeads = $leads->get($status->id, collect()); @endphp
        <div class="kanban-col flex-shrink-0">
            <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background-color:{{ $status->color }};"></span>
                    <span class="fw-bold small text-dark">{{ $status->name }}</span>
                </div>
                <span class="badge bg-white text-dark border rounded-pill">{{ $stageLeads->count() }}</span>
            </div>
            @forelse($stageLeads as $lead)
                <div class="crm-card p-3 mb-2">
                    <a href="{{ route('leads.show', $lead) }}" class="fw-semibold text-dark text-decoration-none d-block mb-1">{{ $lead->name }}</a>
                    <div class="small text-muted mb-2">{{ $lead->company ?? $lead->phone }}</div>
                    @if($lead->estimated_budget)
                        <div class="small fw-bold text-success mb-2">${{ number_format($lead->estimated_budget, 0) }}</div>
                    @endif
                    <form method="POST" action="{{ route('pipeline.move', $lead) }}">
                        @csrf
                        @method('PATCH')
                        <select name="lead_status_id" class="form-select form-select-sm" onchange="if(this.options[this.selectedIndex].dataset.lost==='1'){ let r=prompt('Enter lost reason:'); if(!r){this.value='{{ $lead->lead_status_id }}'; return;} let inp=document.createElement('input'); inp.type='hidden'; inp.name='lost_reason'; inp.value=r; this.form.appendChild(inp); } this.form.submit();">
                            @foreach($statuses as $st)
                                <option value="{{ $st->id }}" data-lost="{{ $st->is_lost ? '1' : '0' }}" {{ $lead->lead_status_id == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @empty
                <div class="text-center text-muted small py-4">No leads</div>
            @endforelse
        </div>
    @endforeach
</div>
@endsection
