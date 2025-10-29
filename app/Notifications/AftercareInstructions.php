<?php

namespace App\Notifications;

use App\Channels\ArkeselChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AftercareInstructions extends Notification
{
    use Queueable;

    public function __construct() {}

    public function via(object $notifiable): array
    {
        return [ArkeselChannel::class];
    }

    public function toArkesel(object $notifiable): string
    {
        $shopName = config('app.name', 'Sjinkand Beyond');
        return "Hi {$notifiable->name}! Hope you're loving the new ink. Remember to gently wash the area and apply a thin layer of approved aftercare cream. Let us know if you have any questions! - {$shopName}";
    }
}
