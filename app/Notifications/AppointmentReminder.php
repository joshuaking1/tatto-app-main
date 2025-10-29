<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Channels\ArkeselChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class AppointmentReminder extends Notification
{
    use Queueable;

    protected $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function via(object $notifiable): array
    {
        return [ArkeselChannel::class];
    }
    
    public function toArkesel(object $notifiable): string
    {
        $artistName = $this->booking->artist->name;
        $bookingTime = $this->booking->start_time->format('g:i A');
        $shopName = config('app.name', 'Sjinkand Beyond');

        return "Hi {$notifiable->name}, this is a reminder for your tattoo appointment with {$artistName} tomorrow at {$bookingTime}. See you soon! - {$shopName}";
    }
}
