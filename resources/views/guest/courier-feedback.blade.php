@extends('layouts.guest')

@section('title', 'Courier Feedback')

@section('content')
<header class="page-hero">
    <div class="container">
        <span class="badge bg-warning text-dark mb-3">Courier Feedback</span>
        <h1 class="display-4 fw-bold">Tell us about your parcel experience.</h1>
        <p class="lead mt-3">Share parcel route, courier code, staff handling, parcel condition, and overall service rating.</p>
    </div>
</header>

<section class="py-5">
    <div class="container py-4">
        <div class="panel-card p-4">
            <form method="POST" action="{{ route('courier-feedback.submit') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
                    <div class="col-md-3"><label class="form-label">From</label><input class="form-control"></div>
                    <div class="col-md-3"><label class="form-label">To</label><input class="form-control"></div>
                    <div class="col-md-3"><label class="form-label">Sent date</label><input type="date" class="form-control"></div>
                    <div class="col-md-3"><label class="form-label">Courier code</label><input class="form-control" placeholder="CLX12345"></div>
                    <div class="col-md-4">
                        <label class="form-label">Staff treatment</label>
                        <select class="form-select"><option>Excellent</option><option>Good</option><option>Average</option><option>Poor</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Parcel condition</label>
                        <select class="form-select"><option>Excellent</option><option>Good</option><option>Damaged</option><option>Missing item</option></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Overall rating</label>
                        <select name="rating" class="form-select" required><option>Excellent</option><option>Good</option><option>Average</option><option>Poor</option></select>
                    </div>
                    <div class="col-12"><label class="form-label">Tell us more</label><textarea name="message" rows="5" class="form-control" required></textarea></div>
                </div>
                <button class="btn btn-primary mt-3">Send Courier Feedback</button>
            </form>
        </div>
    </div>
</section>
@endsection
