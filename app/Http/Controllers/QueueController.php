<?php
namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Client;
use App\Models\Service;
use App\Models\WalkInQueue;
use App\Events\NowServing;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function index()
    {
        $waiting = WalkInQueue::with(['client', 'artist', 'service'])
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'asc')->get();

        $serving = WalkInQueue::with(['client', 'artist', 'service'])
            ->where('status', 'serving')
            ->whereDate('created_at', today())
            ->orderBy('served_at', 'asc')->get();

        return view('queue.index', [
            'waiting' => $waiting,
            'serving' => $serving,
            'clients' => Client::orderBy('name')->get(),
            'artists' => Artist::where('is_active', true)->orderBy('name')->get(),
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'artist_id' => 'nullable|exists:artists,id',
            'service_id' => 'required|exists:services,id',
        ]);

        // Generate a simple queue number for the day
        $count = WalkInQueue::whereDate('created_at', today())->count();
        $validated['queue_number'] = 'A' . str_pad($count + 1, 2, '0', STR_PAD_LEFT);

        WalkInQueue::create($validated);

        NowServing::dispatch(); // <-- Add this
        return redirect()->route('queue.index')->with('success', 'Client added to the queue.');
    }

    public function serve(WalkInQueue $walkInQueue)
    {
        $walkInQueue->update(['status' => 'serving', 'served_at' => now()]);
        NowServing::dispatch(); // <-- Add this
        return redirect()->route('queue.index');
    }

    public function complete(WalkInQueue $walkInQueue)
    {
        $walkInQueue->update(['status' => 'completed']);
        NowServing::dispatch(); // <-- Add this
        return redirect()->route('queue.index');
    }

    public function display()
    {
        $serving = WalkInQueue::with('client', 'artist')
            ->where('status', 'serving')
            ->whereDate('created_at', today())
            ->orderBy('served_at', 'desc')
            ->limit(3)->get();

        $waiting = WalkInQueue::with('client')
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'asc')
            ->limit(5)->get();

        return view('queue.display', [
            'initialServing' => $serving,
            'initialWaiting' => $waiting,
        ]);
    }

    public function getQueueData()
    {
        $serving = WalkInQueue::with('client', 'artist')
            ->where('status', 'serving')
            ->whereDate('created_at', today())
            ->orderBy('served_at', 'desc')
            ->limit(3)->get();

        $waiting = WalkInQueue::with('client')
            ->where('status', 'waiting')
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'asc')
            ->limit(5)->get();

        return response()->json([
            'serving' => $serving,
            'waiting' => $waiting,
        ]);
    }
}