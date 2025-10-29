<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Roddy\Arkesel\v1\Sms;

class ArkeselChannel
{
    public function send($notifiable, Notification $notification)
    {
        $message = $notification->toArkesel($notifiable);
        
        // Check if the notifiable model has a 'phone' attribute
        if (!$to = $notifiable->phone) {
            return;
        }

        // Format phone number for Arkesel (ensure it starts with country code)
        $formattedPhone = $this->formatPhoneNumber($to);

        try {
            $sms = Sms::recipient($formattedPhone)
                ->from(config('services.arkesel.sender_id', 'Sjinkand'))
                ->message($message)
                ->send();

            // Log successful SMS sending
            \Log::info('SMS sent successfully via Arkesel', [
                'recipient' => $formattedPhone,
                'message' => $message,
                'response' => $sms
            ]);

        } catch (\Exception $e) {
            // Log SMS sending errors
            \Log::error('Failed to send SMS via Arkesel', [
                'recipient' => $formattedPhone,
                'message' => $message,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Format phone number for Arkesel
     * Arkesel expects phone numbers in international format (e.g., 233XXXXXXXXX)
     */
    private function formatPhoneNumber($phone)
    {
        // Remove any non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // If phone doesn't start with country code, add Ghana's country code (233)
        if (!str_starts_with($phone, '233')) {
            // Remove leading 0 if present
            if (str_starts_with($phone, '0')) {
                $phone = substr($phone, 1);
            }
            $phone = '233' . $phone;
        }
        
        return $phone;
    }
}

