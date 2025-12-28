@include('guard.layouts.header')

<div class="max-w-7xl mx-auto p-6 space-y-6">
    <div class="bg-white rounded-xl shadow-md p-6 md:p-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Facilities</h1>
            <p class="text-gray-600 mt-2">View facilities and their operation times.</p>
        </div>
        
    </div>

    <div class="bg-white rounded-xl shadow-md p-4 md:p-6 space-y-6">
        @if(session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800 text-sm">
                {{ session('error') }}
            </div>
        @endif
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-sm font-semibold text-gray-800">All Facilities</h2>
                <p class="text-xs text-gray-500">Select a facility to view details or change operation time.</p>
            </div>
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
                            <th class="px-3 py-2 font-semibold text-gray-600 text-right">Actions</th>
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
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                            class="px-3 py-1.5 rounded-full border border-gray-200 text-gray-700 hover:bg-gray-50 text-xs font-medium"
                                            onclick='openFacilityDetails({!! json_encode([
                                                "name" => $facility->name,
                                                "location" => $facility->location,
                                                "capacity" => $facility->capacity,
                                                "image_url" => $facility->image_url ?? "",
                                                "start_hour" => $facility->start_hour,
                                                "end_hour" => $facility->end_hour,
                                                "rule_description" => $facility->rule_description ?? null,
                                            ]) !!})'>
                                            Details
                                        </button>
                                        <button type="button"
                                            class="px-3 py-1.5 rounded-full border border-blue-200 text-blue-700 hover:bg-blue-50 text-xs font-medium"
                                            onclick='openFacilitySetHours({!! json_encode([
                                                "facility_id" => $facility->facility_id,
                                                "name" => $facility->name,
                                                "start_hour" => $facility->start_hour,
                                                "end_hour" => $facility->end_hour,
                                            ]) !!})'>
                                            Change Time
                                        </button>
                                    </div>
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

<div id="facilityDetailsModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl max-w-lg w-full mx-4 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Facility Details</h2>
            <button type="button" id="facilityDetailsClose" class="text-gray-500 hover:text-gray-700 text-xl leading-none">&times;</button>
        </div>
        <div id="facilityDetailsBody" class="space-y-3 text-sm text-gray-800"></div>
        <div class="mt-6 flex justify-end">
            <button type="button" id="facilityDetailsCloseBottom" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm hover:bg-blue-700">Close</button>
        </div>
    </div>
</div>

<div id="facilitySetHoursModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4 p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Change Operation Time</h2>
                <p class="text-xs text-gray-500">Select an existing template to update hours.</p>
            </div>
            <button type="button" id="facilitySetHoursClose" class="text-gray-500 hover:text-gray-700 text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="#" id="facilitySetHoursForm" class="space-y-4">
            @csrf
            <input type="hidden" name="facility_id" id="facilitySetHoursFacilityId">
            <div>
                <div class="text-xs text-gray-500">Facility</div>
                <div id="facilitySetHoursName" class="text-sm font-semibold text-gray-900">-</div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Template</label>
                <select name="rule_id" id="facilityTemplateSelect" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" required>
                    <option value="">-- Select template --</option>
                    @foreach($templates as $tpl)
                        <option value="{{ $tpl->rule_id }}">
                            {{ $tpl->description ? $tpl->description . ' (' . substr($tpl->start_hour,0,5) . ' - ' . substr($tpl->end_hour,0,5) . ')' : (substr($tpl->start_hour,0,5) . ' - ' . substr($tpl->end_hour,0,5)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" id="facilitySetHoursCancel" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Apply</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const detailsModal = document.getElementById('facilityDetailsModal');
        const detailsBody = document.getElementById('facilityDetailsBody');
        const detailsCloseButtons = [
            document.getElementById('facilityDetailsClose'),
            document.getElementById('facilityDetailsCloseBottom')
        ];

        const setHoursModal = document.getElementById('facilitySetHoursModal');
        const setHoursForm = document.getElementById('facilitySetHoursForm');
        const setHoursName = document.getElementById('facilitySetHoursName');
        const setHoursFacilityId = document.getElementById('facilitySetHoursFacilityId');
        const setHoursCloseButtons = [
            document.getElementById('facilitySetHoursClose'),
            document.getElementById('facilitySetHoursCancel')
        ];

        if (setHoursForm) {
            setHoursForm.action = '{{ route('guard.facilities.sethours.template') }}';
        }

        window.openFacilityDetails = function (data) {
            const imageHtml = data.image_url
                ? `<img src="${data.image_url}" alt="Facility" class="w-full h-40 object-cover rounded-lg mb-4" />`
                : `<div class="w-full h-40 bg-gray-100 flex items-center justify-center rounded-lg mb-4 text-gray-400">No Image</div>`;

            let hoursText = 'Not set';
            if (data.start_hour && data.end_hour) {
                hoursText = `${data.start_hour.substring(0,5)} - ${data.end_hour.substring(0,5)}`;
            }

            const ruleDesc = data.rule_description ? data.rule_description : '-';

            detailsBody.innerHTML = `
                <div class="space-y-3">
                    ${imageHtml}
                    <div><span class="text-xs text-gray-500">Name</span><div class="text-sm font-semibold text-gray-900">${data.name || '-'}</div></div>
                    <div><span class="text-xs text-gray-500">Location</span><div class="text-sm text-gray-800">${data.location || '-'}</div></div>
                    <div><span class="text-xs text-gray-500">Capacity</span><div class="text-sm text-gray-800">${data.capacity ? data.capacity + ' people' : '-'}</div></div>
                    <div><span class="text-xs text-gray-500">Operation Hours</span><div class="text-sm text-gray-800">${hoursText}</div></div>
                    <div><span class="text-xs text-gray-500">Template Description</span><div class="text-sm text-gray-800">${ruleDesc}</div></div>
                </div>
            `;

            detailsModal.classList.remove('hidden');
        };

        window.openFacilitySetHours = function (data) {
            setHoursFacilityId.value = data.facility_id || '';
            setHoursName.textContent = data.name || '-';
            setHoursModal.classList.remove('hidden');
        };

        detailsCloseButtons.forEach(function (btn) {
            if (btn) {
                btn.addEventListener('click', function () {
                    detailsModal.classList.add('hidden');
                });
            }
        });

        if (detailsModal) {
            detailsModal.addEventListener('click', function (e) {
                if (e.target === detailsModal) {
                    detailsModal.classList.add('hidden');
                }
            });
        }

        setHoursCloseButtons.forEach(function (btn) {
            if (btn) {
                btn.addEventListener('click', function () {
                    setHoursModal.classList.add('hidden');
                });
            }
        });

        if (setHoursModal) {
            setHoursModal.addEventListener('click', function (e) {
                if (e.target === setHoursModal) {
                    setHoursModal.classList.add('hidden');
                }
            });
        }
    });
</script>
