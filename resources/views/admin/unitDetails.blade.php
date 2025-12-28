@include('admin.layouts.header')

@php
    $currentResident = $unit->currentResident;
@endphp

<main class="min-h-screen bg-gray-50 text-gray-900">
    <div class="max-w-6xl mx-auto p-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Unit {{ $unit->unit_number }}</h1>
                <p class="text-gray-600 mt-1 text-sm">Ownership, current resident, and resident history.</p>
            </div>
            <a href="{{ route('admin.units.list.page') }}" class="text-sm text-blue-600 hover:underline">Back to Units</a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm px-4 py-2 rounded-lg">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 text-xs px-4 py-2 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-6 md:grid-cols-2">
            <div class="bg-white rounded-xl shadow-md p-5 space-y-3">
                <h2 class="text-sm font-semibold text-gray-800">Current Resident</h2>
                <div class="text-sm text-gray-800 space-y-1">
                    <div><span class="font-semibold">Name:</span> {{ $currentResident?->name ?? '—' }}</div>
                    <div><span class="font-semibold">Phone:</span> {{ $currentResident?->phone ?? '—' }}</div>
                    <div><span class="font-semibold">Type:</span> {{ $currentResident ? ucfirst($currentResident->resident_type ?? 'owner') : '—' }}</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-5 space-y-3">
                <h2 class="text-sm font-semibold text-gray-800">Ownership</h2>
                <div class="text-sm text-gray-800 space-y-1">
                    <div><span class="font-semibold">Status:</span> {{ ucfirst($unit->ownership_status) }}</div>
                </div>

                <form action="{{ route('admin.units.updateStatus', $unit->id) }}" method="POST" class="mt-3 space-y-2">
                    @csrf
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Change Ownership Status</label>
                    <div class="flex items-center gap-2">
                        <select name="ownership_status" class="border border-gray-300 rounded-lg px-2 py-1 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option value="owner" {{ $unit->ownership_status === 'owner' ? 'selected' : '' }}>Owner Occupied</option>
                            <option value="rented" {{ $unit->ownership_status === 'rented' ? 'selected' : '' }}>Rented</option>
                        </select>
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-gray-800 text-white text-xs font-medium hover:bg-gray-900">Update</button>
                    </div>
                </form>

                @if($unit->ownership_status === 'rented' && $ownerResident)
                    <div class="mt-4 pt-3 border-t border-gray-100">
                        <h3 class="text-xs font-semibold text-gray-700 uppercase tracking-wide mb-2">Owner Details</h3>
                        <div class="space-y-1 text-sm text-gray-800">
                            <div><span class="font-semibold">Name:</span> {{ $ownerResident->name }}</div>
                            <div><span class="font-semibold">Phone:</span> {{ $ownerResident->phone ?? '—' }}</div>
                            <div><span class="font-semibold">Unit No:</span> {{ $ownerResident->unit_no ?? '—' }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-800">Resident History</h2>
                <form action="{{ route('admin.units.assignResident', $unit->id) }}" method="POST" class="flex flex-wrap items-center gap-2 text-xs">
                    @csrf
                    <span class="text-gray-600 mr-1">Assign Resident:</span>
                    <input type="number" name="resident_id" placeholder="Resident ID" class="w-24 border border-gray-300 rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <select name="status" class="border border-gray-300 rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <option value="owner">Owner</option>
                        <option value="tenant">Tenant</option>
                    </select>
                    <input type="datetime-local" name="start_date" class="border border-gray-300 rounded-lg px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700">Assign</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs md:text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-600">Resident</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Type</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Start Date</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">End Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @php
                            $history = $unit->histories->sortByDesc('start_date');
                        @endphp
                        @forelse($history as $row)
                            <tr>
                                <td class="px-3 py-3 text-xs text-gray-800">{{ optional($row->resident)->name ?? '—' }}</td>
                                <td class="px-3 py-3 text-xs text-gray-700">{{ ucfirst($row->status) }}</td>
                                <td class="px-3 py-3 text-xs text-gray-700">{{ $row->start_date ? $row->start_date->format('d M Y, H:i') : '—' }}</td>
                                <td class="px-3 py-3 text-xs text-gray-700">{{ $row->end_date ? $row->end_date->format('d M Y, H:i') : 'Present' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-4 text-center text-xs text-gray-500">No resident history found for this unit.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
