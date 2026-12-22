@extends('layouts.app')
@section('title', 'Customers')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Customers</h4>
        <span class="text-muted small">Manage converted accounts and company contacts</span>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold"><i class="bi bi-plus-lg me-1"></i> Add Customer</a>
</div>

<form method="GET" class="crm-card p-3 mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search company, contact, phone, email..." value="{{ request('search') }}">
        <button class="btn btn-primary px-4" type="submit">Search</button>
    </div>
</form>

<div class="crm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table crm-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Company / Contact</th>
                    <th>Phone / Email</th>
                    <th>City</th>
                    <th>Contacts</th>
                    <th>Assigned To</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                <tr>
                    <td>
                        <a href="{{ route('customers.show', $c) }}" class="fw-semibold text-dark text-decoration-none">{{ $c->company_name ?: $c->primary_contact_name }}</a>
                        <div class="small text-muted">{{ $c->primary_contact_name }}</div>
                    </td>
                    <td>
                        <div>{{ $c->phone }}</div>
                        <small class="text-muted">{{ $c->email }}</small>
                    </td>
                    <td class="text-muted">{{ $c->city ?? '-' }}</td>
                    <td><span class="crm-pill bg-light text-dark border">{{ $c->contacts_count }}</span></td>
                    <td class="text-muted">{{ $c->assignee?->name ?? '-' }}</td>
                    <td class="text-end">
                        <a href="{{ route('customers.show', $c) }}" class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">No customers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $customers->links() }}</div>
@endsection
