@extends('layouts.app')
@section('title', 'Settings')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">CRM Settings</h4>
    <span class="text-muted small">Configure company info, working hours, lead sources, and services</span>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="crm-card h-100">
            <div class="crm-card-header"><i class="bi bi-building text-primary me-2"></i>Company &amp; Schedule Settings</div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('settings.general') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Company Name</label>
                        <input type="text" name="company_name" class="form-control" value="{{ $settings['company_name'] ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Company Email</label>
                        <input type="email" name="company_email" class="form-control" value="{{ $settings['company_email'] ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Default Reminder (minutes before)</label>
                        <input type="number" name="default_reminder_minutes" class="form-control" value="{{ $settings['default_reminder_minutes'] ?? 15 }}">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Working Hours Start</label>
                            <input type="time" name="working_hours_start" class="form-control" value="{{ $settings['working_hours_start'] ?? '09:00' }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Working Hours End</label>
                            <input type="time" name="working_hours_end" class="form-control" value="{{ $settings['working_hours_end'] ?? '18:00' }}">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Holidays</label>
                        <input type="text" name="holidays" class="form-control" value="{{ $settings['holidays'] ?? '' }}">
                    </div>
                    <button class="btn btn-primary px-4">Save Settings</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="crm-card mb-3">
            <div class="crm-card-header"><i class="bi bi-funnel text-primary me-2"></i>Lead Sources</div>
            <div class="card-body p-4">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach($sources as $s)
                        <span class="crm-pill bg-light text-dark border">{{ $s->name }}</span>
                    @endforeach
                </div>
                <form method="POST" action="{{ route('settings.sources.store') }}" class="input-group">
                    @csrf
                    <input type="text" name="name" class="form-control" placeholder="New source name..." required>
                    <button class="btn btn-outline-primary">Add Source</button>
                </form>
            </div>
        </div>

        <div class="crm-card">
            <div class="crm-card-header"><i class="bi bi-grid text-primary me-2"></i>Services &amp; Categories</div>
            <div class="card-body p-4">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach($services as $srv)
                        <span class="crm-pill bg-primary bg-opacity-10 text-primary">{{ $srv->name }}</span>
                    @endforeach
                </div>
                <form method="POST" action="{{ route('settings.services.store') }}" class="row g-2">
                    @csrf
                    <div class="col-5"><input type="text" name="name" class="form-control" placeholder="Service name" required></div>
                    <div class="col-4"><input type="text" name="category" class="form-control" placeholder="Category"></div>
                    <div class="col-3"><button class="btn btn-outline-primary w-100">Add</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
