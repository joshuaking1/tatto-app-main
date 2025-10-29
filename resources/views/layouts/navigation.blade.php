<aside class="flex h-screen w-64 flex-col overflow-y-auto border-r border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-5 py-8">
    <a href="{{ route('dashboard') }}" class="flex items-center text-2xl font-bold text-gray-800 dark:text-white">
        <img src="{{ asset('images/sjonblack.png') }}" alt="Sjinkand Beyond" class="w-10 h-10 mr-3 object-contain">
        <span class="hidden sm:block">Sjinkand Beyond</span>
    </a>

    <div class="mt-6 flex flex-1 flex-col justify-between">
        <nav class="-mx-3 space-y-2">
            <!-- Dashboard Link -->
            <x-side-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="mx-2 text-sm font-medium">Dashboard</span>
            </x-side-nav-link>

            <!-- Staff Management Link -->
            <x-side-nav-link :href="route('staff.index')" :active="request()->routeIs('staff.*')">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M4.5 6.375a4.125 4.125 0 1 1 8.25 0 4.125 4.125 0 0 1-8.25 0ZM14.25 8.625a3.375 3.375 0 1 1 6.75 0 3.375 3.375 0 0 1-6.75 0ZM1.5 19.125a7.125 7.125 0 0 1 14.25 0v.003l-.001.119a.75.75 0 0 1-.363.63 13.067 13.067 0 0 1-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 0 1-.364-.63l-.001-.122ZM17.25 19.128l-.001.144a2.25 2.25 0 0 1-.233.96 10.088 10.088 0 0 0 5.06-1.01.75.75 0 0 0 .42-.643 4.875 4.875 0 0 0-6.957-4.611 8.586 8.586 0 0 1 1.71 5.157v.003Z" />
                </svg>
                <span class="mx-2 text-sm font-medium">Staff Management</span>
            </x-side-nav-link>

            <!-- Analytics Link -->
            <x-side-nav-link :href="route('analytics.index')" :active="request()->routeIs('analytics.*')">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
                <span class="mx-2 text-sm font-medium">Analytics</span>
            </x-side-nav-link>

            <!-- Service Management Link -->
            <x-side-nav-link :href="route('services.index')" :active="request()->routeIs('services.*')">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                </svg>
                <span class="mx-2 text-sm font-medium">Services</span>
            </x-side-nav-link>

            <!-- Inventory Management Link -->
            <x-side-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
                <span class="mx-2 text-sm font-medium">Inventory</span>
            </x-side-nav-link>

            <!-- Client Management Link -->
            <x-side-nav-link :href="route('clients.index')" :active="request()->routeIs('clients.*')">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-4.67c.12-.24.232-.487.335-.737m-3.05-2.818c.5-1.933 2.5-3.227 4.5-3.227 2.052 0 4 1.352 4 3.337 0 1.31-1.146 2.482-2.86 2.951M1.02 16.536a2.25 2.25 0 013.182 0l1.962 1.962a2.25 2.25 0 003.182 0l1.962-1.962a2.25 2.25 0 013.182 0l1.962 1.962a2.25 2.25 0 003.182 0l1.962-1.962a2.25 2.25 0 013.182 0l1.962-1.962a2.25 2.25 0 013.182 0" />
                </svg>
                <span class="mx-2 text-sm font-medium">Clients</span>
            </x-side-nav-link>

            <!-- A divider to separate management from operations -->
            <hr class="my-2 border-gray-200 dark:border-gray-600">

            <!-- Calendar Link -->
            <x-side-nav-link :href="route('calendar.index')" :active="request()->routeIs('calendar.*')">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0h18M-4.5 12h22.5" />
                </svg>
                <span class="mx-2 text-sm font-medium">Calendar</span>
            </x-side-nav-link>

            <!-- POS Link -->
            <x-side-nav-link :href="route('pos.index')" :active="request()->routeIs('pos.*')">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                </svg>
                <span class="mx-2 text-sm font-medium">POS Terminal</span>
            </x-side-nav-link>

            <!-- Queue Management Link -->
            <x-side-nav-link :href="route('queue.index')" :active="request()->routeIs('queue.*')">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m-7.5-2.962a3.75 3.75 0 015.962 0zM12 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                </svg>
                <span class="mx-2 text-sm font-medium">Queue</span>
            </x-side-nav-link>

            <!-- Other links will go here: Bookings, POS, Inventory etc. -->
        </nav>
    </div>
</aside>