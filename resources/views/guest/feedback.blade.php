@extends('layouts.guest')

@section('title', 'Trip Feedback')

@section('content')
<header class="page-hero">
    <div class="container">
        <span class="badge bg-warning text-dark mb-3">Trip Feedback</span>
        <h1 class="display-4 fw-bold">Tell us about your CityLink trip.</h1>
        <p class="lead mt-3">Rate booking, terminal service, vehicle quality, driver conduct, and the overall trip experience.</p>
    </div>
</header>

<section class="py-5">
    <div class="container py-4">
        <div class="panel-card p-4">
            <form method="POST" action="{{ route('feedback.submit') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Phone</label><input name="phone" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">From</label><input class="form-control" placeholder="Pickup city"></div>
                    <div class="col-md-4"><label class="form-label">To</label><input class="form-control" placeholder="Destination"></div>
                    <div class="col-md-4"><label class="form-label">Trip date</label><input type="date" class="form-control"></div>
                    @foreach(['Booking experience', 'Terminal staff', 'Vehicle condition', 'Air conditioning', 'Driver behavior', 'Driving skill', 'Route knowledge'] as $label)
                        <div class="col-md-4">
                            <label class="form-label">{{ $label }}</label>
                            <select class="form-select">
                                <option>Excellent</option><option>Good</option><option>Average</option><option>Poor</option>
                            </select>
                        </div>
                    @endforeach
                    <div class="col-md-4">
                        <label class="form-label">Overall rating</label>
                        <select name="rating" class="form-select" required>
                            <option>Excellent</option><option>Good</option><option>Average</option><option>Poor</option>
                        </select>
                    </div>
                    <div class="col-12"><label class="form-label">Tell us more</label><textarea name="message" rows="5" class="form-control" required></textarea></div>
                </div>
                <button class="btn btn-primary mt-3">Send Feedback</button>
            </form>
        </div>
    </div>
</section>
@endsection
