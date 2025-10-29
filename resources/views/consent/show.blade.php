<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('clients.show', $form->client) }}" class="text-gray-400 hover:text-gray-600 mr-4" title="Back to Client Profile">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h2 class="text-xl font-semibold leading-tight">
                Signed Consent Form - {{ $form->client->name }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg p-8">
                
                <!-- Header -->
                <div class="text-center border-b border-gray-700 pb-4 mb-6">
                    <h1 class="text-4xl font-serif font-bold text-gray-900 dark:text-white">SJ Ink & Beyond</h1>
                    <p class="text-lg text-gray-500 dark:text-gray-400 mt-1">The Artistry you love</p>
                    <p class="text-xl font-semibold text-gray-800 dark:text-gray-200 mt-4">Client Record/History and Consent</p>
                </div>

                <!-- Client Info -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-lg mb-8">
                    <div><strong>Name:</strong> {{ $form->client->name }}</div>
                    <div><strong>Phone:</strong> {{ $form->client->phone }}</div>
                    <div><strong>City:</strong> <span class="font-light">{{ $form->form_data['city'] ?? 'N/A' }}</span></div>
                </div>

                <!-- Medical Answers Display -->
                <div>
                    <h2 class="text-lg font-bold uppercase tracking-wider text-center text-gray-400 mb-4">Medical Information Provided</h2>
                    <div class="space-y-3 text-sm">
                        @if($form->form_data && is_array($form->form_data))
                            @foreach($form->form_data as $questionKey => $answer)
                                @if($questionKey !== 'city')
                                    <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-700 py-2">
                                        <span class="text-gray-600 dark:text-gray-400">{{ ucwords(str_replace('_', ' ', $questionKey)) }}:</span>
                                        <span class="font-semibold text-gray-800 dark:text-gray-200 text-right">{{ ucfirst($answer) ?: 'Not provided' }}</span>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <div class="text-center text-gray-500 dark:text-gray-400 py-4">
                                <p>No detailed medical information was collected for this consent form.</p>
                                <p class="text-sm mt-1">This form was signed before the detailed questionnaire was implemented.</p>
                            </div>
                        @endif
                    </div>
                </div>

                @if($form->booking->reference_image_path)
                    <div class="mt-8">
                        <h2 class="text-lg font-bold uppercase tracking-wider text-center text-gray-400 mb-4">Tattoo Reference Image</h2>
                        <div class="flex justify-center p-4 border border-gray-300 dark:border-gray-600 rounded-lg">
                            <img src="{{ Storage::url($form->booking->reference_image_path) }}" alt="Tattoo Reference" class="max-w-xs rounded-md">
                        </div>
                        <p class="text-xs text-center text-gray-500 mt-2">The client has provided the above image as a reference for the agreed-upon tattoo design.</p>
                    </div>
                @endif

                <!-- Release Statement (for context) -->
                <div class="mt-8">
                    <h2 class="text-lg font-bold text-center text-gray-400">Release Statement Acknowledged</h2>
                    <p class="text-xs text-center text-gray-500 mt-1">(The client agreed to the full release statement)</p>
                </div>

                <!-- Signature & Details -->
                <div class="mt-8 pt-6 border-t border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Verification</h3>
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Client Signature:</p>
                            <div class="mt-2 p-4 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700/50">
                                <img src="{{ Storage::url($form->signature_path) }}" alt="Client Signature" class="max-w-full h-auto">
                            </div>
                        </div>
                        <div class="space-y-3 text-sm">
                            <p><strong class="text-gray-500 dark:text-gray-400">Signed On:</strong><br> <span class="font-mono">{{ $form->created_at->format('F j, Y \a\t g:i A') }}</span></p>
                            <p><strong class="text-gray-500 dark:text-gray-400">Signed From IP Address:</strong><br> <span class="font-mono">{{ $form->ip_address }}</span></p>
                            <p><strong class="text-gray-500 dark:text-gray-400">Artist for this Session:</strong><br> <span class="font-mono">{{ $form->booking->artist->name ?? 'N/A' }}</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
