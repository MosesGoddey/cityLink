<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function dashboard()
    {
        $profile = auth()->user()->driverProfile()->with('vehicle')->first();
        $rides = Ride::with(['passenger', 'vehicle', 'payment'])
            ->where('driver_id', auth()->id())
            ->latest()
            ->get();

        return view('driver.dashboard', compact('profile', 'rides'));
    }

    public function updateAvailability(Request $request)
    {
        $data = $request->validate([
            'availability_status' => 'required|in:available,busy,offline',
            'current_latitude' => 'nullable|numeric',
            'current_longitude' => 'nullable|numeric',
        ]);

        auth()->user()->driverProfile?->update($data);

        return back()->with('success', 'Availability updated.');
    }

    public function updateRideStatus(Request $request, Ride $ride)
    {
        abort_unless($ride->driver_id === auth()->id(), 403);

        $data = $request->validate([
            'status' => 'required|in:en_route,arrived,in_progress,completed,cancelled',
        ]);

        $ride->update([
            'status' => $data['status'],
            'completed_at' => $data['status'] === 'completed' ? now() : $ride->completed_at,
        ]);

        if (in_array($data['status'], ['completed', 'cancelled'], true)) {
            auth()->user()->driverProfile?->update(['availability_status' => 'available']);
        }

        return back()->with('success', 'Trip status updated.');
    }
}
