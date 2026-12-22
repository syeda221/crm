@extends('layouts.app')
@section('title', $lead->name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h4 class="fw-bold mb-0">{{ $lead->name }}</h4>
            <span class="crm-pill text-white" style="background-color: {{ $lead->status->color }}">{{ $lead->status->name }}</span>
        </div>
        <span class="text-muted small">{{ $lead->company ?? 'Individual Lead' }} {{ $lead->city ? '• '.$lead->city : '' }}</span>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="tel:{{ $lead->phone }}" class="btn btn-success btn-sm px-3"><i class="bi bi-telephone me-1"></i> Call</a>
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->phone) }}" target="_blank" class="btn btn-success btn-sm px-3"><i class="bi bi-whatsapp me-1"></i> WhatsApp</a>
        @if($lead->email)
            <a href="mailto:{{ $lead->email }}" class="btn btn-light border btn-sm px-3"><i class="bi bi-envelope me-1"></i> Email</a>
        @endif
        <a href="{{ route('follow-ups.create', ['subject_type' => 'lead', 'subject_id' => $lead->id]) }}" class="btn btn-primary btn-sm px-3"><i class="bi bi-calendar-plus me-1"></i> Follow-up</a>
        @if(!$lead->customer)
            <form method="POST" action="{{ route('leads.convert', $lead) }}" class="d-inline">
                @csrf
                <button class="btn btn-warning btn-sm px-3 fw-semibold">Convert to Customer</button>
            </form>
        @else
            <a href="{{ route('customers.show', $lead->customer) }}" class="btn btn-outline-success btn-sm px-3">View Customer</a>
        @endif
        <a href="{{ route('leads.edit', $lead) }}" class="btn btn-light border btn-sm px-3">Edit</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="crm-card mb-3">
            <div class="crm-card-header">Lead Information</div>
            <div class="card-body p-3 small">
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Phone</span><span class="fw-semibold">{{ $lead->phone }}</span></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Email</span><span class="fw-semibold">{{ $lead->email ?? '-' }}</span></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Service</span><span class="fw-semibold">{{ $lead->service?->name ?? '-' }}</span></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Budget</span><span class="fw-semibold text-success">{{ $lead->estimated_budget ? 'Rs '.number_format($lead->estimated_budget, 0) : '-' }}</span></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted">Source</span><span class="fw-semibold">{{ $lead->source?->name ?? '-' }}</span></div>
                <div class="d-flex justify-content-between py-2"><span class="text-muted">Assigned To</span><span class="fw-semibold">{{ $lead->assignee?->name ?? 'Unassigned' }}</span></div>
                @if($lead->lost_reason)
                    <div class="mt-2 p-2 rounded bg-danger bg-opacity-10 text-danger"><strong>Lost Reason:</strong> {{ $lead->lost_reason }}</div>
                @endif
            </div>
        </div>

        <div class="crm-card">
            <div class="crm-card-header">Log Call / Activity</div>
            <div class="card-body p-3">
                <form method="POST" action="{{ route('leads.activities.store', $lead) }}">
                    @csrf
                    <div class="mb-2">
                        <select name="type" class="form-select" required>
                            <option value="call">Phone Call</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="email">Email</option>
                            <option value="meeting">Meeting</option>
                            <option value="note">Note</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="title" class="form-control" placeholder="Summary title..." required>
                    </div>
                    <div class="mb-3">
                        <textarea name="outcome" class="form-control" rows="2" placeholder="Outcome / notes..."></textarea>
                    </div>
                    <button class="btn btn-primary w-100">Log Activity</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="crm-card mb-3">
            <div class="crm-card-header">Notes &amp; Attachments</div>
            <div class="card-body p-3">
                <form method="POST" action="{{ route('leads.notes.store', $lead) }}" enctype="multipart/form-data" class="mb-3">
                    @csrf
                    <textarea name="note" class="form-control mb-2" rows="2" placeholder="Write a note..." required></textarea>
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <input type="file" name="attachment" class="form-control form-control-sm">
                        <button class="btn btn-primary btn-sm px-3 text-nowrap">Add Note</button>
                    </div>
                </form>
                @foreach($lead->notes as $note)
                    <div class="border-top pt-3 mt-3">
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span class="fw-semibold text-dark">{{ $note->user?->name ?? 'User' }}</span>
                            <span>{{ $note->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="mb-1 small">{{ $note->note }}</p>
                        @if($note->attachment_path)
                            <a href="{{ asset('storage/' . $note->attachment_path) }}" target="_blank" class="small text-decoration-none"><i class="bi bi-paperclip"></i> {{ $note->attachment_name }}</a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="crm-card">
            <div class="crm-card-header">Activity Timeline</div>
            <div class="list-group list-group-flush">
                @forelse($lead->activities as $act)
                    <div class="list-group-item py-3">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold small">{{ $act->title }}</span>
                            <small class="text-muted">{{ $act->created_at->format('M d, H:i') }}</small>
                        </div>
                        @if($act->description || $act->outcome)
                            <div class="small text-muted mt-1">{{ $act->description ?? $act->outcome }}</div>
                        @endif
                    </div>
                @empty
                    <div class="list-group-item text-muted text-center py-4 small">No activities recorded yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
