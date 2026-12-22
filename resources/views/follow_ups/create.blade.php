@extends('layouts.app')
@section('title', 'Schedule Follow-up')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="card stat-card">
            <div class="card-header bg-white fw-bold">Schedule Follow-up</div>
            <div class="card-body">
                <form method="POST" action="{{ route('follow-ups.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Related To *</label>
                            <select name="subject_type" id="subject_type" class="form-select" required onchange="toggleSubjects()">
                                <option value="lead" {{ ($request->subject_type ?? 'lead') === 'lead' ? 'selected' : '' }}>Lead</option>
                                <option value="customer" {{ ($request->subject_type ?? '') === 'customer' ? 'selected' : '' }}>Customer</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Select Record *</label>
                            <select name="subject_id" id="subject_id" class="form-select" required>
                                @foreach($leads as $l)
                                    <option value="{{ $l->id }}" data-type="lead" {{ $request->subject_id == $l->id ? 'selected' : '' }}>Lead: {{ $l->name }}</option>
                                @endforeach
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" data-type="customer" {{ $request->subject_id == $c->id ? 'selected' : '' }}>Customer: {{ $c->company_name ?: $c->primary_contact_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Task Type *</label>
                            <select name="type" class="form-select" required>
                                @foreach(['Call', 'WhatsApp', 'Email', 'Meeting', 'Visit', 'Custom'] as $t)
                                    <option value="{{ $t }}">{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Assign To</label>
                            <select name="user_id" class="form-select">
                                @foreach($reps as $rep)
                                    <option value="{{ $rep->id }}" {{ auth()->id() == $rep->id ? 'selected' : '' }}>{{ $rep->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Title *</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Call to discuss proposal" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date &amp; Time *</label>
                            <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ now()->addHour()->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Reminder (minutes before) *</label>
                            <input type="number" name="reminder_minutes_before" class="form-control" value="{{ $defaultReminder }}" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-2">
                                <input type="checkbox" name="is_recurring" value="1" class="form-check-input" id="is_recurring">
                                <label class="form-check-label" for="is_recurring">Recurring follow-up</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <select name="recurrence_pattern" class="form-select">
                                <option value="daily">Daily</option>
                                <option value="weekly" selected>Weekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Schedule</button>
                        <a href="{{ route('follow-ups.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
