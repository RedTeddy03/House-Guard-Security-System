<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Analytics Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        h2 { font-size: 16px; margin-top: 16px; margin-bottom: 4px; }
        .muted { color: #6B7280; font-size: 11px; }
        .section { margin-top: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #D1D5DB; padding: 6px 8px; text-align: left; }
        th { background: #F3F4F6; font-weight: 600; }
    </style>
</head>
<body>
    <h1>Admin Analytics Report</h1>
    <p class="muted">Generated for {{ $user->name }} ({{ $user->email }}) on {{ $generatedAt->format('d M Y, H:i') }}</p>

    <div class="section">
        <h2>Time Range</h2>
        <p class="muted">
            @if($range === 'daily')
                Today ({{ $rangeStart->format('d M Y') }})
            @elseif($range === 'weekly')
                This Week ({{ $rangeStart->format('d M Y') }} - {{ $rangeEnd->format('d M Y') }})
            @else
                This Month ({{ $rangeStart->format('d M Y') }} - {{ $rangeEnd->format('d M Y') }})
            @endif
        </p>
    </div>

    <div class="section">
        <h2>QR & Visitor Summary</h2>
        <table>
            <thead>
                <tr>
                    <th>Metric</th>
                    <th>Count</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>QR Codes Issued</td>
                    <td>{{ $qrIssued }}</td>
                </tr>
                <tr>
                    <td>Visitors Checked-In</td>
                    <td>{{ $checkedIn }}</td>
                </tr>
                <tr>
                    <td>Visitors Checked-Out</td>
                    <td>{{ $checkedOut }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    @if(!empty($visitorTypeStats) && count($visitorTypeStats) > 0)
        <div class="section">
            <h2>Visitors by Type</h2>
            <table>
                <thead>
                    <tr>
                        <th>Visitor Type</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visitorTypeStats as $row)
                        <tr>
                            <td>{{ $row['type'] }}</td>
                            <td>{{ $row['total'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</body>
</html>
