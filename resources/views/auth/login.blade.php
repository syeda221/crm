@extends('layouts.app')
@section('title', 'Sign In - Simple Sales CRM')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 82vh;">
    <div class="col-12 col-sm-9 col-md-6 col-lg-4">
        <div class="crm-card p-4">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-4 bg-primary text-white mb-3" style="width:48px;height:48px;">
                    <i class="bi bi-briefcase-fill fs-4"></i>
                </div>
                <h4 class="fw-bold mb-1">Welcome back</h4>
                <p class="text-muted small mb-0">Sign in to your SalesCRM workspace</p>
            </div>
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email address</label>
                    <input type="email" name="email" class="form-control py-2" value="{{ old('email') }}" placeholder="name@company.com" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control py-2" placeholder="••••••••" required>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Sign In</button>
            </form>
            <div class="mt-4 pt-3 border-top small text-muted">
                <div class="fw-semibold text-dark mb-1">Demo Accounts</div>
                <div>Admin: <code>admin@crm.local</code> / <code>password</code></div>
                <div>Rep: <code>sarah@crm.local</code> / <code>password</code></div>
            </div>
        </div>
    </div>
</div>
@endsection
