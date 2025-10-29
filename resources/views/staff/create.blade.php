<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <h2 class="text-xl font-semibold leading-tight">
                Add New Staff Member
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
                    <form action="{{ route('staff.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        {{-- Display validation errors --}}
                        @if ($errors->any())
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                <strong class="font-bold">Please fix the following errors:</strong>
                                <ul class="list-disc list-inside mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <!-- Basic Information -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Full Name *</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email Address *</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500" required>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone Number</label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="employee_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Employee ID</label>
                                <div class="mt-1 relative">
                                    <input type="text" name="employee_id" id="employee_id" value="{{ old('employee_id') }}" placeholder="Leave empty for auto-generation" class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 text-sm">Auto: SJINK0001</span>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Leave empty to auto-generate with SJINK prefix + ID number</p>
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
                                    <option value="artist" {{ old('role') == 'artist' ? 'selected' : '' }}>Tattoo Artist</option>
                                    <option value="receptionist" {{ old('role') == 'receptionist' ? 'selected' : '' }}>Receptionist</option>
                                    <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                                    <option value="assistant" {{ old('role') == 'assistant' ? 'selected' : '' }}>Assistant</option>
                                    <option value="apprentice" {{ old('role') == 'apprentice' ? 'selected' : '' }}>Apprentice</option>
                                    <option value="other" {{ old('role') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('role')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="specialization" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Specialization</label>
                                <input type="text" name="specialization" id="specialization" value="{{ old('specialization') }}" placeholder="e.g., Traditional Tattoos, Piercings, Front Desk" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('specialization')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Compensation -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="commission_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Commission Rate (%)</label>
                                <input type="number" name="commission_rate" id="commission_rate" value="{{ old('commission_rate') }}" min="0" max="100" step="0.01" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('commission_rate')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="hourly_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hourly Rate ($)</label>
                                <input type="number" name="hourly_rate" id="hourly_rate" value="{{ old('hourly_rate') }}" min="0" step="0.01" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('hourly_rate')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Employment Dates -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="hire_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hire Date</label>
                                <input type="date" name="hire_date" id="hire_date" value="{{ old('hire_date') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('hire_date')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="termination_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Termination Date</label>
                                <input type="date" name="termination_date" id="termination_date" value="{{ old('termination_date') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('termination_date')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Emergency Contact -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="emergency_contact_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Emergency Contact Name</label>
                                <input type="text" name="emergency_contact_name" id="emergency_contact_name" value="{{ old('emergency_contact_name') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('emergency_contact_name')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Emergency Contact Phone</label>
                                <input type="tel" name="emergency_contact_phone" id="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('emergency_contact_phone')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Bio -->
                        <div>
                            <label for="bio" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bio/Description</label>
                            <textarea name="bio" id="bio" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('bio') }}</textarea>
                            @error('bio')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Apprenticeship Fields (shown only when role is apprentice) -->
                        <div id="apprenticeship-fields" class="hidden border-t pt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Apprenticeship Information</h3>
                            
                            <!-- Hometown -->
                            <div class="mb-4">
                                <label for="hometown" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hometown</label>
                                <input type="text" name="hometown" id="hometown" value="{{ old('hometown') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                @error('hometown')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Parent/Guardian Information -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="parent_guardian_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Parent/Guardian Name</label>
                                    <input type="text" name="parent_guardian_name" id="parent_guardian_name" value="{{ old('parent_guardian_name') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                    @error('parent_guardian_name')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="parent_guardian_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Parent/Guardian Phone</label>
                                    <input type="tel" name="parent_guardian_phone" id="parent_guardian_phone" value="{{ old('parent_guardian_phone') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                    @error('parent_guardian_phone')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="parent_guardian_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Parent/Guardian Address</label>
                                <textarea name="parent_guardian_address" id="parent_guardian_address" rows="2" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('parent_guardian_address') }}</textarea>
                                @error('parent_guardian_address')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Educational Background -->
                            <div class="mb-4">
                                <label for="education_level" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Education Level</label>
                                <select name="education_level" id="education_level" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                    <option value="">Select education level</option>
                                    <option value="primary" {{ old('education_level') == 'primary' ? 'selected' : '' }}>Primary School</option>
                                    <option value="junior_high" {{ old('education_level') == 'junior_high' ? 'selected' : '' }}>Junior High School</option>
                                    <option value="senior_high" {{ old('education_level') == 'senior_high' ? 'selected' : '' }}>Senior High School</option>
                                    <option value="tertiary" {{ old('education_level') == 'tertiary' ? 'selected' : '' }}>Tertiary/University</option>
                                    <option value="other" {{ old('education_level') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('education_level')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Apprenticeship Duration -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Apprenticeship Duration</label>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="apprenticeship_duration" value="1_week" {{ old('apprenticeship_duration') == '1_week' ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">1 Week</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="apprenticeship_duration" value="2_weeks" {{ old('apprenticeship_duration') == '2_weeks' ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">2 Weeks</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="apprenticeship_duration" value="1_month" {{ old('apprenticeship_duration') == '1_month' ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">1 Month</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="apprenticeship_duration" value="2_months" {{ old('apprenticeship_duration') == '2_months' ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">2 Months</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="apprenticeship_duration" value="3_months" {{ old('apprenticeship_duration') == '3_months' ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">3 Months</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="apprenticeship_duration" value="6_months" {{ old('apprenticeship_duration') == '6_months' ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">6 Months</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="apprenticeship_duration" value="1_year" {{ old('apprenticeship_duration') == '1_year' ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">1 Year</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="apprenticeship_duration" value="2_years" {{ old('apprenticeship_duration') == '2_years' ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">2 Years</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="apprenticeship_duration" value="3_years" {{ old('apprenticeship_duration') == '3_years' ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">3 Years</span>
                                    </label>
                                </div>
                                @error('apprenticeship_duration')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Services to Learn -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Services to Learn (Tick where appropriate)</label>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="apprenticeship_services[]" value="tattoo" {{ in_array('tattoo', old('apprenticeship_services', [])) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Tattoo</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="apprenticeship_services[]" value="tattoo_removal" {{ in_array('tattoo_removal', old('apprenticeship_services', [])) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Tattoo Removal</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="apprenticeship_services[]" value="waxing" {{ in_array('waxing', old('apprenticeship_services', [])) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Waxing</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="apprenticeship_services[]" value="body_piercing" {{ in_array('body_piercing', old('apprenticeship_services', [])) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Body Piercing</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="apprenticeship_services[]" value="micro_blading" {{ in_array('micro_blading', old('apprenticeship_services', [])) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Micro Blading</span>
                                    </label>
                                </div>
                                @error('apprenticeship_services')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Apprenticeship Dates -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="apprenticeship_start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Apprenticeship Start Date</label>
                                    <input type="date" name="apprenticeship_start_date" id="apprenticeship_start_date" value="{{ old('apprenticeship_start_date') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                    @error('apprenticeship_start_date')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="apprenticeship_end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Apprenticeship End Date</label>
                                    <input type="date" name="apprenticeship_end_date" id="apprenticeship_end_date" value="{{ old('apprenticeship_end_date') }}" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                    @error('apprenticeship_end_date')
                                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Apprenticeship Goals -->
                            <div class="mb-4">
                                <label for="apprenticeship_goals" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Apprenticeship Goals</label>
                                <textarea name="apprenticeship_goals" id="apprenticeship_goals" rows="3" placeholder="What do you hope to achieve during your apprenticeship?" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('apprenticeship_goals') }}</textarea>
                                @error('apprenticeship_goals')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Previous Experience -->
                            <div class="mb-4">
                                <label for="previous_experience" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Previous Experience</label>
                                <textarea name="previous_experience" id="previous_experience" rows="3" placeholder="Any previous experience in tattooing, art, or related fields?" class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('previous_experience') }}</textarea>
                                @error('previous_experience')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Permissions -->
                        <div class="border-t pt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Permissions</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex items-center">
                                    <input type="checkbox" name="can_book_appointments" id="can_book_appointments" value="1" {{ old('can_book_appointments') ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                    <label for="can_book_appointments" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Can Book Appointments</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="can_manage_inventory" id="can_manage_inventory" value="1" {{ old('can_manage_inventory') ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                    <label for="can_manage_inventory" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Can Manage Inventory</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="can_manage_finances" id="can_manage_finances" value="1" {{ old('can_manage_finances') ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                    <label for="can_manage_finances" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Can Manage Finances</label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" name="can_manage_staff" id="can_manage_staff" value="1" {{ old('can_manage_staff') ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                    <label for="can_manage_staff" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Can Manage Staff</label>
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="border-t pt-6">
                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                                <label for="is_active" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Active Staff Member</label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-3 pt-6">
                            <a href="{{ route('staff.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                Cancel
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                Add Staff Member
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
            const apprenticeshipFields = document.getElementById('apprenticeship-fields');

            function updatePermissions() {
                const role = roleSelect.value;
                
                // Show/hide apprenticeship fields
                if (role === 'apprentice') {
                    apprenticeshipFields.classList.remove('hidden');
                } else {
                    apprenticeshipFields.classList.add('hidden');
                }
                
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
                } else if (role === 'apprentice') {
                    canBookAppointments.checked = false;
                    canManageInventory.checked = false;
                    canManageFinances.checked = false;
                    canManageStaff.checked = false;
                }
            }

            roleSelect.addEventListener('change', updatePermissions);
            
            // Initialize on page load
            updatePermissions();
        });
        </script>
    @endpush
</x-app-layout>
