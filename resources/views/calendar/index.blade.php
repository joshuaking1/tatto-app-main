<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            Booking Calendar
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{-- The calendar will be rendered here --}}
                    <div id='calendar'></div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        // This is a helper function to avoid repeating code
        function formatISODate(date) {
            // Adjust for timezone offset before converting to ISO string
            const timezoneOffset = date.getTimezoneOffset() * 60000;
            const adjustedDate = new Date(date.getTime() - timezoneOffset);
            return adjustedDate.toISOString().slice(0, 16);
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Get modal elements
            const bookingModal = document.getElementById('bookingModal');
            const closeModal = document.getElementById('closeModal');
            const bookingForm = document.getElementById('bookingForm');
            const modalTitle = document.getElementById('modalTitle');
            const bookingId = document.getElementById('bookingId');
            const deleteBookingBtn = document.getElementById('deleteBooking');
            const validationErrors = document.getElementById('validationErrors');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Initialize Tom Select for the client dropdown
            const clientSelect = new TomSelect("#client_id", {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });

            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: '{{ route("calendar.bookings") }}',
                editable: true,
                selectable: true,

                select: function(info) {
                    bookingForm.reset();
                    clientSelect.clear(); // Clear the Tom Select dropdown
                    modalTitle.innerText = 'Create Booking';
                    bookingId.value = '';
                    deleteBookingBtn.classList.add('hidden');
                    validationErrors.classList.add('hidden');
                    
                    document.getElementById('start_time').value = formatISODate(info.start);
                    document.getElementById('end_time').value = formatISODate(info.end);

                    bookingModal.classList.remove('hidden');
                },

                eventClick: function(info) {
                    modalTitle.innerText = 'Edit Booking';
                    deleteBookingBtn.classList.remove('hidden');
                    validationErrors.classList.add('hidden');
                    bookingId.value = info.event.id;

                    fetch(`/bookings/${info.event.id}`)
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('artist_id').value = data.artist_id;
                            document.getElementById('service_id').value = data.service_id;
                            clientSelect.setValue(data.client_id); // Set value for Tom Select
                            document.getElementById('start_time').value = formatISODate(new Date(data.start_time));
                            document.getElementById('end_time').value = formatISODate(new Date(data.end_time));
                            document.getElementById('signConsent').href = `/bookings/${info.event.id}/consent/create`;
                            bookingModal.classList.remove('hidden');
                        });
                }
            });
            calendar.render();

            // Close modal action
            closeModal.addEventListener('click', () => {
                bookingModal.classList.add('hidden');
            });

            // Handle form submission (Create & Update)
            bookingForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const id = bookingId.value;
                const url = id ? `/bookings/${id}` : '/bookings';
                
                // --- IMPORTANT CHANGE ---
                // We no longer use JSON.stringify. We use FormData.
                const formData = new FormData(bookingForm);
                if (id) {
                    formData.append('_method', 'PUT'); // Add method spoofing for updates
                }

                fetch(url, {
                    method: 'POST', // Always POST for FormData
                    headers: {
                        // DO NOT set Content-Type. The browser will do it correctly for multipart/form-data.
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData, // Send the FormData object
                })
                .then(response => response.json())
                .then(result => {
                    if (result.errors) {
                        let errorHtml = '<ul>';
                        for (const error of Object.values(result.errors)) {
                            errorHtml += `<li class="ml-4 list-disc">${error}</li>`;
                        }
                        errorHtml += '</ul>';
                        validationErrors.innerHTML = errorHtml;
                        validationErrors.classList.remove('hidden');
                    } else {
                        bookingModal.classList.add('hidden');
                        calendar.refetchEvents(); // Refresh calendar events
                    }
                })
                .catch(error => console.error('Error:', error));
            });
            
            // Handle delete action
            deleteBookingBtn.addEventListener('click', function() {
                const id = bookingId.value;
                if (!id || !confirm('Are you sure you want to delete this booking?')) {
                    return;
                }

                fetch(`/bookings/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (response.ok) {
                        bookingModal.classList.add('hidden');
                        calendar.refetchEvents();
                    }
                })
                .catch(error => console.error('Error:', error));
            });
        });
    </script>
    @endpush

</x-app-layout>

<!-- Booking Modal -->
<div id="bookingModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-lg p-6">
        <div class="flex justify-between items-center border-b pb-3 dark:border-gray-600">
            <h3 id="modalTitle" class="text-xl font-semibold text-gray-900 dark:text-white">Create Booking</h3>
            <button id="closeModal" class="text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg p-1.5">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>

        <!-- Modal Form -->
        <form id="bookingForm" class="mt-4 space-y-4" enctype="multipart/form-data">
            <input type="hidden" id="bookingId" name="id">
            
            <!-- Validation Errors -->
            <div id="validationErrors" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg"></div>

            <div>
                <label for="artist_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Artist</label>
                <select id="artist_id" name="artist_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                    <option selected disabled value="">Choose an artist</option>
                    @foreach($artists as $artist)
                        <option value="{{ $artist->id }}">{{ $artist->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="service_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Service</label>
                <select id="service_id" name="service_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                    <option selected disabled value="">Choose a service</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}">{{ $service->name }} ({{ $service->duration_minutes }} mins)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="client_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Client</label>
                <select id="client_id" name="client_id" class="mt-1" placeholder="Search for a client..." required>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->phone }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="start_time" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Start Time</label>
                <input type="datetime-local" id="start_time" name="start_time" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
            </div>
            <div>
                <label for="end_time" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">End Time</label>
                <input type="datetime-local" id="end_time" name="end_time" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
            </div>
            <div>
                <label for="reference_image_admin" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Reference Image</label>
                <input type="file" name="reference_image" id="reference_image_admin" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-700 file:text-gray-200 hover:file:bg-gray-600">
            </div>

            <div id="existing-image-preview" class="hidden">
                <p class="text-sm font-medium text-gray-900 dark:text-white">Current Image:</p>
                <img id="preview-image" src="" class="mt-2 rounded-lg max-h-40">
            </div>
            <div class="flex justify-between items-center mt-6">
                <div>
                    <button type="button" id="deleteBooking" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 hidden">Delete</button>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="#" target="_blank" id="signConsent" class="text-sm text-primary-600 hover:underline">Sign Consent Form</a>
                    <button type="submit" id="saveBooking" class="text-white bg-primary-600 hover:bg-primary-700 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5">Save Booking</button>
                </div>
            </div>
        </form>
    </div>
</div>