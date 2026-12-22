@extends('layouts.app')
@section('title', $customer->company_name ?: $customer->primary_contact_name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">{{ $customer->company_name ?: $customer->primary_contact_name }}</h4>
        <div class="text-muted small">{{ $customer->primary_contact_name }} &bull; {{ $customer->phone }}</div>
    </div>
    <a href="{{ route('follow-ups.create', ['subject_type' => 'customer', 'subject_id' => $customer->id]) }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold">+ Schedule Follow-up</a>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="crm-card">
            <div class="crm-card-header">Company Contacts</div>
            <div class="list-group list-group-flush">
                @foreach($customer->contacts as $contact)
                    <div class="list-group-item py-3">
                        <div class="fw-semibold">{{ $contact->name }} @if($contact->is_primary)<span class="crm-pill bg-primary bg-opacity-10 text-primary ms-1">Primary</span>@endif</div>
                        <div class="small text-muted">{{ $contact->role }} &bull; {{ $contact->phone }} &bull; {{ $contact->email }}</div>
                    </div>
                @endforeach
            </div>
            <div class="card-body border-top p-3">
                <form method="POST" action="{{ route('customers.contacts.store', $customer) }}" class="row g-2">
                    @csrf
                    <div class="col-6"><input type="text" name="name" class="form-control form-control-sm" placeholder="Contact name" required></div>
                    <div class="col-6"><input type="text" name="role" class="form-control form-control-sm" placeholder="Role"></div>
                    <div class="col-6"><input type="text" name="phone" class="form-control form-control-sm" placeholder="Phone"></div>
                    <div class="col-6"><input type="email" name="email" class="form-control form-control-sm" placeholder="Email"></div>
                    <div class="col-12"><button class="btn btn-outline-primary btn-sm w-100">Add Contact</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="crm-card">
            <div class="crm-card-header">Follow-ups &amp; History</div>
            <div class="list-group list-group-flush">
                @forelse($customer->followUps as $f)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div>
                            <div class="fw-semibold small">{{ $f->title }}</div>
                            <small class="text-muted">{{ $f->type }} &bull; {{ $f->scheduled_at->format('M d, H:i') }}</small>
                        </div>
                        <span class="crm-pill {{ $f->status === 'completed' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-25 text-dark' }}">{{ ucfirst($f->status) }}</span>
                    </div>
                @empty
                    <div class="list-group-item text-muted text-center py-4 small">No follow-ups yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
