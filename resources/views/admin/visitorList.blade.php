@include('admin.layouts.header')

<main class="min-h-screen bg-gray-50 text-gray-900">
    <div class="max-w-6xl mx-auto p-6 space-y-6">
        <div class="bg-white rounded-xl shadow-md p-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">All Visitors</h1>
                <p class="text-gray-600 mt-1 text-sm">Overview of all visitors with parking status and activity.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Time Range</p>
                    <p class="text-sm text-gray-700">
                        @if($range === 'daily')
                            Today ({{ $rangeStart->format('d M Y') }})
                        @elseif($range === 'weekly')
                            This Week ({{ $rangeStart->format('d M Y') }} - {{ $rangeEnd->format('d M Y') }})
                        @else
                            This Month ({{ $rangeStart->format('d M Y') }} - {{ $rangeEnd->format('d M Y') }})
                        @endif
                    </p>
                </div>
                <div class="flex flex-col md:flex-row gap-3 md:items-center">
                    <div class="inline-flex rounded-lg border border-gray-200 overflow-hidden text-xs">
                        @php $currentRange = $range ?? 'daily'; @endphp
                        <a href="{{ route('admin.visitors.index', ['range' => 'daily']) }}" class="px-3 py-1.5 {{ $currentRange === 'daily' ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">Daily</a>
                        <a href="{{ route('admin.visitors.index', ['range' => 'weekly']) }}" class="px-3 py-1.5 border-l border-gray-200 {{ $currentRange === 'weekly' ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">Weekly</a>
                        <a href="{{ route('admin.visitors.index', ['range' => 'monthly']) }}" class="px-3 py-1.5 border-l border-gray-200 {{ $currentRange === 'monthly' ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">Monthly</a>
                    </div>

                    <form method="GET" action="{{ route('admin.visitors.index') }}" class="flex flex-col sm:flex-row items-start sm:items-center gap-2 text-xs">
                        <input type="hidden" name="range" value="custom">
                        <div class="flex items-center gap-1">
                            <label class="text-gray-600">From</label>
                            <input type="date" name="start" value="{{ optional($customStart ?? $rangeStart)->format('Y-m-d') }}" class="border border-gray-200 rounded px-2 py-1 text-xs">
                        </div>
                        <div class="flex items-center gap-1">
                            <label class="text-gray-600">To</label>
                            <input type="date" name="end" value="{{ optional($customEnd ?? $rangeEnd)->format('Y-m-d') }}" class="border border-gray-200 rounded px-2 py-1 text-xs">
                        </div>
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-gray-800 text-white text-xs font-semibold hover:bg-gray-900">Apply</button>
                    </form>

                    @php
                        $reportParams = ['range' => $currentRange];
                        if ($currentRange === 'custom') {
                            $reportParams['start'] = request('start', optional($customStart)->format('Y-m-d'));
                            $reportParams['end'] = request('end', optional($customEnd)->format('Y-m-d'));
                        }
                    @endphp
                    <a href="{{ route('admin.visitors.report.pdf', $reportParams) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-600 text-xs font-semibold text-white hover:bg-red-700">Download Report (PDF)</a>
                </div>
            </div>

            <div class="border border-gray-200 rounded-xl p-4 mb-4">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800">Visitor Volume</h2>
                        <p class="text-xs text-gray-500">Daily / Weekly / Monthly visitors.</p>
                    </div>
                    <div class="inline-flex rounded-lg border border-gray-200 overflow-hidden text-xs">
                        <button type="button" class="visitor-range-btn px-2 py-1 bg-gray-900 text-white" data-range="daily">D</button>
                        <button type="button" class="visitor-range-btn px-2 py-1 text-gray-700" data-range="weekly">W</button>
                        <button type="button" class="visitor-range-btn px-2 py-1 text-gray-700" data-range="monthly">M</button>
                    </div>
                </div>
                <div class="flex items-end justify-center h-56">
                    <div class="w-full flex items-end space-x-3">
                        @php
                            $maxDaily = max(1, collect($dailySeries ?? [])->max('count'));
                            $maxWeekly = max(1, collect($weeklySeries ?? [])->max('count'));
                            $maxMonthly = max(1, collect($monthlySeries ?? [])->max('count'));
                        @endphp
                        <div class="visitor-bar-group w-full flex items-end space-x-2" data-range-panel="daily">
                            @forelse($dailySeries ?? [] as $point)
                                @php $h = intval(($point['count'] / $maxDaily) * 160); @endphp
                                <div class="flex-1 flex flex-col items-center">
                                    <div class="w-4 bg-blue-500 rounded-t" style="height: {{ $h }}px"></div>
                                    <span class="mt-1 text-[11px] text-gray-700 font-medium">{{ $point['count'] }}</span>
                                    <span class="text-[11px] text-gray-600">{{ $point['label'] }}</span>
                                </div>
                            @empty
                                <div class="w-full text-center text-xs text-gray-500">No data.</div>
                            @endforelse
                        </div>
                        <div class="visitor-bar-group w-full flex items-end space-x-2 hidden" data-range-panel="weekly">
                            @forelse($weeklySeries ?? [] as $point)
                                @php $h = intval(($point['count'] / $maxWeekly) * 160); @endphp
                                <div class="flex-1 flex flex-col items-center">
                                    <div class="w-4 bg-emerald-500 rounded-t" style="height: {{ $h }}px"></div>
                                    <span class="mt-1 text-[11px] text-gray-700 font-medium">{{ $point['count'] }}</span>
                                    <span class="text-[11px] text-gray-600">{{ $point['label'] }}</span>
                                </div>
                            @empty
                                <div class="w-full text-center text-xs text-gray-500">No data.</div>
                            @endforelse
                        </div>
                        <div class="visitor-bar-group w-full flex items-end space-x-2 hidden" data-range-panel="monthly">
                            @forelse($monthlySeries ?? [] as $point)
                                @php $h = intval(($point['count'] / $maxMonthly) * 160); @endphp
                                <div class="flex-1 flex flex-col items-center">
                                    <div class="w-4 bg-purple-500 rounded-t" style="height: {{ $h }}px"></div>
                                    <span class="mt-1 text-[11px] text-gray-700 font-medium">{{ $point['count'] }}</span>
                                    <span class="text-[11px] text-gray-600">{{ $point['label'] }}</span>
                                </div>
                            @empty
                                <div class="w-full text-center text-xs text-gray-500">No data.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="border border-gray-200 rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-xs md:text-sm">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                @php
                                    $nextDir = $dir === 'asc' ? 'desc' : 'asc';
                                @endphp
                                <th class="px-3 py-2 font-semibold text-gray-600">
                                    <a href="{{ route('admin.visitors.index', ['range' => $currentRange, 'sort' => 'name', 'dir' => $sort === 'name' ? $nextDir : 'asc']) }}">Visitor</a>
                                </th>
                                <th class="px-3 py-2 font-semibold text-gray-600">
                                    <a href="{{ route('admin.visitors.index', ['range' => $currentRange, 'sort' => 'visitor_type', 'dir' => $sort === 'visitor_type' ? $nextDir : 'asc']) }}">Type</a>
                                </th>
                                <th class="px-3 py-2 font-semibold text-gray-600">Code</th>
                                <th class="px-3 py-2 font-semibold text-gray-600">
                                    <a href="{{ route('admin.visitors.index', ['range' => $currentRange, 'sort' => 'resident', 'dir' => $sort === 'resident' ? $nextDir : 'asc']) }}">Resident</a>
                                </th>
                                <th class="px-3 py-2 font-semibold text-gray-600">
                                    <a href="{{ route('admin.visitors.index', ['range' => $currentRange, 'sort' => 'unit', 'dir' => $sort === 'unit' ? $nextDir : 'asc']) }}">Unit</a>
                                </th>
                                <th class="px-3 py-2 font-semibold text-gray-600">Phone</th>
                                <th class="px-3 py-2 font-semibold text-gray-600">
                                    <a href="{{ route('admin.visitors.index', ['range' => $currentRange, 'sort' => 'created_at', 'dir' => $sort === 'created_at' ? $nextDir : 'asc']) }}">Created At</a>
                                </th>
                                <th class="px-3 py-2 font-semibold text-gray-600 text-right">Status</th>
                                <th class="px-3 py-2 font-semibold text-gray-600 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($logs as $log)
                                <tr>
                                    <td class="px-3 py-3 text-gray-800 text-sm">{{ $log->visitor_name }}</td>
                                    <td class="px-3 py-3 text-xs text-gray-700">{{ $log->visitor_type ?? '-' }}</td>
                                    <td class="px-3 py-3 text-xs text-gray-700">{{ $log->visitor_code ?? '-' }}</td>
                                    <td class="px-3 py-3 text-xs text-gray-700">{{ $log->resident_name ?? '-' }}</td>
                                    <td class="px-3 py-3 text-xs text-gray-700">{{ $log->resident_unit ?? '-' }}</td>
                                    <td class="px-3 py-3 text-xs text-gray-700">{{ $log->phone ?? '-' }}</td>
                                    <td class="px-3 py-3 text-xs text-gray-700">{{ $log->visitor_created_at ? \Carbon\Carbon::parse($log->visitor_created_at)->format('d M Y, H:i') : '-' }}</td>
                                    <td class="px-3 py-3 text-right">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $log->status_class ?? 'bg-gray-100 text-gray-700' }}">{{ $log->status_label ?? 'N/A' }}</span>
                                    </td>
                                    <td class="px-3 py-3 text-right">
                                        <button type="button"
                                            class="px-3 py-1.5 rounded-full border border-gray-200 text-gray-700 hover:bg-gray-50 text-xs font-medium"
                                            onclick='openAdminVisitorDetails({!! json_encode([
                                                "visitor_name" => $log->visitor_name,
                                                "visitor_type" => $log->visitor_type,
                                                "visitor_code" => $log->visitor_code,
                                                "phone" => $log->phone,
                                                "vehicle_type" => $log->vehicle_type,
                                                "vehicle_no" => $log->vehicle_no,
                                                "purpose" => $log->purpose,
                                                "created_at" => $log->visitor_created_at,
                                                "resident_name" => $log->resident_name,
                                                "resident_unit" => $log->resident_unit,
                                                "status_label" => $log->status_label ?? 'N/A',
                                                "parking_location" => $log->parking_location ?? null,
                                                "parking_lot_no" => $log->parking_lot_no ?? null,
                                                "check_in_at" => $log->check_in_at ?? null,
                                                "checkout_at" => $log->checkout_at ?? null,
                                            ]) !!})'>
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-3 py-4 text-center text-xs text-gray-500">No visitors found for the selected range.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 border-t bg-gray-50">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</main>

