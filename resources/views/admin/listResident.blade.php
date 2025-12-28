@include('admin.layouts.header')

<main class="min-h-screen bg-gray-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white shadow-md rounded-2xl p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-800">Residents</h1>
                    <p class="text-sm text-gray-500">All registered residents in the system.</p>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <form method="GET" class="flex-1 sm:flex-none">
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" name="q" value="<?php echo e(request('q')); ?>"
                                placeholder="Search residents..."
                                class="w-full sm:w-72 rounded-lg border border-gray-300 pl-10 pr-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                        </div>
                    </form>
                    <a href="<?php echo e(route('admin.residents.create')); ?>"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-[#2563eb] text-white text-sm font-medium rounded-full shadow-sm hover:bg-[#1d4ed8] focus:outline-none focus:ring-2 focus:ring-blue-200">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                            <path d="M19 11H13V5h-2v6H5v2h6v6h2v-6h6z" />
                        </svg>
                        Add Resident
                    </a>
                </div>
            </div>

            @php
                $currentType = $type ?? 'owner';
                $searchQuery = request('q');
            @endphp
            <div class="mb-4 flex items-center gap-2 border-b border-gray-200">
                <a href="{{ route('admin.residents.index', array_filter(['type' => 'owner', 'q' => $searchQuery])) }}"
                   class="px-3 py-2 text-xs font-medium border-b-2 {{ $currentType === 'owner' ? 'border-blue-600 text-blue-700' : 'border-transparent text-gray-600 hover:text-blue-600' }}">
                    Owners
                </a>
                <a href="{{ route('admin.residents.index', array_filter(['type' => 'tenant', 'q' => $searchQuery])) }}"
                   class="px-3 py-2 text-xs font-medium border-b-2 {{ $currentType === 'tenant' ? 'border-blue-600 text-blue-700' : 'border-transparent text-gray-600 hover:text-blue-600' }}">
                    Tenants
                </a>
                <a href="{{ route('admin.residents.index', array_filter(['type' => 'past_tenant', 'q' => $searchQuery])) }}"
                   class="px-3 py-2 text-xs font-medium border-b-2 {{ $currentType === 'past_tenant' ? 'border-blue-600 text-blue-700' : 'border-transparent text-gray-600 hover:text-blue-600' }}">
                    Past Tenants
                </a>
            </div>

            <?php if(session('success')): ?>
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                <?php echo e(session('success')); ?>
            </div>
            <?php endif; ?>

            <!-- Success Message Container for AJAX -->
            <div id="successMessage" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800 hidden">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span id="successMessageText"></span>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit No</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th scope="col" class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__currentLoopData = ($residents ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $resident): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 sm:px-6 py-3 text-sm text-gray-700"><?php echo e(($residents->firstItem() ?? 1) + $index); ?></td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-900">{{ $resident->name }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if(($resident->resident_type ?? null) === 'tenant' && $resident->unit_no)
                                        <button type="button"
                                                class="text-blue-600 hover:underline"
                                                onclick='viewOwner({!! json_encode([
                                                    "unit_no" => $resident->owner_unit_no ?? $resident->unit_no,
                                                    "owner_name" => $resident->owner_name ?? null,
                                                    "owner_phone" => $resident->owner_phone ?? null,
                                                    "owner_email" => $resident->owner_email ?? null,
                                                    "unit_id" => $resident->unit_id ?? null,
                                                ]) !!})'>
                                            {{ $resident->unit_no }}
                                        </button>
                                    @else
                                        {{ $resident->unit_no ?? '-' }}
                                    @endif
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500">{{ $resident->phone ?? '-' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500">{{ $resident->resident_type ? ucfirst($resident->resident_type) : 'Owner' }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-sm text-gray-500">{{ $resident->email ?? '-' }}</td>
                                <td class="px-4 sm:px-6 py-3 text-sm text-gray-700 text-right">
                                    @if(($resident->resident_type ?? '') === 'past_tenant')
                                        @php
                                            $start = $resident->start_date ?? null;
                                            $end = $resident->end_date ?? null;
                                        @endphp
                                        <div class="text-xs text-gray-600 text-right">
                                            <div>Start: {{ $start ? \Carbon\Carbon::parse($start)->toDateString() : '-' }}</div>
                                            <div>End: {{ $end ? \Carbon\Carbon::parse($end)->toDateString() : '-' }}</div>
                                        </div>
                                    @else
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button" 
                                                onclick='viewResident({!! json_encode([
                                                    "resident_id" => $resident->resident_id ?? null,
                                                    "name" => $resident->name ?? '-',
                                                    "unit_no" => $resident->unit_no ?? '-',
                                                    "phone" => $resident->phone ?? '-',
                                                    "email" => $resident->email ?? '-',
                                                    "vehicle_type" => $resident->vehicle_type ?? '-',
                                                    "vehicle_no_plate" => $resident->vehicle_no_plate ?? '-',
                                                    "created_at" => $resident->created_at ?? '-',
                                                    "end_date" => $resident->end_date ?? null,
                                                ]) !!})'
                                                class="inline-flex items-center px-3 py-1.5 rounded-full border border-gray-200 text-gray-700 hover:bg-gray-50 text-xs font-medium">View</button>
                                            <button type="button" 
                                                onclick='editResident({!! json_encode([
                                                    "resident_id" => $resident->resident_id ?? null,
                                                    "name" => $resident->name ?? '',
                                                    "unit_no" => $resident->unit_no ?? '',
                                                    "phone" => $resident->phone ?? '',
                                                    "email" => $resident->email ?? '',
                                                    "vehicle_type" => $resident->vehicle_type ?? '',
                                                    "vehicle_no_plate" => $resident->vehicle_no_plate ?? ''
                                                ]) !!})'
                                                class="inline-flex items-center px-3 py-1.5 rounded-full border border-blue-200 text-blue-700 hover:bg-blue-50 text-xs font-medium">Edit</button>

                                            @if(($resident->resident_type ?? '') === 'tenant')
                                                <form method="POST" action="{{ route('admin.residents.changeStatus', $resident->resident_id) }}" class="inline-flex items-center gap-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="resident_type" class="text-xs rounded-full border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                                                        <option value="tenant" {{ ($resident->resident_type ?? '') === 'tenant' ? 'selected' : '' }}>Tenant</option>
                                                        <option value="past_tenant" {{ ($resident->resident_type ?? '') === 'past_tenant' ? 'selected' : '' }}>Past Tenant</option>
                                                    </select>
                                                    <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 rounded-full border border-yellow-200 text-yellow-700 hover:bg-yellow-50 text-xs font-medium">Change Status</button>
                                                </form>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php if(empty($residents) || (is_object($residents) && method_exists($residents,'count') && $residents->count() === 0)): ?>
                            <tr>
                                <td colspan="6" class="px-4 sm:px-6 py-10 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                            class="h-10 w-10 mb-2 opacity-50">
                                            <path
                                                d="M12 12c2.21 0 4-1.79 4-4S14.21 4 12 4 8 5.79 8 8s1.79 4 4 4Zm0 2c-3.33 0-6 2.24-6 5v1h12v-1c0-2.76-2.67-5-6-5Z" />
                                        </svg>
                                        <p class="text-sm">No residents found.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if(isset($residents) && method_exists($residents, 'links')): ?>
                <div class="px-4 sm:px-6 py-4 border-t border-gray-100 bg-gray-50">
                    <?php echo e($residents->withQueryString()->links()); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<!-- Resident Details Modal -->
