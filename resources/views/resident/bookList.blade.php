@include('resident.layouts.header')

<main class="min-h-screen bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white shadow-md rounded-2xl p-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-800">My Bookings</h1>
                    <p class="text-sm text-gray-500">View your facility bookings.</p>
                </div>
                <a href="{{ route('resident.booking.form') }}" class="px-4 py-2 bg-[#2563eb] text-white text-sm font-semibold rounded-full hover:bg-[#1d4ed8]">New Booking</a>
            </div>

            @if (session('success'))
                <div class="mb-4 rounded border border-green-200 bg-green-50 text-green-800 px-4 py-3">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded border border-red-200 bg-red-50 text-red-800 px-4 py-3">{{ session('error') }}</div>
            @endif

            @if(($bookings ?? collect())->isEmpty())
                <div class="text-center text-gray-600 py-10">
                    <p>No bookings yet.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left border border-gray-200 rounded-lg overflow-hidden">
                        <thead class="bg-gray-50 text-gray-700">
                            <tr>
                                <th class="px-4 py-2 border-b">Facility</th>
                                <th class="px-4 py-2 border-b">Type</th>
                                <th class="px-4 py-2 border-b">Date</th>
                                <th class="px-4 py-2 border-b">Time</th>
                                <th class="px-4 py-2 border-b">Court / Pax</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-800">
                            @foreach($bookings as $b)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ $b->facility_name }}</td>
                                    <td class="px-4 py-2">{{ $b->facility_type }}</td>
                                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($b->booking_date)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-2">{{ $b->start_time }} - {{ $b->end_time }}</td>
                                    <td class="px-4 py-2">
                                        @if(($b->facility_type ?? 'OPEN') === 'COURT')
                                            Court {{ $b->court_number ?? '-' }}
                                        @else
                                            Pax: {{ $b->pax ?? '-' }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</main>
