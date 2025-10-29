<x-public-layout>
    @push('styles')
        <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/main.min.css' rel='stylesheet' />
    @endpush

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <div class="mb-4">
                <a href="{{ route('public.home') }}" class="inline-flex items-center text-primary-400 hover:text-primary-300 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Services
                </a>
            </div>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white">Book Your Appointment</h1>
            <p class="mt-4 text-lg text-gray-400">We'll assign you to the best available artist for your service.</p>
        </div>

        <form action="{{ route('public.booking.online.process') }}" method="POST" id="booking-form" enctype="multipart/form-data" class="max-w-4xl mx-auto space-y-8">
            @csrf
            
            <!-- Step 1: Select Service -->
            <div>
                <h2 class="text-2xl font-bold text-white mb-4">1. Select a Service</h2>
                @if(isset($selectedServiceId) && $selectedServiceId)
                    <div class="mb-4 p-3 bg-primary-900 border border-primary-500 rounded-lg">
                        <p class="text-primary-200 text-sm">
                            <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Service pre-selected! You can change it below if needed.
                        </p>
                    </div>
                @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="service-selection">
                    @foreach($services as $service)
                        <label class="block p-4 bg-gray-800 rounded-lg border-2 border-gray-700 hover:border-primary-500 cursor-pointer {{ isset($selectedServiceId) && $selectedServiceId == $service->id ? 'border-primary-500' : '' }}">
                            <input type="radio" name="service_id" value="{{ $service->id }}" class="hidden" data-duration="{{ $service->duration_minutes }}" required {{ isset($selectedServiceId) && $selectedServiceId == $service->id ? 'checked' : '' }}>
                            <div class="flex justify-between items-center">
                                <span class="font-semibold">{{ $service->name }}</span>
                                <span class="text-gray-400">GHS {{ number_format($service->price, 2) }}</span>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">{{ $service->duration_minutes }} minutes</p>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Step 2: Select Date & Time -->
            <div id="date-time-section" class="{{ isset($selectedServiceId) && $selectedServiceId ? '' : 'hidden' }}">
                <h2 class="text-2xl font-bold text-white mb-4">2. Select a Date & Time</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div id="calendar"></div>
                    <div id="time-slots" class="space-y-2">
                        <p class="text-gray-500">Please select a date on the calendar.</p>
                    </div>
                </div>
                <input type="hidden" name="start_time" id="start_time_input" required>
            </div>

            <!-- Step 3: Your Details -->
            <div id="details-section" class="hidden">
                <h2 class="text-2xl font-bold text-white mb-4">3. Your Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-gray-800 p-6 rounded-lg">
                    <div>
                        <label for="client_name" class="block text-sm font-medium text-gray-400">Full Name</label>
                        <input type="text" name="client_name" id="client_name" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white" required>
                    </div>
                    <div>
                        <label for="client_email" class="block text-sm font-medium text-gray-400">Email Address</label>
                        <input type="email" name="client_email" id="client_email" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white" required>
                    </div>
                    <div class="md:col-span-2">
                        <label for="client_phone" class="block text-sm font-medium text-gray-400">Phone Number</label>
                        <input type="tel" name="client_phone" id="client_phone" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white" required>
                    </div>
                    <div class="md:col-span-2">
                        <label for="reference_image" class="block text-sm font-medium text-gray-400">Tattoo Reference Image (Optional)</label>
                        <input type="file" name="reference_image" id="reference_image" class="mt-1 block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-700 file:text-gray-200 hover:file:bg-gray-600">
                    </div>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div id="submit-section" class="hidden text-center">
                <button type="submit" class="bg-primary-600 text-white font-semibold px-12 py-4 rounded-lg hover:bg-primary-700 transition-colors text-lg">
                    Book Appointment
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
        <script>
