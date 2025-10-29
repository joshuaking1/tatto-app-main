<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        return view('clients.index', [
            'clients' => Client::orderBy('name')->get()
        ]);
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:clients,email',
            'phone' => 'required|string|max:20|unique:clients,phone',
            'date_of_birth' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        Client::create($validated);

        return redirect()->route('clients.index')->with('success', 'Client added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        // Eager load the relationships to prevent N+1 query problems
        $client->load([
            'bookings' => function ($query) {
                // Order the bookings from newest to oldest
                $query->orderBy('start_time', 'desc');
            },
            'bookings.artist',      // Load the artist for each booking
            'bookings.service',     // Load the service for each booking
            'bookings.consentForm'  // Load the consent form for each booking
        ]);

        return view('clients.show', ['client' => $client]);
    }
    
    // We will implement edit/update/destroy later
}