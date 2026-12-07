@extends('layouts.guest')

@section('title', 'CityLink Services')

@section('content')
<header class="page-hero">
    <div class="container">
        <span class="badge bg-warning text-dark mb-3">Services</span>
        <h1 class="display-4 fw-bold">Transport services for passengers, companies, and parcels.</h1>
        <p class="lead mt-3">CityLink combines customer-facing booking with the back-office tools needed to manage transport operations professionally.</p>
    </div>
</header>

<section class="py-5">
    <div class="container py-4">
        <div class="row g-4">
            @foreach([
                ['bi-taxi-front', 'Taxi Rides', 'Point-to-point ride booking with automatic driver assignment and trip status updates.'],
                ['bi-bus-front', 'Shared Shuttle', 'Scheduled routes for passengers travelling between terminals or cities.'],
                ['bi-car-front', 'Vehicle Charter', 'Private vehicle hire for events, executives, groups, and long-distance trips.'],
                ['bi-airplane', 'Airport Transfer', 'Planned pickup and drop-off service with clear driver and vehicle details.'],
                ['bi-building', 'Corporate Transport', 'Transport coordination for staff, recurring movement, monthly reporting, and controlled billing.'],
                ['bi-box-seam', 'Courier Logistics', 'Parcel pickup, route tracking, delivery feedback, and terminal pickup support.'],
                ['bi-tools', 'Fleet Maintenance', 'Vehicle maintenance history, service schedules, and reminders for due vehicles.'],
                ['bi-wallet2', 'Payments and Wallet', 'Payment records, receipts, wallet/referral ideas, and financial reporting.'],
                ['bi-headset', 'Support and Feedback', 'Complaint tracking, trip feedback, courier feedback, and customer service records.'],
            ] as [$icon, $title, $body])
                <div class="col-md-6 col-xl-4">
                    <div class="panel-card p-4 h-100">
                        <div class="feature-icon mb-3"><i class="bi {{ $icon }}"></i></div>
                        <h2 class="h5">{{ $title }}</h2>
                        <p class="text-muted mb-0">{{ $body }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
