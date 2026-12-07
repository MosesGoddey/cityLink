<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function home()
    {
        return view('welcome');
    }

    public function about()
    {
        return view('guest.about');
    }

    public function services()
    {
        return view('guest.services');
    }

    public function contact()
    {
        return view('guest.contact');
    }

    public function terms()
    {
        return view('guest.terms');
    }

    public function feedback()
    {
        return view('guest.feedback');
    }

    public function courierFeedback()
    {
        return view('guest.courier-feedback');
    }

    public function manageBooking(Request $request)
    {
        $ride = null;

        if ($request->filled('reference')) {
            $ride = Ride::with(['passenger', 'driver', 'vehicle', 'payment'])
                ->where('booking_reference', $request->reference)
                ->first();
        }

        return view('guest.manage-booking', [
            'ride' => $ride,
            'reference' => $request->reference,
            'searched' => $request->filled('reference'),
        ]);
    }

    public function supportReceived(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'message' => 'required|string|max:3000',
        ]);

        return back()->with('success', 'Thank you. CityLink support has received your message.');
    }

    public function feedbackReceived(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'rating' => 'required|string|max:30',
            'message' => 'required|string|max:3000',
        ]);

        return back()->with('success', 'Thank you for the feedback. It helps CityLink improve service quality.');
    }
}
