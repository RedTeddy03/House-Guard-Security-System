<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visitor Report</title>
    <style>
        body { font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; font-size: 12px; color: #111827; }
        .container { max-width: 960px; margin: 0 auto; padding: 16px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 10px; background: #DBEAFE; color: #1D4ED8; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; margin-bottom: 16px; }
        .card { border: 1px solid #E5E7EB; border-radius: 8px; padding: 8px 10px; }
        .card-title { font-size: 11px; font-weight: 600; color: #4B5563; text-transform: uppercase; margin-bottom: 4px; }
        .card-value { font-size: 18px; font-weight: 700; color: #111827; }
        .chart-row { display: flex; gap: 12px; margin-bottom: 16px; }
        .chart { flex: 2; border: 1px dashed #BFDBFE; border-radius: 8px; padding: 8px 10px; }
        .chart-small { flex: 1; border: 1px solid #E5E7EB; border-radius: 8px; padding: 8px 10px; }
        .chart-bars { display: flex; align-items: flex-end; gap: 6px; height: 160px; margin-top: 6px; }
        .bar { width: 18px; border-radius: 4px 4px 0 0; background: #3B82F6; }
        .bar-label { font-size: 9px; color: #4B5563; text-align: center; margin-top: 2px; }
        .table { width: 100%; border-collapse: collapse; font-size: 10px; margin-top: 8px; }
        .table th { text-align: left; padding: 4px 6px; border-bottom: 1px solid #E5E7EB; background: #F9FAFB; }
        .table td { padding: 4px 6px; border-bottom: 1px solid #F3F4F6; }
        .status-pill { border-radius: 9999px; padding: 1px 6px; font-size: 9px; display: inline-block; }
        .pill-in { background: #DCFCE7; color: #166534; }
        .pill-out { background: #E5E7EB; color: #374151; }
        .pill-over { background: #FEE2E2; color: #B91C1C; }
        .meta { font-size: 10px; color: #6B7280; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <div class="meta">Guard House Security System</div>
            <h1 style="font-size: 18px; font-weight: 700; margin: 2px 0 4px;">Visitor Check-In Report</h1>
            <div class="meta">Generated for: {{ $user->name }} ({{ $user->email }})</div>
        </div>
        <div style="text-align: right;">
            <div class="badge">Guard</div>
            <div class="meta" style="margin-top: 4px;">Generated at: {{ $generatedAt->format('d M Y, H:i') }}</div>
            @if($searchVisitor || $dateFilter || $residentFilter)
                <div class="meta" style="margin-top: 4px;">Filters:
                    @if($searchVisitor) Visitor contains "{{ $searchVisitor }}"; @endif
                    @if($dateFilter) Date = {{ $dateFilter }}; @endif
                    @if($residentFilter) Resident contains "{{ $residentFilter }}"; @endif
                </div>
            @endif
        </div>
    </div>

    <div class="grid-3">
        <div class="card">
            <div class="card-title">Today</div>
            <div class="card-value">{{ $todayCount ?? 0 }}</div>
            <div class="meta">Total visitor check-ins</div>
        </div>
        <div class="card">
            <div class="card-title">This Week</div>
            <div class="card-value">{{ $weekCount ?? 0 }}</div>
            <div class="meta">Visitors this week</div>
        </div>
        <div class="card">
            <div class="card-title">This Month</div>
            <div class="card-value">{{ $monthCount ?? 0 }}</div>
            <div class="meta">Total visits</div>
        </div>
    </div>

    <div class="chart-row">
        <div class="chart">
            <div class="card-title" style="margin-bottom: 4px;">Daily Check-Ins (Last 7 Days)</div>
            @php $maxDaily = max(1, collect($dailySeries ?? [])->max('count')); @endphp
            @forelse($dailySeries ?? [] as $point)
                @php $w = intval(($point['count'] / $maxDaily) * 100); @endphp
                <div style="margin-bottom:4px;">
                    <div class="meta">{{ $point['label'] }}</div>
                    <div style="background:#E5E7EB; border-radius:9999px; overflow:hidden; height:6px;">
                        <div style="width: {{ $w }}%; background:#3B82F6; height:6px;"></div>
                    </div>
                    <div class="bar-label">{{ $point['count'] }} check-ins</div>
                </div>
            @empty
                <div class="meta">No daily data available.</div>
            @endforelse
        </div>
        <div class="chart-small">
            <div class="card-title" style="margin-bottom: 4px;">Visitor Types</div>
            @forelse($visitorTypeStats as $row)
                <div style="display:flex; justify-content:space-between; font-size:10px; margin-bottom:2px;">
                    <span>{{ $row['type'] }}</span>
                    <span style="font-weight:600;">{{ $row['percent'] }}% ({{ $row['total'] }})</span>
                </div>
            @empty
                <div class="meta">No visitor data available.</div>
            @endforelse

            <div class="card-title" style="margin-top:8px;">Weekly Check-Ins</div>
            @php $maxWeekly = max(1, collect($weeklySeries ?? [])->max('count')); @endphp
            @forelse($weeklySeries ?? [] as $point)
                @php $w = intval(($point['count'] / $maxWeekly) * 100); @endphp
                <div style="margin-bottom:4px;">
                    <div class="meta">{{ $point['label'] }}</div>
                    <div style="background:#E5E7EB; border-radius:9999px; overflow:hidden; height:6px; margin-top:1px;">
                        <div style="width: {{ $w }}%; background:#10B981; height:6px;"></div>
                    </div>
                    <div class="bar-label">{{ $point['count'] }} check-ins</div>
                </div>
            @empty
                <div class="meta">No weekly data available.</div>
            @endforelse
        </div>
    </div>

    <h2 style="font-size: 14px; font-weight: 600; margin: 12px 0 4px;">Visitor Check-In Logs</h2>
    <table class="table">
        <thead>
        <tr>
            <th>Visitor</th>
            <th>Type</th>
            <th>Code</th>
            <th>Phone</th>
            <th>Check-In</th>
            <th>Expected Out</th>
            <th>Purpose</th>
            <th>Resident</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody>
        @forelse($logs as $log)
            <tr>
                <td>{{ $log->visitor_name ?? '-' }}</td>
                <td>{{ $log->visitor_type ?? '-' }}</td>
                <td>{{ $log->visitor_code ?? '-' }}</td>
                <td>{{ $log->phone ?? '-' }}</td>
                <td>{{ $log->check_in_at ?? '-' }}</td>
                <td>{{ $log->expected_out_at ?? '-' }}</td>
                <td>{{ $log->purpose ?? '-' }}</td>
                <td>
                    @if($log->resident_unit || $log->resident_name)
                        {{ $log->resident_unit ?? '' }} @if($log->resident_name) ({{ $log->resident_name }}) @endif
                    @else
                        -
                    @endif
                </td>
                <td>
                    @php
                        $cls = 'pill-out';
                        if ($log->status_label === 'Checked-In') $cls = 'pill-in';
                        elseif ($log->status_label === 'Overstayed') $cls = 'pill-over';
                    @endphp
                    <span class="status-pill {{ $cls }}">{{ $log->status_label }}</span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="meta">No visitors found for the selected filters.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
