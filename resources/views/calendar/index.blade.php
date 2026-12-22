@extends('layouts.app')
@section('title', 'Calendar')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Calendar</h4>
        <span class="text-muted small">{{ $date->format('F Y') }}</span>
    </div>
    <div class="btn-group">
        <a href="{{ route('calendar.index', ['view' => 'day', 'date' => $date->toDateString()]) }}" class="btn btn-sm {{ $view === 'day' ? 'btn-primary' : 'btn-light border' }}">Day</a>
        <a href="{{ route('calendar.index', ['view' => 'week', 'date' => $date->toDateString()]) }}" class="btn btn-sm {{ $view === 'week' ? 'btn-primary' : 'btn-light border' }}">Week</a>
        <a href="{{ route('calendar.index', ['view' => 'month', 'date' => $date->toDateString()]) }}" class="btn btn-sm {{ $view === 'month' ? 'btn-primary' : 'btn-light border' }}">Month</a>
    </div>
</div>

<div class="row g-2">
    @php $cursor = $start->copy(); @endphp
    @while($cursor->lte($end))
        @php $dayTasks = $tasks->get($cursor->format('Y-m-d'), collect()); @endphp
        <div class="{{ $view === 'day' ? 'col-12' : 'col-12 col-md-4 col-lg-3' }}">
            <div class="crm-card h-100 {{ $cursor->isToday() ? 'border-primary' : '' }}">
                <div class="crm-card-header py-2 px-3 d-flex justify-content-between align-items-center small">
                    <span class="{{ $cursor->isToday() ? 'text-primary fw-bold' : '' }}">{{ $cursor->format('D, M d') }}</span>
                    @if($dayTasks->count())<span class="badge bg-primary rounded-pill">{{ $dayTasks->count() }}</span>@endif
                </div>
                <div class="card-body p-2 small">
                    @forelse($dayTasks as $t)
                        <div class="p-2 mb-2 rounded-3 bg-light border-start border-3 border-{{ $t->status === 'completed' ? 'success' : ($t->isOverdue() ? 'danger' : 'primary') }}">
                            <div class="fw-semibold">{{ $t->scheduled_at->format('H:i') }} &bull; {{ $t->title }}</div>
                            <div class="text-muted">{{ $t->type }}</div>
                        </div>
                    @empty
                        <div class="text-muted text-center py-2">No tasks</div>
                    @endforelse
                </div>
            </div>
        </div>
        @php $cursor->addDay(); @endphp
    @endwhile
</div>
@endsection
