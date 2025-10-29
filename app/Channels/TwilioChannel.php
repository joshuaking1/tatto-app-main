<?php
namespace App\Channels;

use Illuminate\Notifications\Notification;
use Twilio\Rest\Client;

class TwilioChannel
{
    public function send($notifiable, Notification $notification)
    {
        $message = $notification->toTwilio($notifiable);
        
        // Check if the notifiable model has a 'phone' attribute
        if (!$to = $notifiable->phone) {
            return;
        }

        $twilio = new Client(config('services.twilio.sid'), config('services.twilio.token'));

        $twilio->messages->create($to, [
            'from' => config('services.twilio.from'),
            'body' => $message,
        ]);
    }
}
