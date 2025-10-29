<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // <-- IMPORT THE RULE CLASS

class ArtistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $artists = Artist::orderBy('name')->get();
        return view('artists.index', ['artists' => $artists]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('artists.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:artists,email',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string',
            'commission_rate' => 'required|numeric|min:0|max:100',
        ]);

        Artist::create($validated);

        return redirect()->route('artists.index')->with('success', 'Artist added successfully!');
    }

    /**
     * Display the specified resource.
     * We don't need a dedicated 'show' page for now, the list is enough.
     */
    public function show(Artist $artist)
    {
        return redirect()->route('artists.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Artist $artist)
    {
        $artist->load('portfolioImages'); // Eager load the images
        return view('artists.edit', ['artist' => $artist]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Artist $artist)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('artists')->ignore($artist->id), // Ignore this artist's current email
            ],
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'is_active' => 'required|boolean',
        ]);

        $artist->update($validated);

        return redirect()->route('artists.index')->with('success', 'Artist details updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Artist $artist)
    {
        $artist->delete();

        return redirect()->route('artists.index')->with('success', 'Artist deleted successfully.');
    }
}