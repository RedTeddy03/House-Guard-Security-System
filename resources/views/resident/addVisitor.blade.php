@include('resident.layouts.header')

<!-- Banner Section as background (not fixed, so header is always visible) -->
<div class="relative w-full h-[300px] md:h-[280px] bg-cover bg-center bg-no-repeat"
    style="background-image: url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
    <div class="absolute inset-0 bg-green-600 bg-opacity-70"></div>
    <div class="relative z-10 flex flex-col items-center justify-center ">
        <div class="text-white px-4 pt-10 flex flex-col items-center justify-center text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-2">Add Visitor</h1>
            <p class="text-lg md:text-xl font-medium">Add new visitor details to allow access to your residence.</p>
        </div>
    </div>
</div>

<!-- Overlay Form Section -->
<main class="relative z-20 flex items-center justify-center min-h-screen -mt-32 md:-mt-36 pb-10 px-2">
    <div class="w-full max-w-3xl bg-white shadow-md rounded-2xl p-6 sm:p-8">
        @if (session('error'))
            <div class="mb-4 text-red-600 font-semibold">{{ session('error') }}</div>
        @endif
        <form method="POST" action="{{ route('resident.visitor.store') }}" class="space-y-5">
            @csrf
            <div>
                <label for="visitor_name" class="block text-sm font-semibold text-gray-800 mb-1">Visitor Name <span
                        class="text-red-500">*</span></label>
                <input type="text" id="visitor_name" name="visitor_name" value="{{ old('visitor_name') }}"
                    placeholder="John Doe"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-200 @error('visitor_name') border-red-500 @enderror" />
                @error('visitor_name')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="ic_passport" class="block text-sm font-semibold text-gray-800 mb-1">IC Number</label>
                <input type="text" id="ic_passport" name="ic_passport" value="{{ old('ic_passport') }}" placeholder="e.g. 900101-01-1234"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-200 @error('ic_passport') border-red-500 @enderror" />
                @error('ic_passport')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="visitor_type" class="block text-sm font-semibold text-gray-800 mb-1">Type of Visitor <span
                        class="text-red-500">*</span></label>
                <select id="visitor_type" name="visitor_type"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-200 @error('visitor_type') border-red-500 @enderror">
                    <option value="" disabled selected>Select visitor type</option>
                    <option value="Relative" @if (old('visitor_type') == 'Relative') selected @endif>Relative</option>
                    <option value="Family" @if (old('visitor_type') == 'Family') selected @endif>Family</option>
                    <option value="Guest" @if (old('visitor_type') == 'Guest') selected @endif>Guest</option>
                    <option value="Contractor" @if (old('visitor_type') == 'Contractor') selected @endif>Contractor</option>
                    <option value="Maintenance" @if (old('visitor_type') == 'Maintenance') selected @endif>Maintenance</option>
                </select>
                @error('visitor_type')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label for="resident_house" class="block text-sm font-semibold text-gray-800 mb-1">Resident House <span
                        class="text-red-500">*</span></label>
                <input type="text" id="resident_house" name="resident_house" value="{{ $unit_no ?? '' }}"
                    placeholder="A-12-05"
                    class="w-full rounded-lg border border-gray-200 bg-gray-100 px-4 py-2 text-gray-500 placeholder-gray-400 cursor-not-allowed @error('resident_house') border-red-500 @enderror"
                    disabled />
                <input type="hidden" name="resident_house" value="{{ $unit_no ?? '' }}" />
                @error('resident_house')
                    <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-800 mb-1">Phone Number <span
                            class="text-red-500">*</span></label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                        placeholder="012-3456789"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-200 @error('phone') border-red-500 @enderror" />
                    @error('phone')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="vehicle_type" class="block text-sm font-semibold text-gray-800 mb-1">Vehicle
                        Type</label>
                    <select id="vehicle_type" name="vehicle_type"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-green-200 @error('vehicle_type') border-red-500 @enderror">
                        <option value="" disabled selected>Select vehicle type</option>
                        <option value="Car" @if (old('vehicle_type') == 'Car') selected @endif>Car</option>
                        <option value="Motorcycle" @if (old('vehicle_type') == 'Motorcycle') selected @endif>Motorcycle
                        </option>
                        <option value="Lorry" @if (old('vehicle_type') == 'Lorry') selected @endif>Lorry</option>
                        <option value="Van" @if (old('vehicle_type') == 'Van') selected @endif>Van</option>
                    </select>
                    @error('vehicle_type')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="vehicle_no" class="block text-sm font-semibold text-gray-800 mb-1">Vehicle Plate
                        Number</label>
                    <input type="text" id="vehicle_no" name="vehicle_no" value="{{ old('vehicle_no') }}"
                        placeholder="WXX 1234"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-200 @error('vehicle_no') border-red-500 @enderror" />
                    @error('vehicle_no')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="purpose" class="block text-sm font-semibold text-gray-800 mb-1">Purpose</label>
                    <textarea id="purpose" name="purpose" rows="2" placeholder="State the purpose of visit (optional)"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-200 resize-none @error('purpose') border-red-500 @enderror">{{ old('purpose') }}</textarea>
                    @error('purpose')
                        <div class="text-red-500 text-xs mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="pt-2">
                <button type="submit"
                    class="inline-flex items-center justify-center px-6 py-2.5 bg-[#2F4F4F] text-white font-medium rounded-full shadow-sm hover:bg-[#253c3c] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-200">
                    Submit
                </button>
            </div>
        </form>
    </div>
</main>