<div id="residentModal" class="fixed inset-0 w-screen h-screen flex items-center justify-center bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Resident Details</h3>
        </div>
        <div class="px-6 py-4 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <p id="modal-name" class="mt-1 text-sm text-gray-900"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Unit Number</label>
                    <p id="modal-unit" class="mt-1 text-sm text-gray-900"></p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                    <p id="modal-phone" class="mt-1 text-sm text-gray-900"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <p id="modal-email" class="mt-1 text-sm text-gray-900"></p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Vehicle Type</label>
                    <p id="modal-vehicle-type" class="mt-1 text-sm text-gray-900"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Vehicle Plate</label>
                    <p id="modal-vehicle-plate" class="mt-1 text-sm text-gray-900"></p>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Registration Date</label>
                <p id="modal-created-at" class="mt-1 text-sm text-gray-900"></p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">End Date</label>
                <p id="modal-end-date" class="mt-1 text-sm text-gray-900"></p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
            <button type="button" onclick="closeResidentModal()" 
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 focus:outline-none">
                Close
            </button>
        </div>
    </div>
</div>

<!-- Owner Details Modal -->
<div id="ownerModal" class="fixed inset-0 w-screen h-screen flex items-center justify-center bg-gray-700 bg-opacity-50 hidden z-50">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-white bg-opacity-15 rounded-full p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 text-white">
                        <path d="M12 3l9 8-1.5 1.5L18 11.25V19H6v-7.75L4.5 12.5 3 11l9-8z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white tracking-wide">Owner Details</h3>
                    <p class="text-[11px] text-blue-100">Linked to this tenant's unit</p>
                </div>
            </div>
            <button type="button" onclick="closeOwnerModal()" class="text-blue-100 hover:text-white text-xl leading-none">
                &times;
            </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-5 space-y-4 bg-gray-50">
            <div class="bg-white rounded-xl border border-gray-100 p-3 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Unit Number</p>
                    <p id="owner-unit" class="text-sm font-semibold text-gray-900"></p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-[11px] font-medium">Owner</span>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-3">
                <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Owner Name</p>
                <p id="owner-name" class="text-sm text-gray-900"></p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white rounded-xl border border-gray-100 p-3">
                    <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Phone</p>
                    <p id="owner-phone" class="text-sm text-gray-900"></p>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-3">
                    <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wide mb-1">Email</p>
                    <p id="owner-email" class="text-sm text-gray-900 break-all"></p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 p-3 space-y-2">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wide">Rental History</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-gray-100 text-gray-700 text-[10px] font-medium">
                        Tenants: <span id="owner-history-count" class="ml-1">0</span>
                    </span>
                </div>
                <select id="owner-history-select" class="mt-1 block w-full rounded-md border-gray-200 text-xs text-gray-800 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Loading history...</option>
                </select>
                <p id="owner-history-message" class="text-[11px] text-gray-500"></p>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-3 bg-white border-t border-gray-100 flex justify-end">
            <button type="button" onclick="closeOwnerModal()" 
                class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-900 focus:outline-none">
                Close
            </button>
        </div>
    </div>

    <script>
        function viewOwner(data) {
            const unit = data.unit_no || '-';
            const name = data.owner_name || 'No owner record found';
            const phone = data.owner_phone || '-';
            const email = data.owner_email || '-';

            document.getElementById('owner-unit').textContent = unit;
            document.getElementById('owner-name').textContent = name;
            document.getElementById('owner-phone').textContent = phone;
            document.getElementById('owner-email').textContent = email;

            const historySelect = document.getElementById('owner-history-select');
            const historyCountEl = document.getElementById('owner-history-count');
            const historyMessage = document.getElementById('owner-history-message');

            // Reset UI
            historySelect.innerHTML = '<option value="">Loading history...</option>';
            historySelect.disabled = true;
            historyCountEl.textContent = '0';
            historyMessage.textContent = '';

            // If we don't have a unit id, we can't load history
            if (!data.unit_id) {
                historySelect.innerHTML = '';
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = 'No unit information available';
                historySelect.appendChild(opt);
                historyMessage.textContent = 'Unit information is missing, so history cannot be shown.';
                historySelect.disabled = true;
                document.getElementById('ownerModal').classList.remove('hidden');
                return;
            }

            fetch(`/admin/residents/history/${data.unit_id}`)
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('HTTP ' + response.status);
                    }
                    return response.json();
                })
                .then(function (payload) {
                    var history = (payload.data && payload.data.history) ? payload.data.history : [];

                    historySelect.innerHTML = '';

                    if (!history.length) {
                        var opt = document.createElement('option');
                        opt.value = '';
                        opt.textContent = 'No rental history for this unit';
                        historySelect.appendChild(opt);
                        historySelect.disabled = true;
                        historyMessage.textContent = 'No previous tenants have been recorded for this unit.';
                        historyCountEl.textContent = '0';
                    } else {
                        var tenantCount = 0;

                        history.forEach(function (item) {
                            var opt = document.createElement('option');
                            opt.value = item.resident_id || '';

                            var statusLabel = item.status || '';
                            var startDate = item.start_date ? item.start_date.substring(0, 10) : 'Unknown';
                            var endDate = item.end_date ? item.end_date.substring(0, 10) : 'Present';

                            opt.textContent = (item.resident_name || 'Unknown') + ' - ' + statusLabel + ' (' + startDate + ' - ' + endDate + ')';
                            historySelect.appendChild(opt);

                            if (item.status === 'tenant') {
                                tenantCount++;
                            }
                        });

                        historySelect.disabled = false;
                        historyCountEl.textContent = String(tenantCount);
                        historyMessage.textContent = 'This list shows all owners and tenants for this unit over time.';
                    }
                })
                .catch(function (error) {
                    console.error('Error loading rental history:', error);
                    historySelect.innerHTML = '';
                    var opt = document.createElement('option');
                    opt.value = '';
                    opt.textContent = 'Unable to load history';
                    historySelect.appendChild(opt);
                    historySelect.disabled = true;
                    historyMessage.textContent = 'There was a problem loading rental history for this unit.';
                })
                .finally(function () {
                    document.getElementById('ownerModal').classList.remove('hidden');
                });

            // Show modal immediately while we load (so user sees something)
            document.getElementById('ownerModal').classList.remove('hidden');
        }

        function closeOwnerModal() {
            document.getElementById('ownerModal').classList.add('hidden');
        }

        document.getElementById('ownerModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeOwnerModal();
            }
        });
    </script>
