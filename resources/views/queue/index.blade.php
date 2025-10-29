<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">Walk-in Queue Management</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Add to Queue Form -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Add Client to Queue</h3>
                    <form action="{{ route('queue.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <x-input-label for="client_id" value="Client" />
                            <select name="client_id" id="client_id" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm" required>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="service_id" value="Service" />
                            <select name="service_id" id="service_id" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm" required>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="artist_id" value="Assign to Artist (Optional)" />
                            <select name="artist_id" id="artist_id" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                                <option value="">First Available</option>
                                @foreach($artists as $artist)
                                    <option value="{{ $artist->id }}">{{ $artist->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-primary-button>Add to Queue</x-primary-button>
                    </form>
                </div>
            </div>

            <!-- Live Queue Display -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Now Serving -->
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-primary-600 dark:text-primary-400 mb-4">Now Serving</h3>
                    <div class="space-y-3">
                        @forelse($serving as $item)
                            <div class="flex justify-between items-center p-3 bg-primary-50 dark:bg-primary-800/20 rounded-lg">
                                <div>
                                    <p class="font-bold text-gray-800 dark:text-white">{{ $item->queue_number }} - {{ $item->client->name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">with {{ $item->artist->name ?? 'First Available' }}</p>
                                </div>
                                <form action="{{ route('queue.complete', $item) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-sm font-semibold text-primary-700 hover:text-primary-900">Mark as Completed</button>
                                </form>
                            </div>
                        @empty
                            <p class="text-gray-500">No clients are currently being served.</p>
                        @endforelse
                    </div>
                </div>
                <!-- Waiting List -->
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-yellow-600 dark:text-yellow-400 mb-4">Waiting List</h3>
                    <div class="space-y-3">
                        @forelse($waiting as $item)
                            <div class="flex justify-between items-center p-3 bg-yellow-50 dark:bg-yellow-800/20 rounded-lg">
                                <div>
                                    <p class="font-bold text-gray-800 dark:text-white">{{ $item->queue_number }} - {{ $item->client->name }}</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">for {{ $item->service->name }}</p>
                                </div>
                                <form action="{{ route('queue.serve', $item) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-sm font-semibold text-primary-700 hover:text-primary-900">Call Next</button>
                                </form>
                            </div>
                        @empty
                            <p class="text-gray-500">The waiting list is empty.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>