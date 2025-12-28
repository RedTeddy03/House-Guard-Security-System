@include('admin.layouts.header')

<main class="min-h-screen bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white shadow-md rounded-2xl p-8">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-800 mb-1">Facilities Management</h1>
                    <p class="text-sm text-gray-500">Manage and view all registered facilities</p>
                </div>
                <a href="{{ route('admin.facilities.add') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-[#2563eb] text-white text-sm font-medium rounded-lg hover:bg-[#1d4ed8] focus:outline-none focus:ring-2 focus:ring-blue-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Facility
                </a>
            </div>

            <?php if(session('success')): ?>
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                <?php echo e(session('success')); ?>
            </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                <?php echo e(session('error')); ?>
            </div>
            <?php endif; ?>

            <!-- Search and Filter -->
            <div class="mb-6">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" id="searchInput" placeholder="Search facilities by name or location..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                    </div>
                    <div class="sm:w-48">
                        <select id="locationFilter"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <option value="">All Locations</option>
                            <option value="Tower A">Tower A</option>
                            <option value="Tower B">Tower B</option>
                            <option value="Tower C">Tower C</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Facilities Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Facility Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Location</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Capacity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Operation Hours</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody id="facilitiesTableBody" class="bg-white divide-y divide-gray-200">
                        @forelse($facilities as $facility)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $facility->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $facility->location }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $facility->capacity }} people
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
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
                                        <button type="button" class="px-3 py-1.5 rounded-full bg-blue-600 text-white text-xs font-medium hover:bg-blue-700 focus:outline-none set-hours-btn" data-facility-id="{{ $facility->facility_id }}" data-name="{{ $facility->name }}" data-image="{{ $facility->image_url ?? '' }}">
                                            Set
                                        </button>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Active
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 text-left">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                            onclick='viewFacility({!! json_encode([
                                                "name" => $facility->name,
                                                "location" => $facility->location,
                                                "capacity" => $facility->capacity,
                                                "image_url" => $facility->image_url ?? ""
                                            ]) !!})'
                                            class="inline-flex items-center px-3 py-1.5 rounded-full border border-gray-200 text-gray-700 hover:bg-gray-50 text-xs font-medium">
                                            View
                                        </button>
                                        <button type="button"
                                            onclick='openSetHours({!! json_encode([
                                                "facility_id" => $facility->facility_id,
                                                "start_hour" => $facility->start_hour ?? null,
                                                "end_hour" => $facility->end_hour ?? null,
                                                "description" => $facility->description ?? "",
                                                "name" => $facility->name,
                                                "image_url" => $facility->image_url ?? ""
                                            ]) !!})'
                                            class="inline-flex items-center px-3 py-1.5 rounded-full border border-blue-200 text-blue-700 hover:bg-blue-50 text-xs font-medium">Edit</button>
                                        <form method="POST"
                                            action="{{ route('admin.facilities.destroy', $facility->facility_id) }}"
                                            onsubmit="return confirm('Delete this facility?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-full border border-red-200 text-red-700 hover:bg-red-50 text-xs font-medium">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                    No facilities found. <a href="{{ route('admin.facilities.add') }}"
                                        class="text-blue-600 hover:text-blue-900">Add the first facility</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($facilities->hasPages())
                <div class="mt-6">
                    {{ $facilities->links() }}
                </div>
            @endif
        </div>
    </div>
</main>