</div>

<!-- Edit Resident Modal -->
<div id="editResidentModal" class="fixed inset-0 w-screen h-screen flex items-center justify-center bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Edit Resident</h3>
        </div>
        <form id="editResidentForm" method="POST" action="#" class="px-6 py-4 space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="resident_id" id="edit_resident_id">
            <input type="hidden" name="unit_no" id="edit_unit_no_hidden">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="edit_name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name" id="edit_name" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="edit_unit_no" class="block text-sm font-medium text-gray-700">Unit Number</label>
                    <input type="text" id="edit_unit_no" disabled
                        class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 text-gray-500 cursor-not-allowed">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="edit_phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                    <input type="tel" name="phone" id="edit_phone" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label for="edit_email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="edit_email" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="edit_vehicle_type" class="block text-sm font-medium text-gray-700">Vehicle Type</label>
                    <select name="vehicle_type" id="edit_vehicle_type"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Vehicle Type</option>
                        <option value="Car">Car</option>
                        <option value="Motorcycle">Motorcycle</option>
                        <option value="Van">Van</option>
                        <option value="Truck">Truck</option>
                        <option value="SUV">SUV</option>
                    </select>
                </div>
                <div>
                    <label for="edit_vehicle_no_plate" class="block text-sm font-medium text-gray-700">Vehicle Plate Number</label>
                    <input type="text" name="vehicle_no_plate" id="edit_vehicle_no_plate"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            
            <div class="flex justify-end gap-2 pt-4">
                <button type="button" onclick="closeEditResidentModal()" 
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 focus:outline-none">
                    Cancel
                </button>
                <button type="submit" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function viewResident(resident) {
    // Populate modal with resident data
    document.getElementById('modal-name').textContent = resident.name || '-';
    document.getElementById('modal-unit').textContent = resident.unit_no || '-';
    document.getElementById('modal-phone').textContent = resident.phone || '-';
    document.getElementById('modal-email').textContent = resident.email || '-';
    document.getElementById('modal-vehicle-type').textContent = resident.vehicle_type || '-';
    document.getElementById('modal-vehicle-plate').textContent = resident.vehicle_no_plate || '-';
    
    // Format created_at date
    if (resident.created_at && resident.created_at !== '-') {
        const date = new Date(resident.created_at);
        document.getElementById('modal-created-at').textContent = date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    } else {
        document.getElementById('modal-created-at').textContent = '-';
    }

    // End date (rental end or record end)
    if (resident.end_date && resident.end_date !== '-') {
        try {
            const end = new Date(resident.end_date);
            if (!isNaN(end.getTime())) {
                document.getElementById('modal-end-date').textContent = end.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            } else {
                document.getElementById('modal-end-date').textContent = '-';
            }
        } catch (e) {
            document.getElementById('modal-end-date').textContent = '-';
        }
    } else {
        document.getElementById('modal-end-date').textContent = '-';
    }
    
    // Show modal
    document.getElementById('residentModal').classList.remove('hidden');
}

