@include('admin.layouts.header')

<main class="min-h-screen bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white shadow-md rounded-2xl p-8">
            <div class="flex justify-between items-center mb-6 gap-4 flex-col sm:flex-row">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-800 mb-1">Guards</h1>
                    <p class="text-sm text-gray-500">Manage and view all guards</p>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <form method="GET" class="w-full sm:w-auto">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name, id or email..."
                            class="w-full sm:w-80 rounded-lg border border-gray-300 px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                    </form>
                    <a href="{{ route('admin.guards.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-[#2563eb] text-white text-sm font-medium rounded-lg hover:bg-[#1d4ed8] focus:outline-none focus:ring-2 focus:ring-blue-200 whitespace-nowrap">
                        Add Guard
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Number</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Shift</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($guards as $index => $guard)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ ($guards->currentPage()-1)*$guards->perPage() + $index + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $guard->id_num }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $guard->name ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 capitalize">{{ $guard->shift ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $guard->email ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                            onclick='openEditModal({!! json_encode([
                                                "guard_id" => $guard->guard_id ?? null,
                                                "id_num" => $guard->id_num,
                                                "name" => $guard->name,
                                                "shift" => $guard->shift,
                                                "email" => $guard->email
                                            ]) !!})'
                                            class="inline-flex items-center px-3 py-1.5 rounded-full border border-blue-200 text-blue-700 hover:bg-blue-50 text-xs font-medium">Edit</button>
                                        <button type="button"
                                            onclick='openShiftModal({!! json_encode([
                                                "guard_id" => $guard->guard_id ?? null,
                                                "shift" => $guard->shift,
                                                "name" => $guard->name,
                                                "id_num" => $guard->id_num
                                            ]) !!})'
                                            class="inline-flex items-center px-3 py-1.5 rounded-full border border-amber-200 text-amber-700 hover:bg-amber-50 text-xs font-medium">Change Shift</button>
                                        <form method="POST" action="{{ route('admin.guards.destroy', $guard->guard_id) }}" class="inline delete-guard-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="inline-flex items-center px-3 py-1.5 rounded-full border border-red-200 text-red-700 hover:bg-red-50 text-xs font-medium delete-guard-btn">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No guards found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($guards->hasPages())
                <div class="mt-6">
                    {{ $guards->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</main>

<!-- Edit Guard Modal -->
<div id="editGuardModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Edit Guard</h3>
            </div>
            <form class="px-6 py-4 space-y-4" id="editGuardForm" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" id="edit_guard_id">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input id="edit_name" name="name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">ID Number</label>
                    <input id="edit_id_num" name="id_num" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="edit_email" name="email" type="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 focus:outline-none">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Change Shift Modal -->
<div id="shiftModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Change Shift</h3>
            </div>
            <form class="px-6 py-4 space-y-4" id="shiftForm" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" id="shift_guard_id">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input id="shift_name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100" readonly />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">ID Number</label>
                    <input id="shift_id_num" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100" readonly />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Shift</label>
                    <select id="shift_select" name="shift" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="morning">Morning</option>
                        <option value="evening">Evening</option>
                        <option value="night">Night</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeShiftModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 focus:outline-none">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditModal(guard) {
    document.getElementById('edit_guard_id').value = guard.guard_id || '';
    document.getElementById('edit_id_num').value = guard.id_num || '';
    document.getElementById('edit_name').value = guard.name || '';
    document.getElementById('edit_email').value = guard.email || '';
    const form = document.getElementById('editGuardForm');
    form.action = `{{ url('admin/guards') }}/${guard.guard_id}`;
    const m = document.getElementById('editGuardModal');
    m.classList.remove('hidden');
}
function closeEditModal(){ document.getElementById('editGuardModal').classList.add('hidden'); }

function openShiftModal(guard) {
    document.getElementById('shift_guard_id').value = guard.guard_id || '';
    document.getElementById('shift_select').value = (guard.shift || 'morning').toLowerCase();
    document.getElementById('shift_name').value = guard.name || '';
    document.getElementById('shift_id_num').value = guard.id_num || '';
    const form = document.getElementById('shiftForm');
    form.action = `{{ url('admin/guards') }}/${guard.guard_id}/shift`;
    const m = document.getElementById('shiftModal');
    m.classList.remove('hidden');
}
function closeShiftModal(){ document.getElementById('shiftModal').classList.add('hidden'); }

// Confirm delete
Array.from(document.querySelectorAll('.delete-guard-btn')).forEach(btn => {
    btn.addEventListener('click', function(){
        const ok = confirm('Delete this guard?');
        if (ok) this.closest('form').submit();
    });
});
// Close when clicking outside
['editGuardModal','shiftModal'].forEach(id => {
    const el = document.getElementById(id);
    el && el.addEventListener('click', function(e){ if(e.target === this){ this.classList.add('hidden'); }});
});
</script>
