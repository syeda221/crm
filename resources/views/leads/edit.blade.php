@extends('layouts.app')
@section('title', 'Edit Lead')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card stat-card">
            <div class="card-header bg-white fw-bold">Edit Lead: {{ $lead->name }}</div>
            <div class="card-body">
                <form method="POST" action="{{ route('leads.update', $lead) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Lead Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $lead->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $lead->phone) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $lead->email) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company</label>
                            <input type="text" name="company" class="form-control" value="{{ old('company', $lead->company) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $lead->city) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Service Interest</label>
                            <select name="service_id" class="form-select">
                                <option value="">Select Service</option>
                                @foreach($services as $srv)
                                    <option value="{{ $srv->id }}" {{ old('service_id', $lead->service_id) == $srv->id ? 'selected' : '' }}>{{ $srv->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Estimated Budget</label>
                            <input type="number" step="0.01" name="estimated_budget" class="form-control" value="{{ old('estimated_budget', $lead->estimated_budget) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Lead Source</label>
                            <select name="lead_source_id" class="form-select">
                                <option value="">Select Source</option>
                                @foreach($sources as $src)
                                    <option value="{{ $src->id }}" {{ old('lead_source_id', $lead->lead_source_id) == $src->id ? 'selected' : '' }}>{{ $src->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status *</label>
                            <select name="lead_status_id" class="form-select" required>
                                @foreach($statuses as $st)
                                    <option value="{{ $st->id }}" {{ old('lead_status_id', $lead->lead_status_id) == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Assign To</label>
                            <select name="assigned_to" class="form-select">
                                <option value="">Unassigned</option>
                                @foreach($reps as $rep)
                                    <option value="{{ $rep->id }}" {{ old('assigned_to', $lead->assigned_to) == $rep->id ? 'selected' : '' }}>{{ $rep->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Lost Reason (required if Lost)</label>
                            <input type="text" name="lost_reason" class="form-control" value="{{ old('lost_reason', $lead->lost_reason) }}">
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Lead</button>
                        <a href="{{ route('leads.show', $lead) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
