@include('resident.layouts.header')

<main class="min-h-screen bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white shadow-md rounded-2xl overflow-hidden">
            <!-- Facility header card -->
            <div class="h-48 bg-gray-100 overflow-hidden">
                @if(!empty($facility->image_url))
                    <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full h-48 object-cover" />
                @else
                    <div class="w-full h-48 flex items-center justify-center text-gray-400">No Image</div>
                @endif
            </div>
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-gray-900">{{ $facility->name }}</h1>
                    <span class="text-xs px-2 py-1 rounded-full {{ ($facility->type ?? 'OPEN') === 'COURT' ? 'bg-purple-100 text-purple-700' : 'bg-green-100 text-green-700' }}">{{ $facility->type ?? 'OPEN' }}</span>
                </div>
                <div class="text-sm text-gray-600 mt-1">
                    {{ $facility->start_hour ?? '08:00' }} - {{ $facility->end_hour ?? '22:00' }}
                </div>
                @if(!empty($facility->location))
                    <div class="text-xs text-gray-500 mt-1">{{ $facility->location }}</div>
                @endif
            </div>

            <div class="px-6 pb-6">
                @if (session('error'))
                    <div class="mb-4 rounded border border-red-200 bg-red-50 text-red-800 px-4 py-3">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded border border-red-200 bg-red-50 text-red-800 px-4 py-3">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Booking form (facility preset) -->
                <form method="POST" action="{{ route('resident.booking.store') }}" class="space-y-6">
                    @csrf
                    <input type="hidden" name="facility_id" value="{{ $facility->facility_id }}" />
                    <!-- Hidden fields populated by slot selection -->
                    <input type="hidden" id="start_time" name="start_time" />
                    <input type="hidden" id="end_time" name="end_time" />

                    <!-- Date (required) -->
                    <div>
                        <label for="booking_date" class="block text-sm font-semibold text-gray-800 mb-1">Date</label>
                        <input type="date" id="booking_date" name="booking_date" required min="{{ now()->format('Y-m-d') }}"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                    </div>

                    @if(($facility->type ?? 'OPEN') === 'COURT')
                        <!-- Court selector (required) - visible only after date selected -->
                        <div id="courtRow" class="hidden">
                            <label for="court_id" class="block text-sm font-semibold text-gray-800 mb-1">Court</label>
                            <select id="court_id" name="court_id" class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200">
                                <option value="" disabled selected>Select a court</option>
                            </select>
                        </div>
                    @endif

                    

                    <!-- Time slots grid (1-hour cards) - hidden until date (and court for COURT) selected -->
                    <div id="slotsSection" class="hidden">
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Select Time Slot (1 hour)</label>
                        <div id="slotsGrid" class="grid grid-cols-2 sm:grid-cols-3 gap-3"></div>
                        <p id="slotHelp" class="text-xs text-gray-500 mt-1">Tap a slot to select. Selected slot will be highlighted.</p>
                    </div>

                    @if(($facility->type ?? 'OPEN') === 'OPEN')
                        <!-- Pax for OPEN (required > 0) - hidden until date selected -->
                        <div id="paxRow" class="hidden">
                            <label for="pax" class="block text-sm font-semibold text-gray-800 mb-1">Pax</label>
                            <input type="number" id="pax" name="pax" min="1" placeholder="e.g. 2"
                                   class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                        </div>
                    @endif

                    <div class="pt-2">
                        <button type="submit"
                                class="inline-flex items-center justify-center w-full sm:w-auto px-8 py-3 bg-[#2563eb] text-white text-base font-semibold rounded-full shadow-sm hover:bg-[#1d4ed8] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-200">
                            Book
                        </button>
                        <a href="{{ route('resident.booking.form') }}" class="inline-flex items-center justify-center w-full sm:w-auto px-8 py-3 bg-gray-200 text-gray-800 text-base font-semibold rounded-full shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 ml-0 sm:ml-3 mt-3 sm:mt-0">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
