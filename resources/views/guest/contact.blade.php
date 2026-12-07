@extends('layouts.guest')

@section('title', 'Contact CityLink')

@section('content')
<header class="page-hero">
    <div class="container">
        <span class="badge bg-warning text-dark mb-3">Contact</span>
        <h1 class="display-4 fw-bold">Talk to CityLink support.</h1>
        <p class="lead mt-3">Send enquiries, complaints, partnership requests, or booking support messages.</p>
    </div>
</header>

<section class="py-5">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel-card p-4">
                    <form method="POST" action="{{ route('contact.submit') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control"></div>
                            <div class="col-md-12"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
                            <div class="col-md-12"><label class="form-label">Message</label><textarea name="message" rows="5" class="form-control" required></textarea></div>
                        </div>
                        <button class="btn btn-primary mt-3">Send Message</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="panel-card p-4 h-100">
                    <h2 class="h5">Support Channels</h2>
                    <div class="d-grid gap-3 mt-3">
                        <div><i class="bi bi-telephone me-2 text-success"></i>0201 330 6200</div>
                        <div><i class="bi bi-whatsapp me-2 text-success"></i>+234 700 000 0000</div>
                        <div><i class="bi bi-envelope me-2 text-success"></i>support@citylink.test</div>
                        <div><i class="bi bi-clock me-2 text-success"></i>Mon - Sat, 7 AM to 8 PM</div>
                    </div>
                    <hr>
                    <p class="text-muted mb-0">For urgent trip issues, include your booking reference so the operations team can find the ride quickly.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
