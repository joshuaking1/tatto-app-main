<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Today's Sales -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">Today's Sales</h4>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">GHS {{ number_format($todaysSales, 2) }}</p>
                </div>
                <!-- Today's Bookings -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">Today's Bookings</h4>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $todaysBookingsCount }}</p>
                </div>
                <!-- Upcoming Revenue -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">Upcoming Revenue</h4>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">GHS {{ number_format($upcomingRevenue, 2) }}</p>
                </div>
                <!-- Low Stock Items -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400">Low Stock Items</h4>
                    <a href="{{ route('products.index') }}" class="mt-2 text-3xl font-bold text-red-500 hover:text-red-600 hover:underline">{{ $lowStockItemsCount }}</a>
                </div>
            </div>

            <!-- Sales Chart -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Sales (Last 7 Days)</h4>
                <div>
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ctx = document.getElementById('salesChart').getContext('2d');
                const salesChart = new Chart(ctx, {
                    type: 'line', // type of chart
                    data: {
                        labels: @json($chartLabels),
                        datasets: [{
                            label: 'Sales ($)',
                            data: @json($chartValues),
                            backgroundColor: 'rgba(59, 130, 246, 0.2)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 2,
                            tension: 0.4, // makes the line curvy
                            fill: true,
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>