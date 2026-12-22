@extends('layouts.app')
@section('title', 'Automation Rules')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Automation Management</h4>
    <span class="text-muted small">Configure automated reminders, lead assignments, and follow-up triggers</span>
</div>

<div class="row g-3">
    @foreach($rules as $rule)
    <div class="col-12 col-md-6">
        <div class="crm-card h-100 p-4">
            <form method="POST" action="{{ route('automations.update', $rule) }}">
                @csrf
                @method('PUT')
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $rule->name }}</h6>
                        <p class="small text-muted mb-0">{{ $rule->description }}</p>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_enabled" value="1" {{ $rule->is_enabled ? 'checked' : '' }}>
                    </div>
                </div>
                @if(!empty($rule->config))
                    <div class="row g-2 mt-3">
                        @foreach($rule->config as $k => $v)
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-capitalize">{{ str_replace('_', ' ', $k) }}</label>
                                <input type="text" name="config[{{ $k }}]" class="form-control form-control-sm" value="{{ $v }}">
                            </div>
                        @endforeach
                    </div>
                @endif
                <button class="btn btn-outline-primary btn-sm mt-3 px-3">Save Rule</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
