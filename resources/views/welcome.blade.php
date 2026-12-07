@extends('layouts.guest')

@section('title', 'CityLink Transport Management')

@section('content')
<style>
    .guest-shell { background: #f5f7f9; min-height: 100vh; }
    .guest-nav { background: rgba(255,255,255,.95); border-bottom: 1px solid #d9e2ec; backdrop-filter: blur(8px); }
    .hero {
        min-height: 690px;
        background:
            linear-gradient(90deg, rgba(19,78,74,.97) 0%, rgba(19,78,74,.88) 46%, rgba(19,78,74,.35) 100%),
            url('https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1800&q=80') center/cover;
        color: #fff;
        display: flex;
        align-items: center;
    }
    .hero h1 { font-size: clamp(2.6rem, 6vw, 5.4rem); line-height: 1; font-weight: 800; letter-spacing: 0; }
    .hero p { color: #d9f2ef; font-size: 1.1rem; max-width: 610px; }
    .booking-panel { margin-top: -86px; position: relative; z-index: 2; }
    .panel-card, .service-card, .route-card { border: 1px solid #d9e2ec; border-radius: 8px; background: #fff; }
    .booking-tabs .nav-link { color: #134e4a; border: 1px solid #d9e2ec; border-radius: 6px; padding: .55rem .8rem; }
    .booking-tabs .nav-link.active { background: #0f766e; color: #fff; border-color: #0f766e; }
    .feature-icon { width: 46px; height: 46px; border-radius: 8px; display: grid; place-items: center; background: #e6fffb; color: #134e4a; font-size: 1.25rem; }
    .section-title { max-width: 760px; }
    .route-card .price { color: #0f766e; font-weight: 800; }
    .ops-band { background: #17212b; color: #fff; }
    .ops-band .text-muted { color: #b8c2cc !important; }
    .terminal-list { border-left: 4px solid #0f766e; }
    .footer-band { background: #134e4a; color: #d9f2ef; }
    .mini-stat { border-left: 4px solid #f59e0b; }
    @media (max-width: 768px) {
        .hero { min-height: 620px; background-position: center right; }
        .booking-panel { margin-top: 0; }
        .guest-nav .nav-links { display: none !important; }
    }
</style>

<div class="guest-shell">
    <header class="hero">
        <div class="container">
            <div style="max-width: 720px;">
                <span class="badge bg-warning text-dark mb-3">Taxi, shuttle, courier, charter, and fleet operations</span>
                <h1>CityLink Transport Management System</h1>
                <p class="mt-4 mb-4">
                    A complete transport platform for passengers, drivers, dispatch teams, vehicle maintenance, payments, complaints, and management reports across multiple cities.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#booking" class="btn btn-warning btn-lg">Plan a trip</a>
                    <a href="{{ route('register.show') }}" class="btn btn-outline-light btn-lg">Create account</a>
                </div>
            </div>
        </div>
    </header>

    <section id="booking" class="booking-panel">
        <div class="container">
            <div class="panel-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <h2 class="h4 fw-bold mb-1">Book your trip</h2>
                        <p class="text-muted mb-0">Choose a ride type, enter your route, and continue to your passenger account.</p>
                    </div>
                    <a href="{{ route('manage-booking') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-search me-1"></i> Manage booking</a>
                </div>
                <ul class="nav booking-tabs gap-2 mb-3">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#oneway">One-way</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#roundtrip">Round trip</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#charter">Charter</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#courier">Courier</button></li>
                </ul>
                <div class="tab-content">
                    @foreach([
                        'oneway' => ['From', 'To', 'Ride date', 'Passengers'],
                        'roundtrip' => ['From', 'To', 'Departure date', 'Return date'],
                        'charter' => ['Pickup city', 'Vehicle type', 'Hire date', 'Duration'],
                        'courier' => ['Pickup area', 'Delivery area', 'Parcel type', 'Pickup date'],
                    ] as $tab => $fields)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $tab }}">
                            <form action="{{ route('register.show') }}" method="GET">
                                <div class="row g-3 align-items-end">
                                    @foreach($fields as $field)
                                        <div class="col-md">
                                            <label class="form-label small fw-semibold">{{ $field }}</label>
                                            @if(str_contains(strtolower($field), 'date'))
                                                <input type="date" class="form-control">
                                            @elseif(str_contains(strtolower($field), 'passengers'))
                                                <input type="number" min="1" value="1" class="form-control">
                                            @else
                                                <input class="form-control" placeholder="{{ $field }}">
                                            @endif
                                        </div>
                                    @endforeach
                                    <div class="col-md-auto">
                                        <button class="btn btn-primary w-100">Continue</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-4">
            <div class="row g-3">
                <div class="col-md-3"><div class="panel-card mini-stat p-4 h-100"><div class="h3 mb-1">5 sec</div><div class="text-muted">Booking confirmation target</div></div></div>
                <div class="col-md-3"><div class="panel-card mini-stat p-4 h-100"><div class="h3 mb-1">24/7</div><div class="text-muted">Passenger and driver access</div></div></div>
                <div class="col-md-3"><div class="panel-card mini-stat p-4 h-100"><div class="h3 mb-1">Multi-city</div><div class="text-muted">Built for expansion</div></div></div>
                <div class="col-md-3"><div class="panel-card mini-stat p-4 h-100"><div class="h3 mb-1">Secure</div><div class="text-muted">Role-based operations</div></div></div>
            </div>
        </div>
    </section>

    <section id="services" class="py-5 bg-white">
        <div class="container py-4">
            <div class="section-title mb-4">
                <h2 class="fw-bold">More than a ride booking page</h2>
                <p class="text-muted">CityLink supports the daily work behind a serious transport company: dispatch, fleet care, payments, complaints, customer service, and growth planning.</p>
            </div>
            <div class="row g-4">
                @foreach([
                    ['bi-taxi-front', 'City taxi rides', 'Passengers book point-to-point trips and receive driver assignment from available operators.'],
                    ['bi-bus-front', 'Shuttle service', 'Scheduled city-to-city routes for shared passenger travel.'],
                    ['bi-car-front', 'Vehicle charter', 'Private vehicle hire for events, teams, airport pickup, and executive movement.'],
                    ['bi-box-seam', 'Courier logistics', 'Parcel pickup and delivery requests for customers and businesses.'],
                    ['bi-building', 'Corporate transport', 'Staff movement, monthly billing, and controlled travel for organizations.'],
                    ['bi-airplane', 'Airport transfers', 'Planned airport pickup and drop-off with driver and vehicle visibility.'],
                    ['bi-wallet2', 'Wallet and referrals', 'Referral rewards and wallet ideas can be added as the customer base grows.'],
                    ['bi-headset', 'Support desk', 'Complaints, feedback, and support requests are tracked instead of being lost in calls.'],
                    ['bi-shield-check', 'Safety controls', 'Driver records, vehicle service dates, and trip status improve operational safety.'],
                ] as [$icon, $title, $body])
                    <div class="col-md-6 col-xl-4">
                        <div class="service-card h-100 p-4">
                            <div class="feature-icon mb-3"><i class="bi {{ $icon }}"></i></div>
                            <h3 class="h5">{{ $title }}</h3>
                            <p class="text-muted mb-0">{{ $body }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="routes" class="py-5">
        <div class="container py-4">
            <div class="d-flex flex-wrap justify-content-between gap-3 align-items-end mb-4">
                <div class="section-title">
                    <h2 class="fw-bold">Popular routes and ride options</h2>
                    <p class="text-muted mb-0">Route cards help customers quickly understand available locations before booking.</p>
                </div>
                <a href="{{ route('register.show') }}" class="btn btn-primary">Book from your city</a>
            </div>
            <div class="row g-4">
                @foreach([
                    ['Lagos Mainland', 'Lekki Phase 1', 'Taxi', 'NGN 6,500'],
                    ['Ikeja', 'Murtala Muhammed Airport', 'Airport transfer', 'NGN 5,000'],
                    ['Abuja Central', 'Gwarinpa', 'Taxi', 'NGN 4,800'],
                    ['Port Harcourt', 'Aba Road', 'Charter', 'NGN 18,000'],
                ] as [$from, $to, $type, $price])
                    <div class="col-md-6 col-xl-3">
                        <div class="route-card p-4 h-100">
                            <div class="badge badge-soft mb-3">{{ $type }}</div>
                            <h3 class="h6">{{ $from }}</h3>
                            <div class="text-muted small mb-2"><i class="bi bi-arrow-down"></i></div>
                            <h3 class="h6">{{ $to }}</h3>
                            <div class="price mt-3">{{ $price }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="manage" class="ops-band py-5">
        <div class="container py-4">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <h2 class="fw-bold">Manage every booking after payment</h2>
                    <p class="text-muted">Customers can later be given tools to check booking status, confirm driver details, submit feedback, download receipts, and manage cancelled or completed rides.</p>
                    <a href="{{ route('login') }}" class="btn btn-warning">Sign in to manage trips</a>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        @foreach([
                            ['Booking reference', 'Search trip using a reference code or passenger email.'],
                            ['Driver status', 'See whether the driver is assigned, en route, arrived, or completed.'],
                            ['Payment receipt', 'Keep payment records tied to each completed trip.'],
                            ['Trip feedback', 'Send complaints or feedback directly into the admin dashboard.'],
                        ] as [$title, $body])
                            <div class="col-md-6">
                                <div class="card h-100"><div class="card-body"><strong>{{ $title }}</strong><p class="text-muted mb-0">{{ $body }}</p></div></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="terminals" class="py-5 bg-white">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-lg-5">
                    <h2 class="fw-bold">Terminals and city offices</h2>
                    <p class="text-muted">Add physical pickup points, city offices, operating hours, and support contacts as CityLink expands.</p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        @foreach([
                            ['Lagos Office', 'Ikeja dispatch hub, open Mon - Sat, 7 AM to 8 PM'],
                            ['Abuja Office', 'Central business district pickup and corporate desk'],
                            ['Port Harcourt Office', 'Airport transfer and charter coordination point'],
                            ['Online Support', 'Complaints, courier tracking, booking help, and account support'],
                        ] as [$title, $body])
                            <div class="col-md-6">
                                <div class="terminal-list panel-card p-4 h-100">
                                    <h3 class="h6">{{ $title }}</h3>
                                    <p class="text-muted mb-0">{{ $body }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="support" class="footer-band py-5">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold text-white">Ready to move with CityLink?</h2>
                    <p class="mb-0">Create a passenger account, book a ride, and let the platform handle driver assignment, trip updates, payments, and support records.</p>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <a href="{{ route('register.show') }}" class="btn btn-warning me-2">Create account</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light">Sign in</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
