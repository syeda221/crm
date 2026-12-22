@extends('layouts.app')
@section('title', 'Edit Lead')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0">Edit Lead</h4>
                <span class="text-muted small">{{ $lead->name }}</span>
            </div>
            <a href="{{ route('leads.show', $lead) }}" class="btn btn-light border btn-sm px-3">Back</a>
        </div>

        <div class="crm-card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('leads.update', $lead) }}">
                    @csrf
                    @method('PUT')

                    @if($services->count() === 1)
                        <input type="hidden" name="service_id" value="{{ $services->first()->id }}">
                    @endif

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Lead Name *</label>
                            <input type="text" name="name" class="form-control py-2" value="{{ old('name', $lead->name) }}" required>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-semibold">Phone Number *</label>
                            <input type="tel" name="phone" class="form-control py-2" value="{{ old('phone', $lead->phone) }}" required>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label small fw-semibold">City</label>
                            <input type="text" name="city" class="form-control py-2" value="{{ old('city', $lead->city) }}">
                        </div>

                        <div class="col-6">
                            <label class="form-label small fw-semibold">Source</label>
                            <select name="lead_source_id" class="form-select py-2">
                                @foreach($sources as $src)
                                    <option value="{{ $src->id }}" {{ old('lead_source_id', $lead->lead_source_id) == $src->id ? 'selected' : '' }}>{{ $src->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6">
                            <label class="form-label small fw-semibold">Status *</label>
                            <select name="lead_status_id" id="leadStatusSelect" class="form-select py-2" required>
                                @foreach($statuses as $st)
                                    <option value="{{ $st->id }}" data-lost="{{ $st->is_lost ? '1' : '0' }}" {{ old('lead_status_id', $lead->lead_status_id) == $st->id ? 'selected' : '' }}>
                                        {{ $st->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12" id="lostReasonWrap" style="display:none;">
                            <label class="form-label small fw-semibold text-danger">Lost Reason *</label>
                            <input type="text" name="lost_reason" class="form-control py-2" value="{{ old('lost_reason', $lead->lost_reason) }}">
                        </div>
                    </div>

                    <div class="mt-3">
                        <a class="small fw-semibold text-decoration-none d-inline-flex align-items-center gap-1" data-bs-toggle="collapse" href="#moreLeadFields" role="button" aria-expanded="false">
                            <i class="bi bi-plus-circle"></i> More details (optional)
                        </a>
                    </div>

                    <div class="collapse mt-3 {{ ($lead->email || $lead->company || $lead->estimated_budget) ? 'show' : '' }}" id="moreLeadFields">
                        <div class="row g-3 pt-3 border-top">
                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $lead->email) }}">
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-semibold">Company</label>
                                <input type="text" name="company" class="form-control" value="{{ old('company', $lead->company) }}">
                            </div>

                            @if($services->count() > 1)
                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-semibold">Service</label>
                                <select name="service_id" class="form-select">
                                    <option value="">Select Service</option>
                                    @foreach($services as $srv)
                                        <option value="{{ $srv->id }}" {{ old('service_id', $lead->service_id) == $srv->id ? 'selected' : '' }}>{{ $srv->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-semibold">Estimated Budget</label>
                                <input type="number" step="0.01" name="estimated_budget" class="form-control" value="{{ old('estimated_budget', $lead->estimated_budget) }}">
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label small fw-semibold">Assign To</label>
                                <select name="assigned_to" class="form-select">
                                    @foreach($reps as $rep)
                                        <option value="{{ $rep->id }}" {{ old('assigned_to', $lead->assigned_to) == $rep->id ? 'selected' : '' }}>{{ $rep->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold flex-grow-1">
                            <i class="bi bi-check2 me-1"></i> Update Lead
                        </button>
                        <a href="{{ route('leads.show', $lead) }}" class="btn btn-light border px-4 py-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const sel = document.getElementById('leadStatusSelect');
    const wrap = document.getElementById('lostReasonWrap');
    if (!sel || !wrap) return;
    function toggle() {
        const opt = sel.options[sel.selectedIndex];
        wrap.style.display = (opt && opt.dataset.lost === '1') ? 'block' : 'none';
    }
    sel.addEventListener('change', toggle);
    toggle();
})();
</script>
@endpush
