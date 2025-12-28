@include('resident.layouts.header')

<main class="min-h-screen bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">Book Facility</h1>
                <p class="text-sm text-gray-500">Choose a facility to start booking.</p>
            </div>
            <a href="{{ route('resident.booking.list') }}" class="px-4 py-2 bg-gray-200 text-gray-800 text-sm font-semibold rounded-full hover:bg-gray-300">My Bookings</a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded border border-green-200 bg-green-50 text-green-800 px-4 py-3">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded border border-red-200 bg-red-50 text-red-800 px-4 py-3">{{ session('error') }}</div>
        @endif

        @if(($facilities ?? collect())->isEmpty())
            <div class="text-center text-gray-600 py-12">No facilities available.</div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($facilities as $f)
                    <a href="{{ route('resident.booking.facility', ['facility' => $f->facility_id]) }}" class="group block bg-white rounded-2xl shadow hover:shadow-md transition overflow-hidden">
                        <div class="h-40 bg-gray-100 overflow-hidden">
                            @if(!empty($f->image_url))
                                <img src="{{ $f->image_url }}" alt="{{ $f->name }}" class="w-full h-40 object-cover group-hover:scale-105 transition-transform duration-300" />
                            @else
                                <div class="w-full h-40 flex items-center justify-center text-gray-400">No Image</div>
                            @endif
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $f->name }}</h3>
                                <span class="text-xs px-2 py-1 rounded-full {{ ($f->type ?? 'OPEN') === 'COURT' ? 'bg-purple-100 text-purple-700' : 'bg-green-100 text-green-700' }}">{{ $f->type ?? 'OPEN' }}</span>
                            </div>
                            <div class="text-sm text-gray-600 mt-1">
                                {{ $f->start_hour ?? '08:00' }} - {{ $f->end_hour ?? '22:00' }}
                            </div>
                            @if(!empty($f->location))
                                <div class="text-xs text-gray-500 mt-1">{{ $f->location }}</div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</main>
