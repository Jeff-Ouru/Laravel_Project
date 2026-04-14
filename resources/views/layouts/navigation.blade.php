<!-- Navigation Links -->
<div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        {{ __('Dashboard') }}
    </x-nav-link>
    
    <x-nav-link :href="route('inventory.index')" :active="request()->routeIs('inventory.*')">
        {{ __('Inventory') }}
    </x-nav-link>
    
    <!-- Expiry Management - Simple Dropdown -->
    <div x-data="{ open: false }" class="relative">
        <button @click="open = !open" 
                class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
            Expiry Management
            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
        
        <div x-show="open" 
             @click.away="open = false"
             x-cloak
             class="absolute z-50 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
            <div class="py-1">
                <a href="{{ route('inventory.expiring-soon') }}" 
                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    Expiring Soon
                </a>
                <a href="{{ route('inventory.expired') }}" 
                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    Expired Drugs
                </a>
                <a href="{{ route('inventory.all-expiry') }}" 
                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    All Expiry Dates
                </a>
            </div>
        </div>
    </div>
    
    <x-nav-link :href="route('prescriptions.index')" :active="request()->routeIs('prescriptions.*')">
        {{ __('Prescriptions') }}
    </x-nav-link>
    
    <x-nav-link :href="route('patients.index')" :active="request()->routeIs('patients.*')">
        {{ __('Patients') }}
    </x-nav-link>
    
    <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
        {{ __('Reports') }}
    </x-nav-link>
</div>