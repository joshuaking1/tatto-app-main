<?php

namespace App\Rules;

use App\Models\Artist;
use App\Models\Booking;
use App\Models\Service;
use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class IsTimeSlotAvailable implements ValidationRule, DataAwareRule
{
    protected $data = [];
    protected $artist;

    public function __construct(Artist $artist)
    {
        $this->artist = $artist;
    }

    public function setData(array $data): static
    {
        $this->data = $data;
        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // --- Validation 1: Check if the time is in the past ---
        $requestedStartTime = Carbon::parse($value);
        if ($requestedStartTime->isPast()) {
            $fail('The selected time slot is in the past.');
            return;
        }

        // --- Validation 2: Check for double-booking ---
        $serviceId = $this->data['service_id'] ?? null;
        if (!$serviceId) {
            // This should be caught by other validation, but we check just in case
            $fail('A service must be selected.');
            return;
        }

        $service = Service::find($serviceId);
        $requestedEndTime = $requestedStartTime->copy()->addMinutes($service->duration_minutes);

        $conflictingBooking = Booking::where('artist_id', $this->artist->id)
            ->whereIn('status', ['confirmed', 'pending'])
            ->where(function ($query) use ($requestedStartTime, $requestedEndTime) {
                // Check if the new booking starts during an existing one
                $query->where(function ($q) use ($requestedStartTime) {
                    $q->where('start_time', '<', $requestedStartTime)
                      ->where('end_time', '>', $requestedStartTime);
                })
                // Check if the new booking ends during an existing one
                ->orWhere(function ($q) use ($requestedEndTime) {
                    $q->where('start_time', '<', $requestedEndTime)
                      ->where('end_time', '>', $requestedEndTime);
                })
                // Check if the new booking completely envelops an existing one
                ->orWhere(function ($q) use ($requestedStartTime, $requestedEndTime) {
                    $q->where('start_time', '>=', $requestedStartTime)
                      ->where('end_time', '<=', $requestedEndTime);
                });
            })->exists();

        if ($conflictingBooking) {
            $fail('This time slot is no longer available. Please select another time.');
        }
    }
}