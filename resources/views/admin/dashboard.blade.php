@extends('layouts.app')

@section('title', 'CityLink Admin')
@section('page_title', 'Operations Dashboard')
@section('page_subtitle', 'Bookings, drivers, vehicles, payments, maintenance, and complaints')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md"><div class="card stat"><div class="card-body"><div class="text-muted small">Total rides</div><div class="h3 mb-0">{{ $metrics['rides'] }}</div></div></div></div>
    <div class="col-md"><div class="card stat"><div class="card-body"><div class="text-muted small">Available drivers</div><div class="h3 mb-0">{{ $metrics['activeDrivers'] }}</div></div></div></div>
    <div class="col-md"><div class="card stat"><div class="card-body"><div class="text-muted small">Vehicles due</div><div class="h3 mb-0">{{ $metrics['vehiclesDue'] }}</div></div></div></div>
    <div class="col-md"><div class="card stat"><div class="card-body"><div class="text-muted small">Revenue</div><div class="h3 mb-0">NGN {{ number_format($metrics['revenue'], 0) }}</div></div></div></div>
    <div class="col-md"><div class="card stat"><div class="card-body"><div class="text-muted small">Open complaints</div><div class="h3 mb-0">{{ $metrics['openComplaints'] }}</div></div></div></div>
</div>

<div class="row g-4">
    <div class="col-xl-4">
        <div class="card mb-4">
            <div class="card-header">Add Driver</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.drivers.store') }}">
                    @csrf
                    <input name="name" class="form-control mb-2" placeholder="Full name" required>
                    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                    <input name="phone" class="form-control mb-2" placeholder="Phone">
                    <input name="license_number" class="form-control mb-2" placeholder="License number" required>
                    <input name="city" value="Lagos" class="form-control mb-2" placeholder="City" required>
                    <input type="password" name="password" value="password" class="form-control mb-3" placeholder="Password" required>
                    <button class="btn btn-primary w-100">Create Driver</button>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Add Vehicle</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.vehicles.store') }}">
                    @csrf
                    <input name="plate_number" class="form-control mb-2" placeholder="Plate number" required>
                    <div class="row g-2">
                        <div class="col-6"><input name="make" class="form-control mb-2" placeholder="Make" required></div>
                        <div class="col-6"><input name="model" class="form-control mb-2" placeholder="Model" required></div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6"><input type="number" name="year" class="form-control mb-2" placeholder="Year"></div>
                        <div class="col-6"><input name="city" value="Lagos" class="form-control mb-2" placeholder="City" required></div>
                    </div>
                    <input type="number" name="mileage" class="form-control mb-2" placeholder="Mileage">
                    <label class="form-label small text-muted">Next service date</label>
                    <input type="date" name="next_service_date" class="form-control mb-2">
                    <select name="assigned_driver_id" class="form-select mb-3">
                        <option value="">Assign later</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary w-100">Add Vehicle</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="card mb-4">
            <div class="card-header">Recent Rides</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Reference</th><th>Passenger</th><th>Driver</th><th>Route</th><th>Status</th><th>Payment</th></tr></thead>
                    <tbody>
                        @forelse($rides as $ride)
                            <tr>
                                <td class="fw-semibold">{{ $ride->booking_reference }}</td>
                                <td>{{ $ride->passenger->name }}</td>
                                <td>{{ $ride->driver?->name ?? 'Unassigned' }}</td>
                                <td>{{ $ride->pickup_location }} to {{ $ride->destination }}</td>
                                <td><span class="badge bg-secondary text-capitalize">{{ str_replace('_', ' ', $ride->status) }}</span></td>
                                <td>{{ $ride->payment?->status ?? 'not recorded' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No rides yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">Record Payment</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.payments.store') }}">
                            @csrf
                            <select name="ride_id" class="form-select mb-2" required>
                                <option value="">Select ride</option>
                                @foreach($rides as $ride)
                                    <option value="{{ $ride->id }}">{{ $ride->booking_reference }} - {{ $ride->passenger->name }}</option>
                                @endforeach
                            </select>
                            <input type="number" step="0.01" name="amount" class="form-control mb-2" placeholder="Amount" required>
                            <select name="method" class="form-select mb-2">
                                @foreach(['cash', 'card', 'transfer', 'wallet'] as $method)<option value="{{ $method }}">{{ ucfirst($method) }}</option>@endforeach
                            </select>
                            <select name="status" class="form-select mb-3">
                                @foreach(['paid', 'pending', 'failed', 'refunded'] as $status)<option value="{{ $status }}">{{ ucfirst($status) }}</option>@endforeach
                            </select>
                            <button class="btn btn-primary w-100">Save Payment</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">Schedule Maintenance</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.maintenance.store') }}">
                            @csrf
                            <select name="vehicle_id" class="form-select mb-2" required>
                                <option value="">Select vehicle</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }} - {{ $vehicle->make }} {{ $vehicle->model }}</option>
                                @endforeach
                            </select>
                            <input type="date" name="service_date" class="form-control mb-2" required>
                            <input type="date" name="next_service_date" class="form-control mb-2">
                            <input type="number" step="0.01" name="cost" class="form-control mb-2" placeholder="Cost">
                            <select name="status" class="form-select mb-2">
                                <option value="scheduled">Scheduled</option>
                                <option value="completed">Completed</option>
                            </select>
                            <textarea name="description" rows="2" class="form-control mb-3" placeholder="Description" required></textarea>
                            <button class="btn btn-primary w-100">Save Maintenance</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">Fleet</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Plate</th><th>Vehicle</th><th>Driver</th><th>Next Service</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($vehicles as $vehicle)
                            <tr>
                                <td class="fw-semibold">{{ $vehicle->plate_number }}</td>
                                <td>{{ $vehicle->make }} {{ $vehicle->model }}</td>
                                <td>{{ $vehicle->driver?->name ?? 'Unassigned' }}</td>
                                <td>{{ $vehicle->next_service_date?->format('M d, Y') ?? 'Not set' }}</td>
                                <td><span class="badge bg-secondary text-capitalize">{{ $vehicle->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">Complaints</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Passenger</th><th>Subject</th><th>Status</th><th>Update</th></tr></thead>
                    <tbody>
                        @forelse($complaints as $complaint)
                            <tr>
                                <td>{{ $complaint->passenger->name }}</td>
                                <td>{{ $complaint->subject }}</td>
                                <td><span class="badge bg-info text-dark text-capitalize">{{ str_replace('_', ' ', $complaint->status) }}</span></td>
                                <td style="min-width: 260px;">
                                    <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm">
                                            @foreach(['open', 'in_review', 'resolved'] as $status)
                                                <option value="{{ $status }}" @selected($complaint->status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                                            @endforeach
                                        </select>
                                        <input name="admin_response" class="form-control form-control-sm" value="{{ $complaint->admin_response }}" placeholder="Response">
                                        <button class="btn btn-sm btn-primary">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No complaints.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
