<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CityLink')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --ink:#17212b; --muted:#667085; --line:#d9e2ec; --brand:#0f766e; --brand-dark:#134e4a; --accent:#f59e0b; --page:#f5f7f9; }
        body { background: var(--page); color: var(--ink); font-family: "Segoe UI", system-ui, sans-serif; }
        .brand-mark { width: 42px; height: 42px; border-radius: 8px; background: var(--accent); color: #111827; display: grid; place-items: center; font-weight: 800; }
        .guest-nav { background: rgba(255,255,255,.96); border-bottom: 1px solid var(--line); backdrop-filter: blur(8px); }
        .guest-nav a { color: var(--ink); }
        .btn-primary { background: var(--brand); border-color: var(--brand); }
        .btn-primary:hover { background: var(--brand-dark); border-color: var(--brand-dark); }
        .badge-soft { background: #e6fffb; color: var(--brand-dark); }
        .page-hero { background: var(--brand-dark); color: #fff; padding: 5rem 0; }
        .page-hero p { color: #d9f2ef; max-width: 680px; }
        .panel-card { background: #fff; border: 1px solid var(--line); border-radius: 8px; }
        .feature-icon { width: 46px; height: 46px; border-radius: 8px; display: grid; place-items: center; background: #e6fffb; color: var(--brand-dark); font-size: 1.25rem; }
        .footer-band { background: var(--brand-dark); color: #d9f2ef; }
        .footer-band a { color: #fff; }
        .table th { color: var(--muted); font-size: .77rem; text-transform: uppercase; letter-spacing: .04em; }
        @media (max-width: 768px) { .nav-links { display: none !important; } }
    </style>
    @stack('styles')
</head>
<body>
<nav class="guest-nav sticky-top">
    <div class="container py-3 d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <span class="brand-mark">CL</span>
            <span class="fw-bold">CityLink</span>
        </a>
        <div class="nav-links d-flex gap-3 small fw-semibold">
            <a href="{{ route('services') }}" class="text-decoration-none">Services</a>
            <a href="{{ route('manage-booking') }}" class="text-decoration-none">Manage Booking</a>
            <a href="{{ route('feedback') }}" class="text-decoration-none">Feedback</a>
            <a href="{{ route('about') }}" class="text-decoration-none">About</a>
            <a href="{{ route('contact') }}" class="text-decoration-none">Contact</a>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Sign in</a>
            <a href="{{ route('register.show') }}" class="btn btn-primary btn-sm">Get started</a>
        </div>
    </div>
</nav>

@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success">{{ session('success') }}</div>
    </div>
@endif
@if($errors->any())
    <div class="container mt-3">
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    </div>
@endif

@yield('content')

<footer class="footer-band py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="brand-mark">CL</span>
                    <strong class="text-white">CityLink</strong>
                </div>
                <p class="mb-0">Secure, scalable transport management for taxi, shuttle, charter, courier, and fleet operations.</p>
            </div>
            <div class="col-lg-4">
                <h6 class="text-white">Quick Links</h6>
                <div class="d-grid gap-1 small">
                    <a href="{{ route('services') }}">Services</a>
                    <a href="{{ route('manage-booking') }}">Manage Booking</a>
                    <a href="{{ route('courier-feedback') }}">Courier Feedback</a>
                    <a href="{{ route('terms') }}">Terms and Conditions</a>
                </div>
            </div>
            <div class="col-lg-4">
                <h6 class="text-white">Support</h6>
                <div class="small">Customer Care: 0201 330 6200</div>
                <div class="small">WhatsApp: +234 700 000 0000</div>
                <div class="small">Email: support@citylink.test</div>
                <div class="small">Open: Mon - Sat, 7 AM to 8 PM</div>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
