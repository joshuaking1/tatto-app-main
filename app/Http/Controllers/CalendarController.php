<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    /**
     * Display the main calendar view.
     */
    public function index()
    {
        $artists = Artist::where('is_active', true)->get();
        $services = Service::where('is_active', true)->get();
        $clients = Client::all();

        return view('calendar.index', [
            'artists' => $artists,
            'services' => $services,
            'clients' => $clients,
        ]);
    }

    /**
     * Fetch bookings and return as JSON for FullCalendar.
     */
    public function getBookings(Request $request)
    {
        // Fetch bookings from the database
        $bookings = Booking::with(['artist', 'service', 'client'])
            ->where('start_time', '>=', $request->start)
            ->where('end_time', '<=', $request->end)
            ->get();

        // Format the bookings into the event structure FullCalendar expects
        $events = $bookings->map(function ($booking) {
            // Use optional() to prevent errors if a client was deleted
            $clientName = optional($booking->client)->name ?? 'Deleted Client';
            
            return [
                'id'    => $booking->id,
                'title' => $booking->artist->name . ' - ' . $clientName,
                'start' => $booking->start_time->toIso8601String(),
                'end'   => $booking->end_time->toIso8601String(),
                'extendedProps' => [
                    'service' => $booking->service->name,
                    'status' => $booking->status,
                ]
            ];
        });

        return response()->json($events);
    }
}