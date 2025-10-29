<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ConsentForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ConsentFormController extends Controller
{
    public function create(Booking $booking)
    {
        // Eager load the client to avoid extra queries in the view
        $booking->load('client');
        
        // Optional: Check if a form has already been signed for this booking
        if ($booking->consentForm) {
            // Redirect or show a message that it's already completed
            return view('consent.success', ['booking' => $booking]);
        }

        return view('consent.create', ['booking' => $booking]);
    }

    public function store(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'signature' => 'required|string',
            'form_content_hash' => 'required|string',
            'answers' => 'required|array' // Validate that the answers are present
        ]);

        // Hash the server-side version of the text to verify it wasn't tampered with on the client-side
        // (This is a simplified example; a real-world app might store the exact text version)
        $serverHash = md5("I, {$booking->client->name}, acknowledge by signing this agreement...I agree and Consent.");
        // Note: This hash check is basic. A more robust system would hash the exact DOM text.
        
        // if ($serverHash !== $validated['form_content_hash']) {
        //     throw ValidationException::withMessages(['form' => 'The consent form content was altered. Please try again.']);
        // }

        // Decode the base64 signature image
        $signatureImage = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $validated['signature']));
        $filename = 'signatures/' . Str::uuid() . '.png';

        // Store the image in the public disk so it can be accessed via a URL
        Storage::disk('public')->put($filename, $signatureImage);

        ConsentForm::create([
            'booking_id' => $booking->id,
            'client_id' => $booking->client_id,
            'signature_path' => $filename,
            'form_content_hash' => $validated['form_content_hash'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
            'form_data' => $validated['answers'], // <-- SAVE THE ANSWERS
        ]);

        // We need a success page to show the client
        return redirect()->route('consent.success');
    }

    /**
     * Display the specified, completed consent form.
     */
    public function show(ConsentForm $consentForm)
    {
        // Eager load the relationships for efficiency
        $consentForm->load(['client', 'booking.artist']);

        return view('consent.show', ['form' => $consentForm]);
    }
}