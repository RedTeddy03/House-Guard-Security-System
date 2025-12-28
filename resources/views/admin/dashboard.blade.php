@include('admin.layouts.header')

<!-- Main Content -->
<main class="min-h-screen bg-gray-50 text-gray-900">
    <div class="max-w-5xl mx-auto p-6 space-y-6">
        <div class="bg-white rounded-xl shadow-md p-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Admin Dasboard</h1>
                <p class="text-gray-600 mt-1 text-sm">QR issued vs visitor check-in / check-out overview.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Time Range</p>
                    <p class="text-sm text-gray-700">
                        @if($range === 'daily')
                            Today ({{ $rangeStart->format('d M Y') }})
                        @elseif($range === 'weekly')
                            This Week ({{ $rangeStart->format('d M Y') }} - {{ $rangeEnd->format('d M Y') }})
                        @else
                            This Month ({{ $rangeStart->format('d M Y') }} - {{ $rangeEnd->format('d M Y') }})
                        @endif
                    </p>
                </div>
                <div class="inline-flex rounded-lg border border-gray-200 overflow-hidden text-xs">
                    @php $currentRange = $range ?? 'daily'; @endphp
                    <a href="{{ route('admin.dashboard', ['range' => 'daily']) }}" class="px-3 py-1.5 {{ $currentRange === 'daily' ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">Daily</a>
                    <a href="{{ route('admin.dashboard', ['range' => 'weekly']) }}" class="px-3 py-1.5 border-l border-gray-200 {{ $currentRange === 'weekly' ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">Weekly</a>
                    <a href="{{ route('admin.dashboard', ['range' => 'monthly']) }}" class="px-3 py-1.5 border-l border-gray-200 {{ $currentRange === 'monthly' ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">Monthly</a>
                </div>
            </div>

            @php
                $qr = $qrIssued ?? 0;
                $in = $checkedIn ?? 0;
                $out = $checkedOut ?? 0;
                $max = max(1, $qr, $in, $out);
                $barHeight = function ($value) use ($max) {
                    return intval(($value / $max) * 160);
                };
            @endphp

            <div class="border border-gray-200 rounded-xl p-4 flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800">QR vs Visitor Check-In / Check-Out</h2>
                        <p class="text-xs text-gray-500">Comparison for the selected time range.</p>
                    </div>
                </div>

                <div class="flex-1 flex items-end justify-center h-64">
                    <div class="w-full max-w-md flex items-end justify-around space-x-4">
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-10 rounded-t bg-blue-500" style="height: {{ $barHeight($qr) }}px"></div>
                            <span class="mt-2 text-sm font-semibold text-gray-800">{{ $qr }}</span>
                            <span class="text-xs text-gray-600 mt-1">QR Issued</span>
                        </div>
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-10 rounded-t bg-amber-400" style="height: {{ $barHeight($in) }}px"></div>
                            <span class="mt-2 text-sm font-semibold text-gray-800">{{ $in }}</span>
                            <span class="text-xs text-gray-600 mt-1">Checked-In</span>
                        </div>
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-10 rounded-t bg-emerald-500" style="height: {{ $barHeight($out) }}px"></div>
                            <span class="mt-2 text-sm font-semibold text-gray-800">{{ $out }}</span>
                            <span class="text-xs text-gray-600 mt-1">Checked-Out</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t pt-4 mt-2">
                <p class="text-xs text-gray-500">Download this summary as a PDF report for audits and record keeping.</p>
                <a href="{{ route('admin.dashboard.report.pdf', ['range' => $currentRange]) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-red-600 text-xs font-semibold text-white hover:bg-red-700">
                    Download PDF Report
                </a>
            </div>
        </div>
    </div>
</main>