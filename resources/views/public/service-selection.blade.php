<x-public-layout>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white">Book Your Appointment</h1>
            <p class="mt-4 text-lg text-gray-400">Choose a service and we'll assign you to the best available artist.</p>
        </div>

        <div class="max-w-4xl mx-auto">
            <!-- Service Selection -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach($services as $service)
                    <div class="bg-gray-800 rounded-lg p-6 border-2 border-gray-700 hover:border-primary-500 transition-colors cursor-pointer service-card" data-service-id="{{ $service->id }}" data-duration="{{ $service->duration_minutes }}">
                        <h3 class="text-xl font-bold text-white mb-2">{{ $service->name }}</h3>
                        <p class="text-gray-400 mb-4">{{ $service->duration_minutes }} minutes</p>
                        <div class="text-2xl font-bold text-primary-400">GHS {{ number_format($service->price, 2) }}</div>
                    </div>
                @endforeach
            </div>

            <!-- Action Buttons -->
            <div class="text-center space-y-4">
                <button id="book-online-btn" class="bg-primary-600 text-white font-semibold px-8 py-4 rounded-lg hover:bg-primary-700 transition-colors text-lg disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                    Book Online (Any Artist)
                </button>
                <p class="text-sm text-gray-400">We'll assign you to the best available artist</p>
                <div class="text-gray-400">
                    <p>or</p>
                </div>
                <a href="{{ route('public.artists') }}" class="inline-block bg-gray-700 text-white font-semibold px-8 py-4 rounded-lg hover:bg-gray-600 transition-colors text-lg">
                    Choose Specific Artist
                </a>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const serviceCards = document.querySelectorAll('.service-card');
            const bookOnlineBtn = document.getElementById('book-online-btn');
            let selectedServiceId = null;

            serviceCards.forEach(card => {
                card.addEventListener('click', function() {
                    // Remove selection from all cards
                    serviceCards.forEach(c => c.classList.remove('border-primary-500', 'bg-primary-900'));
                    
                    // Add selection to clicked card
                    this.classList.add('border-primary-500', 'bg-primary-900');
                    
                    // Store selected service ID
                    selectedServiceId = this.dataset.serviceId;
                    
                    // Enable book online button
                    bookOnlineBtn.disabled = false;
                });
            });

            bookOnlineBtn.addEventListener('click', function() {
                if (selectedServiceId) {
                    window.location.href = `{{ route('public.booking.online') }}?service_id=${selectedServiceId}`;
                }
            });
        });
        </script>
    @endpush
</x-public-layout>
