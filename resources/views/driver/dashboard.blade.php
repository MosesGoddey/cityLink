@extends('layouts.app')

@section('title', 'Driver Dashboard')
@section('page_title', 'Driver Console')
@section('page_subtitle', 'Update availability and trip progress')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Availability</div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="text-muted small">Assigned vehicle</div>
                    <div class="fw-semibold">{{ $profile?->vehicle?->plate_number ?? 'No vehicle assigned' }}</div>
                </div>
                <form method="POST" action="{{ route('driver.availability.update') }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="availability_status" class="form-select">
                            @foreach(['available', 'busy', 'offline'] as $status)
                                <option value="{{ $status }}" @selected($profile?->availability_status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-6 mb-3">
                            <label class="form-label">Latitude</label>
                            <input name="current_latitude" value="{{ $profile?->current_latitude }}" class="form-control">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Longitude</label>
                            <input name="current_longitude" value="{{ $profile?->current_longitude }}" class="form-control">
                        </div>
                    </div>
                    <button class="btn btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Assigned Trips</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Ride</th><th>Passenger</th><th>Route</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($rides as $ride)
                            <tr>
                                <td class="fw-semibold">{{ $ride->booking_reference }}</td>
                                <td>{{ $ride->passenger->name }}</td>
                                <td>{{ $ride->pickup_location }} to {{ $ride->destination }}</td>
                                <td><span class="badge bg-secondary text-capitalize">{{ str_replace('_', ' ', $ride->status) }}</span></td>
                                <td style="min-width: 180px;">
                                    <form method="POST" action="{{ route('driver.rides.status', $ride) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm">
                                            @foreach(['en_route', 'arrived', 'in_progress', 'completed', 'cancelled'] as $status)
                                                <option value="{{ $status }}" @selected($ride->status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-sm btn-primary">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No assigned trips.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
