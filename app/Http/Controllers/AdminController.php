<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\DriverProfile;
use App\Models\MaintenanceRecord;
use App\Models\Payment;
use App\Models\Ride;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'metrics' => [
                'rides' => Ride::count(),
                'activeDrivers' => DriverProfile::where('availability_status', 'available')->count(),
                'vehiclesDue' => Vehicle::whereDate('next_service_date', '<=', now()->addDays(7))->count(),
                'revenue' => Payment::where('status', 'paid')->sum('amount'),
                'openComplaints' => Complaint::where('status', '!=', 'resolved')->count(),
            ],
            'drivers' => User::with('driverProfile.vehicle')->where('role', 'driver')->latest()->get(),
            'vehicles' => Vehicle::with('driver')->latest()->get(),
            'rides' => Ride::with(['passenger', 'driver', 'vehicle', 'payment'])->latest()->take(15)->get(),
            'payments' => Payment::with('ride.passenger')->latest()->take(15)->get(),
            'maintenanceRecords' => MaintenanceRecord::with('vehicle')->latest()->take(15)->get(),
            'complaints' => Complaint::with(['passenger', 'ride'])->latest()->get(),
        ]);
    }

    public function storeDriver(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'license_number' => 'required|string|max:100|unique:driver_profiles,license_number',
            'city' => 'required|string|max:100',
            'password' => 'required|string|min:6',
        ]);

        $driver = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'driver',
            'is_active' => true,
        ]);

        DriverProfile::create([
            'user_id' => $driver->id,
            'license_number' => $data['license_number'],
            'city' => $data['city'],
            'availability_status' => 'available',
        ]);

        return back()->with('success', 'Driver created and marked available.');
    }

    public function storeVehicle(Request $request)
    {
        $data = $request->validate([
            'plate_number' => 'required|string|max:50|unique:vehicles,plate_number',
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'nullable|integer|min:1990|max:2035',
            'city' => 'required|string|max:100',
            'mileage' => 'nullable|integer|min:0',
            'next_service_date' => 'nullable|date',
            'assigned_driver_id' => 'nullable|exists:users,id',
        ]);

        Vehicle::create($data + ['status' => 'active']);

        return back()->with('success', 'Vehicle added to the fleet.');
    }

    public function storeMaintenance(Request $request)
    {
        $data = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_date' => 'required|date',
            'description' => 'required|string|max:2000',
            'cost' => 'nullable|numeric|min:0',
            'next_service_date' => 'nullable|date',
            'status' => 'required|in:scheduled,completed',
        ]);

        MaintenanceRecord::create($data);

        Vehicle::whereKey($data['vehicle_id'])->update([
            'last_service_date' => $data['status'] === 'completed' ? $data['service_date'] : null,
            'next_service_date' => $data['next_service_date'] ?? null,
            'status' => $data['status'] === 'scheduled' ? 'maintenance' : 'active',
        ]);

        return back()->with('success', 'Maintenance record saved.');
    }

    public function storePayment(Request $request)
    {
        $data = $request->validate([
            'ride_id' => 'required|exists:rides,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|in:cash,card,transfer,wallet',
            'status' => 'required|in:pending,paid,failed,refunded',
        ]);

        Payment::updateOrCreate(
            ['ride_id' => $data['ride_id']],
            $data + [
                'reference' => 'PAY-' . Str::upper(Str::random(8)),
                'paid_at' => $data['status'] === 'paid' ? now() : null,
            ]
        );

        return back()->with('success', 'Payment recorded.');
    }

    public function updateComplaint(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'status' => 'required|in:open,in_review,resolved',
            'admin_response' => 'nullable|string|max:2000',
        ]);

        $complaint->update($data);

        return back()->with('success', 'Complaint updated.');
    }
}
