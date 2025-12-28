@include('admin.layouts.header')

<main class="min-h-screen bg-gray-100">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white shadow-md rounded-2xl p-8">
            <h1 class="text-2xl font-semibold text-gray-800 mb-1">Facilities Registration</h1>
            <p class="text-sm text-gray-500 mb-6">Register a new facility.</p>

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

            <form action="<?php echo e(route('admin.facilities.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
                <?php echo csrf_field(); ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-800 mb-1">Facility Name</label>
                        <input type="text" id="name" name="name" placeholder="Gym, Pool, Hall" required
                               class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                    </div>
                    <div>
                        <label for="location" class="block text-sm font-semibold text-gray-800 mb-1">Location</label>
                        <select id="location" name="location" required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <option value="" disabled selected>Select tower</option>
                            <option value="Tower A">Tower A</option>
                            <option value="Tower B">Tower B</option>
                            <option value="Tower C">Tower C</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="type" class="block text-sm font-semibold text-gray-800 mb-1">Facility Type</label>
                        <select id="type" name="type" required
                                class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            <option value="" disabled selected>Select type</option>
                            <option value="OPEN">OPEN</option>
                            <option value="COURT">COURT</option>
                        </select>
                    </div>
                    <div>
                        <label for="numberOfCourts" class="block text-sm font-semibold text-gray-800 mb-1">Number of Courts</label>
                        <input type="number" min="1" id="numberOfCourts" name="numberOfCourts" placeholder="e.g. 3" disabled
                               class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                        <p class="text-xs text-gray-500 mt-1">Required only when type is COURT.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 items-start">
                    <div class="sm:col-span-1">
                        <label for="capacity" class="block text-sm font-semibold text-gray-800 mb-1">Capacity</label>
                        <input type="number" min="0" id="capacity" name="capacity" placeholder="e.g. 40"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                    </div>
                    <div class="sm:col-span-3">
                        <label for="image" class="block text-sm font-semibold text-gray-800 mb-2">Facility Image</label>
                        <label for="image" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 border border-blue-200 text-blue-700 text-sm font-medium rounded-full cursor-pointer hover:bg-blue-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5m0 0l5 5m-5-5v12" />
                            </svg>
                            <span>Upload Image</span>
                            <input id="image" name="image" type="file" accept="image/*" class="hidden" />
                        </label>
                        <div id="imagePreviewWrapper" class="mt-3 hidden">
                            <img id="imagePreview" src="#" alt="Preview" class="w-full sm:w-full h-40 object-cover rounded-lg border border-gray-200" />
                        </div>
                    </div>
                    
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="inline-flex items-center justify-center w-full sm:w-auto px-8 py-3 bg-[#2563eb] text-white text-base font-semibold rounded-full shadow-sm hover:bg-[#1d4ed8] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-200">
                        Submit
                    </button>
                    <a href="<?php echo e(route('admin.facilities.index')); ?>"
                       class="inline-flex items-center justify-center w-full sm:w-auto px-8 py-3 bg-gray-200 text-gray-800 text-base font-semibold rounded-full shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 ml-0 sm:ml-3 mt-3 sm:mt-0">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    (function(){
        const input = document.getElementById('image');
        const preview = document.getElementById('imagePreview');
        const wrap = document.getElementById('imagePreviewWrapper');
        if (!input || !preview || !wrap) return;
        input.addEventListener('change', function(){
            const file = this.files && this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e){
                preview.src = e.target.result;
                wrap.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    })();
    (function(){
        const typeSel = document.getElementById('type');
        const courtsInput = document.getElementById('numberOfCourts');
        if (!typeSel || !courtsInput) return;
        function syncUi(){
            const isCourt = typeSel.value === 'COURT';
            courtsInput.disabled = !isCourt;
            courtsInput.required = isCourt;
            if (!isCourt) courtsInput.value = '';
        }
        typeSel.addEventListener('change', syncUi);
    })();
    </script>


