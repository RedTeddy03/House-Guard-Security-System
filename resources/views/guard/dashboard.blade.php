@include('guard.layouts.header')

<div class="max-w-7xl mx-auto p-6 space-y-6">
    <div class="bg-white rounded-xl shadow-md p-6 md:p-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Guard Dashboard</h1>
            <p class="text-gray-600 mt-2">Welcome, <span class="font-semibold">{{ $user->name }}</span></p>
            <p class="text-gray-500 text-sm">{{ $user->email }}</p>
        </div>
        
    </div>

    <div class="bg-white rounded-xl shadow-md">
        <div class="border-b px-4 md:px-6 pt-4">
            <div class="flex items-center justify-between">
                <div class="flex space-x-4">
                    <button type="button" id="tab-logs" class="py-3 px-2 border-b-2 border-blue-600 text-sm font-medium text-blue-600">Visitor Check-In Logs</button>
                    <button type="button" id="tab-analytics" class="py-3 px-2 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700">Reports / Analytics</button>
                </div>
            </div>
        </div>

        <div class="p-4 md:p-6 space-y-6">
            <div id="panel-logs" class="space-y-6">
                <form method="GET" action="{{ route('guard.dashboard') }}" class="grid grid-cols-1 lg:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Search Visitor</label>
                        <input type="text" name="visitor" value="{{ $searchVisitor ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Name or phone">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Filter by Date</label>
                        <input type="date" name="date" value="{{ $dateFilter ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Filter by Resident</label>
                        <input type="text" name="resident" value="{{ $residentFilter ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Resident name / unit">
                    </div>
                    <div class="flex space-x-2 lg:justify-end">
                        <a href="{{ route('guard.dashboard') }}" class="flex-1 lg:flex-none px-3 py-2 rounded-lg border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 text-center">Reset</a>
                        <button type="submit" class="flex-1 lg:flex-none px-3 py-2 rounded-lg bg-blue-600 text-sm text-white hover:bg-blue-700">Apply</button>
                    </div>
                </form>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 border border-gray-200 rounded-xl overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-3 bg-gray-50 border-b">
                            <div>
                                <h2 class="text-sm font-semibold text-gray-800">Visitor Check-In Logs</h2>
                                <p class="text-xs text-gray-500">Monitor all current and recent visitors.</p>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left text-xs md:text-sm">
                                <thead class="bg-gray-50 border-b">
                                    <tr>
                                        <th class="px-3 py-2 font-semibold text-gray-600">Visitor</th>
                                        <th class="px-3 py-2 font-semibold text-gray-600">Contact</th>
                                        <th class="px-3 py-2 font-semibold text-gray-600">Check-In</th>
                                        <th class="px-3 py-2 font-semibold text-gray-600">Expected Out</th>
                                        <th class="px-3 py-2 font-semibold text-gray-600">Purpose</th>
                                        <th class="px-3 py-2 font-semibold text-gray-600">Resident</th>
                                        <th class="px-3 py-2 font-semibold text-gray-600 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    @forelse($logs as $log)
                                        <tr>
                                            <td class="px-3 py-3">
                                                <div class="font-medium text-gray-800">{{ $log->visitor_name ?? '-' }}</div>
                                                <div class="text-xs text-gray-500">{{ $log->visitor_type ?? '-' }}</div>
                                            </td>
                                            <td class="px-3 py-3 text-gray-700 text-xs md:text-sm">{{ $log->phone ?? '-' }}</td>
                                            <td class="px-3 py-3 text-xs text-gray-700">{{ $log->check_in_at ?? '-' }}</td>
                                            <td class="px-3 py-3 text-xs text-gray-700">{{ $log->expected_out_at ?? '-' }}</td>
                                            <td class="px-3 py-3 text-xs text-gray-700">{{ $log->purpose ?? '-' }}</td>
                                            <td class="px-3 py-3 text-xs text-gray-700">
                                                @if($log->resident_unit || $log->resident_name)
                                                    {{ $log->resident_unit ?? '' }} @if($log->resident_name) ({{ $log->resident_name }}) @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="px-3 py-3 text-right">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $log->status_class }}">{{ $log->status_label }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-3 py-4 text-center text-xs text-gray-500">No visitors found for the selected filters.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-xl flex flex-col">
                        <div class="px-4 py-3 bg-gray-50 border-b flex items-center justify-between">
                            <div>
                                <h2 class="text-sm font-semibold text-gray-800">Recent Activity</h2>
                                <p class="text-xs text-gray-500">Latest check-ins and check-outs.</p>
                            </div>
                        </div>
                        <div class="flex-1 overflow-y-auto max-h-80">
                            <ul class="divide-y divide-gray-100">
                                @forelse($logs->take(10) as $log)
                                    <li class="px-4 py-3 flex items-start space-x-3">
                                        @php
                                            $dotClass = 'bg-gray-500';
                                            if ($log->status_label === 'Checked-In') $dotClass = 'bg-green-500';
                                            elseif ($log->status_label === 'Overstayed') $dotClass = 'bg-red-500';
                                        @endphp
                                        <div class="mt-1 h-2 w-2 rounded-full {{ $dotClass }}"></div>
                                        <div class="flex-1">
                                            <p class="text-xs text-gray-800"><span class="font-semibold">{{ $log->visitor_name ?? '-' }}</span> {{ strtolower($log->status_label ?? '') }}.</p>
                                            <p class="text-[11px] text-gray-500 mt-1">{{ $log->check_in_at ?? ($log->visitor_created_at ? \Carbon\Carbon::parse($log->visitor_created_at)->format('d M Y, H:i') : '') }}</p>
                                        </div>
                                    </li>
                                @empty
                                    <li class="px-4 py-3 text-center text-xs text-gray-500">No recent activity.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div id="panel-analytics" class="space-y-6 hidden">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="border border-gray-200 rounded-xl p-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Today</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $todayCount ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Total visitor check-ins</p>
                    </div>
                    <div class="border border-gray-200 rounded-xl p-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">This Week</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $weekCount ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Visitors this week</p>
                    </div>
                    <div class="border border-gray-200 rounded-xl p-4">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">This Month</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $monthCount ?? 0 }}</p>
                        <p class="text-xs text-gray-500 mt-1">Total visits</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 border border-gray-200 rounded-xl p-4 flex flex-col">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h2 class="text-sm font-semibold text-gray-800">Daily Check-Ins (Last 7 Days)</h2>
                                <p class="text-xs text-gray-500">Number of visitors created per day.</p>
                            </div>
                        </div>
                        <div class="flex-1 flex items-center justify-center">
                            <div class="w-full h-56 flex items-end space-x-3 border border-dashed border-blue-200 rounded-lg px-4 pb-4 bg-blue-50">
                                @php
                                    $maxDaily = max(1, collect($dailySeries ?? [])->max('count'));
                                @endphp
                                @forelse($dailySeries ?? [] as $point)
                                    @php
                                        $h = intval(($point['count'] / $maxDaily) * 160);
                                    @endphp
                                    <div class="flex-1 flex flex-col items-center">
                                        <div class="w-5 bg-blue-500 rounded-t" style="height: {{ $h }}px"></div>
                                        <span class="mt-1 text-[11px] text-gray-700 font-medium">{{ $point['count'] }}</span>
                                        <span class="text-[11px] text-gray-600">{{ $point['label'] }}</span>
                                    </div>
                                @empty
                                    <div class="w-full text-center text-xs text-gray-500">No data available.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-xl p-4 flex flex-col">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h2 class="text-sm font-semibold text-gray-800">Check-Ins by Range</h2>
                                <p class="text-xs text-gray-500">Compare daily, weekly, and monthly.</p>
                            </div>
                            <div class="inline-flex rounded-lg border border-gray-200 overflow-hidden text-xs">
                                <button type="button" class="checkin-range-btn px-2 py-1 bg-gray-800 text-white" data-range="daily">D</button>
                                <button type="button" class="checkin-range-btn px-2 py-1 text-gray-700" data-range="weekly">W</button>
                                <button type="button" class="checkin-range-btn px-2 py-1 text-gray-700" data-range="monthly">M</button>
                            </div>
                        </div>
                        <div class="flex-1 flex items-center justify-center">
                            <div class="w-full h-40 flex items-end space-x-3">
                                @php
                                    $maxWeekly = max(1, collect($weeklySeries ?? [])->max('count'));
                                    $maxMonthly = max(1, collect($monthlySeries ?? [])->max('count'));
                                @endphp
                                <div class="checkin-bar-group w-full flex items-end space-x-2" data-range-panel="daily">
                                    @php
                                        $maxForDaily = max(1, collect($dailySeries ?? [])->max('count'));
                                    @endphp
                                    @forelse($dailySeries ?? [] as $point)
                                        @php $h = intval(($point['count'] / $maxForDaily) * 120); @endphp
                                        <div class="flex-1 flex flex-col items-center">
                                            <div class="w-4 bg-blue-500 rounded-t" style="height: {{ $h }}px"></div>
                                            <span class="mt-1 text-[11px] text-gray-700 font-medium">{{ $point['count'] }}</span>
                                            <span class="text-[11px] text-gray-600">{{ $point['label'] }}</span>
                                        </div>
                                    @empty
                                        <div class="w-full text-center text-xs text-gray-500">No data.</div>
                                    @endforelse
                                </div>
                                <div class="checkin-bar-group w-full flex items-end space-x-2 hidden" data-range-panel="weekly">
                                    @forelse($weeklySeries ?? [] as $point)
                                        @php $h = intval(($point['count'] / $maxWeekly) * 120); @endphp
                                        <div class="flex-1 flex flex-col items-center">
                                            <div class="w-4 bg-emerald-500 rounded-t" style="height: {{ $h }}px"></div>
                                            <span class="mt-1 text-[11px] text-gray-700 font-medium">{{ $point['count'] }}</span>
                                            <span class="text-[11px] text-gray-600">{{ $point['label'] }}</span>
                                        </div>
                                    @empty
                                        <div class="w-full text-center text-xs text-gray-500">No data.</div>
                                    @endforelse
                                </div>
                                <div class="checkin-bar-group w-full flex items-end space-x-2 hidden" data-range-panel="monthly">
                                    @forelse($monthlySeries ?? [] as $point)
                                        @php $h = intval(($point['count'] / $maxMonthly) * 120); @endphp
                                        <div class="flex-1 flex flex-col items-center">
                                            <div class="w-4 bg-purple-500 rounded-t" style="height: {{ $h }}px"></div>
                                            <span class="mt-1 text-[11px] text-gray-700 font-medium">{{ $point['count'] }}</span>
                                            <span class="text-[11px] text-gray-600">{{ $point['label'] }}</span>
                                        </div>
                                    @empty
                                        <div class="w-full text-center text-xs text-gray-500">No data.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 space-y-1 text-xs text-gray-700">
                            @forelse($visitorTypeStats as $row)
                                <div class="flex justify-between"><span>{{ $row['type'] }}</span><span class="font-semibold">{{ $row['percent'] }}% ({{ $row['total'] }})</span></div>
                            @empty
                                <p class="text-xs text-gray-500">No visitor data available.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t pt-4 mt-2">
                    <p class="text-xs text-gray-500">Export visitor reports for auditing and compliance.</p>
                    <div class="flex space-x-2">
                        <a href="{{ route('guard.visitors.export.pdf', request()->query()) }}" class="px-3 py-2 rounded-lg border border-gray-300 text-xs font-medium text-gray-700 hover:bg-gray-50">Export PDF</a>
                        <a href="{{ route('guard.visitors.export.excel', request()->query()) }}" class="px-3 py-2 rounded-lg bg-emerald-600 text-xs font-medium text-white hover:bg-emerald-700">Export Excel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabLogs = document.getElementById('tab-logs');
        const tabAnalytics = document.getElementById('tab-analytics');
        const panelLogs = document.getElementById('panel-logs');
        const panelAnalytics = document.getElementById('panel-analytics');

        function activateTab(showAnalytics) {
            if (showAnalytics) {
                tabLogs.classList.remove('border-blue-600', 'text-blue-600');
                tabLogs.classList.add('border-transparent', 'text-gray-500');
                tabAnalytics.classList.remove('border-transparent', 'text-gray-500');
                tabAnalytics.classList.add('border-blue-600', 'text-blue-600');
                panelLogs.classList.add('hidden');
                panelAnalytics.classList.remove('hidden');
            } else {
                tabAnalytics.classList.remove('border-blue-600', 'text-blue-600');
                tabAnalytics.classList.add('border-transparent', 'text-gray-500');
                tabLogs.classList.remove('border-transparent', 'text-gray-500');
                tabLogs.classList.add('border-blue-600', 'text-blue-600');
                panelAnalytics.classList.add('hidden');
                panelLogs.classList.remove('hidden');
            }
        }

        if (tabLogs && tabAnalytics) {
            tabLogs.addEventListener('click', () => activateTab(false));
            tabAnalytics.addEventListener('click', () => activateTab(true));
        }

        const rangeButtons = document.querySelectorAll('.checkin-range-btn');
        const barGroups = document.querySelectorAll('.checkin-bar-group');

        function activateRange(range) {
            rangeButtons.forEach(btn => {
                const isActive = btn.dataset.range === range;
                btn.classList.toggle('bg-gray-800', isActive);
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('text-gray-700', !isActive);
            });

            barGroups.forEach(group => {
                group.classList.toggle('hidden', group.dataset.rangePanel !== range);
            });
        }

        rangeButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                activateRange(btn.dataset.range);
            });
        });
    });
</script>