@extends('layouts.guest')

@section('title', 'Manage Booking')

@section('content')
<header class="page-hero">
    <div class="container">
        <span class="badge bg-warning text-dark mb-3">Verify, reschedule, cancel</span>
        <h1 class="display-4 fw-bold">Manage your booking.</h1>
        <p class="lead mt-3">Search with your booking reference to view passenger, driver, vehicle, trip status, and payment information.</p>
    </div>
</header>

<section class="py-5">
    <div class="container py-4">
        <div class="panel-card p-4 mb-4">
            <form method="GET" action="{{ route('manage-booking') }}" class="row g-3 align-items-end">
                <div class="col-md">
                    <label class="form-label">Booking reference</label>
                    <input name="reference" value="{{ $reference }}" class="form-control" placeholder="e.g. CL-260510-DEMO1" required>
                </div>
                <div class="col-md-auto">
                    <button class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Search Booking</button>
                </div>
            </form>
        </div>

        @if($ride)
            <div class="panel-card p-4">
                <div class="d-flex flex-wrap justify-content-between gap-3 mb-3">
                    <div>
                        <h2 class="h4 mb-1">{{ $ride->booking_reference }}</h2>
                        <div class="text-muted">{{ $ride->pickup_location }} to {{ $ride->destination }}</div>
                    </div>
                    <span class="badge bg-secondary text-capitalize align-self-start">{{ str_replace('_', ' ', $ride->status) }}</span>
                </div>
                <div class="row g-3">
                    <div class="col-md-3"><strong>Passenger</strong><div class="text-muted">{{ $ride->passenger->name }}</div></div>
                    <div class="col-md-3"><strong>Driver</strong><div class="text-muted">{{ $ride->driver?->name ?? 'Awaiting assignment' }}</div></div>
                    <div class="col-md-3"><strong>Vehicle</strong><div class="text-muted">{{ $ride->vehicle?->plate_number ?? 'Not assigned' }}</div></div>
                    <div class="col-md-3"><strong>Payment</strong><div class="text-muted">{{ $ride->payment?->status ?? 'Not recorded' }}</div></div>
                </div>
                <hr>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('feedback') }}" class="btn btn-outline-primary btn-sm">Send trip feedback</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-secondary btn-sm">Request support</a>
                </div>
            </div>
        @elseif($searched)
            <div class="alert alert-warning">No booking found for that reference.</div>
        @endif
    </div>
</section>
@endsection
