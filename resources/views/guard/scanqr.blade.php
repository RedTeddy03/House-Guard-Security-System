@include('guard.layouts.header')

<div class="min-h-screen bg-gray-50 py-10 px-3">
    <div class="max-w-5xl mx-auto mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Visitor Verification</h1>
                <p class="text-sm text-gray-600">Scan a visitor QR using the connected scanner. Use manual entry only if needed.</p>
            </div>
            <div class="hidden sm:flex items-center gap-2 text-xs text-gray-500 bg-white border border-gray-200 px-3 py-1.5 rounded-full shadow-sm">
                <span class="inline-flex items-center gap-1"><span class="font-medium text-gray-700">Shortcut</span>:</span>
                <span class="inline-flex items-center bg-gray-100 text-gray-700 px-2 py-0.5 rounded">Alt + S</span>
                <span>focus scanner</span>
            </div>
        </div>

        <!-- Mobile Camera Scan (hidden by default) -->
        <div id="mobileScanPanel" class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hidden lg:col-span-1">
            <div class="flex items-center gap-3 mb-2">
                <div class="h-9 w-9 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M7 6h2l1-1h4l1 1h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Zm5 3.5a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9Zm0 2a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5Z"/></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-900">Mobile Camera Scan</h2>
            </div>
            <p class="text-sm text-gray-600 mb-4">Use your device camera to scan a QR code. Works best on modern mobile browsers.</p>
            <div class="space-y-3">
                <div id="mobile-qr-reader" class="w-full h-64 rounded-xl overflow-hidden border border-gray-200"></div>
                <div class="flex items-center gap-2">
                    <button id="startMobileScan" type="button" class="inline-flex items-center gap-2 bg-emerald-600 text-white px-3 py-2 rounded-lg hover:bg-emerald-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5Z"/></svg>
                        Start
                    </button>
                    <button id="stopMobileScan" type="button" class="inline-flex items-center gap-2 bg-gray-200 text-gray-800 px-3 py-2 rounded-lg hover:bg-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M6 6h12v12H6z"/></svg>
                        Stop
                    </button>
                    <span id="mobileScanStatus" class="text-xs text-gray-500">Idle</span>
                </div>
                <div id="mobileScanNotice" class="hidden text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded px-3 py-2"></div>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Connected Scanner (Hidden Input) -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 lg:col-span-2">
            <div class="flex items-center gap-3 mb-2">
                <div class="h-9 w-9 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 5a2 2 0 0 1 2-2h3v2H5v3H3V5Zm13-2h3a2 2 0 0 1 2 2v3h-2V5h-3V3ZM5 19h3v2H5a2 2 0 0 1-2-2v-3h2v3Zm14-3h2v3a2 2 0 0 1-2 2h-3v-2h3v-3ZM7 7h2v2H7V7Zm4 0h6v2h-6V7ZM7 11h10v2H7v-2Zm0 4h6v2H7v-2Z"/></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-900">1) QR Scanner Device</h2>
            </div>
            <p class="text-sm text-gray-600 mb-4">Click the field below then scan. Most USB scanners type the code and press Enter.</p>
            <form method="POST" action="{{ route('visitor.verify') }}" class="space-y-3">
                @csrf
                <input type="text" name="visitor_code" id="device_input" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-lg tracking-wider focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="Click here and scan..." autofocus />
                <div class="flex items-center justify-between">
                    <div class="text-xs text-gray-500">Tip: Press <span class="bg-gray-100 px-1.5 py-0.5 rounded border">Alt + S</span> to focus scanner.</div>
                    <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 text-white font-semibold px-4 py-2.5 rounded-lg hover:bg-blue-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Verify
                    </button>
                </div>
            </form>
            <div class="mt-4 text-right">
                <div class="flex items-center justify-end gap-2">
                    <button id="mobileScanToggle" type="button" class="inline-flex items-center px-3 py-1.5 text-sm rounded-full border border-gray-300 text-gray-700 hover:bg-gray-50">Mobile camera scan</button>
                    <button id="manualEntryToggle" type="button" class="inline-flex items-center px-3 py-1.5 text-sm rounded-full border border-gray-300 text-gray-700 hover:bg-gray-50">Manual entry</button>
                </div>
            </div>
        </div>

        

        <!-- Manual Entry (hidden by default) -->
        <div id="manualEntryPanel" class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 hidden">
            <div class="flex items-center gap-3 mb-2">
                <div class="h-9 w-9 rounded-full bg-gray-50 text-gray-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M4 5h16v2H4V5Zm0 6h10v2H4v-2Zm0 6h16v2H4v-2Z"/></svg>
                </div>
                <h2 class="text-lg font-bold text-gray-900">2) Manual Entry</h2>
            </div>
            <p class="text-sm text-gray-600 mb-4">Type the visitor code printed under the QR.</p>
            <form method="POST" action="{{ route('visitor.verify') }}" class="space-y-3">
                @csrf
                <input type="text" name="visitor_code" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="Enter visitor code" />
                <button type="submit" class="w-full bg-green-600 text-white font-semibold py-2 rounded-lg hover:bg-green-700">Verify</button>
            </form>
        </div>
    </div>

    <!-- Result Modal Trigger (hidden) & Fallback Error Alert -->
    <div class="max-w-5xl mx-auto mt-8">
        @if(session('verify_success') === false)
            <div class="rounded border border-red-200 bg-red-50 text-red-800 px-4 py-3">{{ session('verify_message') }}</div>
        @endif
    </div>

    @if(session('verify_success'))
        @php
            $v = session('verify_visitor');
            $r = session('verify_resident');
            $q = session('verify_qr');
            $p = session('assigned_parking');
            $slots = session('available_slots') ?? collect();

            // Group slots by tower and level from location: "Tower A - 1A"
            $grouped = [];
            foreach ($slots as $slot) {
                [$towerLabel, $levelLabel] = explode(' - ', $slot->location, 2);
                $tower = substr($towerLabel, -1); // 'A', 'B', 'C'
                $level = $levelLabel;            // e.g. '1A'
                $grouped[$tower][$level][] = $slot;
            }
        @endphp
        <div id="verifyModal" class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-2xl shadow-xl max-w-2xl w-full mx-4 max-h-[85vh] flex flex-col">
                <div class="flex items-center justify-between border-b px-6 py-4 flex-shrink-0">
                    <h2 class="text-lg font-semibold text-gray-800">Visitor Verified</h2>
                    <button type="button" id="closeVerifyModal" class="text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
                </div>
                <div class="px-6 py-4 overflow-y-auto flex-1">
                    <div class="mb-4 rounded border border-green-200 bg-green-50 text-green-800 px-4 py-3">{{ session('verify_message') }}</div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-2">Visitor</h3>
                            <ul class="text-sm text-gray-700 space-y-1">
                                <li><span class="font-medium">Name:</span> {{ $v['name'] ?? '-' }}</li>
                                <li><span class="font-medium">Type:</span> {{ $v['visitor_type'] ?? '-' }}</li>
                                <li><span class="font-medium">Code:</span> {{ $v['visitor_code'] ?? '-' }}</li>
                                <li><span class="font-medium">Phone:</span> {{ $v['phone'] ?? '-' }}</li>
                                <li><span class="font-medium">Vehicle:</span> {{ $v['vehicle_type'] ?? '-' }} {{ $v['vehicle_no'] ? '(' . $v['vehicle_no'] . ')' : '' }}</li>
                                <li><span class="font-medium">Purpose:</span> {{ $v['purpose'] ?? '-' }}</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-2">Resident</h3>
                            <ul class="text-sm text-gray-700 space-y-1">
                                <li><span class="font-medium">Name:</span> {{ $r['name'] ?? '-' }}</li>
                                <li><span class="font-medium">Unit:</span> {{ $r['unit_no'] ?? '-' }}</li>
                            </ul>
                            <div class="mt-4">
                                <span class="text-sm font-medium text-gray-800">QR Status:</span>
                                <span class="ml-2 inline-block px-3 py-1 rounded-full text-xs font-semibold {{ ($q['is_active'] ?? false) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ($q['is_active'] ?? false) ? 'Active' : 'Inactive' }}
                                </span>
                                <div class="text-xs text-gray-600 mt-2">Issued: {{ $q['issued_at'] ?? '-' }}</div>
                                <div class="text-xs text-gray-600">Expires: {{ $q['expires_at'] ?? '-' }}</div>
                            </div>

                            @if($p)
                                <div class="mt-4 border-t pt-3">
                                    <h3 class="font-semibold text-gray-800 mb-1">Assigned Parking</h3>
                                    <p class="text-sm text-gray-700">
                                        <span class="font-medium">Lot:</span> {{ $p['lot_no'] ?? '-' }}<br>
                                        <span class="font-medium">Location:</span> {{ $p['location'] ?? '-' }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Manual Assign Panel --}}
                    @if(($q['is_active'] ?? false) && !$p && !empty($grouped))
                        <div id="manualAssignPanel" class="mt-6 hidden border-t pt-4">
                            <h3 class="font-semibold text-gray-800 mb-3">Manual Assign Parking</h3>

                            {{-- Tower Tabs --}}
                            <div class="flex space-x-2 mb-3">
                                @foreach(array_keys($grouped) as $towerKey)
                                    <button type="button"
                                            class="tower-tab px-3 py-1 rounded-full text-sm border border-gray-300 text-gray-700 hover:bg-gray-100"
                                            data-tower="{{ $towerKey }}">
                                        Tower {{ $towerKey }}
                                    </button>
                                @endforeach
                            </div>

                            {{-- Level Tabs & Slots --}}
                            @foreach($grouped as $towerKey => $levels)
                                <div class="tower-panel hidden" data-tower-panel="{{ $towerKey }}">
                                    <div class="flex flex-wrap gap-2 mb-3">
                                        @foreach(array_keys($levels) as $levelKey)
                                            <button type="button"
                                                    class="level-tab px-2 py-1 rounded-full text-xs border border-gray-200 text-gray-700 hover:bg-gray-100"
                                                    data-level="{{ $levelKey }}">
                                                Level {{ $levelKey }}
                                            </button>
                                        @endforeach
                                    </div>

                                    @foreach($levels as $levelKey => $slotsByLevel)
                                        <div class="level-panel hidden" data-level-panel="{{ $towerKey }}::{{ $levelKey }}">
                                            <table class="min-w-full text-xs text-left border border-gray-200 rounded-lg overflow-hidden">
                                                <thead class="bg-gray-50">
                                                    <tr>
                                                        <th class="px-3 py-2 border-b">Lot</th>
                                                        <th class="px-3 py-2 border-b">Location</th>
                                                        <th class="px-3 py-2 border-b text-right">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($slotsByLevel as $slot)
                                                        <tr class="border-t">
                                                            <td class="px-3 py-1">{{ $slot->lot_no }}</td>
                                                            <td class="px-3 py-1">{{ $slot->location }}</td>
                                                            <td class="px-3 py-1 text-right">
                                                                <form method="POST" action="{{ route('visitor.manualAssignParking') }}">
                                                                    @csrf
                                                                    <input type="hidden" name="visitor_code" value="{{ $v['visitor_code'] ?? '' }}">
                                                                    <input type="hidden" name="parkinglot_id" value="{{ $slot->id }}">
                                                                    <button type="submit" class="px-3 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700">
                                                                        Assign
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                @if($q['is_active'] ?? false)
                    <div class="border-t px-6 py-4 flex justify-end space-x-3 flex-shrink-0">
                        @if($p)
                            <form method="POST" action="{{ route('visitor.checkoutParking') }}">
                                @csrf
                                <input type="hidden" name="parking_id" value="{{ $p['parking_id'] ?? '' }}">
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700">Check-Out Parking</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('visitor.assignParking') }}">
                                @csrf
                                <input type="hidden" name="visitor_code" value="{{ $v['visitor_code'] ?? '' }}">
                                <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700">Auto-Assign Parking</button>
                            </form>
                            <button type="button" id="manualAssignToggle" class="px-4 py-2 bg-yellow-500 text-white text-sm font-semibold rounded-lg hover:bg-yellow-600">Manual-Assign Parking</button>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.10/html5-qrcode.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const verifyModal = document.getElementById('verifyModal');
        const closeVerifyModal = document.getElementById('closeVerifyModal');
        const manualEntryToggle = document.getElementById('manualEntryToggle');
        const manualEntryPanel = document.getElementById('manualEntryPanel');
        const mobileScanToggle = document.getElementById('mobileScanToggle');
        const mobileScanPanel = document.getElementById('mobileScanPanel');
        const startMobileScan = document.getElementById('startMobileScan');
        const stopMobileScan = document.getElementById('stopMobileScan');
        const mobileScanStatus = document.getElementById('mobileScanStatus');
        const mobileScanNotice = document.getElementById('mobileScanNotice');
        const deviceInput = document.getElementById('device_input');
        const scannerForm = deviceInput ? deviceInput.closest('form') : null;
        let html5Qr = null;
        let isScanning = false;
        function hideVerifyModal() {
            if (verifyModal) {
                verifyModal.classList.add('hidden');
            }
        }
        if (verifyModal) {
            if (closeVerifyModal) closeVerifyModal.addEventListener('click', hideVerifyModal);
            verifyModal.addEventListener('click', (e) => {
                if (e.target === verifyModal) hideVerifyModal();
            });
        }

        if (manualEntryToggle && manualEntryPanel) {
            manualEntryToggle.addEventListener('click', () => {
                manualEntryPanel.classList.toggle('hidden');
                if (!manualEntryPanel.classList.contains('hidden')) {
                    const input = manualEntryPanel.querySelector('input[name="visitor_code"]');
                    if (input) input.focus();
                }
                if (mobileScanPanel && !mobileScanPanel.classList.contains('hidden')) {
                    mobileScanPanel.classList.add('hidden');
                    stopScanning();
                }
            });
        }

        // Mobile scan toggle
        if (mobileScanToggle && mobileScanPanel) {
            mobileScanToggle.addEventListener('click', () => {
                const willShow = mobileScanPanel.classList.contains('hidden');
                mobileScanPanel.classList.toggle('hidden');
                if (!manualEntryPanel.classList.contains('hidden')) {
                    manualEntryPanel.classList.add('hidden');
                }
                if (willShow) {
                    if (startMobileScan) startMobileScan.focus();
                    startScanning();
                } else {
                    stopScanning();
                }
            });
        }

        function showNotice(msg) {
            if (!mobileScanNotice) return;
            mobileScanNotice.textContent = msg;
            mobileScanNotice.classList.remove('hidden');
        }
        function hideNotice() {
            if (!mobileScanNotice) return;
            mobileScanNotice.classList.add('hidden');
            mobileScanNotice.textContent = '';
        }

        function loadScript(url) {
            return new Promise((resolve, reject) => {
                const s = document.createElement('script');
                s.src = url;
                s.async = true;
                s.onload = () => resolve();
                s.onerror = () => reject(new Error('Failed to load ' + url));
                document.head.appendChild(s);
            });
        }

        async function ensureLibrary() {
            if (window.Html5Qrcode) return true;
            const ts = Date.now();
            const urls = [
                'https://unpkg.com/html5-qrcode@2.3.10/html5-qrcode.min.js?ts=' + ts,
                'https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.10/html5-qrcode.min.js?ts=' + ts,
                'https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.10/html5-qrcode.min.js?ts=' + ts,
                // try previous minor as ultimate fallback
                'https://unpkg.com/html5-qrcode@2.3.9/html5-qrcode.min.js?ts=' + ts,
                'https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.9/html5-qrcode.min.js?ts=' + ts,
                'https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.9/html5-qrcode.min.js?ts=' + ts,
            ];
            for (const u of urls) {
                if (window.Html5Qrcode) break;
                try { await loadScript(u); } catch (e) { /* continue */ }
            }
            return !!window.Html5Qrcode;
        }

        async function startScanning() {
            if (isScanning) return;
            const ok = await ensureLibrary();
            if (!ok) { showNotice('Scanner library failed to load. Please try again or use Manual Entry.'); return; }
            try {
                if (!html5Qr) {
                    html5Qr = new Html5Qrcode('mobile-qr-reader', { verbose: false });
                }
                if (mobileScanStatus) mobileScanStatus.textContent = 'Starting...';
                hideNotice();
                isScanning = true;
                const qrConfig = { fps: 10, qrbox: { width: 250, height: 250 } };
                const facingModeConfig = { facingMode: { exact: 'environment' } };
                await html5Qr.start(
                    facingModeConfig,
                    qrConfig,
                    (decodedText/*, decodedResult*/) => {
                        if (decodedText && deviceInput) {
                            deviceInput.value = decodedText;
                            stopScanning(true);
                            if (scannerForm) scannerForm.submit();
                        }
                    },
                    (errorMessage) => {
                        // ignore per-frame errors but can log if needed
                    }
                );
                if (mobileScanStatus) mobileScanStatus.textContent = 'Scanning...';
            } catch (err) {
                isScanning = false;
                let msg = 'Unable to start camera scanner.';
                const errText = (err && (err.message || err)) + '';
                if (errText.includes('NotAllowedError') || errText.toLowerCase().includes('permission')) {
                    msg = 'Camera permission denied. Please allow camera access or use Manual Entry.';
                } else if (errText.toLowerCase().includes('notfounderror') || errText.toLowerCase().includes('no cameras')) {
                    msg = 'No camera found. Please use a device with a camera or use Manual Entry.';
                } else if (location.protocol !== 'https:' && location.hostname !== 'localhost') {
                    msg = 'Camera requires HTTPS. Open this page over HTTPS or use Manual Entry.';
                }
                showNotice(msg);
                if (mobileScanStatus) mobileScanStatus.textContent = 'Idle';
            }
        }

        function stopScanning(hidePanel = false) {
            if (html5Qr && isScanning) {
                html5Qr.stop().then(() => {
                    isScanning = false;
                    if (mobileScanStatus) mobileScanStatus.textContent = 'Idle';
                    if (hidePanel && mobileScanPanel) mobileScanPanel.classList.add('hidden');
                }).catch(() => {
                    isScanning = false;
                    if (mobileScanStatus) mobileScanStatus.textContent = 'Idle';
                    if (hidePanel && mobileScanPanel) mobileScanPanel.classList.add('hidden');
                });
            } else {
                isScanning = false;
                if (mobileScanStatus) mobileScanStatus.textContent = 'Idle';
                if (hidePanel && mobileScanPanel) mobileScanPanel.classList.add('hidden');
            }
        }

        if (startMobileScan) startMobileScan.addEventListener('click', startScanning);
        if (stopMobileScan) stopMobileScan.addEventListener('click', () => stopScanning(false));

        // Manual Assign UI wiring
        const manualToggle = document.getElementById('manualAssignToggle');
        const manualPanel = document.getElementById('manualAssignPanel');
        const towerTabs = document.querySelectorAll('.tower-tab');
        const towerPanels = document.querySelectorAll('.tower-panel');
        const levelTabs = document.querySelectorAll('.level-tab');
        const levelPanels = document.querySelectorAll('.level-panel');

        function activateTower(tower) {
            towerTabs.forEach(btn => {
                const isActive = btn.dataset.tower === tower;
                btn.classList.toggle('bg-gray-800', isActive);
                btn.classList.toggle('text-white', isActive);
            });
            towerPanels.forEach(panel => {
                panel.classList.toggle('hidden', panel.dataset.towerPanel !== tower);
            });

            // When tower changes, activate first level in that tower
            const firstLevelTab = document.querySelector(`.tower-panel[data-tower-panel="${tower}"] .level-tab`);
            if (firstLevelTab) {
                activateLevel(firstLevelTab.dataset.level, tower);
            }
        }

        function activateLevel(level, tower) {
            levelTabs.forEach(btn => {
                const isActive = btn.dataset.level === level &&
                    btn.closest('.tower-panel')?.dataset.towerPanel === tower;
                btn.classList.toggle('bg-gray-800', isActive);
                btn.classList.toggle('text-white', isActive);
            });
            levelPanels.forEach(panel => {
                const [panelTower, panelLevel] = (panel.dataset.levelPanel || '').split('::');
                panel.classList.toggle('hidden', !(panelTower === tower && panelLevel === level));
            });
        }

        if (manualToggle && manualPanel) {
            manualToggle.addEventListener('click', () => {
                const isHidden = manualPanel.classList.contains('hidden');
                manualPanel.classList.toggle('hidden');

                if (isHidden) {
                    // On first open, pick first tower and level
                    const firstTowerTab = document.querySelector('.tower-tab');
                    if (firstTowerTab) {
                        activateTower(firstTowerTab.dataset.tower);
                    }
                }
            });
        }

        towerTabs.forEach(btn => {
            btn.addEventListener('click', () => {
                activateTower(btn.dataset.tower);
            });
        });

        levelTabs.forEach(btn => {
            btn.addEventListener('click', () => {
                const towerPanel = btn.closest('.tower-panel');
                if (!towerPanel) return;
                const tower = towerPanel.dataset.towerPanel;
                activateLevel(btn.dataset.level, tower);
            });
        });
    });
</script>
