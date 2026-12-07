@extends('layouts.app')

@section('title', 'CityLink Login')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background:#0f766e;">
    <div class="card" style="max-width: 420px; width: 100%;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="brand-mark">CL</div>
                <div>
                    <h1 class="h4 mb-0">CityLink</h1>
                    <div class="text-muted small">Transport Management System</div>
                </div>
            </div>
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100">Sign in</button>
            </form>
            <div class="text-center mt-3">
                <a href="{{ route('register.show') }}" class="small">Create a passenger account</a>
            </div>
            <hr>
           
        </div>
    </div>
</div>
@endsection
