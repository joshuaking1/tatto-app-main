<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            Payment Successful
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 sm:p-12 text-center">
                    
                    <!-- Success Icon -->
                    <div class="w-16 h-16 mx-auto bg-green-100 dark:bg-green-800/50 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>

                    <h3 class="mt-5 text-2xl font-bold text-gray-900 dark:text-white">
                        Payment Completed Successfully!
                    </h3>
                    <p class="mt-2 text-base text-gray-600 dark:text-gray-400">
                        Your payment has been processed and the transaction is complete.
                    </p>

                    <!-- Action Buttons -->
                    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="{{ route('pos.index') }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-transparent bg-primary-600 px-6 py-3 text-sm font-semibold text-white transition-all hover:bg-primary-700">
                            RETURN TO POS TERMINAL
                        </a>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-6 py-3 text-sm font-semibold text-gray-700 dark:text-gray-200 transition-all hover:bg-gray-50 dark:hover:bg-gray-700">
                            GO TO DASHBOARD
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>