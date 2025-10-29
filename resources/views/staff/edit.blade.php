<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <h2 class="text-xl font-semibold leading-tight">
                Edit Staff Member: {{ $staff->name }}
            </h2>
            <a href="{{ route('staff.index') }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition-all hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Back to Staff</span>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('staff.update', $staff) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Full Name *</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $staff->name) }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email Address *</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $staff->email) }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone Number</label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone', $staff->phone) }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="employee_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Employee ID</label>
                                <div class="mt-1 relative">
                                    <input type="text" name="employee_id" id="employee_id" value="{{ old('employee_id', $staff->employee_id) }}" class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                    @if(empty($staff->employee_id))
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 text-sm">Auto: SJINK{{ str_pad($staff->id, 4, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                    @endif
                                </div>
                                @if(empty($staff->employee_id))
                                    <p class="mt-1 text-xs text-gray-500">Will be auto-generated with SJINK prefix + ID number</p>
                                @endif
                                @error('employee_id')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Role and Specialization -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Role *</label>
                                <select name="role" id="role" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                                    <option value="">Select a role</option>
                                    <option value="artist" {{ old('role', $staff->role) == 'artist' ? 'selected' : '' }}>Tattoo Artist</option>
                                    <option value="receptionist" {{ old('role', $staff->role) == 'receptionist' ? 'selected' : '' }}>Receptionist</option>
                                    <option value="manager" {{ old('role', $staff->role) == 'manager' ? 'selected' : '' }}>Manager</option>
                                    <option value="assistant" {{ old('role', $staff->role) == 'assistant' ? 'selected' : '' }}>Assistant</option>
                                    <option value="apprentice" {{ old('role', $staff->role) == 'apprentice' ? 'selected' : '' }}>Apprentice</option>
                                    <option value="other" {{ old('role', $staff->role) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('role')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="specialization" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Specialization</label>
                                <input type="text" name="specialization" id="specialization" value="{{ old('specialization', $staff->specialization) }}" placeholder="e.g., Traditional Tattoos, Piercings, Front Desk" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('specialization')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Compensation -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="commission_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Commission Rate (%)</label>
                                <input type="number" name="commission_rate" id="commission_rate" value="{{ old('commission_rate', $staff->commission_rate) }}" min="0" max="100" step="0.01" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('commission_rate')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="hourly_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hourly Rate ($)</label>
                                <input type="number" name="hourly_rate" id="hourly_rate" value="{{ old('hourly_rate', $staff->hourly_rate) }}" min="0" step="0.01" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('hourly_rate')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Employment Dates -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="hire_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hire Date</label>
                                <input type="date" name="hire_date" id="hire_date" value="{{ old('hire_date', $staff->hire_date?->format('Y-m-d')) }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('hire_date')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="termination_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Termination Date</label>
                                <input type="date" name="termination_date" id="termination_date" value="{{ old('termination_date', $staff->termination_date?->format('Y-m-d')) }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('termination_date')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="emergency_contact_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Emergency Contact Name</label>
                                <input type="text" name="emergency_contact_name" id="emergency_contact_name" value="{{ old('emergency_contact_name', $staff->emergency_contact_name) }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('emergency_contact_name')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Emergency Contact Phone</label>
                                <input type="tel" name="emergency_contact_phone" id="emergency_contact_phone" value="{{ old('emergency_contact_phone', $staff->emergency_contact_phone) }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('emergency_contact_phone')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Bio -->
                        <div>
                            <label for="bio" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bio/Description</label>
                            <textarea name="bio" id="bio" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('bio', $staff->bio) }}</textarea>
                            @error('bio')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Permissions -->
                        <div class="border-t pt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Permissions</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex items-center">
                                    <input type="checkbox" name="can_book_appointments" id="can_book_appointments" value="1" {{ old('can_book_appointments', $staff->can_book_appointments) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                    <label for="can_book_appointments" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Can Book Appointments</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="can_manage_inventory" id="can_manage_inventory" value="1" {{ old('can_manage_inventory', $staff->can_manage_inventory) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                    <label for="can_manage_inventory" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Can Manage Inventory</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="can_manage_finances" id="can_manage_finances" value="1" {{ old('can_manage_finances', $staff->can_manage_finances) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                    <label for="can_manage_finances" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Can Manage Finances</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="can_manage_staff" id="can_manage_staff" value="1" {{ old('can_manage_staff', $staff->can_manage_staff) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                    <label for="can_manage_staff" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Can Manage Staff</label>
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="border-t pt-6">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $staff->is_active) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                <label for="is_active" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Active Staff Member</label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-3 pt-6">
                            <a href="{{ route('staff.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                Update Staff Member
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const commissionRate = document.getElementById('commission_rate');
            const hourlyRate = document.getElementById('hourly_rate');
            const canBookAppointments = document.getElementById('can_book_appointments');
            const canManageInventory = document.getElementById('can_manage_inventory');
            const canManageFinances = document.getElementById('can_manage_finances');
            const canManageStaff = document.getElementById('can_manage_staff');

            function updatePermissions() {
                const role = roleSelect.value;
                
                if (role === 'artist') {
                    canBookAppointments.checked = true;
                    canManageInventory.checked = false;
                    canManageFinances.checked = false;
                    canManageStaff.checked = false;
                } else if (role === 'manager') {
                    canBookAppointments.checked = true;
                    canManageInventory.checked = true;
                    canManageFinances.checked = true;
                    canManageStaff.checked = true;
                } else if (role === 'receptionist') {
                    canBookAppointments.checked = true;
                    canManageInventory.checked = false;
                    canManageFinances.checked = false;
                    canManageStaff.checked = false;
                }
            }

            roleSelect.addEventListener('change', updatePermissions);
        });
        </script>
    @endpush
</x-app-layout>
