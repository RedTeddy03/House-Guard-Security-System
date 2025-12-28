@include('admin.layouts.header')

<main class="min-h-screen bg-gray-100">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white shadow-md rounded-2xl p-6 sm:p-8">
            <?php if(session('success')): ?>
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                <?php echo e(session('success')); ?>
            </div>
            <?php endif; ?>
            <?php if ($errors->any()): ?>
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                <ul class="list-disc list-inside text-sm">
                    <?php foreach ($errors->all() as $error): ?>
                    <li><?php echo e($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            <h1 class="text-2xl font-semibold text-gray-800 mb-1">Resident Registration</h1>
            <p class="text-sm text-gray-500">Add a new resident to the system.</p>

            <form action="<?php echo e(route('admin.residents.store')); ?>" method="POST" class="space-y-5">
                <?php echo csrf_field(); ?>

                <div>
                    <label for="resident_name" class="block text-sm font-semibold text-gray-800 mb-1">Resident
                        Name</label>
                    <input type="text" id="resident_name" name="resident_name" placeholder="Ali Bin Ahmad"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="tower" class="block text-sm font-semibold text-gray-800 mb-1">Tower</label>
                        <select id="tower" name="tower"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <option value="" disabled selected>Select tower</option>
                            <option value="A">Tower A</option>
                            <option value="B">Tower B</option>
                            <option value="C">Tower C</option>
                        </select>
                    </div>

                    <div>
                        <label for="resident_type" class="block text-sm font-semibold text-gray-800 mb-1">Resident
                            Type</label>
                        <select id="resident_type" name="resident_type"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <option value="owner" selected>Owner</option>
                            <option value="tenant">Tenant</option>
                            <option value="past_tenant">Past Tenant</option>
                        </select>
                    </div>

                    <div>
                        <label for="level" class="block text-sm font-semibold text-gray-800 mb-1">Level</label>
                        <select id="level" name="level"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <option value="" disabled selected>Select level</option>

                            <?php for ($i = 4; $i <= 40; $i++): ?>
                            <option value="<?php echo e($i); ?>"><?php echo e(sprintf('%02d', $i)); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div>
                        <label for="house_no" class="block text-sm font-semibold text-gray-800 mb-1">House No</label>
                        <select id="house_no" name="house_no"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <option value="" disabled selected>Select house no</option>
                            <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo e($i); ?>"><?php echo e(sprintf('%02d', $i)); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-800 mb-1">Phone
                            Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="60 12-345-6789"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-800 mb-1">Email</label>
                        <input type="email" id="email" name="email" placeholder="name@example.com"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="vehicle_type" class="block text-sm font-semibold text-gray-800 mb-1">Vehicle
                            Type</label>
                        <select id="vehicle_type" name="vehicle_type"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <option value="" disabled selected>Select vehicle type</option>
                            <option value="Car">Car</option>
                            <option value="Motorcycle">Motorcycle</option>
                        </select>
                    </div>
                    <div>
                        <label for="vehicle_no_plate" class="block text-sm font-semibold text-gray-800 mb-1">Vehicle
                            Plate Number</label>
                        <input type="text" id="vehicle_no_plate" name="vehicle_no_plate" placeholder="ABC1234"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="inline-flex items-center justify-center px-6 py-2.5 bg-[#2563eb] text-white font-medium rounded-full shadow-sm hover:bg-[#1d4ed8] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-200">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
