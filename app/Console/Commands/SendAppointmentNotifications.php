<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Notifications\AftercareInstructions;
use App\Notifications\AppointmentReminder;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendAppointmentNotifications extends Command
{
    protected $signature = 'app:send-appointment-notifications';
    protected $description = 'Send SMS reminders and aftercare instructions for appointments.';

    public function handle()
    {
        $this->info('Sending appointment notifications...');

        // --- 1. Send Appointment Reminders ---
        $tomorrow = Carbon::tomorrow();
        $bookingsForReminder = Booking::with('client')
            ->where('status', 'confirmed')
            ->whereDate('start_time', $tomorrow)
            ->get();

        foreach ($bookingsForReminder as $booking) {
            // Ensure client and phone number exist
            if ($booking->client && $booking->client->phone) {
                $booking->client->notify(new AppointmentReminder($booking));
                $this->info("Reminder sent to {$booking->client->name} for booking #{$booking->id}");
            }
        }
        
        // --- 2. Send Aftercare Instructions ---
        $yesterday = Carbon::yesterday();
        $bookingsForAftercare = Booking::with('client')
            ->where('status', 'completed') // Only for completed tattoos
            ->whereDate('start_time', $yesterday)
            ->get();

        foreach ($bookingsForAftercare as $booking) {
            if ($booking->client && $booking->client->phone) {
                $booking->client->notify(new AftercareInstructions());
                $this->info("Aftercare sent to {$booking->client->name} for booking #{$booking->id}");
            }
        }

        $this->info('Done.');
        return 0;
    }
}