(function(){
    const facilityId = {{ (int)$facility->facility_id }};
    const type = '{{ $facility->type ?? 'OPEN' }}';
    const dateInput = document.getElementById('booking_date');
    const startHidden = document.getElementById('start_time');
    const endHidden = document.getElementById('end_time');
    const slotsSection = document.getElementById('slotsSection');
    const slotsGrid = document.getElementById('slotsGrid');
    const paxRow = document.getElementById('paxRow');
    const courtRow = document.getElementById('courtRow');
    const courtSel = document.getElementById('court_id');

    function clearSelection(){
        startHidden.value = '';
        endHidden.value = '';
        document.querySelectorAll('#slotsGrid button').forEach(btn => btn.classList.remove('ring-2','ring-blue-500','bg-blue-50'));
    }

    function renderSlots(slots){
        slotsGrid.innerHTML = '';
        clearSelection();
        const list = (slots||[]);
        list.forEach(s => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = `${s.start} - ${s.end}`;
            btn.className = 'px-3 py-2 text-sm rounded-lg border ' + (s.available === false ? 'border-gray-200 text-gray-400 cursor-not-allowed bg-gray-50' : 'border-gray-300 hover:border-blue-400');
            if (s.available === false) {
                btn.disabled = true;
            } else {
                btn.addEventListener('click', () => {
                    // highlight
                    document.querySelectorAll('#slotsGrid button').forEach(b => b.classList.remove('ring-2','ring-blue-500','bg-blue-50'));
                    btn.classList.add('ring-2','ring-blue-500','bg-blue-50');
                    // set hidden values
                    startHidden.value = s.start;
                    endHidden.value = s.end;
                });
            }
            slotsGrid.appendChild(btn);
        });
        if (!list.length) {
            const empty = document.createElement('div');
            empty.className = 'col-span-full text-sm text-gray-500 py-2';
            empty.textContent = 'No available slots for the selected date.';
            slotsGrid.appendChild(empty);
        }
        slotsSection.classList.remove('hidden');
    }

    async function fetchCourts(){
        if (!courtSel) return;
        courtSel.innerHTML = '<option value="" disabled selected>Select a court</option>';
        try {
            const res = await fetch(`{{ route('resident.booking.courts') }}?facility_id=${facilityId}`);
            const data = await res.json();
            (data.courts||[]).forEach(c => {
                const o = document.createElement('option');
                o.value = c.id; o.textContent = `Court ${c.court_number}`;
                courtSel.appendChild(o);
            });
        } catch {}
    }

    async function fetchSlots(){
        if (type === 'OPEN') { slotsSection.classList.add('hidden'); slotsGrid.innerHTML=''; clearSelection(); return; }
        if (!dateInput.value) { slotsSection.classList.add('hidden'); slotsGrid.innerHTML=''; clearSelection(); return; }
        const params = new URLSearchParams({ facility_id: facilityId, booking_date: dateInput.value });
        if (type === 'COURT' && courtSel && courtSel.value) params.set('court_id', courtSel.value);
        try {
            const res = await fetch(`{{ route('resident.booking.slots') }}?${params.toString()}`);
            const data = await res.json();
            renderSlots(data.slots||[]);
        } catch {
            slotsSection.classList.add('hidden');
            slotsGrid.innerHTML='';
            clearSelection();
        }
    }

    function onDateChange(){
        clearSelection();
        slotsSection.classList.add('hidden');
        slotsGrid.innerHTML='';
        if (type === 'COURT'){
            // After date chosen, show court selector and wait for court to fetch slots
            if (courtRow) courtRow.classList.remove('hidden');
            if (courtSel) {
                if (courtSel.options.length <= 1) {
                    fetchCourts();
                }
                // If a court is already selected, fetch slots immediately for new date
                if (courtSel.value) {
                    fetchSlots();
                }
            }
        } else {
            // OPEN: show pax and do NOT show/fetch slots
            if (paxRow) paxRow.classList.remove('hidden');
            slotsSection.classList.add('hidden');
            slotsGrid.innerHTML='';
        }
    }

    if (courtSel) courtSel.addEventListener('change', () => { clearSelection(); fetchSlots(); });
    dateInput.addEventListener('change', onDateChange);
})();
</script>
