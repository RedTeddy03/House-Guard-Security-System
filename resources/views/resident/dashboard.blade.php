@include('resident.layouts.header')

<div class="min-h-screen bg-gray-50">
    <!-- Banner Section -->
    <div class="relative h-64 md:h-80 bg-cover bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
        <!-- Green Overlay -->
        <div class="absolute inset-0 bg-green-600 bg-opacity-70"></div>
        
        <!-- Content -->
        <div class="relative z-10 flex items-center justify-center h-full">
            <div class="text-center text-white px-4">
                <h1 class="text-4xl md:text-6xl font-bold mb-4">SKYSIERRA RESIDENCES</h1>
                <p class="text-xl md:text-2xl font-medium">The Valley, Setiawangsa</p>
            </div>
        </div>
    </div>

    <!-- Main Content: Three Key Cards -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Notifications -->
            <a href="#" class="bg-white rounded-2xl shadow-md p-6 flex flex-col gap-4 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">Notifications</h2>
                    <div class="w-11 h-11 rounded-full bg-green-100 flex items-center justify-center">
                        <!-- Bell Icon -->
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                </div>
                <p class="text-sm text-gray-500">Latest notices and messages from management.</p>
                <p class="text-2xl font-bold text-gray-900 mt-2">{{ $notificationsCount ?? 0 }}</p>
            </a>

            <!-- Today's Visitors Left -->
            <a href="{{ route('resident.visitor.list') }}" class="bg-white rounded-2xl shadow-md p-6 flex flex-col gap-4 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">Today's Visitors Left</h2>
                    <div class="w-11 h-11 rounded-full bg-blue-100 flex items-center justify-center">
                        <!-- User Icon -->
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5.121 17.804A4 4 0 019 16h6a4 4 0 013.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-sm text-gray-500">Summary of visitors who have checked out today.</p>
                <p class="text-2xl font-bold text-gray-900 mt-2">{{ $visitorsLeftToday ?? 0 }}</p>
            </a>

            <!-- Booking Facilities -->
            <a href="{{ route('resident.facilities.index') }}" class="bg-white rounded-2xl shadow-md p-6 flex flex-col gap-4 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">Booking Facilities</h2>
                    <div class="w-11 h-11 rounded-full bg-amber-100 flex items-center justify-center">
                        <!-- Facilities / Building Icon -->
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7a2 2 0 012-2h3v16M19 21V9a2 2 0 00-2-2h-4v14M9 10h1m-1 4h1m4-4h1m-1 4h1" />
                        </svg>
                    </div>
                </div>
                <p class="text-sm text-gray-500">Access and manage your facility bookings.</p>
                <p class="text-2xl font-bold text-gray-900 mt-2">{{ $activeBookings ?? 0 }}</p>
            </a>
        </div>
    </div>
</div>