<!-- View Facility Modal -->
<div id="viewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Facility Details</h3>
            </div>
            <div id="modalContent" class="px-6 py-4">
                <!-- Content will be loaded here -->
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                <button onclick="closeModal()"
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-200">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-red-600">Delete Facility</h3>
            </div>
            <div class="px-6 py-4">
                <p class="text-sm text-gray-600">Are you sure you want to delete <span id="facilityName"
                        class="font-medium"></span>? This action cannot be undone.</p>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-2">
                <button onclick="closeDeleteModal()"
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-200">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-200">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Set Operation Hours Modal -->
<div id="setHoursModal" class="fixed inset-0 w-screen h-screen flex items-center justify-center bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Set Operation Hours</h3>
        </div>
        <form id="setHoursForm" method="POST" action="{{ route('admin.facilities.sethours') }}" class="px-6 py-4 space-y-4">
            @csrf
            <input type="hidden" name="facility_id" id="setHoursFacilityId">
            <div>
                <div class="text-sm text-gray-500">Facility</div>
                <div id="setHoursFacilityName" class="text-lg font-semibold text-gray-900">-</div>
            </div>
            <div id="setHoursImagePreview" class="w-full h-40 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 overflow-hidden"></div>
            <div>
                <div class="flex items-center justify-between">
                    <label for="templateSelect" class="block text-sm font-medium text-gray-700">Template</label>
                    <button type="button" id="viewAllTemplatesBtn" class="text-xs text-blue-600 hover:text-blue-800 underline">View all templates</button>
                </div>
                <select id="templateSelect" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                    <option value="">-- Select template (optional) --</option>
                    @foreach($templates as $tpl)
                        <option value="{{ $tpl->rule_id }}"
                            data-start="{{ $tpl->start_hour ? substr($tpl->start_hour, 0, 5) : '' }}"
                            data-end="{{ $tpl->end_hour ? substr($tpl->end_hour, 0, 5) : '' }}"
                            data-desc="{{ $tpl->description ?? '' }}">
                            {{ $tpl->description ? $tpl->description . ' (' . substr($tpl->start_hour,0,5) . ' - ' . substr($tpl->end_hour,0,5) . ')' : (substr($tpl->start_hour,0,5) . ' - ' . substr($tpl->end_hour,0,5)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="start_hour" class="block text-sm font-medium text-gray-700">Start Hour</label>
                <input type="time" name="start_hour" id="setHoursStart" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="end_hour" class="block text-sm font-medium text-gray-700">End Hour</label>
                <input type="time" name="end_hour" id="setHoursEnd" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" id="setHoursDesc" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeSetHoursModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 focus:outline-none">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function() {
        filterTable();
    });

    document.getElementById('locationFilter').addEventListener('change', function() {
        filterTable();
    });

    function filterTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const locationFilter = document.getElementById('locationFilter').value;
        const rows = document.querySelectorAll('#facilitiesTableBody tr');

        rows.forEach(row => {
            const name = row.cells[0]?.textContent.toLowerCase() || '';
            const location = row.cells[1]?.textContent.toLowerCase() || '';

            const matchesSearch = name.includes(searchTerm) || location.includes(searchTerm);
            const matchesLocation = !locationFilter || location.includes(locationFilter.toLowerCase());

            if (matchesSearch && matchesLocation) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Modal functions
    function viewFacility(facility) {
        let imagePath = '';
        if (facility.image_url && facility.image_url.trim() !== "") {
            imagePath = facility.image_url.trim();
            // If it's not a full URL, prepend the storage path
            if (!/^https?:\/\//i.test(imagePath)) {
                imagePath = `/storage/facilities/${imagePath}`;
            }
        }
        let imageHtml = imagePath
            ? `<img src="${imagePath}" alt="Facility Image" class="w-full h-40 object-cover rounded-lg mb-4" style="aspect-ratio: 4/3;"
                onerror="this.onerror=null;this.parentNode.innerHTML='<div class=\'w-full h-40 bg-gray-200 flex items-center justify-center rounded-lg mb-4 text-gray-400\'>No Image</div>';">`
            : `<div class=\"w-full h-40 bg-gray-200 flex items-center justify-center rounded-lg mb-4 text-gray-400\">No Image</div>`;

        document.getElementById('modalContent').innerHTML = `
        <div class="space-y-3">
            ${imageHtml}
            <div><strong>Name:</strong> ${facility.name}</div>
            <div><strong>Location:</strong> ${facility.location}</div>
            <div><strong>Capacity:</strong> ${facility.capacity} people</div>
        </div>
    `;
        document.getElementById('viewModal').classList.remove('hidden');
    }

    function editFacility(facilityId) {
        // Redirect to edit page
        window.location.href = `/admin/facilities/${facilityId}/edit`;
    }

    function deleteFacility(facilityId, facilityName) {
        document.getElementById('facilityName').textContent = facilityName;
        document.getElementById('deleteForm').action = `/admin/facilities/${facilityId}`;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('viewModal').classList.add('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Close modals when clicking outside
    document.getElementById('viewModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });

    document.querySelectorAll('.set-hours-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            openSetHours({ facility_id: this.getAttribute('data-facility-id'), name: this.getAttribute('data-name'), image_url: this.getAttribute('data-image') });
        });
    });

    function openSetHours(data) {
        document.getElementById('setHoursFacilityId').value = data.facility_id || '';
        if (data.start_hour) {
            document.getElementById('setHoursStart').value = (data.start_hour.length === 5 ? data.start_hour : data.start_hour.substring(0,5));
        } else {
            document.getElementById('setHoursStart').value = '';
        }
        if (data.end_hour) {
            document.getElementById('setHoursEnd').value = (data.end_hour.length === 5 ? data.end_hour : data.end_hour.substring(0,5));
        } else {
            document.getElementById('setHoursEnd').value = '';
        }
        document.getElementById('setHoursDesc').value = data.description || '';
        document.getElementById('setHoursFacilityName').textContent = data.name || '-';
        // image preview
        let imgContainer = document.getElementById('setHoursImagePreview');
        let html = `<div class=\"w-full h-full flex items-center justify-center text-gray-400\">No Image</div>`;
        if (data.image_url && data.image_url !== '') {
            let src = data.image_url.trim();
            if (!/^https?:\/\//i.test(src)) {
                src = `/storage/facilities/${src}`;
            }
            html = `<img src=\"${src}\" alt=\"Facility\" class=\"w-full h-full object-cover rounded-lg\" onerror=\"this.onerror=null;this.parentNode.innerHTML='No Image';\">`;
        }
        imgContainer.innerHTML = html;
        const modal = document.getElementById('setHoursModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeSetHoursModal() {
        document.getElementById('setHoursModal').classList.add('hidden');
        document.getElementById('setHoursModal').classList.remove('flex');
    }

    const templateSelect = document.getElementById('templateSelect');
    if (templateSelect) {
        templateSelect.addEventListener('change', function() {
            const opt = this.selectedOptions[0];
            if (!opt || !opt.value) {
                return;
            }
            const start = opt.getAttribute('data-start') || '';
            const end = opt.getAttribute('data-end') || '';
            const desc = opt.getAttribute('data-desc') || '';
            document.getElementById('setHoursStart').value = start;
            document.getElementById('setHoursEnd').value = end;
            document.getElementById('setHoursDesc').value = desc;
        });
    }

    const templatesModal = document.getElementById('templatesModal');
    const viewAllTemplatesBtn = document.getElementById('viewAllTemplatesBtn');
    const templatesModalClose = document.getElementById('templatesModalClose');
    const templatesModalCloseBottom = document.getElementById('templatesModalCloseBottom');

    if (viewAllTemplatesBtn && templatesModal) {
        viewAllTemplatesBtn.addEventListener('click', function() {
            templatesModal.classList.remove('hidden');
        });
    }

    if (templatesModalClose && templatesModal) {
        templatesModalClose.addEventListener('click', function() {
            templatesModal.classList.add('hidden');
        });
    }

    if (templatesModalCloseBottom && templatesModal) {
        templatesModalCloseBottom.addEventListener('click', function() {
            templatesModal.classList.add('hidden');
        });
    }

    if (templatesModal) {
        templatesModal.addEventListener('click', function(e) {
            if (e.target === templatesModal) {
                templatesModal.classList.add('hidden');
            }
        });
    }
</script>

<div id="templatesModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-lg w-full">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Time Access Templates</h3>
                <button type="button" id="templatesModalClose" class="text-gray-500 hover:text-gray-700 text-xl leading-none">&times;</button>
            </div>
            <div class="px-6 py-4 max-h-80 overflow-y-auto">
                @if(isset($templates) && $templates->count())
                    <table class="min-w-full text-xs text-left">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-2 py-1 font-semibold text-gray-600">Description</th>
                                <th class="px-2 py-1 font-semibold text-gray-600">Start</th>
                                <th class="px-2 py-1 font-semibold text-gray-600">End</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($templates as $tpl)
                                <tr>
                                    <td class="px-2 py-1 text-gray-800">{{ $tpl->description ?? '-' }}</td>
                                    <td class="px-2 py-1 text-gray-700">{{ $tpl->start_hour ? substr($tpl->start_hour,0,5) : '-' }}</td>
                                    <td class="px-2 py-1 text-gray-700">{{ $tpl->end_hour ? substr($tpl->end_hour,0,5) : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-sm text-gray-500">No templates have been created yet.</p>
                @endif
            </div>
            <div class="px-6 py-3 border-t border-gray-200 flex justify-end">
                <button type="button" id="templatesModalCloseBottom" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Close</button>
            </div>
        </div>
    </div>
</div>
