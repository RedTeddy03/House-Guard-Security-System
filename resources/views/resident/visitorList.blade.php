@include('resident.layouts.header')

<div class="min-h-screen bg-gray-50 py-10 px-2">
    <div class="max-w-5xl mx-auto">

        <!-- Pending Requests Section -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-yellow-200 ring-1 ring-yellow-200/60">
            <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Pending Visitor Requests</h2>
            <p class="text-center text-sm text-yellow-800 mb-4 bg-yellow-50 px-3 py-2 rounded-lg inline-block mx-auto">
                Approve or reject requests. QR remains inactive until approved.
            </p>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-yellow-100 rounded-lg overflow-hidden">
                    <thead class="bg-gradient-to-r from-yellow-500 to-yellow-600">
                        <tr>
                            <th
                                class="px-4 py-3 text-left text-[11px] tracking-wider font-semibold text-yellow-50 uppercase">
                                Visitor Name</th>
                            <th
                                class="px-4 py-3 text-left text-[11px] tracking-wider font-semibold text-yellow-50 uppercase">
                                Visitor Type</th>
                            <th
                                class="px-4 py-3 text-left text-[11px] tracking-wider font-semibold text-yellow-50 uppercase">
                                Vehicle</th>
                            <th
                                class="px-4 py-3 text-left text-[11px] tracking-wider font-semibold text-yellow-50 uppercase">
                                Purpose</th>
                            <th
                                class="px-4 py-3 text-left text-[11px] tracking-wider font-semibold text-yellow-50 uppercase">
                                Status</th>
                            <th
                                class="px-4 py-3 text-center text-[11px] tracking-wider font-semibold text-yellow-50 uppercase">
                                Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-yellow-50">
                        @php
                            $pendingVisitors = $visitors->filter(function ($visitor) {
                                // QR is invalid if missing, inactive, or expired
                                if (!$visitor->qrcode) {
                                    return $visitor->status === 'pending';
                                }
                                $isExpired =
                                    $visitor->qrcode->expires_at &&
                                    \Carbon\Carbon::now()->greaterThan(
                                        \Carbon\Carbon::parse($visitor->qrcode->expires_at),
                                    );
                                $qrInvalid = !$visitor->qrcode->is_active || $isExpired;
                                return $visitor->status === 'pending' && $qrInvalid;
                            });
                        @endphp
                        @forelse($pendingVisitors as $i => $visitor)
                            <tr
                                class="{{ $i % 2 === 0 ? 'bg-yellow-50/60' : 'bg-white' }} hover:bg-yellow-100 transition">
                                <td class="px-4 py-3 whitespace-nowrap text-gray-800">{{ $visitor->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                    {{ $visitor->visitor_type ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                    {{ $visitor->vehicle_type ?? '-' }}
                                    {{ $visitor->vehicle_no ? '- ' . $visitor->vehicle_no : '' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $visitor->purpose ?? '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    <span
                                        class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold bg-yellow-100 text-yellow-900 ring-1 ring-yellow-300">Pending</span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    <button type="button"
                                        class="inline-block px-4 py-2 bg-yellow-500 text-white rounded-full text-xs font-semibold hover:bg-yellow-600 shadow-sm shadow-yellow-300 transition review-btn"
                                        data-visitor="{{ e(
                                            json_encode([
                                                'visitor_id' => $visitor->visitor_id,
                                                'name' => $visitor->name,
                                                'visitor_code' => $visitor->visitor_code ?? '',
                                                'visitor_type' => $visitor->visitor_type,
                                                'vehicle_type' => $visitor->vehicle_type,
                                                'vehicle_no' => $visitor->vehicle_no,
                                                'purpose' => $visitor->purpose,
                                                'email' => $visitor->email ?? '',
                                                'phone' => $visitor->phone ?? '',
                                                'qr_image_url' => optional($visitor->qrcode)->qr_image_url,
                                                'issued_at' => optional($visitor->qrcode)->issued_at,
                                                'expires_at' => optional($visitor->qrcode)->expires_at,
                                                'unit_no' => $visitor->unit_no ?? '',
                                            ]),
                                        ) }}">
                                        Review
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-400">No pending requests.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Review Modal -->
        <div id="reviewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
            <div class="bg-white rounded-xl shadow-xl max-w-xl w-full p-6 relative">
                <button id="closeModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700"
                    aria-label="Close">✕</button>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Review Visitor Request</h3>

                <div class="space-y-2 text-sm">
                    <div class="grid grid-cols-2 gap-4">
                        <div><span class="text-gray-500">Name</span>
                            <p id="rv_name" class="font-medium">-</p>
                        </div>
                        <div><span class="text-gray-500">Visitor Code</span>
                            <p id="rv_code" class="font-medium">-</p>
                        </div>
                        <div><span class="text-gray-500">Type</span>
                            <p id="rv_type" class="font-medium">-</p>
                        </div>
                        <div><span class="text-gray-500">Phone</span>
                            <p id="rv_phone" class="font-medium">-</p>
                        </div>
                        <div><span class="text-gray-500">Email</span>
                            <p id="rv_email" class="font-medium">-</p>
                        </div>
                        <div><span class="text-gray-500">Unit</span>
                            <p id="rv_unit" class="font-medium">-</p>
                        </div>
                    </div>
                    <div><span class="text-gray-500">Purpose</span>
                        <p id="rv_purpose" class="font-medium">-</p>
                    </div>
                    <div><span class="text-gray-500">Vehicle</span>
                        <p id="rv_vehicle" class="font-medium">-</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div><span class="text-gray-500">Issued</span>
                            <p id="rv_issued" class="font-medium">-</p>
                        </div>
                        <div><span class="text-gray-500">Expires</span>
                            <p id="rv_expires" class="font-medium">-</p>
                        </div>
                    </div>
                    <div id="rv_qr_wrapper" class="mt-3 hidden">
                        <span class="text-gray-500">QR (inactive)</span>
                        <img id="rv_qr" src="#" alt="QR" class="mt-2 rounded border max-h-56">
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <form id="approveForm" method="POST" action="#">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Approve</button>
                    </form>
                    <form id="rejectForm" method="POST" action="#">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Reject</button>
                    </form>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modal = document.getElementById('reviewModal');
                const closeBtn = document.getElementById('closeModal');
                const approveForm = document.getElementById('approveForm');
                const rejectForm = document.getElementById('rejectForm');

                function openModal(data) {
                    document.getElementById('rv_name').textContent = data.name || '-';
                    document.getElementById('rv_code').textContent = data.visitor_code || '-';
                    document.getElementById('rv_type').textContent = data.visitor_type || '-';
                    document.getElementById('rv_phone').textContent = data.phone || '-';
                    document.getElementById('rv_email').textContent = data.email || '-';
                    document.getElementById('rv_unit').textContent = data.unit_no || '-';
                    document.getElementById('rv_purpose').textContent = data.purpose || '-';
                    document.getElementById('rv_vehicle').textContent = (data.vehicle_type || '-') + (data.vehicle_no ?
                        (' - ' + data.vehicle_no) : '');
                    document.getElementById('rv_issued').textContent = data.issued_at || '-';
                    document.getElementById('rv_expires').textContent = data.expires_at || '-';
                    if (data.qr_image_url) {
                        document.getElementById('rv_qr').src = data.qr_image_url;
                        document.getElementById('rv_qr_wrapper').classList.remove('hidden');
                    } else {
                        document.getElementById('rv_qr_wrapper').classList.add('hidden');
                    }

                    approveForm.action = '{{ url('resident/visitors') }}/' + data.visitor_id + '/approve';
                    rejectForm.action = '{{ url('resident/visitors') }}/' + data.visitor_id + '/reject';

                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                }

                function closeModal() {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }

                // Helper: decode HTML entities from attribute value
                function decodeHtmlEntities(str) {
                    const txt = document.createElement('textarea');
                    txt.innerHTML = str;
                    return txt.value;
                }

                document.querySelectorAll('.review-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const raw = this.getAttribute('data-visitor');
                        const decoded = decodeHtmlEntities(raw || '');
                        try {
                            const data = JSON.parse(decoded);
                            openModal(data);
                        } catch (e) {
                            console.error('Failed to parse review payload:', e, decoded);
                        }
                    });
                });

                closeBtn.addEventListener('click', closeModal);
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) closeModal();
                });
            });
        </script>
        <!-- Current Visitors Section -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">My Visitors</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 rounded-lg overflow-hidden">
                    <thead class="bg-green-700">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Visitor Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Visitor Type</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Vehicle Type</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Vehicle Plate
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Purpose</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-white uppercase">QR Code</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @php
                            $activeVisitors = $visitors->filter(function ($visitor) {
                                if (!$visitor->qrcode || !$visitor->qrcode->is_active) {
                                    return false;
                                }
                                $isExpired =
                                    $visitor->qrcode->expires_at &&
                                    \Carbon\Carbon::now()->greaterThan(
                                        \Carbon\Carbon::parse($visitor->qrcode->expires_at),
                                    );
                                return !$isExpired;
                            });
                        @endphp
                        @forelse($activeVisitors as $i => $visitor)
                            <tr class="{{ $i % 2 === 0 ? 'bg-gray-50' : 'bg-white' }} hover:bg-green-50 transition">
                                <td class="px-4 py-3 whitespace-nowrap text-gray-800">{{ $visitor->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                    {{ $visitor->visitor_type ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                    {{ $visitor->vehicle_type ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                    {{ $visitor->vehicle_no ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $visitor->purpose ?? '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    <span
                                        class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $visitor->status_class ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $visitor->status_label ?? 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    <a href="{{ route('resident.visitor.qr', $visitor->visitor_id) }}"
                                        class="inline-block px-4 py-2 bg-green-600 text-white rounded-full text-xs font-semibold hover:bg-green-700 transition">View
                                        QR</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-400">No active visitors
                                    found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <!-- History Section -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 mt-10">
            <h3 class="text-xl font-bold text-gray-800 mb-4 text-center">History (Inactive QR Codes)</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 rounded-lg overflow-hidden">
                    <thead class="bg-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Visitor Name
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Visitor Type
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Vehicle Type
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Vehicle Plate
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Purpose</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-white uppercase">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-white uppercase">QR Code</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @php
                            $inactiveVisitors = $visitors->filter(function ($visitor) {
                                // Treat missing QR as invalid as well
                                $qrInvalid = false;
                                if (!$visitor->qrcode) {
                                    $qrInvalid = true;
                                } else {
                                    $isExpired =
                                        $visitor->qrcode->expires_at &&
                                        \Carbon\Carbon::now()->greaterThan(
                                            \Carbon\Carbon::parse($visitor->qrcode->expires_at),
                                        );
                                    $qrInvalid = !$visitor->qrcode->is_active || $isExpired;
                                }
                                // History: show approved visitors with invalid QR
                                return $visitor->status === 'approved' && $qrInvalid;
                            });
                        @endphp
                        @forelse($inactiveVisitors as $i => $visitor)
                            <tr class="{{ $i % 2 === 0 ? 'bg-gray-50' : 'bg-white' }} hover:bg-gray-100 transition">
                                <td class="px-4 py-3 whitespace-nowrap text-gray-800">{{ $visitor->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                    {{ $visitor->visitor_type ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                    {{ $visitor->vehicle_type ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                    {{ $visitor->vehicle_no ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $visitor->purpose ?? '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    <span
                                        class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                        Inactive
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    <a href="{{ route('resident.visitor.qr', $visitor->visitor_id) }}"
                                        class="inline-block px-4 py-2 bg-gray-600 text-white rounded-full text-xs font-semibold hover:bg-gray-700 transition">View
                                        QR</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-400">No inactive visitors
                                    found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
