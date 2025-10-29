<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            Payslips
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <a href="{{ route('payslips.create') }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-transparent bg-primary-600 px-4 py-2 text-sm font-semibold text-white">Generate Payslip</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-500">
                            <tr>
                                <th class="py-2">Employee</th>
                                <th class="py-2">Period</th>
                                <th class="py-2">Net Pay</th>
                                <th class="py-2">Date</th>
                                <th class="py-2">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y dark:divide-gray-700">
                            @forelse($payslips as $p)
                                <tr>
                                    <td class="py-2">{{ $p->staff->name }}</td>
                                    <td class="py-2">{{ $p->period_start->toDateString() }} - {{ $p->period_end->toDateString() }}</td>
                                    <td class="py-2">GHS {{ number_format($p->net_pay, 2) }}</td>
                                    <td class="py-2">{{ $p->created_at->format('M d, Y') }}</td>
                                    <td class="py-2">
                                        <a href="{{ route('payslips.show', $p) }}" class="text-primary-600">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-6 text-center text-gray-500">No payslips yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $payslips->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>


