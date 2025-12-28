<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Visitor Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        .muted { color: #6B7280; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #D1D5DB; padding: 4px 6px; text-align: left; }
        th { background: #F3F4F6; font-weight: 600; font-size: 10px; }
    </style>
</head>
<body>
    <h1>Admin Visitor Report</h1>
    <p class="muted">Generated for {{ $user->name }} ({{ $user->email }}) on {{ $generatedAt->format('d M Y, H:i') }}</p>
    <p class="muted">
        Range:
        @if($range === 'daily')
            Today ({{ $rangeStart->format('d M Y') }})
        @elseif($range === 'weekly')
            This Week ({{ $rangeStart->format('d M Y') }} - {{ $rangeEnd->format('d M Y') }})
        @else
            This Month ({{ $rangeStart->format('d M Y') }} - {{ $rangeEnd->format('d M Y') }})
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>Visitor</th>
                <th>Type</th>
                <th>Code</th>
                <th>Resident</th>
                <th>Unit</th>
                <th>Phone</th>
                <th>Created At</th>
                <th>Status</th>
                <th>Parking</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->visitor_name }}</td>
                    <td>{{ $log->visitor_type ?? '-' }}</td>
                    <td>{{ $log->visitor_code ?? '-' }}</td>
                    <td>{{ $log->resident_name ?? '-' }}</td>
                    <td>{{ $log->resident_unit ?? '-' }}</td>
                    <td>{{ $log->phone ?? '-' }}</td>
                    <td>{{ $log->visitor_created_at }}</td>
                    <td>{{ $log->status_label ?? 'N/A' }}</td>
                    <td>
                        @if($log->parking_location || $log->parking_lot_no)
                            {{ $log->parking_location ?? '-' }} ({{ $log->parking_lot_no ?? '-' }})
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;" class="muted">No visitors for selected range.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
