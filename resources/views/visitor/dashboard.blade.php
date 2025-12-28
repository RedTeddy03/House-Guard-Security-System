<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .tab-content {
            display: block;
        }
        .tab-content.hidden {
            display: none;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-50 text-gray-900">
    <div class="max-w-4xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Visitor Dashboard</h1>
            <a href="<?php echo e(url('/')); ?>" class="text-sm text-blue-600 hover:underline">Back to Login</a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <!-- Tabs -->
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button onclick="showTab('search')" id="search-tab" 
                    class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm border-blue-500 text-blue-600 hover:text-blue-700">
                    <i class="fas fa-search mr-2"></i>
                    Search Visitor Code
                </button>
                <button onclick="showTab('request')" id="request-tab"
                    class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700">
                    <i class="fas fa-plus mr-2"></i>
                    Visit Request
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div id="tab-content">
            <!-- Search Visitor Code Tab -->
            <div id="search-content" class="tab-content">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">Check Visitor Status</h2>
                    <p class="text-gray-600 mb-4">Enter your visitor code to check your visit status or QR code details.</p>
                    
                    <form id="searchForm" class="space-y-4">
                        @csrf
                        <div>
                            <label for="search_visitor_code" class="block text-sm font-medium text-gray-700 mb-2">Visitor Code</label>
                            <input type="text" id="search_visitor_code" name="visitor_code" required
                                placeholder="Enter your visitor code (e.g., VIS123456789)"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <button type="submit" 
                                class="w-full px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Check Status
                            </button>
                        </div>
                    </form>
                    
                    <div id="searchResult" class="hidden mt-6">
                        <!-- Search results will be displayed here -->
                    </div>
                </div>
            </div>

            <!-- Visit Request Tab -->
            <div id="request-content" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">Request a Visit</h2>
                    
                    <form id="visitRequestForm" class="space-y-4">
                        @csrf
                        
                        <!-- Tower Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Tower</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="radio" name="tower" value="A" class="text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm">Tower A</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="radio" name="tower" value="B" class="text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm">Tower B</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="radio" name="tower" value="C" class="text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm">Tower C</span>
                                </label>
                            </div>
                        </div>

                        <!-- Level and House Number -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="level" class="block text-sm font-medium text-gray-700 mb-2">Level</label>
                                <input type="text" id="level" name="level" required
                                    placeholder="e.g., 06"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label for="house_number" class="block text-sm font-medium text-gray-700 mb-2">House Number</label>
                                <input type="text" id="house_number" name="house_number" required
                                    placeholder="e.g., 02"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <!-- Find Resident Button -->
                        <div>
                            <button type="button" id="findResidentBtn" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Find Resident
                            </button>
                        </div>

                        <!-- Resident Details (Hidden initially) -->
                        <div id="residentDetails" class="hidden">
                            <div class="border-t pt-4">
                                <h3 class="text-lg font-medium text-gray-800 mb-3">Resident Details</h3>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <span class="text-sm text-gray-600">Name:</span>
                                            <p id="residentName" class="font-medium">-</p>
                                        </div>
                                        <div>
                                            <span class="text-sm text-gray-600">Unit Number:</span>
                                            <p id="residentUnit" class="font-medium">-</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Visitor Details (Hidden initially) -->
                        <div id="visitorDetails" class="hidden space-y-4 border-t pt-4">
                            <h3 class="text-lg font-medium text-gray-800 mb-3">Your Details</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="visitor_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                    <input type="text" id="visitor_name" name="visitor_name" required
                                        placeholder="Your full name"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label for="visitor_phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                    <input type="tel" id="visitor_phone" name="visitor_phone" required
                                        placeholder="Your phone number"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="visitor_email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                    <input type="email" id="visitor_email" name="visitor_email" required
                                        placeholder="Your email address"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label for="ic_passport" class="block text-sm font-medium text-gray-700 mb-2">IC/Passport Number</label>
                                    <input type="text" id="ic_passport" name="ic_passport"
                                        placeholder="Your IC or Passport number"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="visitor_type" class="block text-sm font-medium text-gray-700 mb-2">Visit Type</label>
                                    <select id="visitor_type" name="visitor_type" required
                                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Select visit type</option>
                                        <option value="Relative">Relative</option>
                                        <option value="Family">Family</option>
                                        <option value="Guest">Guest</option>
                                        <option value="Contractor">Contractor</option>
                                        <option value="Maintenance">Maintenance</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="purpose" class="block text-sm font-medium text-gray-700 mb-2">Purpose of Visit</label>
                                <textarea id="purpose" name="purpose" rows="3" required
                                    placeholder="Please describe the purpose of your visit"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>

                            <!-- Vehicle Details (Optional) -->
                            <div class="border-t pt-4">
                                <h3 class="text-lg font-medium text-gray-800 mb-3">Vehicle Details (Optional)</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="vehicle_type" class="block text-sm font-medium text-gray-700 mb-2">Vehicle Type</label>
                                        <select id="vehicle_type" name="vehicle_type"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="">No vehicle</option>
                                            <option value="Car">Car</option>
                                            <option value="Motorcycle">Motorcycle</option>
                                            <option value="Lorry">Lorry</option>
                                            <option value="Van">Van</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="vehicle_no" class="block text-sm font-medium text-gray-700 mb-2">Vehicle Number</label>
                                        <input type="text" id="vehicle_no" name="vehicle_no"
                                            placeholder="Vehicle registration number"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-4">
                                <button type="submit" id="submitRequestBtn"
                                    class="w-full md:w-auto px-6 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                                    Submit Visit Request
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>      <!-- Loading Spinner -->
        <div id="loadingSpinner" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded-lg">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
                <p class="mt-4 text-gray-700">Processing request...</p>
            </div>
        </div>

        <!-- Success Modal -->
        <div id="successModal" class="hidden fixed inset-0 bg-black/50 z-50 items-center justify-center">
            <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 mx-4">
                <h3 class="text-xl font-semibold text-green-700">Request Submitted Successfully</h3>
                <p class="mt-2 text-gray-700">Your visitor request has been submitted and is now pending approval.</p>
                <div class="mt-4 bg-gray-50 border rounded-lg p-4">
                    <p class="text-sm text-gray-600">Your Visitor Code</p>
                    <div class="mt-1 flex items-center gap-2">
                        <input id="successCodeInput" type="text" readonly class="flex-1 bg-white border rounded px-3 py-2 text-gray-900" value="">
                        <button id="copyCodeBtn" class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">Copy</button>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Keep this code safe. You can copy it or take a screenshot to check your request status later.</p>
                </div>
                <div class="mt-6 flex flex-col sm:flex-row gap-2 sm:justify-end">
                    <button id="checkStatusBtn" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Check Status Now</button>
                    <button id="closeSuccessBtn" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab switching functionality
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remove active state from all tabs
            document.querySelectorAll('nav button').forEach(tab => {
                tab.classList.remove('border-blue-500', 'text-blue-600');
                tab.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected tab content
            document.getElementById(tabName + '-content').classList.remove('hidden');
            
            // Add active state to selected tab
            const activeTab = document.getElementById(tabName + '-tab');
            activeTab.classList.remove('border-transparent', 'text-gray-500');
            activeTab.classList.add('border-blue-500', 'text-blue-600');
        }

        (function() {

            // Initialize with search tab active
            showTab('search');

            // Form elements
            const visitRequestForm = document.getElementById('visitRequestForm');
            const searchForm = document.getElementById('searchForm');
            const findResidentBtn = document.getElementById('findResidentBtn');
            const submitRequestBtn = document.getElementById('submitRequestBtn');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const residentDetails = document.getElementById('residentDetails');
            const visitorDetails = document.getElementById('visitorDetails');
            const searchResult = document.getElementById('searchResult');

            // Search visitor code functionality
            searchForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const visitorCode = document.getElementById('search_visitor_code').value.trim();
                
                if (!visitorCode) {
                    alert('Please enter a visitor code');
                    return;
                }

                loadingSpinner.classList.remove('hidden');

                try {
                    const response = await fetch('<?php echo e(route("visitor.search.code")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify({
                            visitor_code: visitorCode
                        })
                    });

                    console.log('Search response status:', response.status);

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const result = await response.json();
                    console.log('Search response data:', result);

                    if (result.success) {
                        // Display visitor details
                        searchResult.innerHTML = `
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <h3 class="font-semibold text-green-800 mb-2">Visitor Found</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <span class="text-sm text-gray-600">Name:</span>
                                        <p class="font-medium">${result.visitor.name}</p>
                                    </div>
                                    <div>
                                        <span class="text-sm text-gray-600">Visitor Code:</span>
                                        <p class="font-medium">${result.visitor.visitor_code}</p>
                                    </div>
                                    <div>
                                        <span class="text-sm text-gray-600">Status:</span>
                                        <p class="font-medium capitalize">${result.visitor.status}</p>
                                    </div>
                                    <div>
                                        <span class="text-sm text-gray-600">Visit Type:</span>
                                        <p class="font-medium">${result.visitor.visitor_type}</p>
                                    </div>
                                </div>
                                ${result.visitor.qr_image_url ? `<div class="mt-4">
                                    <span class="text-sm text-gray-600">QR Code:</span>
                                    <img src="${result.visitor.qr_image_url}" alt="QR Code" class="mt-2 max-w-xs">
                                </div>` : ''}
                            </div>
                        `;
                    } else {
                        searchResult.innerHTML = `
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <h3 class="font-semibold text-red-800 mb-2">Visitor Not Found</h3>
                                <p class="text-red-600">${result.message || 'No visitor found with this code.'}</p>
                            </div>
                        `;
                    }
                    searchResult.classList.remove('hidden');
                } catch (error) {
                    console.error('Search error details:', error);
                    alert('An error occurred while searching: ' + error.message);
                } finally {
                    loadingSpinner.classList.add('hidden');
                }
            });

            // Find resident functionality
            findResidentBtn.addEventListener('click', async function() {
                const tower = document.querySelector('input[name="tower"]:checked');
                const level = document.getElementById('level').value;
                const houseNumber = document.getElementById('house_number').value;

                if (!tower || !level || !houseNumber) {
                    alert('Please fill in tower, level, and house number');
                    return;
                }

                const unitNo = tower.value + '-' + level.padStart(2, '0') + '-' + houseNumber.padStart(2, '0');
                
                console.log('Generated unit_no:', unitNo);
                console.log('Tower:', tower.value, 'Level:', level, 'House:', houseNumber);

                loadingSpinner.classList.remove('hidden');

                try {
                    const response = await fetch('<?php echo e(route("visitor.find.resident")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify({
                            unit_no: unitNo
                        })
                    });

                    console.log('Response status:', response.status);
                    console.log('Response headers:', response.headers);

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();
                    console.log('Response data:', data);

                    if (data.success) {
                        document.getElementById('residentName').textContent = data.resident.name;
                        document.getElementById('residentUnit').textContent = data.resident.unit_no;
                        residentDetails.classList.remove('hidden');
                        visitorDetails.classList.remove('hidden');
                    } else {
                        alert(data.message || 'Resident not found');
                    }
                } catch (error) {
                    console.error('Error details:', error);
                    alert('An error occurred while searching for the resident: ' + error.message);
                } finally {
                    loadingSpinner.classList.add('hidden');
                }
            });

            // Submit visit request
            visitRequestForm.addEventListener('submit', async function(e) {
                e.preventDefault();

                const tower = document.querySelector('input[name="tower"]:checked');
                const level = document.getElementById('level').value;
                const houseNumber = document.getElementById('house_number').value;

                if (!tower || !level || !houseNumber) {
                    alert('Please fill in tower, level, and house number');
                    return;
                }

                const formData = new FormData(visitRequestForm);
                const data = Object.fromEntries(formData);
                data.unit_no = tower.value + '-' + level.padStart(2, '0') + '-' + houseNumber.padStart(2, '0');

                loadingSpinner.classList.remove('hidden');

                try {
                    const response = await fetch('<?php echo e(route("visitor.submit.request")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify(data)
                    });

                    console.log('Submit response status:', response.status);

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const result = await response.json();
                    console.log('Submit response data:', result);

                    if (result.success) {
                        try {
                            // Populate and show success modal with visitor code
                            const code = result.visitor_code || '';
                            const modal = document.getElementById('successModal');
                            const codeInput = document.getElementById('successCodeInput');
                            const copyBtn = document.getElementById('copyCodeBtn');
                            const closeBtn = document.getElementById('closeSuccessBtn');
                            const checkBtn = document.getElementById('checkStatusBtn');

                            codeInput.value = code;
                            modal.classList.remove('hidden');
                            modal.classList.add('flex');

                            // Copy functionality
                            copyBtn.onclick = async () => {
                                try {
                                    await navigator.clipboard.writeText(codeInput.value);
                                    copyBtn.textContent = 'Copied!';
                                    setTimeout(() => (copyBtn.textContent = 'Copy'), 1500);
                                } catch (_) {}
                            };

                            // Close modal
                            closeBtn.onclick = () => {
                                modal.classList.add('hidden');
                                modal.classList.remove('flex');
                            };

                            // Go to Search tab prefilled and submit
                            checkBtn.onclick = async () => {
                                modal.classList.add('hidden');
                                modal.classList.remove('flex');
                                // switch tab
                                showTab('search');
                                const input = document.getElementById('search_visitor_code');
                                input.value = codeInput.value;
                                // fire search submit
                                document.getElementById('searchForm').dispatchEvent(new Event('submit'));
                            };
                        } catch (_) {}
                    } else {
                        alert(result.message || 'Failed to submit request');
                    }
                } catch (error) {
                    console.error('Submit error details:', error);
                    alert('An error occurred while submitting your request: ' + error.message);
                } finally {
                    loadingSpinner.classList.add('hidden');
                }
            });
        })();
    </script>
</body>

</html>
