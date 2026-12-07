@extends('layouts.app')

@section('title', 'Create CityLink Account')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background:#0f766e;">
    <div class="card" style="max-width: 460px; width: 100%;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="brand-mark">CL</div>
                <div>
                    <h1 class="h4 mb-0">Create Account</h1>
                    <div class="text-muted small">Passenger registration</div>
                </div>
            </div>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Full name</label>
                    <input name="name" value="{{ old('name') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input name="phone" value="{{ old('phone') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Create account</button>
            </form>
            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="small">Already have an account? Sign in</a>
            </div>
        </div>
    </div>
</div>
@endsection
