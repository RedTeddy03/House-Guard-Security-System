@include('admin.layouts.header')

<main class="min-h-screen bg-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white shadow-md rounded-2xl p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-gray-800 mb-1">Add Guard</h1>
                <p class="text-sm text-gray-500">Fill in the details below to register a new guard.</p>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                    Please fix the errors below and try again.
                </div>
            @endif

            <form action="{{ route('admin.guards.store') }}" method="POST" class="space-y-6" id="guard-form" novalidate>
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Full Name <span class="text-red-500">*</span></label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="e.g. John Doe"
                               class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" required />
                        <p id="err-name" class="mt-1 text-xs text-red-600 hidden">Please enter the guard's full name.</p>
                        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="id_num" class="block text-sm font-medium text-gray-700">ID Number <span class="text-red-500">*</span></label>
                        <input id="id_num" name="id_num" type="text" value="{{ old('id_num') }}" inputmode="numeric" pattern="^[0-9]{3,}$" placeholder="e.g. 102938"
                               class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" required />
                        <p id="err-id" class="mt-1 text-xs text-red-600 hidden">ID Number must be numeric (at least 3 digits).</p>
                        @error('id_num')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email <span class="text-red-500">*</span></label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="e.g. guard@example.com"
                               class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" required />
                        <p id="err-email" class="mt-1 text-xs text-red-600 hidden">Please enter a valid email address.</p>
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number <span class="text-red-500">*</span></label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="e.g. 012-3456789" pattern="^[0-9+\-\s]{7,}$" required
                               class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                        <p id="err-phone" class="mt-1 text-xs text-red-600 hidden">Please enter a valid phone number.</p>
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="shift" class="block text-sm font-medium text-gray-700">Shift <span class="text-red-500">*</span></label>
                        <select id="shift" name="shift"
                                class="mt-1 block w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200" required>
                            <option value="" {{ old('shift')=='' ? 'selected' : '' }}>Select shift</option>
                            <option value="morning" {{ old('shift')=='morning' ? 'selected' : '' }}>Morning</option>
                            <option value="evening" {{ old('shift')=='evening' ? 'selected' : '' }}>Evening</option>
                            <option value="night" {{ old('shift')=='night' ? 'selected' : '' }}>Night</option>
                        </select>
                        <p id="err-shift" class="mt-1 text-xs text-red-600 hidden">Please select a shift.</p>
                        @error('shift')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    
                </div>


                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.guards.index') }}"
                       class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">Cancel</a>
                    <button type="submit" id="save-btn"
                            class="px-5 py-2 rounded-lg bg-[#2563eb] text-white font-medium hover:bg-[#1d4ed8] focus:outline-none focus:ring-2 focus:ring-blue-200">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
(function() {
    const form = document.getElementById('guard-form');

    form.addEventListener('submit', function(e) {
        // Client-side validation before submit
        let valid = true;
        function showError(inputId, errId, condition) {
            const input = document.getElementById(inputId);
            const err = document.getElementById(errId);
            if (condition) {
                input.classList.remove('border-red-400');
                err.classList.add('hidden');
                return true;
            } else {
                input.classList.add('border-red-400');
                err.classList.remove('hidden');
                valid = false;
                return false;
            }
        }

        valid &= showError('name', 'err-name', document.getElementById('name').value.trim().length > 1);
        const idVal = document.getElementById('id_num').value.trim();
        valid &= showError('id_num', 'err-id', /^[0-9]{3,}$/.test(idVal));
        const emailVal = document.getElementById('email').value.trim();
        valid &= showError('email', 'err-email', /.+@.+\..+/.test(emailVal));
        const phoneVal = document.getElementById('phone').value.trim();
        valid &= showError('phone', 'err-phone', /^[0-9+\-\s]{7,}$/.test(phoneVal));
        valid &= showError('shift', 'err-shift', document.getElementById('shift').value !== '');

        if (!valid) {
            e.preventDefault();
        }
    });
})();
</script>