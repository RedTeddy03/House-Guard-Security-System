@include('admin.layouts.header')

<main class="min-h-screen bg-gray-50 text-gray-900">
    <div class="max-w-6xl mx-auto p-6 space-y-6">
        <div class="bg-white rounded-xl shadow-md p-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Units</h1>
                <p class="text-gray-600 mt-1 text-sm">All units with current resident and ownership status.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs md:text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-600">Unit</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Current Resident</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Type</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Phone</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Ownership</th>
                            <th class="px-3 py-2 font-semibold text-gray-600 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($units as $unit)
                            @php
                                $resident = $unit->currentResident;
                            @endphp
                            <tr>
                                <td class="px-3 py-3 text-sm font-semibold text-blue-700">
                                    <a href="{{ route('admin.units.details.page', $unit->id) }}" class="hover:underline">
                                        {{ $unit->unit_number }}
                                    </a>
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-800">
                                    {{ $resident?->name ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-700">
                                    @if($resident)
                                        {{ ucfirst($resident->resident_type ?? 'owner') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-700">
                                    {{ $resident?->phone ?? '-' }}
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-700">
                                    {{ ucfirst($unit->ownership_status) }}
                                </td>
                                <td class="px-3 py-3 text-right">
                                    <a href="{{ route('admin.units.details.page', $unit->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-full border border-gray-200 text-gray-700 hover:bg-gray-50 text-xs font-medium">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3 py-4 text-center text-xs text-gray-500">No units found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
