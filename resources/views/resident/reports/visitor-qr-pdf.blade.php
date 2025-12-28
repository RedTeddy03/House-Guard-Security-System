<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Visitor QR Code</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; background: #F3F4F6; margin: 0; padding: 24px; }
        .wrapper { max-width: 520px; margin: 0 auto; }
        .card { background: #FFFFFF; border-radius: 16px; padding: 24px; box-sizing: border-box; border: 1px solid #E5E7EB; }
        h1 { font-size: 20px; text-align: center; margin: 0 0 4px; color: #111827; }
        .subtitle { text-align: center; color: #6B7280; font-size: 12px; margin-bottom: 16px; }
        .meta { text-align: center; color: #9CA3AF; font-size: 10px; margin-bottom: 12px; }
        .qr-wrapper { text-align: center; margin-bottom: 16px; }
        .qr-wrapper img { max-width: 220px; border-radius: 12px; border: 1px solid #E5E7EB; }
        .rows { margin-top: 4px; }
        .row { display: flex; justify-content: space-between; margin-top: 4px; color: #374151; }
        .label { font-weight: 600; }
        .value { margin-left: 8px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 10px; font-weight: 600; }
        .badge-active { background: #D1FAE5; color: #065F46; }
        .badge-inactive { background: #FEE2E2; color: #991B1B; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <h1 class="meta">Powered by Skysierra Residences</h1>

            <h1>Visitor QR Code</h1>
            <p class="subtitle">Show this QR code at the guard house for entry.</p>
            <p class="meta">Resident: {{ $user->name }} ({{ $user->email }}) · Generated at {{ $generatedAt->format('d M Y, H:i') }}</p>

            <div class="qr-wrapper">
                @if($visitor->qrcode && $visitor->qrcode->qr_image_url)
                    <img src="{{ public_path($visitor->qrcode->qr_image_url) }}" alt="Visitor QR Code">
                @else
                    <p class="subtitle">No QR image available.</p>
                @endif
            </div>

            <div class="rows">
                <div class="row"><span class="label">Name:</span><span class="value">{{ $visitor->name }}</span></div>
                <div class="row"><span class="label">Visitor Code:</span><span class="value">{{ $visitor->visitor_code }}</span></div>
                <div class="row"><span class="label">Phone:</span><span class="value">{{ $visitor->phone }}</span></div>
                <div class="row"><span class="label">Vehicle Type:</span><span class="value">{{ $visitor->vehicle_type ?? '-' }}</span></div>
                <div class="row"><span class="label">Vehicle Plate:</span><span class="value">{{ $visitor->vehicle_no ?? '-' }}</span></div>
                <div class="row"><span class="label">Purpose:</span><span class="value">{{ $visitor->purpose ?? '-' }}</span></div>
                <div class="row">
                    <span class="label">QR Issued:</span>
                    <span class="value">
                        @if($visitor->qrcode && $visitor->qrcode->issued_at)
                            {{ \Carbon\Carbon::parse($visitor->qrcode->issued_at)->format('d M Y, g:i A') }}
                        @else
                            -
                        @endif
                    </span>
                </div>
                <div class="row">
                    <span class="label">QR Expires:</span>
                    <span class="value">
                        @if($visitor->qrcode && $visitor->qrcode->expires_at)
                            {{ \Carbon\Carbon::parse($visitor->qrcode->expires_at)->format('d M Y, g:i A') }}
                        @else
                            -
                        @endif
                    </span>
                </div>
                <div class="row">
                    <span class="label">Status:</span>
                    @php
                        $isExpired = $visitor->qrcode && $visitor->qrcode->expires_at && \Carbon\Carbon::now()->greaterThan(\Carbon\Carbon::parse($visitor->qrcode->expires_at));
                        $isActive = $visitor->qrcode && $visitor->qrcode->is_active && !$isExpired;
                    @endphp
                    <span class="value">
                        @if($isActive)
                            <span class="badge badge-active">Active</span>
                        @else
                            <span class="badge badge-inactive">Inactive</span>
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
