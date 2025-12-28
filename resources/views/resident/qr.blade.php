@include('resident.layouts.header')

<div class="min-h-screen bg-gray-100 flex flex-col items-center justify-center py-10 px-2">
    <div class="max-w-lg w-full bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Visitor QR Code</h2>
        <p class="text-center text-gray-500 mb-6">Show this QR code at the guard house for entry.</p>
        <div class="flex flex-col items-center mb-6 space-y-3">
            <img src="{{ asset($visitor->qrcode->qr_image_url) }}" alt="Visitor QR Code" class="w-56 h-56 object-contain rounded-lg border border-gray-200 shadow" />
            <div class="flex flex-col sm:flex-row gap-2">
                <a href="{{ route('resident.visitor.qr.pdf', $visitor->visitor_id) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-full font-medium hover:bg-indigo-700 transition text-center">Download QR PDF</a>
            </div>
        </div>
        <div class="space-y-2">
            <div class="flex justify-between text-gray-700">
                <span class="font-semibold">Name:</span>
                <span>{{ $visitor->name }}</span>
            </div>
            <div class="flex justify-between text-gray-700">
                <span class="font-semibold">Visitor Code:</span>
                <span>{{ $visitor->visitor_code }}</span>
            </div>
            
            <div class="flex justify-between text-gray-700">
                <span class="font-semibold">Phone:</span>
                <span>{{ $visitor->phone }}</span>
            </div>
            <div class="flex justify-between text-gray-700">
                <span class="font-semibold">Vehicle Type:</span>
                <span>{{ $visitor->vehicle_type ?? '-' }}</span>
            </div>
            <div class="flex justify-between text-gray-700">
                <span class="font-semibold">Vehicle Plate:</span>
                <span>{{ $visitor->vehicle_no ?? '-' }}</span>
            </div>
            <div class="flex justify-between text-gray-700">
                <span class="font-semibold">Purpose:</span>
                <span>{{ $visitor->purpose ?? '-' }}</span>
            </div>
            <div class="flex justify-between text-gray-700">
                <span class="font-semibold">QR Issued:</span>
                <span>{{ $visitor->qrcode->issued_at ? \Carbon\Carbon::parse($visitor->qrcode->issued_at)->format('d M Y, g:i A') : '-' }}</span>
            </div>
            <div class="flex justify-between text-gray-700">
                <span class="font-semibold">QR Expires:</span>
                <span>{{ $visitor->qrcode->expires_at ? \Carbon\Carbon::parse($visitor->qrcode->expires_at)->format('d M Y, g:i A') : '-' }}</span>
            </div>
            <div class="flex justify-between text-gray-700">
                <span class="font-semibold">Status:</span>
                @php
                    $isExpired = $visitor->qrcode->expires_at && \Carbon\Carbon::now()->greaterThan(\Carbon\Carbon::parse($visitor->qrcode->expires_at));
                    $isActive = $visitor->qrcode->is_active && !$isExpired;
                @endphp
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $isActive ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $isActive ? 'Active' : 'Inactive' }}
                </span>
            </div>
        </div>
    </div>
</div>


