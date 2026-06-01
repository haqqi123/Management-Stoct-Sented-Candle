@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="login-card">
    <div class="logo-icon">
        <i class="bi bi-fire"></i>
    </div>
    <h2>Scented Candle</h2>
    <p class="subtitle">Management System</p>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" style="background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: #FCA5A5; border-radius: 12px;">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" style="background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.3); color: #86EFAC; border-radius: 12px;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1);"></button>
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <div class="mb-3">
            <label class="form-label text-light" style="font-size: 0.85rem;">Email Address</label>
            <div class="input-group-icon">
                <i class="bi bi-envelope"></i>
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="admin@admin.com" required>
            </div>
            @error('email')
                <div class="text-danger mt-1" style="font-size: 0.8rem;">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-4">
            <label class="form-label text-light" style="font-size: 0.85rem;">Password</label>
            <div class="input-group-icon">
                <i class="bi bi-lock"></i>
                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="••••••••" required>
            </div>
            @error('password')
                <div class="text-danger mt-1" style="font-size: 0.8rem;">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
    </form>
</div>
@endsection
