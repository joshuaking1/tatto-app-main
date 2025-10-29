<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            Payslip for {{ $payslip->staff->name }} ({{ $payslip->period_start->format('M d, Y') }} - {{ $payslip->period_end->format('M d, Y') }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-3">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <p><strong>Employee:</strong> {{ $payslip->staff->name }}</p>
                    <p><strong>Generated:</strong> {{ $payslip->created_at->format('M d, Y') }}</p>
                    <p><strong>Period Start:</strong> {{ $payslip->period_start->toDateString() }}</p>
                    <p><strong>Period End:</strong> {{ $payslip->period_end->toDateString() }}</p>
                    <p><strong>Base Salary:</strong> GHS {{ number_format($payslip->base_salary, 2) }}</p>
                    <p><strong>Hours × Rate:</strong> {{ number_format($payslip->hours_worked, 2) }} × GHS {{ number_format($payslip->hourly_rate, 2) }}</p>
                    <p><strong>Commission:</strong> GHS {{ number_format($payslip->commission_amount, 2) }}</p>
                    <p><strong>Bonuses:</strong> GHS {{ number_format($payslip->bonuses, 2) }}</p>
                    <p><strong>Deductions:</strong> GHS {{ number_format($payslip->deductions, 2) }}</p>
                    <p class="text-lg font-semibold"><strong>Net Pay:</strong> GHS {{ number_format($payslip->net_pay, 2) }}</p>
                </div>
                @if($payslip->notes)
                    <div class="pt-2">
                        <p class="text-sm text-gray-500">{{ $payslip->notes }}</p>
                    </div>
                @endif
                <div class="pt-4 flex gap-2">
                    <button onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200">Print</button>
                    <a href="{{ route('payslips.index') }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-transparent bg-primary-600 px-4 py-2 text-sm font-semibold text-white">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


