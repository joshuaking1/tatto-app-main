<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <h2 class="text-xl font-semibold leading-tight">
                Staff Member Details: {{ $staff->name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('staff.edit', $staff) }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-transparent bg-primary-600 px-4 py-2 text-sm font-semibold text-white transition-all hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                    </svg>
                    <span>Edit</span>
                </a>
                <a href="{{ route('staff.index') }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition-all hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>Back to Staff</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Staff Information Card -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center space-x-4 mb-6">
                                <div class="w-16 h-16 bg-gray-300 dark:bg-gray-600 rounded-full flex items-center justify-center">
                                    <span class="text-xl font-semibold text-gray-600 dark:text-gray-300">
                                        {{ strtoupper(substr($staff->name, 0, 2)) }}
                                    </span>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $staff->name }}</h3>
                                    <p class="text-lg text-gray-600 dark:text-gray-400">{{ $staff->role_display }}</p>
                                    @if($staff->specialization)
                                        <p class="text-sm text-gray-500 dark:text-gray-500">{{ $staff->specialization }}</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Contact Information</h4>
                                    <div class="mt-2 space-y-2">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            <span class="text-sm text-gray-900 dark:text-white">{{ $staff->email }}</span>
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            <span class="text-sm text-gray-900 dark:text-white">{{ $staff->phone ?? 'Not provided' }}</span>
                                        </div>
                                        @if($staff->employee_id)
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                                </svg>
                                                <span class="text-sm text-gray-900 dark:text-white">ID: {{ $staff->employee_id }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Employment</h4>
                                    <div class="mt-2 space-y-2">
                                        @if($staff->hire_date)
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span class="text-sm text-gray-900 dark:text-white">Hired: {{ $staff->hire_date->format('M d, Y') }}</span>
                                            </div>
                                        @endif
                                        @if($staff->termination_date)
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span class="text-sm text-gray-900 dark:text-white">Terminated: {{ $staff->termination_date->format('M d, Y') }}</span>
                                            </div>
                                        @endif
                                        <div class="flex items-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $staff->is_active ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100' : 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100' }}">
                                                {{ $staff->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Compensation -->
                            @if($staff->commission_rate || $staff->hourly_rate)
                                <div class="mb-6">
                                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Compensation</h4>
                                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                        @if($staff->commission_rate)
                                            <div class="text-lg font-semibold text-gray-900 dark:text-white">
                                                {{ $staff->commission_rate }}% Commission
                                            </div>
                                        @endif
                                        @if($staff->hourly_rate)
                                            <div class="text-lg font-semibold text-gray-900 dark:text-white">
                                                GHS {{ number_format($staff->hourly_rate, 2) }}/hour
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Bio -->
                            @if($staff->bio)
                                <div class="mb-6">
                                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Bio</h4>
                                    <p class="text-gray-900 dark:text-white">{{ $staff->bio }}</p>
                                </div>
                            @endif

                            <!-- Permissions -->
                            <div>
                                <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Permissions</h4>
                                <div class="flex flex-wrap gap-2">
                                    @if($staff->can_book_appointments)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100">
                                            Book Appointments
                                        </span>
                                    @endif
                                    @if($staff->can_manage_inventory)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-800 dark:text-purple-100">
                                            Manage Inventory
                                        </span>
                                    @endif
                                    @if($staff->can_manage_finances)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100">
                                            Manage Finances
                                        </span>
                                    @endif
                                    @if($staff->can_manage_staff)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100">
                                            Manage Staff
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

        <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Quick Actions -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Quick Actions</h4>
                            <div class="space-y-3">
                                <form action="{{ route('staff.toggle-status', $staff) }}" method="POST" class="w-full">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white {{ $staff->is_active ? 'bg-orange-600 hover:bg-orange-700' : 'bg-green-600 hover:bg-green-700' }} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                        {{ $staff->is_active ? 'Deactivate' : 'Activate' }} Staff Member
                                    </button>
                                </form>
                                
                                <a href="{{ route('staff.edit', $staff) }}" class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                    Edit Details
                                </a>
                            </div>
                        </div>
                    </div>

            <!-- Payroll Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-lg font-medium text-gray-900 dark:text-white">Payroll</h4>
                        <a href="{{ route('payslips.create', ['staff_id' => $staff->id]) }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-transparent bg-primary-600 px-4 py-2 text-sm font-semibold text-white">Generate Payslip</a>
                    </div>
                    @php($payslips = $staff->payslips()->latest()->take(5)->get())
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-left text-gray-500">
                                <tr>
                                    <th class="py-2">Period</th>
                                    <th class="py-2">Net Pay</th>
                                    <th class="py-2">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y dark:divide-gray-700">
                                @forelse($payslips as $p)
                                    <tr>
                                        <td class="py-2">{{ $p->period_start->toDateString() }} - {{ $p->period_end->toDateString() }}</td>
                                        <td class="py-2">GHS {{ number_format($p->net_pay, 2) }}</td>
                                        <td class="py-2"><a href="{{ route('payslips.show', $p) }}" class="text-primary-600">View</a></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="py-6 text-center text-gray-500">No payslips yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

                    <!-- Recent Bookings (if applicable) -->
                    @if($staff->bookings && $staff->bookings->count() > 0)
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Recent Bookings</h4>
                                <div class="space-y-3">
                                    @foreach($staff->bookings->take(5) as $booking)
                                        <div class="border-l-4 border-primary-500 pl-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $booking->client->name }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $booking->start_time->format('M d, Y g:i A') }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $booking->service->name }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Portfolio Images (if artist) -->
                    @if($staff->isArtist() && $staff->portfolioImages && $staff->portfolioImages->count() > 0)
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Portfolio</h4>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach($staff->portfolioImages->take(4) as $image)
                                        <img src="{{ Storage::url($image->image_path) }}" alt="Portfolio" class="w-full h-20 object-cover rounded">
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
