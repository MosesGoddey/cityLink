@extends('layouts.guest')

@section('title', 'About CityLink')

@section('content')
<header class="page-hero">
    <div class="container">
        <span class="badge bg-warning text-dark mb-3">About CityLink</span>
        <h1 class="display-4 fw-bold">Reliable transport, managed with better systems.</h1>
        <p class="lead mt-3">CityLink helps a growing transport company coordinate bookings, drivers, vehicles, payments, complaints, and reports from one platform.</p>
    </div>
</header>

<section class="py-5">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel-card p-4 h-100">
                    <h2 class="fw-bold">Who we serve</h2>
                    <p class="text-muted">CityLink is designed for taxi and shuttle operators that need to move beyond phone-call dispatch and paper-based fleet records. Passengers can book quickly, drivers can update trips, and managers can see operational performance clearly.</p>
                    <p class="text-muted mb-0">The platform supports passenger rides, charter requests, airport transfers, courier movement, fleet service reminders, complaint handling, and financial reporting.</p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="panel-card p-4 h-100">
                    <h2 class="fw-bold">Our Values</h2>
                    <div class="d-grid gap-3">
                        <div><strong>Safety</strong><div class="text-muted">Vehicles and drivers are managed with accountability.</div></div>
                        <div><strong>Reliability</strong><div class="text-muted">Bookings, payments, and support requests are traceable.</div></div>
                        <div><strong>Speed</strong><div class="text-muted">Ride confirmation is designed to happen quickly.</div></div>
                        <div><strong>Scale</strong><div class="text-muted">The system can grow into new cities and service lines.</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
