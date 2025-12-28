@include('guard.layouts.header')

<div class="max-w-7xl mx-auto p-6 space-y-6">
    <div class="bg-white rounded-xl shadow-md p-6 md:p-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Visitors</h1>
            <p class="text-gray-600 mt-2">Overview of all current and past visitors.</p>
        </div>
        
    </div>

    <div class="bg-white rounded-xl shadow-md p-4 md:p-6 space-y-6">
        <form method="GET" action="{{ route('guard.visitors.index') }}" class="grid grid-cols-1 lg:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Search Visitor</label>
                <input type="text" name="visitor" value="{{ $searchVisitor ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Name, phone, or code">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Filter by Date</label>
                <input type="date" name="date" value="{{ $dateFilter ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Filter by Resident</label>
                <input type="text" name="resident" value="{{ $residentFilter ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Resident name / unit">
            </div>
            <div class="flex space-x-2 lg:justify-end">
                <a href="{{ route('guard.visitors.index') }}" class="flex-1 lg:flex-none px-3 py-2 rounded-lg border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 text-center">Reset</a>
                <button type="submit" class="flex-1 lg:flex-none px-3 py-2 rounded-lg bg-blue-600 text-sm text-white hover:bg-blue-700">Apply</button>
            </div>
        </form>

        <div class="border border-gray-200 rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 bg-gray-50 border-b">
                <div>
                    <h2 class="text-sm font-semibold text-gray-800">All Visitors</h2>
                    <p class="text-xs text-gray-500">Includes both current and historical visits.</p>
                </div>
                <div class="text-xs text-gray-500">
                    Showing {{ $logs->firstItem() ?? 0 }} - {{ $logs->lastItem() ?? 0 }} of {{ $logs->total() ?? 0 }}
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-xs md:text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-3 py-2 font-semibold text-gray-600">Visitor</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Contact</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Vehicle</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Purpose</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Resident</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Check-In</th>
                            <th class="px-3 py-2 font-semibold text-gray-600">Check-Out</th>
                            <th class="px-3 py-2 font-semibold text-gray-600 text-right">Status</th>
                            <th class="px-3 py-2 font-semibold text-gray-600 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($logs as $log)
                            <tr>
                                <td class="px-3 py-3">
                                    <div class="font-medium text-gray-800">{{ $log->visitor_name ?? '-' }}</div>
                                    <div class="text-xs text-gray-500 flex items-center gap-1">
                                        <span>{{ $log->visitor_type ?? '-' }}</span>
                                        @if(!empty($log->visitor_code))
                                            <span class="inline-flex px-1.5 py-0.5 rounded bg-gray-100 text-[10px] text-gray-600">{{ $log->visitor_code }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-xs md:text-sm text-gray-700">{{ $log->phone ?? '-' }}</td>
                                <td class="px-3 py-3 text-xs text-gray-700">
                                    @if(!empty($log->vehicle_type) || !empty($log->vehicle_no))
                                        {{ $log->vehicle_type ?? '' }} {{ $log->vehicle_no ?? '' }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-700">{{ $log->purpose ?? '-' }}</td>
                                <td class="px-3 py-3 text-xs text-gray-700">
                                    @if($log->resident_unit || $log->resident_name)
                                        {{ $log->resident_unit ?? '' }} @if($log->resident_name) ({{ $log->resident_name }}) @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-700">
                                    {{ $log->check_in_at ?? ($log->visitor_created_at ? \Carbon\Carbon::parse($log->visitor_created_at)->format('d M Y, H:i') : '-') }}
                                </td>
                                <td class="px-3 py-3 text-xs text-gray-700">{{ $log->checkout_at ?? '' }}</td>
                                <td class="px-3 py-3 text-right">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $log->status_class ?? 'bg-gray-100 text-gray-700' }}">{{ $log->status_label ?? 'Unknown' }}</span>
                                </td>
                                <td class="px-3 py-3 text-right">
                                    <button type="button"
                                        class="visitor-details-btn inline-flex items-center px-2.5 py-1.5 border border-gray-300 rounded-lg text-xs font-medium text-gray-700 hover:bg-gray-50"
                                        data-name="{{ $log->visitor_name ?? '-' }}"
                                        data-type="{{ $log->visitor_type ?? '-' }}"
                                        data-code="{{ $log->visitor_code ?? '-' }}"
                                        data-phone="{{ $log->phone ?? '-' }}"
                                        data-vehicle="{{ trim(($log->vehicle_type ?? '') . ' ' . ($log->vehicle_no ?? '')) ?: '-' }}"
                                        data-purpose="{{ $log->purpose ?? '-' }}"
                                        data-resident="@if($log->resident_unit || $log->resident_name){{ $log->resident_unit ?? '' }}@if($log->resident_name) ({{ $log->resident_name }}) @endif @else - @endif"
                                        data-status="{{ $log->status_label ?? 'Unknown' }}"
                                        data-checkin="{{ $log->check_in_at ?? ($log->visitor_created_at ? \Carbon\Carbon::parse($log->visitor_created_at)->format('d M Y, H:i') : '-') }}"
                                        data-checkout="{{ $log->checkout_at ?? '' }}"
                                        data-parking="{{ $log->parking_location ?? '-' }}"
                                        data-lotno="{{ $log->parking_lot_no ?? '-' }}">
                                        Details
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-3 py-4 text-center text-xs text-gray-500">No visitors found for the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t bg-gray-50 flex items-center justify-between text-xs text-gray-600">
                <div>
                    Page {{ $logs->currentPage() }} of {{ $logs->lastPage() }}
                </div>
                <div class="flex-1 flex justify-end">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<div id="visitor-details-modal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl max-w-lg w-full mx-4 p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Visitor Details</h2>
                <p class="text-xs text-gray-500">Complete visit and parking information.</p>
            </div>
            <button type="button" id="visitor-details-close" class="text-gray-500 hover:text-gray-700 text-xl leading-none">&times;</button>
        </div>
        <div class="space-y-3 text-sm text-gray-800">
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <div class="text-xs text-gray-500">Name</div>
                    <div id="vd-name" class="font-medium"></div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Type</div>
                    <div id="vd-type" class="font-medium"></div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <div class="text-xs text-gray-500">Visitor Code</div>
                    <div id="vd-code" class="font-mono text-xs"></div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Phone</div>
                    <div id="vd-phone"></div>
                </div>
            </div>
            <div>
                <div class="text-xs text-gray-500">Vehicle</div>
                <div id="vd-vehicle"></div>
            </div>
            <div>
                <div class="text-xs text-gray-500">Purpose</div>
                <div id="vd-purpose"></div>
            </div>
            <div>
                <div class="text-xs text-gray-500">Resident</div>
                <div id="vd-resident"></div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <div class="text-xs text-gray-500">Status</div>
                    <div id="vd-status" class="font-medium"></div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Parking Location</div>
                    <div id="vd-parking"></div>
                </div>
            </div>
            <div>
                <div class="text-xs text-gray-500">Parking Lot No</div>
                <div id="vd-lotno"></div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <div class="text-xs text-gray-500">Check-In</div>
                    <div id="vd-checkin"></div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Check-Out</div>
                    <div id="vd-checkout"></div>
                </div>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <button type="button" id="visitor-details-close-bottom" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm hover:bg-blue-700">Close</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('visitor-details-modal');
        const closeButtons = [
            document.getElementById('visitor-details-close'),
            document.getElementById('visitor-details-close-bottom')
        ];

        function openModal(data) {
            document.getElementById('vd-name').textContent = data.name || '-';
            document.getElementById('vd-type').textContent = data.type || '-';
            document.getElementById('vd-code').textContent = data.code || '-';
            document.getElementById('vd-phone').textContent = data.phone || '-';
            document.getElementById('vd-vehicle').textContent = data.vehicle || '-';
            document.getElementById('vd-purpose').textContent = data.purpose || '-';
            document.getElementById('vd-resident').textContent = data.resident || '-';
            document.getElementById('vd-status').textContent = data.status || '-';
            document.getElementById('vd-parking').textContent = data.parking || '-';
            document.getElementById('vd-lotno').textContent = data.lotno || '-';
            document.getElementById('vd-checkin').textContent = data.checkin || '-';
            document.getElementById('vd-checkout').textContent = data.checkout || '';
            modal.classList.remove('hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
        }

        document.querySelectorAll('.visitor-details-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                openModal({
                    name: this.getAttribute('data-name'),
                    type: this.getAttribute('data-type'),
                    code: this.getAttribute('data-code'),
                    phone: this.getAttribute('data-phone'),
                    vehicle: this.getAttribute('data-vehicle'),
                    purpose: this.getAttribute('data-purpose'),
                    resident: this.getAttribute('data-resident'),
                    status: this.getAttribute('data-status'),
                    checkin: this.getAttribute('data-checkin'),
                    checkout: this.getAttribute('data-checkout'),
                    parking: this.getAttribute('data-parking'),
                    lotno: this.getAttribute('data-lotno')
                });
            });
        });

        closeButtons.forEach(function (btn) {
            if (btn) {
                btn.addEventListener('click', closeModal);
            }
        });

        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeModal();
            }
        });
    });
</script>
