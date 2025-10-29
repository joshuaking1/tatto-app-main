<?php

namespace App\Events;

use App\Models\WalkInQueue; // Import the model
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast; // Implement this
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NowServing implements ShouldBroadcast // <-- Implement ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $serving;
    public $waiting;

    /**
     * Create a new event instance.
     */
    public function __construct()
    {
        // Fetch the current state of the queue whenever the event is fired
        $this->serving = WalkInQueue::with('client', 'artist')
            ->where('status', 'serving')
            ->whereDate('created_at', today())
            ->orderBy('served_at', 'desc')
            ->limit(3)->get();

        $this->waiting = WalkInQueue::with('client')
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'asc')
            ->limit(5)->get();
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        // This will be a public channel that anyone can listen to
        return [
            new Channel('queue-display'),
        ];
    }
}