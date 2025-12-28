<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = Auth::user();

        // Check if user has admin role
        if (!$user || strtolower($user->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized access. Admin role required.');
        }

        $range = $request->query('range', 'daily'); // daily, weekly, monthly

        $now = Carbon::now();
        switch ($range) {
            case 'weekly':
                $start = (clone $now)->startOfWeek();
                $end = (clone $now)->endOfWeek();
                break;
            case 'monthly':
                $start = (clone $now)->startOfMonth();
                $end = (clone $now)->endOfMonth();
                break;
            case 'daily':
            default:
                $start = (clone $now)->startOfDay();
                $end = (clone $now)->endOfDay();
                $range = 'daily';
                break;
        }

        // QR codes issued in range
        $qrIssued = DB::table('qrcodes')
            ->whereBetween('issued_at', [$start, $end])
            ->count();

        // Visitors with parking checked-in (start_date in range, no end_date)
        $checkedIn = DB::table('parking')
            ->whereNull('end_date')
            ->whereBetween('start_date', [$start, $end])
            ->count();

        // Visitors checked-out (end_date in range)
        $checkedOut = DB::table('parking')
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [$start, $end])
            ->count();

        // Visitor totals by type for this range
        $visitorTypeStats = DB::table('visitors')
            ->select('visitor_type', DB::raw('count(*) as total'))
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('visitor_type')
            ->get()
            ->map(function ($row) {
                return [
                    'type' => $row->visitor_type ?: 'Unknown',
                    'total' => $row->total,
                ];
            });

        return view('admin.dashboard', [
            'user' => $user,
            'range' => $range,
            'qrIssued' => $qrIssued,
            'checkedIn' => $checkedIn,
            'checkedOut' => $checkedOut,
            'visitorTypeStats' => $visitorTypeStats,
            'rangeStart' => $start,
            'rangeEnd' => $end,
        ]);
    }

    public function dashboardReport(Request $request)
    {
        $user = Auth::user();
        if (!$user || strtolower($user->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized access. Admin role required.');
        }

        $range = $request->query('range', 'daily');
        $now = Carbon::now();
        switch ($range) {
            case 'weekly':
                $start = (clone $now)->startOfWeek();
                $end = (clone $now)->endOfWeek();
                break;
            case 'monthly':
                $start = (clone $now)->startOfMonth();
                $end = (clone $now)->endOfMonth();
                break;
            case 'daily':
            default:
                $start = (clone $now)->startOfDay();
                $end = (clone $now)->endOfDay();
                $range = 'daily';
                break;
        }

        $qrIssued = DB::table('qrcodes')
            ->whereBetween('issued_at', [$start, $end])
            ->count();

        $checkedIn = DB::table('parking')
            ->whereNull('end_date')
            ->whereBetween('start_date', [$start, $end])
            ->count();

        $checkedOut = DB::table('parking')
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [$start, $end])
            ->count();

        $visitorTypeStats = DB::table('visitors')
            ->select('visitor_type', DB::raw('count(*) as total'))
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('visitor_type')
            ->get()
            ->map(function ($row) {
                return [
                    'type' => $row->visitor_type ?: 'Unknown',
                    'total' => $row->total,
                ];
            });

        $pdf = Pdf::loadView('admin.reports.dashboard-pdf', [
            'user' => $user,
            'generatedAt' => $now,
            'range' => $range,
            'qrIssued' => $qrIssued,
            'checkedIn' => $checkedIn,
            'checkedOut' => $checkedOut,
            'visitorTypeStats' => $visitorTypeStats,
            'rangeStart' => $start,
            'rangeEnd' => $end,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('admin-analytics-report.pdf');
    }

    public function visitors(Request $request)
    {
        $user = Auth::user();
        if (!$user || strtolower($user->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized access. Admin role required.');
        }

        $range = $request->query('range', 'daily');
        $sort = $request->query('sort', 'created_at');
        $dir = $request->query('dir', 'desc') === 'asc' ? 'asc' : 'desc';

        $now = Carbon::now();
        $customStart = null;
        $customEnd = null;

        if ($range === 'custom') {
            $startInput = $request->query('start');
            $endInput = $request->query('end');

            if ($startInput && $endInput) {
                try {
                    $start = Carbon::createFromFormat('Y-m-d', $startInput)->startOfDay();
                    $end = Carbon::createFromFormat('Y-m-d', $endInput)->endOfDay();
                    $customStart = $start;
                    $customEnd = $end;
                } catch (\Exception $e) {
                    $range = 'daily';
                }
            } else {
                $range = 'daily';
            }
        }

        if ($range !== 'custom') {
            switch ($range) {
                case 'weekly':
                    $start = (clone $now)->startOfWeek();
                    $end = (clone $now)->endOfWeek();
                    break;
                case 'monthly':
                    $start = (clone $now)->startOfMonth();
                    $end = (clone $now)->endOfMonth();
                    break;
                case 'daily':
                default:
                    $start = (clone $now)->startOfDay();
                    $end = (clone $now)->endOfDay();
                    $range = 'daily';
                    break;
            }
        }

        $validSorts = [
            'name' => 'visitors.name',
            'visitor_type' => 'visitors.visitor_type',
            'visitor_code' => 'visitors.visitor_code',
            'resident' => 'residents.name',
            'unit' => 'residents.unit_no',
            'created_at' => 'visitors.created_at',
        ];
        $orderColumn = $validSorts[$sort] ?? 'visitors.created_at';

        $query = DB::table('visitors')
            ->leftJoin('residents', 'visitors.resident_id', '=', 'residents.resident_id')
            ->leftJoin('qrcodes', 'qrcodes.visitor_id', '=', 'visitors.visitor_id')
            ->select(
                'visitors.visitor_id',
                'visitors.name as visitor_name',
                'visitors.visitor_type',
                'visitors.visitor_code',
                'visitors.vehicle_type',
                'visitors.vehicle_no',
                'visitors.phone',
                'visitors.purpose',
                'visitors.created_at as visitor_created_at',
                'residents.name as resident_name',
                'residents.unit_no as resident_unit',
                'qrcodes.expires_at as qr_expires_at',
                'qrcodes.is_active as qr_is_active'
            )
            ->whereBetween('visitors.created_at', [$start, $end])
            ->orderBy($orderColumn, $dir);

        $logs = $query->paginate(25)->withQueryString();

        $now = Carbon::now();

        $logs->getCollection()->transform(function ($log) use ($now) {
            $parking = DB::table('parking')
                ->join('parkinglot', 'parking.parkinglot_id', '=', 'parkinglot.id')
                ->where('parking.visitor_id', $log->visitor_id)
                ->orderByDesc('parking.start_date')
                ->select('parking.start_date', 'parking.end_date', 'parkinglot.location', 'parkinglot.lot_no')
                ->first();

            $statusLabel = 'No Parking';
            $statusClass = 'bg-gray-100 text-gray-700';
            $checkInAt = null;
            $checkoutAt = null;
            $parkingLocation = null;
            $parkingLotNo = null;

            if ($parking) {
                $checkInAt = Carbon::parse($parking->start_date)->format('d M Y, H:i');
                $parkingLocation = $parking->location;
                $parkingLotNo = $parking->lot_no;

                if ($parking->end_date === null) {
                    if ($log->qr_expires_at && $now->greaterThan(Carbon::parse($log->qr_expires_at))) {
                        $statusLabel = 'Overstayed';
                        $statusClass = 'bg-red-100 text-red-700';
                    } else {
                        $statusLabel = 'Checked-In';
                        $statusClass = 'bg-green-100 text-green-800';
                    }
                } else {
                    $statusLabel = 'Checked-Out';
                    $statusClass = 'bg-gray-100 text-gray-700';
                    $checkoutAt = Carbon::parse($parking->end_date)->format('d M Y, H:i');
                }
            }

            $log->status_label = $statusLabel;
            $log->status_class = $statusClass;
            $log->check_in_at = $checkInAt;
            $log->checkout_at = $checkoutAt;
            $log->parking_location = $parkingLocation;
            $log->parking_lot_no = $parkingLotNo;

            return $log;
        });

        // Build simple series for bar chart
        $dailySeries = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $dailySeries[] = [
                'label' => $day->format('D'),
                'count' => DB::table('visitors')->whereDate('created_at', $day)->count(),
            ];
        }

        $weeklySeries = [];
        for ($i = 3; $i >= 0; $i--) {
            $weekStart = Carbon::now()->startOfWeek()->subWeeks($i);
            $weekEnd = (clone $weekStart)->endOfWeek();
            $weeklySeries[] = [
                'label' => 'W' . $weekStart->format('W'),
                'count' => DB::table('visitors')
                    ->whereBetween('created_at', [$weekStart, $weekEnd])
                    ->count(),
            ];
        }

        $monthlySeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = Carbon::now()->startOfMonth()->subMonths($i);
            $monthEnd = (clone $monthStart)->endOfMonth();
            $monthlySeries[] = [
                'label' => $monthStart->format('M'),
                'count' => DB::table('visitors')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->count(),
            ];
        }

        return view('admin.visitorList', [
            'user' => $user,
            'range' => $range,
            'logs' => $logs,
            'dailySeries' => $dailySeries,
            'weeklySeries' => $weeklySeries,
            'monthlySeries' => $monthlySeries,
            'sort' => $sort,
            'dir' => $dir,
            'rangeStart' => $start,
            'rangeEnd' => $end,
            'customStart' => $customStart,
            'customEnd' => $customEnd,
        ]);
    }

    public function visitorReport(Request $request)
    {
        $user = Auth::user();
        if (!$user || strtolower($user->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized access. Admin role required.');
        }

        $range = $request->query('range', 'daily');
        $now = Carbon::now();
        $customStart = null;
        $customEnd = null;

        if ($range === 'custom') {
            $startInput = $request->query('start');
            $endInput = $request->query('end');

            if ($startInput && $endInput) {
                try {
                    $start = Carbon::createFromFormat('Y-m-d', $startInput)->startOfDay();
                    $end = Carbon::createFromFormat('Y-m-d', $endInput)->endOfDay();
                    $customStart = $start;
                    $customEnd = $end;
                } catch (\Exception $e) {
                    $range = 'daily';
                }
            } else {
                $range = 'daily';
            }
        }

        if ($range !== 'custom') {
            switch ($range) {
                case 'weekly':
                    $start = (clone $now)->startOfWeek();
                    $end = (clone $now)->endOfWeek();
                    break;
                case 'monthly':
                    $start = (clone $now)->startOfMonth();
                    $end = (clone $now)->endOfMonth();
                    break;
                case 'daily':
                default:
                    $start = (clone $now)->startOfDay();
                    $end = (clone $now)->endOfDay();
                    $range = 'daily';
                    break;
            }
        }

        $logs = DB::table('visitors')
            ->leftJoin('residents', 'visitors.resident_id', '=', 'residents.resident_id')
            ->leftJoin('qrcodes', 'qrcodes.visitor_id', '=', 'visitors.visitor_id')
            ->select(
                'visitors.visitor_id',
                'visitors.name as visitor_name',
                'visitors.visitor_type',
                'visitors.visitor_code',
                'visitors.vehicle_type',
                'visitors.vehicle_no',
                'visitors.phone',
                'visitors.purpose',
                'visitors.created_at as visitor_created_at',
                'residents.name as resident_name',
                'residents.unit_no as resident_unit',
                'qrcodes.expires_at as qr_expires_at',
                'qrcodes.is_active as qr_is_active'
            )
            ->whereBetween('visitors.created_at', [$start, $end])
            ->orderBy('visitors.created_at', 'desc')
            ->get();

        $logs = $logs->map(function ($log) use ($now) {
            $parking = DB::table('parking')
                ->join('parkinglot', 'parking.parkinglot_id', '=', 'parkinglot.id')
                ->where('parking.visitor_id', $log->visitor_id)
                ->orderByDesc('parking.start_date')
                ->select('parking.start_date', 'parking.end_date', 'parkinglot.location', 'parkinglot.lot_no')
                ->first();

            $statusLabel = 'No Parking';
            $checkInAt = null;
            $checkoutAt = null;
            $parkingLocation = null;
            $parkingLotNo = null;

            if ($parking) {
                $checkInAt = Carbon::parse($parking->start_date)->format('d M Y, H:i');
                $parkingLocation = $parking->location;
                $parkingLotNo = $parking->lot_no;

                if ($parking->end_date === null) {
                    if ($log->qr_expires_at && $now->greaterThan(Carbon::parse($log->qr_expires_at))) {
                        $statusLabel = 'Overstayed';
                    } else {
                        $statusLabel = 'Checked-In';
                    }
                } else {
                    $statusLabel = 'Checked-Out';
                    $checkoutAt = Carbon::parse($parking->end_date)->format('d M Y, H:i');
                }
            }

            $log->status_label = $statusLabel;
            $log->check_in_at = $checkInAt;
            $log->checkout_at = $checkoutAt;
            $log->parking_location = $parkingLocation;
            $log->parking_lot_no = $parkingLotNo;

            return $log;
        });

        $pdf = Pdf::loadView('admin.reports.visitor-list-pdf', [
            'user' => $user,
            'generatedAt' => $now,
            'range' => $range,
            'logs' => $logs,
            'rangeStart' => $start,
            'rangeEnd' => $end,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('admin-visitor-report.pdf');
    }
}
