<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\DriverProfile;
use App\Models\Ride;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PassengerController extends Controller
{
    public function dashboard()
    {
        $rides = Ride::with(['driver', 'vehicle', 'payment'])
            ->where('passenger_id', auth()->id())
            ->latest()
            ->get();

        $complaints = Complaint::where('passenger_id', auth()->id())->latest()->get();

        return view('passenger.dashboard', compact('rides', 'complaints'));
    }

    public function bookRide(Request $request)
    {
        $data = $request->validate([
            'pickup_location' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'pickup_latitude' => 'nullable|numeric',
            'pickup_longitude' => 'nullable|numeric',
            'fare' => 'required|numeric|min:500',
        ]);

        $driverProfile = DriverProfile::with('user')
            ->where('city', $data['city'])
            ->where('availability_status', 'available')
            ->whereHas('user', fn ($query) => $query->where('is_active', true))
            ->first();

        $vehicle = $driverProfile
            ? Vehicle::where('assigned_driver_id', $driverProfile->user_id)->where('status', 'active')->first()
            : null;

        $ride = Ride::create([
            ...$data,
            'booking_reference' => 'CL-' . now()->format('ymd') . '-' . Str::upper(Str::random(5)),
            'passenger_id' => auth()->id(),
            'driver_id' => $driverProfile?->user_id,
            'vehicle_id' => $vehicle?->id,
            'status' => $driverProfile ? 'assigned' : 'pending',
            'requested_at' => now(),
            'confirmed_at' => $driverProfile ? now() : null,
        ]);

        if ($driverProfile) {
            $driverProfile->update(['availability_status' => 'busy']);
        }

        $message = $driverProfile
            ? "Ride {$ride->booking_reference} booked and assigned to {$driverProfile->user->name}."
            : "Ride {$ride->booking_reference} booked. No driver is currently available in {$data['city']}.";

        return back()->with('success', $message);
    }

    public function storeComplaint(Request $request)
    {
        $data = $request->validate([
            'ride_id' => 'nullable|exists:rides,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        Complaint::create([
            ...$data,
            'passenger_id' => auth()->id(),
            'status' => 'open',
        ]);

        return back()->with('success', 'Complaint submitted. Support will review it from the admin dashboard.');
    }
}
