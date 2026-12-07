@extends('layouts.guest')

@section('title', 'Terms and Conditions')

@section('content')
<header class="page-hero">
    <div class="container">
        <span class="badge bg-warning text-dark mb-3">Terms</span>
        <h1 class="display-4 fw-bold">CityLink terms and service guidance.</h1>
        <p class="lead mt-3">A practical policy page for bookings, payments, boarding, luggage, courier movement, rescheduling, and support issues.</p>
    </div>
</header>

<section class="py-5">
    <div class="container py-4">
        <div class="panel-card p-4">
            @foreach([
                ['Bookings and Payments', 'Bookings may be made online or through approved CityLink channels. Payment records are attached to each trip for accountability and receipt handling.'],
                ['Check-in and Boarding', 'Passengers should arrive at the agreed pickup point before departure. Late arrival may affect dispatch timing and seat availability.'],
                ['Rescheduling and Cancellations', 'Rescheduling requests should be made before the trip time and are subject to driver, vehicle, and route availability.'],
                ['Luggage and Parcels', 'Passengers and courier customers should pack items properly, label parcels clearly, and avoid prohibited or hazardous goods.'],
                ['Vehicle Breakdowns', 'If a vehicle develops a fault, CityLink operations may assign another driver or vehicle where available.'],
                ['Courier Conditions', 'Courier shipments require accurate sender, receiver, route, item description, and contact details. Collection may require a valid waybill or courier code.'],
                ['Customer Feedback', 'Complaints and feedback should include trip reference, courier code, date, and contact information to help support teams investigate.'],
                ['Data and Account Security', 'Customer, driver, payment, and operational data should be accessed only by authorized users with appropriate roles.'],
            ] as [$title, $body])
                <div class="mb-4">
                    <h2 class="h5">{{ $title }}</h2>
                    <p class="text-muted mb-0">{{ $body }}</p>
                </div>
            @endforeach
            <div class="alert alert-info mb-0">Last updated: May 10, 2026</div>
        </div>
    </div>
</section>
@endsection
