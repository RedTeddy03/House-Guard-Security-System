@include('resident.layouts.header')

<div class="max-w-7xl mx-auto p-6 space-y-6">
    <div class="bg-white rounded-xl shadow-md p-6 md:p-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Facilities Booking</h1>
            <p class="text-gray-600 mt-2">View facility operation times. Booking actions are coming soon.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md p-4 md:p-6 space-y-4">
        <div>
            <h2 class="text-sm font-semibold text-gray-800">Available Facilities</h2>
            <p class="text-xs text-gray-500">Operation hours are managed by the management office.</p>
        </div>

        <div class="border border-gray-200 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs md:text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-600">Name</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Location</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Capacity</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Operation Hours</th>
                            <th class="px-3 py-2 font-semibold text-gray-600 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($facilities as $facility)
                            <tr>
                                <td class="px-3 py-3 text-gray-800 text-sm">{{ $facility->name }}</td>
                                <td class="px-3 py-3 text-xs text-gray-700">{{ $facility->location ?? '-' }}</td>
                                <td class="px-3 py-3 text-xs text-gray-700">{{ $facility->capacity ? $facility->capacity . ' people' : '-' }}</td>
                                <td class="px-3 py-3 text-xs text-gray-700">
                                    @if($facility->start_hour && $facility->end_hour)
                                        @php
                                            try {
                                                $start = \Carbon\Carbon::createFromFormat('H:i:s', $facility->start_hour);
                                            } catch (\Exception $e) {
                                                $start = \Carbon\Carbon::createFromFormat('H:i', $facility->start_hour);
                                            }
                                            try {
                                                $end = \Carbon\Carbon::createFromFormat('H:i:s', $facility->end_hour);
                                            } catch (\Exception $e) {
                                                $end = \Carbon\Carbon::createFromFormat('H:i', $facility->end_hour);
                                            }
                                        @endphp
                                        {{ $start->format('g:i A') }} - {{ $end->format('g:i A') }}
                                    @else
                                        <span class="text-gray-400">Not set</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-right">
                                    <button type="button" class="px-3 py-1.5 rounded-full border border-emerald-200 text-emerald-700 hover:bg-emerald-50 text-xs font-medium">
                                        Book
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-4 text-center text-xs text-gray-500">No facilities found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