<div id="adminVisitorDetailsModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl max-w-lg w-full mx-4 p-6 max-h-[80vh] flex flex-col">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Visitor & Parking Details</h2>
            <button type="button" id="adminVisitorDetailsClose" class="text-gray-500 hover:text-gray-700 text-xl leading-none">&times;</button>
        </div>
        <div id="adminVisitorDetailsBody" class="space-y-2 text-sm text-gray-800 overflow-y-auto pr-1" style="max-height: 55vh;"></div>
        <div class="mt-4 pt-2 border-t border-gray-100 flex justify-end">
            <button type="button" id="adminVisitorDetailsCloseBottom" class="px-4 py-2 rounded-lg bg-gray-700 text-white text-sm hover:bg-gray-800">Close</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const rangeButtons = document.querySelectorAll('.visitor-range-btn');
        const barGroups = document.querySelectorAll('.visitor-bar-group');

        function activateRange(range) {
            rangeButtons.forEach(btn => {
                const isActive = btn.dataset.range === range;
                btn.classList.toggle('bg-gray-900', isActive);
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('text-gray-700', !isActive);
            });

            barGroups.forEach(group => {
                group.classList.toggle('hidden', group.dataset.rangePanel !== range);
            });
        }

        rangeButtons.forEach(btn => {
            btn.addEventListener('click', () => activateRange(btn.dataset.range));
        });

        // Default to daily
        activateRange('daily');

        const modal = document.getElementById('adminVisitorDetailsModal');
        const body = document.getElementById('adminVisitorDetailsBody');
        const closeButtons = [
            document.getElementById('adminVisitorDetailsClose'),
            document.getElementById('adminVisitorDetailsCloseBottom')
        ];

        window.openAdminVisitorDetails = function (data) {
            const formattedCreatedAt = data.created_at ? new Date(data.created_at).toLocaleString() : '-';

            const visitorSection = [
                ['Visitor Name', data.visitor_name || '-'],
                ['Visitor Type', data.visitor_type || '-'],
                ['Visitor Code', data.visitor_code || '-'],
                ['Phone', data.phone || '-'],
                ['Purpose', data.purpose || '-'],
            ];

            const vehicleSection = [
                ['Vehicle Type', data.vehicle_type || '-'],
                ['Vehicle Plate', data.vehicle_no || '-'],
            ];

            const residentSection = [
                ['Resident Name', data.resident_name || '-'],
                ['Unit', data.resident_unit || '-'],
            ];

            const parkingSection = [
                ['Status', data.status_label || '-'],
                ['Parking Location', data.parking_location || '-'],
                ['Parking Lot', data.parking_lot_no || '-'],
                ['Check-In At', data.check_in_at || '-'],
                ['Check-Out At', data.checkout_at || '-'],
            ];

            function renderRows(rows) {
                return rows.map(([label, value]) => `
                    <div class="flex justify-between text-xs sm:text-sm text-gray-800">
                        <span class="font-semibold text-gray-700">${label}</span>
                        <span class="ml-3 text-gray-700 text-right">${value}</span>
                    </div>
                `).join('');
            }

            body.innerHTML = `
                <div class="space-y-4">
                    <div class="bg-gray-50 rounded-lg p-3 border border-gray-100">
                        <div class="text-xs font-semibold text-gray-500 uppercase mb-2 tracking-wide">Visitor</div>
                        <div class="space-y-1.5">
                            ${renderRows(visitorSection)}
                        </div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3 border border-gray-100">
                        <div class="text-xs font-semibold text-gray-500 uppercase mb-2 tracking-wide">Vehicle</div>
                        <div class="space-y-1.5">
                            ${renderRows(vehicleSection)}
                        </div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3 border border-gray-100">
                        <div class="text-xs font-semibold text-gray-500 uppercase mb-2 tracking-wide">Resident</div>
                        <div class="space-y-1.5">
                            ${renderRows(residentSection)}
                        </div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3 border border-gray-100">
                        <div class="text-xs font-semibold text-gray-500 uppercase mb-2 tracking-wide">Parking</div>
                        <div class="space-y-1.5">
                            ${renderRows(parkingSection)}
                        </div>
                    </div>
                    <div class="pt-1 border-t border-dashed border-gray-200 mt-1 text-xs text-gray-500 flex justify-between">
                        <span>Record Created</span>
                        <span>${formattedCreatedAt}</span>
                    </div>
                </div>
            `;

            modal.classList.remove('hidden');
        };

        closeButtons.forEach(btn => {
            if (btn) {
                btn.addEventListener('click', () => modal.classList.add('hidden'));
            }
        });

        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                }
            });
        }
    });
</script>