function closeResidentModal() {
    document.getElementById('residentModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('residentModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeResidentModal();
    }
});

function editResident(resident) {
    // Populate form with resident data
    document.getElementById('edit_resident_id').value = resident.resident_id || '';
    document.getElementById('edit_name').value = resident.name || '';
    document.getElementById('edit_unit_no').value = resident.unit_no || '';
    document.getElementById('edit_unit_no_hidden').value = resident.unit_no || '';
    document.getElementById('edit_phone').value = resident.phone || '';
    document.getElementById('edit_email').value = resident.email || '';
    document.getElementById('edit_vehicle_type').value = resident.vehicle_type || '';
    document.getElementById('edit_vehicle_no_plate').value = resident.vehicle_no_plate || '';
    
    // Set form action
    document.getElementById('editResidentForm').action = `/admin/residents/${resident.resident_id}`;
    
    // Show modal
    document.getElementById('editResidentModal').classList.remove('hidden');
}

function closeEditResidentModal() {
    document.getElementById('editResidentModal').classList.add('hidden');
}

function showSuccessMessage(message) {
    const successContainer = document.getElementById('successMessage');
    const successText = document.getElementById('successMessageText');
    
    successText.textContent = message;
    successContainer.classList.remove('hidden');
    
    // Auto-hide after 3 seconds
    setTimeout(() => {
        successContainer.classList.add('hidden');
    }, 3000);
}

// Close edit modal when clicking outside
document.getElementById('editResidentModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditResidentModal();
    }
});

// Handle form submission
document.getElementById('editResidentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const residentId = formData.get('resident_id');
    
    fetch(`/admin/residents/${residentId}`, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            name: formData.get('name'),
            unit_no: formData.get('unit_no'),
            phone: formData.get('phone'),
            email: formData.get('email'),
            vehicle_type: formData.get('vehicle_type'),
            vehicle_no_plate: formData.get('vehicle_no_plate')
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Close modal
            closeEditResidentModal();
            // Show success message
            showSuccessMessage(data.message || 'Resident updated successfully!');
            // Reload page to show updated data after a short delay
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            let errorMessage = data.message || 'Unknown error';
            if (data.errors) {
                errorMessage += '\nValidation errors: ' + JSON.stringify(data.errors);
            }
            alert('Error updating resident: ' + errorMessage);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error updating resident: ' + error.message);
    });
});
</script>
