@extends('layouts.app')
@section('title', 'Leads')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Leads</h4>
        <span class="text-muted small">Track, filter, and manage your sales leads</span>
    </div>
    <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold"><i class="bi bi-plus-lg me-1"></i> Add Lead</a>
</div>

<form method="GET" class="crm-card p-3 mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-12 col-md-4">
            <div class="position-relative">
                <i class="bi bi-search position-absolute text-muted" style="left:12px;top:9px;font-size:0.85rem;"></i>
                <input type="text" name="search" class="form-control ps-5" placeholder="Search name, phone, email, company..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-6 col-md-2">
            <select name="status_id" class="form-select">
                <option value="">All Statuses</option>
                @foreach($statuses as $st)
                    <option value="{{ $st->id }}" {{ request('status_id') == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <select name="source_id" class="form-select">
                <option value="">All Sources</option>
                @foreach($sources as $src)
                    <option value="{{ $src->id }}" {{ request('source_id') == $src->id ? 'selected' : '' }}>{{ $src->name }}</option>
                @endforeach
            </select>
        </div>
        @if(auth()->user()->isAdmin())
        <div class="col-6 col-md-2">
            <select name="assigned_to" class="form-select">
                <option value="">All Reps</option>
                @foreach($reps as $rep)
                    <option value="{{ $rep->id }}" {{ request('assigned_to') == $rep->id ? 'selected' : '' }}>{{ $rep->name }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <div class="col-6 col-md-2 d-flex gap-2">
            <button class="btn btn-primary w-100" type="submit">Filter</button>
            <a href="{{ route('leads.index') }}" class="btn btn-light border">Reset</a>
        </div>
    </div>
</form>

<div class="crm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table crm-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Lead</th>
                    <th>Contact</th>
                    <th>Service / Budget</th>
                    <th>Status</th>
                    <th>Source</th>
                    <th>Assigned To</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                <tr>
                    <td>
                        <a href="{{ route('leads.show', $lead) }}" class="fw-semibold text-dark text-decoration-none">{{ $lead->name }}</a>
                        @if($lead->is_inactive)
                            <span class="crm-pill bg-warning bg-opacity-25 text-dark ms-1">Inactive</span>
                        @endif
                        <div class="small text-muted">{{ $lead->company }} {{ $lead->city ? '• '.$lead->city : '' }}</div>
                    </td>
                    <td>
                        <div class="fw-medium">{{ $lead->phone }}</div>
                        <small class="text-muted">{{ $lead->email }}</small>
                    </td>
                    <td>
                        <div>{{ $lead->service?->name ?? '-' }}</div>
                        <small class="text-success fw-semibold">{{ $lead->estimated_budget ? 'Rs '.number_format($lead->estimated_budget, 0) : '-' }}</small>
                    </td>
                    <td>
                        <span class="crm-pill text-white" style="background-color: {{ $lead->status->color }}">{{ $lead->status->name }}</span>
                    </td>
                    <td><span class="crm-pill bg-light text-dark border">{{ $lead->source?->name ?? '-' }}</span></td>
                    <td class="text-muted">{{ $lead->assignee?->name ?? 'Unassigned' }}</td>
                    <td class="text-end text-nowrap">
                        <a href="tel:{{ $lead->phone }}" class="btn btn-sm btn-light border text-success" title="Call"><i class="bi bi-telephone"></i></a>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->phone) }}" target="_blank" class="btn btn-sm btn-light border text-success" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="{{ route('leads.show', $lead) }}" class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        No leads found matching your criteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $leads->links() }}</div>
@endsection
