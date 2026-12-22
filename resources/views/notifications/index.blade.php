@extends('layouts.app')
@section('title', 'Notifications')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Notifications</h4>
        <span class="text-muted small">Alerts, reminders, and notification preferences</span>
    </div>
    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button class="btn btn-light border btn-sm px-3 py-2 fw-semibold">Mark All Read</button>
    </form>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-8">
        <div class="crm-card overflow-hidden">
            <div class="list-group list-group-flush">
                @forelse($notifications as $n)
                    <div class="list-group-item py-3 {{ $n->read_at ? '' : 'bg-primary bg-opacity-10' }}">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold">{{ $n->title }} @if(!$n->read_at)<span class="crm-pill bg-primary text-white ms-1">New</span>@endif</div>
                                <div class="small text-dark mt-1">{{ $n->body }}</div>
                                <small class="text-muted">{{ $n->created_at->diffForHumans() }} &bull; Push: {{ $n->fcm_status }}</small>
                            </div>
                            @if(!$n->read_at)
                                <form method="POST" action="{{ route('notifications.read', $n) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-light border">Mark read</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="list-group-item text-center py-5 text-muted">No notifications yet.</div>
                @endforelse
            </div>
        </div>
        <div class="mt-3">{{ $notifications->links() }}</div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="crm-card">
            <div class="crm-card-header">Notification Preferences</div>
            <div class="card-body p-4">
                @php $prefs = auth()->user()->notification_preferences ?? ['push' => true, 'in_app' => true, 'daily_summary' => true]; @endphp
                <form method="POST" action="{{ route('notifications.preferences') }}">
                    @csrf
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="push" value="1" id="prefPush" {{ ($prefs['push'] ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-medium" for="prefPush">Mobile Push (FCM)</label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="in_app" value="1" id="prefInApp" {{ ($prefs['in_app'] ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-medium" for="prefInApp">In-App Alerts</label>
                    </div>
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="daily_summary" value="1" id="prefDaily" {{ ($prefs['daily_summary'] ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-medium" for="prefDaily">Daily Morning Summary</label>
                    </div>
                    <button class="btn btn-primary w-100">Save Preferences</button>
                </form>

                <hr class="my-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold"><i class="bi bi-volume-up me-1 text-primary"></i> Reminder Ring Sound</span>
                    <button type="button" class="btn btn-sm btn-light border" id="toggleRingBtn">On</button>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm w-100" onclick="window.playCrmRing && window.playCrmRing()">
                    <i class="bi bi-bell-fill me-1"></i> Test Ring Sound
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const btn = document.getElementById('toggleRingBtn');
    const KEY = 'crm_reminder_sound';
    if (!btn) return;
    function sync() {
        const off = localStorage.getItem(KEY) === 'off';
        btn.textContent = off ? 'Muted' : 'On';
        btn.className = off ? 'btn btn-sm btn-outline-danger' : 'btn btn-sm btn-outline-success';
    }
    btn.addEventListener('click', () => {
        localStorage.setItem(KEY, localStorage.getItem(KEY) === 'off' ? 'on' : 'off');
        sync();
    });
    sync();
})();
</script>
@endpush
