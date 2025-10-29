<x-public-layout>
    @push('styles')
        <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/main.min.css' rel='stylesheet' />
    @endpush

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white">Book Your Appointment</h1>
            <p class="mt-4 text-lg text-gray-400">with {{ $artist->name }}</p>
        </div>

        <form action="{{ route('public.booking.process', $artist) }}" method="POST" id="booking-form" enctype="multipart/form-data" class="max-w-4xl mx-auto space-y-8">
            @csrf
            
            <!-- Step 1: Select Service -->
            <div>
                <h2 class="text-2xl font-bold text-white mb-4">1. Select a Service</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="service-selection">
                    @foreach($services as $service)
                        <label class="block p-4 bg-gray-800 rounded-lg border-2 border-gray-700 hover:border-primary-500 cursor-pointer">
                            <input type="radio" name="service_id" value="{{ $service->id }}" class="hidden" data-duration="{{ $service->duration_minutes }}" required>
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
            <div id="date-time-section" class="hidden">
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
    // --- DOM Elements (same as before) ---
    const serviceSelection = document.getElementById('service-selection');
    const dateTimeSection = document.getElementById('date-time-section');
    const detailsSection = document.getElementById('details-section');
    const submitSection = document.getElementById('submit-section');
    const calendarEl = document.getElementById('calendar');
    const timeSlotsContainer = document.getElementById('time-slots');
    const startTimeInput = document.getElementById('start_time_input');
    
    let selectedServiceDuration = 0;
    let calendar;
    let artistBookings = []; // To store the artist's existing bookings

    // --- Step 1: Service Selection (same as before) ---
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
                const month = `${fetchInfo.start.getFullYear()}-${String(fetchInfo.start.getMonth() + 1).padStart(2, '0')}`;
                axios.get(`{{ route('api.artist.availability', $artist) }}?month=${month}`)
                    .then(response => {
                        artistBookings = response.data.map(b => ({
                            start: new Date(b.start_time),
                            end: new Date(b.end_time)
                        }));
                        const events = artistBookings.map(booking => ({
                            start: booking.start,
                            end: booking.end,
                            display: 'background',
                            color: '#374151'
                        }));
                        successCallback(events);
                    })
                    .catch(error => failureCallback(error));
            },
            dateClick: function(info) {
                generateTimeSlots(info.date);
            },
            validRange: {
                start: new Date().toISOString().split('T')[0] // Disable past dates on the calendar
            }
        });
        calendar.render();
    }

    function generateTimeSlots(date) {
        const workStartHour = 10;
        const workEndHour = 19;
        const slotInterval = 30;
        const now = new Date();
        timeSlotsContainer.innerHTML = ''; // Clear previous slots
        let slotsHtml = '';

        const selectedDate = new Date(date);
        selectedDate.setHours(0,0,0,0);

        for (let hour = workStartHour; hour < workEndHour; hour++) {
            for (let minute = 0; minute < 60; minute += slotInterval) {
                const slotStartTime = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), selectedDate.getDate(), hour, minute);
                const slotEndTime = new Date(slotStartTime.getTime() + selectedServiceDuration * 60000);

                // --- VALIDATION LOGIC ---
                let isAvailable = true;
                let reason = '';

                // 1. Check if slot is in the past
                if (slotStartTime < now) {
                    isAvailable = false;
                    reason = 'disabled title="Time has passed"';
                }

                // 2. Check if slot conflicts with an existing booking
                if (isAvailable) {
                    for (const booking of artistBookings) {
                        // Check for overlap
                        if (slotStartTime < booking.end && slotEndTime > booking.start) {
                            isAvailable = false;
                            reason = 'disabled title="This time is booked"';
                            break;
                        }
                    }
                }
                
                const buttonClass = isAvailable
                    ? 'bg-gray-800 hover:bg-primary-600'
                    : 'bg-gray-700 text-gray-500 cursor-not-allowed';

                slotsHtml += `<button type="button" class="time-slot-btn block w-full text-left p-3 rounded-md ${buttonClass}" data-time="${slotStartTime.toISOString()}" ${reason}>${formatTime(slotStartTime)}</button>`;
            }
        }
        timeSlotsContainer.innerHTML = slotsHtml || '<p class="text-gray-500">No available slots for this day.</p>';
    }
    
    // --- Step 3: Time Slot Selection (Updated) ---
    timeSlotsContainer.addEventListener('click', function(e) {
        const button = e.target.closest('.time-slot-btn');
        // Only proceed if the button is NOT disabled
        if (button && !button.disabled) {
            document.querySelectorAll('.time-slot-btn').forEach(btn => btn.classList.remove('bg-primary-600'));
            button.classList.add('bg-primary-600');
            
            // Set the hidden input value with the full ISO string for the backend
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