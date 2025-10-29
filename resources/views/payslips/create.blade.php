<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            Generate Payslip
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('payslips.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Staff</label>
                        <select name="staff_id" class="mt-1 w-full bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md" required>
                            <option value="">Select staff</option>
                            @foreach($staffList as $s)
                                <option value="{{ $s->id }}" @selected(optional($staff)->id === $s->id)>{{ $s->name }} ({{ $s->role }})</option>
                            @endforeach
                        </select>
                        @error('staff_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Period Start</label>
                            <input type="date" name="period_start" class="mt-1 w-full bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md" required>
                            @error('period_start') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Period End</label>
                            <input type="date" name="period_end" class="mt-1 w-full bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md" required>
                            @error('period_end') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Base Salary (optional)</label>
                            <input type="number" step="0.01" min="0" name="base_salary" class="mt-1 w-full bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Commission (optional)</label>
                            <input type="number" step="0.01" min="0" name="commission_amount" class="mt-1 w-full bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hours Worked</label>
                            <input type="number" step="0.01" min="0" name="hours_worked" class="mt-1 w-full bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hourly Rate</label>
                            <input type="number" step="0.01" min="0" name="hourly_rate" value="{{ optional($staff)->hourly_rate }}" class="mt-1 w-full bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md">
                        </div>
                        <div class="flex items-end">
                            <p class="text-sm text-gray-500">Net Pay = Base + (Hours × Rate) + Commission + Bonuses − Deductions</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bonuses</label>
                            <input type="number" step="0.01" min="0" name="bonuses" class="mt-1 w-full bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deductions</label>
                            <input type="number" step="0.01" min="0" name="deductions" class="mt-1 w-full bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Notes</label>
                        <textarea name="notes" rows="3" class="mt-1 w-full bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md"></textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-md border border-transparent bg-primary-600 px-4 py-3 text-base font-semibold text-white hover:bg-primary-700">
                            Generate Payslip
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>


