@extends('layouts.app')
@section('title', 'Follow-ups')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Follow-up Tasks</h4>
        <span class="text-muted small">Stay on top of calls, meetings, and reminders</span>
    </div>
    <a href="{{ route('follow-ups.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold"><i class="bi bi-plus-lg me-1"></i> Schedule Task</a>
</div>

<div class="crm-card p-2 mb-4 d-inline-flex flex-wrap gap-1">
    <a class="btn btn-sm {{ $tab === 'today' ? 'btn-primary' : 'btn-light' }}" href="{{ route('follow-ups.index', ['tab' => 'today']) }}">Today ({{ $counts['today'] }})</a>
    <a class="btn btn-sm {{ $tab === 'upcoming' ? 'btn-primary' : 'btn-light' }}" href="{{ route('follow-ups.index', ['tab' => 'upcoming']) }}">Upcoming ({{ $counts['upcoming'] }})</a>
    <a class="btn btn-sm {{ $tab === 'overdue' ? 'btn-danger' : 'btn-light text-danger' }}" href="{{ route('follow-ups.index', ['tab' => 'overdue']) }}">Overdue ({{ $counts['overdue'] }})</a>
    <a class="btn btn-sm {{ $tab === 'completed' ? 'btn-success' : 'btn-light' }}" href="{{ route('follow-ups.index', ['tab' => 'completed']) }}">Completed ({{ $counts['completed'] }})</a>
</div>

<div class="crm-card overflow-hidden">
    <div class="list-group list-group-flush">
        @forelse($followUps as $task)
            <div class="list-group-item py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="crm-pill bg-primary bg-opacity-10 text-primary">{{ $task->type }}</span>
                            <span class="fw-semibold">{{ $task->title }}</span>
                            @if($task->is_recurring)<span class="crm-pill bg-light text-dark border">{{ ucfirst($task->recurrence_pattern) }}</span>@endif
                        </div>
                        <div class="small text-muted">
                            <i class="bi bi-clock me-1"></i>{{ $task->scheduled_at->format('M d, Y H:i') }} &bull;
                            {{ $task->subject?->name ?? $task->subject?->primary_contact_name ?? 'N/A' }} &bull;
                            {{ $task->user?->name }}
                        </div>
                        @if($task->outcome)
                            <div class="small text-success mt-1 fw-medium">Outcome: {{ $task->outcome }}</div>
                        @endif
                    </div>
                    @if($task->status === 'pending')
                    <div class="d-flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('follow-ups.snooze', $task) }}">
                            @csrf
                            <input type="hidden" name="minutes" value="60">
                            <button class="btn btn-sm btn-light border">Snooze 1h</button>
                        </form>
                        <form method="POST" action="{{ route('follow-ups.complete', $task) }}" class="d-flex gap-1">
                            @csrf
                            <input type="text" name="outcome" class="form-control form-control-sm" placeholder="Outcome..." style="width:140px;">
                            <button class="btn btn-sm btn-success px-3">Done</button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="list-group-item text-center py-5 text-muted">No tasks in this list.</div>
        @endforelse
    </div>
</div>
<div class="mt-3">{{ $followUps->links() }}</div>
@endsection
