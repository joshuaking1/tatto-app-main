<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('clients.index') }}" class="text-gray-400 hover:text-gray-600 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h2 class="text-xl font-semibold leading-tight">
                Client Profile: {{ $client->name }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left Column: Client Details -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Contact Information</h3>
                        <div class="space-y-3 text-sm text-gray-700 dark:text-gray-300">
                            <p><strong class="font-semibold">Phone:</strong> {{ $client->phone }}</p>
                            <p><strong class="font-semibold">Email:</strong> {{ $client->email ?? 'Not provided' }}</p>
                            <p><strong class="font-semibold">Date of Birth:</strong> {{ $client->date_of_birth ? \Carbon\Carbon::parse($client->date_of_birth)->format('F j, Y') : 'Not provided' }}</p>
                        </div>
                        
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mt-6 mb-4">Notes</h3>
                        <div class="text-sm text-gray-700 dark:text-gray-300 prose dark:prose-invert max-w-none">
                            {!! nl2br(e($client->notes)) !!}
                        </div>
                        
                        {{-- Placeholder for total spend, etc. --}}
                    </div>
                </div>

                <!-- Right Column: Booking History -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Booking History</h3>
                            <div class="space-y-4">
                                @forelse ($client->bookings as $booking)
                                    <div class="p-4 border rounded-lg dark:border-gray-700">
                                        <div class="flex flex-col sm:flex-row justify-between">
                                            <div>
                                                <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $booking->service->name }}</p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400">with {{ $booking->artist->name }}</p>
                                            </div>
                                            <div class="text-sm text-gray-600 dark:text-gray-300 mt-2 sm:mt-0 text-left sm:text-right">
                                                <p>{{ $booking->start_time->format('F j, Y') }}</p>
                                                <p class="text-xs">{{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}</p>
                                            </div>
                                        </div>
                                        <div class="mt-3 border-t dark:border-gray-600 pt-3 flex items-center justify-between">
                                            <span class="text-sm font-medium
                                                @switch($booking->status)
                                                    @case('confirmed') text-primary-600 @break
                                                    @case('completed') text-green-600 @break
                                                    @case('cancelled') text-red-600 @break
                                                    @default text-gray-500
                                                @endswitch">
                                                {{ ucfirst($booking->status) }}
                                            </span>

                                            @if ($booking->consentForm)
                                                <a href="{{ route('consent.show', $booking->consentForm) }}" class="inline-flex items-center gap-2 text-sm text-primary-600 dark:text-primary-400 font-semibold hover:underline">
                                                    View Signed Form
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                                </a>
                                            @else
                                                <a href="{{ route('consent.create', $booking) }}" target="_blank" class="text-sm text-yellow-600 dark:text-yellow-500 font-semibold hover:underline">
                                                    Awaiting Signature
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-gray-500">This client has no booking history.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>