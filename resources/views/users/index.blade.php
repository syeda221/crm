@extends('layouts.app')
@section('title', 'Sales Representatives')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Sales Representatives</h4>
        <span class="text-muted small">Manage team members, roles, and account status</span>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold"><i class="bi bi-plus-lg me-1"></i> Add Rep</a>
</div>

<div class="crm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table crm-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Representative</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;font-size:0.8rem;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                            <span class="fw-semibold">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="text-muted">{{ $user->email }}</td>
                    <td class="text-muted">{{ $user->phone ?? '-' }}</td>
                    <td><span class="crm-pill {{ $user->isAdmin() ? 'bg-dark text-white' : 'bg-info bg-opacity-10 text-info' }}">{{ ucfirst($user->role) }}</span></td>
                    <td>
                        <span class="crm-pill {{ $user->is_active ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-light border">Edit</a>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('users.toggle', $user) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-outline-{{ $user->is_active ? 'warning' : 'success' }}">
                                {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
