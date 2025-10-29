<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    // We will add a rule to prevent double booking
    private function validateBooking(Request $request, Booking $booking = null)
    {
        $rules = [
            'artist_id' => 'required|exists:artists,id',
            'service_id' => 'required|exists:services,id',
            'client_id' => 'required|exists:clients,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ];

        $validated = $request->validate($rules);

        // Check for booking conflicts
        $conflict = Booking::where('artist_id', $validated['artist_id'])
            ->where(function ($query) use ($validated) {
                $query->where(function ($q) use ($validated) {
                    $q->where('start_time', '>=', $validated['start_time'])
                      ->where('start_time', '<', $validated['end_time']);
                })->orWhere(function ($q) use ($validated) {
                    $q->where('end_time', '>', $validated['start_time'])
                      ->where('end_time', '<=', $validated['end_time']);
                });
            });
        
        // If we are updating, exclude the current booking from the conflict check
        if ($booking) {
            $conflict->where('id', '!=', $booking->id);
        }

        if ($conflict->exists()) {
            throw ValidationException::withMessages([
                'conflict' => 'This time slot is already booked for the selected artist.'
            ]);
        }

        return $validated;
    }

    public function store(Request $request)
    {
        $validatedData = $this->validateBooking($request);
        $request->validate(['reference_image' => 'nullable|image|max:2048']); // Validate image separately

        if ($request->hasFile('reference_image')) {
            $validatedData['reference_image_path'] = $request->file('reference_image')->store('references', 'public');
        }

        $booking = Booking::create($validatedData);
        return response()->json($booking, 201);
    }

    public function show(Booking $booking)
    {
        // Return the full booking data for the edit modal
        return response()->json($booking);
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $this->validateBooking($request, $booking);
        $booking->update($validated);
        return response()->json($booking);
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return response()->json(null, 204); // 204 No Content
    }
}