document.addEventListener('DOMContentLoaded', function() {
    // --- DOM Elements ---
    const serviceSelection = document.getElementById('service-selection');
    const dateTimeSection = document.getElementById('date-time-section');
    const detailsSection = document.getElementById('details-section');
    const submitSection = document.getElementById('submit-section');
    const calendarEl = document.getElementById('calendar');
    const timeSlotsContainer = document.getElementById('time-slots');
    const startTimeInput = document.getElementById('start_time_input');
    
    let selectedServiceDuration = 0;
    let calendar;
    let allBookings = []; // To store all existing bookings across artists

    // --- Step 1: Service Selection ---
    serviceSelection.addEventListener('change', function(e) {
        if (e.target.name === 'service_id') {
            selectedServiceDuration = parseInt(e.target.dataset.duration);
            document.querySelectorAll('#service-selection label').forEach(label => label.classList.remove('border-primary-500'));
            e.target.parentElement.classList.add('border-primary-500');
            
            dateTimeSection.classList.remove('hidden');
            if (!calendar) {
                initializeCalendar();
            } else {
                calendar.refetchEvents();
            }
        }
    });

    // Pre-select service if selectedServiceId is provided
    @if(isset($selectedServiceId) && $selectedServiceId)
        const preselectedService = document.querySelector(`input[name="service_id"][value="{{ $selectedServiceId }}"]`);
        if (preselectedService) {
            preselectedService.checked = true;
            // Manually trigger the service selection logic
            selectedServiceDuration = parseInt(preselectedService.dataset.duration);
            document.querySelectorAll('#service-selection label').forEach(label => label.classList.remove('border-primary-500'));
            preselectedService.parentElement.classList.add('border-primary-500');
            
            // Show the date/time section and initialize calendar
            dateTimeSection.classList.remove('hidden');
            // Initialize calendar immediately since the section is now visible
            setTimeout(() => {
                if (!calendar) {
                    initializeCalendar();
                } else {
                    calendar.refetchEvents();
                }
            }, 100);
        }
    @endif

    // --- Step 2: Calendar & Time Slots ---
    function initializeCalendar() {
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev',
                center: 'title',
                right: 'next'
            },
            events: function(fetchInfo, successCallback, failureCallback) {
                // For online booking, we need to get availability across all artists
                // This is a simplified version - in production you might want to optimize this
                const month = `${fetchInfo.start.getFullYear()}-${String(fetchInfo.start.getMonth() + 1).padStart(2, '0')}`;
                
                // For now, we'll show a basic calendar without booking conflicts
                // In a real implementation, you'd fetch all artist bookings for this month
                successCallback([]);
            },
            dateClick: function(info) {
                generateTimeSlots(info.date);
            },
            validRange: {
                start: new Date().toISOString().split('T')[0] // Disable past dates
            }
        });
        calendar.render();
    }

    function generateTimeSlots(date) {
        const workStartHour = 10;
        const workEndHour = 19;
        const slotInterval = 30;
        const now = new Date();
        timeSlotsContainer.innerHTML = '';
        let slotsHtml = '';

        const selectedDate = new Date(date);
        selectedDate.setHours(0,0,0,0);

        for (let hour = workStartHour; hour < workEndHour; hour++) {
            for (let minute = 0; minute < 60; minute += slotInterval) {
                const slotStartTime = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), selectedDate.getDate(), hour, minute);
                const slotEndTime = new Date(slotStartTime.getTime() + selectedServiceDuration * 60000);

                // Basic validation - check if slot is in the past
                let isAvailable = slotStartTime >= now;
                let reason = '';

                if (!isAvailable) {
                    reason = 'disabled title="Time has passed"';
                }
                
                const buttonClass = isAvailable
                    ? 'bg-gray-800 hover:bg-primary-600'
                    : 'bg-gray-700 text-gray-500 cursor-not-allowed';

                slotsHtml += `<button type="button" class="time-slot-btn block w-full text-left p-3 rounded-md ${buttonClass}" data-time="${slotStartTime.toISOString()}" ${reason}>${formatTime(slotStartTime)}</button>`;
            }
        }
        timeSlotsContainer.innerHTML = slotsHtml || '<p class="text-gray-500">No available slots for this day.</p>';
    }
    
    // --- Step 3: Time Slot Selection ---
    timeSlotsContainer.addEventListener('click', function(e) {
        const button = e.target.closest('.time-slot-btn');
        if (button && !button.disabled) {
            document.querySelectorAll('.time-slot-btn').forEach(btn => btn.classList.remove('bg-primary-600'));
            button.classList.add('bg-primary-600');
            
            startTimeInput.value = new Date(button.dataset.time).toISOString().slice(0, 19).replace('T', ' ');
            
            detailsSection.classList.remove('hidden');
            submitSection.classList.remove('hidden');
        }
    });

    function formatTime(date) {
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: true });
    }
});
        </script>
    @endpush
</x-public-layout>
