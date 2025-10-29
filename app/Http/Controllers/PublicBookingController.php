<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Service;
use App\Rules\IsTimeSlotAvailable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
// We can re-use our PaymentController logic, but it's better to keep it separate.
// Let's copy the Paystack logic here for a self-contained public flow.
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PublicBookingController extends Controller
{
    // Home page: Show service selection for online booking
    public function showServiceSelection()
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        return view('public.service-selection', ['services' => $services]);
    }

    // Page 1: Show all artists (moved from home)
    public function showArtistList()
    {
        $artists = Artist::where('is_active', true)->with('portfolioImages')->get();
        return view('public.artist-list', ['artists' => $artists]);
    }

    // Page 2: Show a single artist's profile
    public function showArtistProfile(Artist $artist)
    {
        $artist->load('portfolioImages');
        return view('public.artist-profile', ['artist' => $artist]);
    }

    // Page 3, Step 1: Show the main booking form with service selection
    public function showBookingForm(Artist $artist)
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        return view('public.booking-form', [
            'artist' => $artist,
            'services' => $services
        ]);
    }

    // Final Step: Process the entire booking and redirect to Paystack
    public function processBooking(Request $request, Artist $artist)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'client_name' => 'required|string|max:255',
            'client_email' => 'required|email|max:255',
            'client_phone' => 'required|string|max:20',
            // Apply our new custom rule to the start_time
            'start_time' => [
                'required',
                'date',
                new IsTimeSlotAvailable($artist) // <-- Our new rule
            ],
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $startTime = \Carbon\Carbon::parse($validated['start_time']);
        $endTime = $startTime->copy()->addMinutes($service->duration_minutes);

        // Find or create the client - check by email first, then phone
        $client = Client::where('email', $validated['client_email'])->first();
        
        if (!$client) {
            $client = Client::where('phone', $validated['client_phone'])->first();
        }
        
        if (!$client) {
            $client = Client::create([
                'name' => $validated['client_name'],
                'email' => $validated['client_email'],
                'phone' => $validated['client_phone']
            ]);
        } else {
            // Update client info if it exists but has different details
            $client->update([
                'name' => $validated['client_name'],
                'email' => $validated['client_email'],
                'phone' => $validated['client_phone']
            ]);
        }

        // Create the booking with 'confirmed' status (no deposit required)
        $booking = Booking::create([
            'artist_id' => $artist->id,
            'service_id' => $service->id,
            'client_id' => $client->id,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => 'confirmed', // Directly confirmed without payment
            'deposit_paid' => 0, // No deposit required
        ]);

        // Handle reference image upload if provided
        if ($request->hasFile('reference_image')) {
            $file = $request->file('reference_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('reference-images', $filename, 'public');
            $booking->update(['reference_image_path' => $path]);
        }

        // Send confirmation email
        try {
            \Mail::to($client->email)->send(new \App\Mail\BookingConfirmation($booking));
        } catch (\Exception $e) {
            Log::error('Failed to send booking confirmation email: ' . $e->getMessage());
        }

        // Redirect to success page
        return redirect()->route('public.booking.success', ['booking' => $booking->id]);
    }

    // Confirmation page after successful booking
    public function showSuccessPage(Request $request)
    {
        $bookingId = $request->query('booking');
        
        if (!$bookingId) {
            return redirect()->route('public.home')->with('error', 'Booking reference was not found. Please contact the studio.');
        }

        $booking = Booking::with(['artist', 'service', 'client'])->find($bookingId);
        
        if (!$booking) {
            return redirect()->route('public.home')->with('error', 'Booking not found. Please contact the studio.');
        }

        return view('public.booking-success', ['booking' => $booking]);
    }

    // Online booking form (no artist selection)
    public function showOnlineBookingForm(Request $request)
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $selectedServiceId = $request->get('service_id');
        
        return view('public.online-booking-form', [
            'services' => $services,
            'selectedServiceId' => $selectedServiceId
        ]);
    }

    // Process online booking (no artist selection)
    public function processOnlineBooking(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'client_name' => 'required|string|max:255',
            'client_email' => 'required|email|max:255',
            'client_phone' => 'required|string|max:20',
            'start_time' => 'required|date',
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $startTime = \Carbon\Carbon::parse($validated['start_time']);
        $endTime = $startTime->copy()->addMinutes($service->duration_minutes);

        // Find or create the client
        $client = Client::where('email', $validated['client_email'])->first();
        
        if (!$client) {
            $client = Client::where('phone', $validated['client_phone'])->first();
        }
        
        if (!$client) {
            $client = Client::create([
                'name' => $validated['client_name'],
                'email' => $validated['client_email'],
                'phone' => $validated['client_phone']
            ]);
        } else {
            // Update client info if it exists but has different details
            $client->update([
                'name' => $validated['client_name'],
                'email' => $validated['client_email'],
                'phone' => $validated['client_phone']
            ]);
        }

        // For online bookings, we'll assign to the first available artist or create a general booking
        $artist = Artist::where('is_active', true)->first();
        
        if (!$artist) {
            return redirect()->back()->with('error', 'No artists available for online booking. Please contact the studio directly.');
        }

        // Create the booking
        $booking = Booking::create([
            'artist_id' => $artist->id,
            'service_id' => $service->id,
            'client_id' => $client->id,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => 'confirmed',
            'deposit_paid' => 0,
            'notes' => 'Online booking - artist to be confirmed'
        ]);

        // Handle reference image upload if provided
        if ($request->hasFile('reference_image')) {
            $file = $request->file('reference_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('reference-images', $filename, 'public');
            $booking->update(['reference_image_path' => $path]);
        }

        // Send confirmation email
        try {
            \Mail::to($client->email)->send(new \App\Mail\BookingConfirmation($booking));
        } catch (\Exception $e) {
            Log::error('Failed to send booking confirmation email: ' . $e->getMessage());
        }

        // Redirect to success page
        return redirect()->route('public.booking.success', ['booking' => $booking->id]);
    }

    // API endpoint for artist availability
    public function getArtistAvailability(Request $request, Artist $artist)
    {
        $request->validate(['month' => 'required|date_format:Y-m']);
        $startOfMonth = \Carbon\Carbon::parse($request->month . '-01')->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $bookings = Booking::where('artist_id', $artist->id)
            ->whereBetween('start_time', [$startOfMonth, $endOfMonth])
            ->whereIn('status', ['confirmed', 'pending'])
            ->get(['start_time', 'end_time']);

        return response()->json($bookings);
    }
}