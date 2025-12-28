@include('admin.layouts.header')

<main class="min-h-screen bg-gray-50 text-gray-900">
    <div class="max-w-3xl mx-auto p-6 space-y-6">
        <div class="bg-white rounded-xl shadow-md p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Bulk Add Guards & Residents</h1>
            <p class="text-sm text-gray-600">Upload CSV files to create multiple guards or residents at once.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 text-xs px-4 py-3 rounded-lg">
                <p class="font-semibold mb-1">There were problems with your upload:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-md p-6 space-y-6">
            <form method="POST" action="{{ route('admin.bulk.upload', ['role' => 'guard']) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800">Bulk Add Guards</h2>
                        <p class="text-xs text-gray-500">Use the template to ensure correct columns.</p>
                    </div>
                    <a href="{{ route('admin.bulk.template', ['role' => 'guard']) }}" class="inline-flex items-center px-3 py-1.5 rounded-full bg-gray-800 text-white text-xs font-medium hover:bg-gray-900">Download Guard Template</a>
                </div>
                <div class="border border-dashed border-gray-300 rounded-lg px-4 py-3 flex items-center justify-between text-xs text-gray-600">
                    <div>
                        <p class="font-medium text-gray-700">Upload Guard CSV</p>
                        <p class="text-[11px] text-gray-500">Columns: name, email, phone, shift, ic_number</p>
                    </div>
                    <input type="file" name="csv_file" accept=".csv" class="text-[11px]" required>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">Upload Guards</button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 space-y-6">
            <form method="POST" action="{{ route('admin.bulk.upload', ['role' => 'resident']) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800">Bulk Add Residents</h2>
                        <p class="text-xs text-gray-500">Use the template to ensure correct columns.</p>
                    </div>
                    <a href="{{ route('admin.bulk.template', ['role' => 'resident']) }}" class="inline-flex items-center px-3 py-1.5 rounded-full bg-gray-800 text-white text-xs font-medium hover:bg-gray-900">Download Resident Template</a>
                </div>
                <div class="border border-dashed border-gray-300 rounded-lg px-4 py-3 flex items-center justify-between text-xs text-gray-600">
                    <div>
                        <p class="font-medium text-gray-700">Upload Resident CSV</p>
                        <p class="text-[11px] text-gray-500">Columns: name, email, phone, unit_number, resident_type</p>
                    </div>
                    <input type="file" name="csv_file" accept=".csv" class="text-[11px]" required>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">Upload Residents</button>
                </div>
            </form>
        </div>

        @if(!empty($result))
            <div class="bg-white rounded-xl shadow-md p-6 space-y-4">
                <h2 class="text-sm font-semibold text-gray-800">Upload Result ({{ ucfirst($result['role'] ?? '') }})</h2>
                <p class="text-xs text-gray-600">Inserted: <span class="font-semibold text-green-600">{{ $result['inserted'] ?? 0 }}</span></p>
                <p class="text-xs text-gray-600">Skipped: <span class="font-semibold text-red-600">{{ count($result['skipped'] ?? []) }}</span></p>

                @if(!empty($result['skipped']))
                    <div class="mt-3 border border-gray-100 rounded-lg overflow-hidden">
                        <table class="min-w-full text-left text-[11px]">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-3 py-2 font-semibold text-gray-600">Row</th>
                                    <th class="px-3 py-2 font-semibold text-gray-600">Reason</th>
                                    <th class="px-3 py-2 font-semibold text-gray-600">Data (JSON)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($result['skipped'] as $item)
                                    <tr>
                                        <td class="px-3 py-2 text-gray-700">{{ $item['row'] ?? '-' }}</td>
                                        <td class="px-3 py-2 text-red-600">{{ $item['reason'] ?? '-' }}</td>
                                        <td class="px-3 py-2 text-gray-500">
                                            <code class="text-[10px] bg-gray-50 px-1 py-0.5 rounded">{{ json_encode($item['data'] ?? [], JSON_UNESCAPED_UNICODE) }}</code>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif
    </div>
</main>
