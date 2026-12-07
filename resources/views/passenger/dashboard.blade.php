@extends('layouts.app')

@section('title', 'Passenger Dashboard')
@section('page_title', 'Passenger Dashboard')
@section('page_subtitle', 'Book rides, track trips, and submit complaints')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Book a Ride</div>
            <div class="card-body">
                <form method="POST" action="{{ route('passenger.rides.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pickup location</label>
                        <input name="pickup_location" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Destination</label>
                        <input name="destination" class="form-control" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">City</label>
                            <input name="city" value="Lagos" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fare</label>
                            <input type="number" name="fare" value="3500" min="500" class="form-control" required>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100"><i class="bi bi-send me-1"></i> Confirm Booking</button>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">Submit Complaint</div>
            <div class="card-body">
                <form method="POST" action="{{ route('passenger.complaints.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Related ride</label>
                        <select name="ride_id" class="form-select">
                            <option value="">General complaint</option>
                            @foreach($rides as $ride)
                                <option value="{{ $ride->id }}">{{ $ride->booking_reference }} - {{ $ride->destination }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input name="subject" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" rows="3" class="form-control" required></textarea>
                    </div>
                    <button class="btn btn-outline-primary w-100">Send Complaint</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">My Trips</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Route</th>
                            <th>Driver</th>
                            <th>Status</th>
                            <th>Fare</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rides as $ride)
                            <tr>
                                <td class="fw-semibold">{{ $ride->booking_reference }}</td>
                                <td>{{ $ride->pickup_location }} to {{ $ride->destination }}</td>
                                <td>{{ $ride->driver?->name ?? 'Awaiting driver' }}</td>
                                <td><span class="badge bg-secondary text-capitalize">{{ str_replace('_', ' ', $ride->status) }}</span></td>
                                <td>NGN {{ number_format($ride->fare, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No rides yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Complaint History</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Subject</th><th>Status</th><th>Response</th></tr></thead>
                    <tbody>
                        @forelse($complaints as $complaint)
                            <tr>
                                <td>{{ $complaint->subject }}</td>
                                <td><span class="badge bg-info text-dark text-capitalize">{{ str_replace('_', ' ', $complaint->status) }}</span></td>
                                <td>{{ $complaint->admin_response ?? 'Pending review' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No complaints submitted.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
