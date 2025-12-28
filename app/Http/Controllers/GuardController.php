<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;

class GuardController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'Guard') {
            abort(403, 'Unauthorized access. Guard role required.');
        }

        $searchVisitor = $request->query('visitor');
        $dateFilter = $request->query('date');
        $residentFilter = $request->query('resident');

        $logsQuery = DB::table('visitors')
            ->leftJoin('residents', 'visitors.resident_id', '=', 'residents.resident_id')
            ->leftJoin('qrcodes', 'qrcodes.visitor_id', '=', 'visitors.visitor_id')
            ->select(
                'visitors.visitor_id',
                'visitors.name as visitor_name',
                'visitors.visitor_type',
                'visitors.visitor_code',
                'visitors.phone',
                'visitors.purpose',
                'visitors.created_at as visitor_created_at',
                'residents.name as resident_name',
                'residents.unit_no as resident_unit',
                'qrcodes.expires_at as qr_expires_at',
                'qrcodes.is_active as qr_is_active'
            );

        if ($searchVisitor) {
            $logsQuery->where(function ($q) use ($searchVisitor) {
                $q->where('visitors.name', 'like', "%{$searchVisitor}%")
                    ->orWhere('visitors.phone', 'like', "%{$searchVisitor}%")
                    ->orWhere('visitors.visitor_code', 'like', "%{$searchVisitor}%");
            });
        }

        if ($dateFilter) {
            $logsQuery->whereDate('visitors.created_at', $dateFilter);
        }

        if ($residentFilter) {
            $logsQuery->where(function ($q) use ($residentFilter) {
                $q->where('residents.name', 'like', "%{$residentFilter}%")
                    ->orWhere('residents.unit_no', 'like', "%{$residentFilter}%");
            });
        }

        $logs = $logsQuery
            ->orderByDesc('visitors.created_at')
            ->limit(50)
            ->get();

        $now = Carbon::now();

        $logs = $logs->map(function ($log) use ($now) {
            $parking = DB::table('parking')
                ->join('parkinglot', 'parking.parkinglot_id', '=', 'parkinglot.id')
                ->where('parking.visitor_id', $log->visitor_id)
                ->orderByDesc('parking.start_date')
                ->select('parking.start_date', 'parking.end_date', 'parkinglot.location')
                ->first();

            $statusLabel = 'No Parking';
            $statusClass = 'bg-gray-100 text-gray-700';
            $checkInAt = null;
            $expectedOut = null;

            if ($parking) {
                $checkInAt = Carbon::parse($parking->start_date)->format('d M Y, H:i');
                $expectedOut = $log->qr_expires_at ? Carbon::parse($log->qr_expires_at)->format('d M Y, H:i') : null;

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
                }
            }

            $log->status_label = $statusLabel;
            $log->status_class = $statusClass;
            $log->check_in_at = $checkInAt;
            $log->expected_out_at = $expectedOut;

            return $log;
        });

        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $todayCount = DB::table('visitors')->whereDate('created_at', $today)->count();
        $weekCount = DB::table('visitors')
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->count();
        $monthCount = DB::table('visitors')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $typeRows = DB::table('visitors')
            ->select('visitor_type', DB::raw('count(*) as total'))
            ->groupBy('visitor_type')
            ->get();

        $totalTypes = max(1, $typeRows->sum('total'));
        $visitorTypeStats = $typeRows->map(function ($row) use ($totalTypes) {
            return [
                'type' => $row->visitor_type ?: 'Unknown',
                'total' => $row->total,
                'percent' => round(($row->total / $totalTypes) * 100),
            ];
        });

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

        return view('guard.dashboard', [
            'user' => $user,
            'logs' => $logs,
            'todayCount' => $todayCount,
            'weekCount' => $weekCount,
            'monthCount' => $monthCount,
            'visitorTypeStats' => $visitorTypeStats,
            'dailySeries' => $dailySeries,
            'weeklySeries' => $weeklySeries,
            'monthlySeries' => $monthlySeries,
            'searchVisitor' => $searchVisitor,
            'dateFilter' => $dateFilter,
            'residentFilter' => $residentFilter,
        ]);
    }

    public function visitors(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'Guard') {
            abort(403, 'Unauthorized access. Guard role required.');
        }

        $searchVisitor = $request->query('visitor');
        $dateFilter = $request->query('date');
        $residentFilter = $request->query('resident');

        $logs = $this->buildVisitorLogsQuery($searchVisitor, $dateFilter, $residentFilter)
            ->orderByDesc('visitors.created_at')
            ->paginate(25)
            ->withQueryString();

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

        return view('guard.visitor', [
            'user' => $user,
            'logs' => $logs,
            'searchVisitor' => $searchVisitor,
            'dateFilter' => $dateFilter,
            'residentFilter' => $residentFilter,
        ]);
    }

    public function facilities(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'Guard') {
            abort(403, 'Unauthorized access. Guard role required.');
        }

        $facilities = DB::table('facilities')
            ->leftJoin('access_rules', 'facilities.rule_id', '=', 'access_rules.rule_id')
            ->select(
                'facilities.*',
                'access_rules.start_hour',
                'access_rules.end_hour',
                'access_rules.description as rule_description'
            )
            ->orderBy('facilities.created_at', 'desc')
            ->get();

        $templates = DB::table('access_rules')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('guard.facility', [
            'user' => $user,
            'facilities' => $facilities,
            'templates' => $templates,
        ]);
    }

    public function setFacilityHoursFromTemplate(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'Guard') {
            abort(403, 'Unauthorized access. Guard role required.');
        }

        $validated = $request->validate([
            'facility_id' => 'required|integer|exists:facilities,facility_id',
            'rule_id' => 'required|integer|exists:access_rules,rule_id',
        ]);

        DB::table('facilities')
            ->where('facility_id', $validated['facility_id'])
            ->update([
                'rule_id' => $validated['rule_id'],
                'updated_at' => now(),
            ]);

        return redirect()->route('guard.facilities.index')->with('success', 'Operation time updated using selected template.');
    }

    private function buildVisitorLogsQuery(?string $searchVisitor, ?string $dateFilter, ?string $residentFilter)
    {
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
            );

        if ($searchVisitor) {
            $query->where(function ($q) use ($searchVisitor) {
                $q->where('visitors.name', 'like', "%{$searchVisitor}%")
                    ->orWhere('visitors.phone', 'like', "%{$searchVisitor}%")
                    ->orWhere('visitors.visitor_code', 'like', "%{$searchVisitor}%");
            });
        }

        if ($dateFilter) {
            $query->whereDate('visitors.created_at', $dateFilter);
        }

        if ($residentFilter) {
            $query->where(function ($q) use ($residentFilter) {
                $q->where('residents.name', 'like', "%{$residentFilter}%")
                    ->orWhere('residents.unit_no', 'like', "%{$residentFilter}%");
            });
        }

        return $query;
    }

    public function exportVisitorLogsCsv(Request $request)
    {
        $searchVisitor = $request->query('visitor');
        $dateFilter = $request->query('date');
        $residentFilter = $request->query('resident');

        $logs = $this->buildVisitorLogsQuery($searchVisitor, $dateFilter, $residentFilter)
            ->orderByDesc('visitors.created_at')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="visitor_logs.csv"',
        ];

        $callback = function () use ($logs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Visitor', 'Type', 'Code', 'Phone', 'Purpose', 'Resident', 'Unit', 'Created At']);
            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->visitor_name,
                    $log->visitor_type,
                    $log->visitor_code,
                    $log->phone,
                    $log->purpose,
                    $log->resident_name,
                    $log->resident_unit,
                    $log->visitor_created_at,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportVisitorLogsExcel(Request $request)
    {
        return $this->exportVisitorLogsCsv($request);
    }

    public function exportVisitorLogsPdf(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'Guard') {
            abort(403, 'Unauthorized access. Guard role required.');
        }

        $searchVisitor = $request->query('visitor');
        $dateFilter = $request->query('date');
        $residentFilter = $request->query('resident');

        $logs = $this->buildVisitorLogsQuery($searchVisitor, $dateFilter, $residentFilter)
            ->orderByDesc('visitors.created_at')
            ->limit(100)
            ->get();

        $now = Carbon::now();

        $logs = $logs->map(function ($log) use ($now) {
            $parking = DB::table('parking')
                ->join('parkinglot', 'parking.parkinglot_id', '=', 'parkinglot.id')
                ->where('parking.visitor_id', $log->visitor_id)
                ->orderByDesc('parking.start_date')
                ->select('parking.start_date', 'parking.end_date', 'parkinglot.location')
                ->first();

            $statusLabel = 'No Parking';
            $checkInAt = null;
            $expectedOut = null;

            if ($parking) {
                $checkInAt = Carbon::parse($parking->start_date)->format('d M Y, H:i');
                $expectedOut = $log->qr_expires_at ? Carbon::parse($log->qr_expires_at)->format('d M Y, H:i') : null;

                if ($parking->end_date === null) {
                    if ($log->qr_expires_at && $now->greaterThan(Carbon::parse($log->qr_expires_at))) {
                        $statusLabel = 'Overstayed';
                    } else {
                        $statusLabel = 'Checked-In';
                    }
                } else {
                    $statusLabel = 'Checked-Out';
                }
            }

            $log->status_label = $statusLabel;
            $log->check_in_at = $checkInAt;
            $log->expected_out_at = $expectedOut;

            return $log;
        });

        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $todayCount = DB::table('visitors')->whereDate('created_at', $today)->count();
        $weekCount = DB::table('visitors')
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->count();
        $monthCount = DB::table('visitors')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $typeRows = DB::table('visitors')
            ->select('visitor_type', DB::raw('count(*) as total'))
            ->groupBy('visitor_type')
            ->get();

        $totalTypes = max(1, $typeRows->sum('total'));
        $visitorTypeStats = $typeRows->map(function ($row) use ($totalTypes) {
            return [
                'type' => $row->visitor_type ?: 'Unknown',
                'total' => $row->total,
                'percent' => round(($row->total / $totalTypes) * 100),
            ];
        });

        $dailySeries = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $dailySeries[] = [
                'label' => $day->format('d M'),
                'count' => DB::table('visitors')->whereDate('created_at', $day)->count(),
            ];
        }

        $weeklySeries = [];
        for ($i = 3; $i >= 0; $i--) {
            $weekStart = Carbon::now()->startOfWeek()->subWeeks($i);
            $weekEnd = (clone $weekStart)->endOfWeek();
            $weeklySeries[] = [
                'label' => $weekStart->format('d M') . ' - ' . $weekEnd->format('d M'),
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
                'label' => $monthStart->format('M Y'),
                'count' => DB::table('visitors')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->count(),
            ];
        }

        $data = [
            'user' => $user,
            'generatedAt' => $now,
            'logs' => $logs,
            'todayCount' => $todayCount,
            'weekCount' => $weekCount,
            'monthCount' => $monthCount,
            'visitorTypeStats' => $visitorTypeStats,
            'dailySeries' => $dailySeries,
            'weeklySeries' => $weeklySeries,
            'monthlySeries' => $monthlySeries,
            'searchVisitor' => $searchVisitor,
            'dateFilter' => $dateFilter,
            'residentFilter' => $residentFilter,
        ];

        $pdf = Pdf::loadView('guard.reports.visitor-pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->download('visitor-report.pdf');
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = DB::table('guards')
            ->leftJoin('users', 'users.id', '=', 'guards.user_id')
            ->select('guards.guard_id', 'guards.user_id', 'guards.id_num', 'guards.name', 'guards.shift', 'users.email')
            ->orderBy('guards.created_at', 'desc');

        if ($search = $request->query('q')) {
            $query->where(function($q) use ($search) {
                $q->where('guards.name', 'like', "%{$search}%")
                  ->orWhere('guards.id_num', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        $guards = $query->paginate(10);

        return view('admin.guard', compact('guards'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'id_num' => 'required|numeric',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|min:7',
            'shift' => 'required|in:morning,evening,night',
        ]);

        DB::transaction(function () use ($validated) {
            $tempPassword = Str::random(10);
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($tempPassword),
                'role' => 'Guard',
            ]);

            DB::table('guards')->insert([
                'user_id' => $user->id,
                'id_num' => $validated['id_num'],
                'name' => $validated['name'],
                'shift' => $validated['shift'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            session()->flash('success', 'Guard registered successfully! Temporary password: ' . $tempPassword);
        });

        return redirect()->route('admin.guards.create');
    }

    public function update(Request $request, $guardId)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'id_num' => 'required|numeric',
            'email' => 'required|email',
        ]);

        $guard = DB::table('guards')->where('guard_id', $guardId)->first();
        if (!$guard) {
            return back()->with('error', 'Guard not found.');
        }

        // Ensure email uniqueness excluding current user
        $emailExists = DB::table('users')->where('email', $validated['email'])->where('id', '!=', $guard->user_id)->exists();
        if ($emailExists) {
            return back()->with('error', 'Email already in use by another user.');
        }

        DB::transaction(function () use ($validated, $guardId, $guard) {
            DB::table('guards')->where('guard_id', $guardId)->update([
                'name' => $validated['name'],
                'id_num' => $validated['id_num'],
                'updated_at' => now(),
            ]);
            DB::table('users')->where('id', $guard->user_id)->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Guard updated successfully.');
    }

    public function updateShift(Request $request, $guardId)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'shift' => 'required|in:morning,evening,night',
        ]);

        DB::table('guards')->where('guard_id', $guardId)->update([
            'shift' => $validated['shift'],
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Shift updated successfully.');
    }

    public function destroy($guardId)
    {
        $this->authorizeAdmin();

        $guard = DB::table('guards')->where('guard_id', $guardId)->first();
        if (!$guard) {
            return back()->with('error', 'Guard not found.');
        }

        DB::transaction(function () use ($guardId, $guard) {
            DB::table('guards')->where('guard_id', $guardId)->delete();
            // Optionally delete the user account as well; comment out if undesired
            // DB::table('users')->where('id', $guard->user_id)->delete();
        });

        return back()->with('success', 'Guard deleted successfully.');
    }

    public function verifyVisitorCode(Request $request)
    {
        $request->validate([
            'visitor_code' => 'required|string'
        ]);

        $code = $request->input('visitor_code');
        $visitor = \App\Models\Visitor::with('qrcode')->where('visitor_code', $code)->first();

        if (!$visitor) {
            return response()->json(['valid' => false, 'message' => 'Visitor not found'], 404);
        }

        // Check if QR code exists and if it has expired
        $isActive = false;
        if ($visitor->qrcode) {
            $now = \Carbon\Carbon::now();
            $expiresAt = $visitor->qrcode->expires_at ? \Carbon\Carbon::parse($visitor->qrcode->expires_at) : null;
            
            // If expired, update is_active to false
            if ($expiresAt && $now->greaterThan($expiresAt) && $visitor->qrcode->is_active) {
                $visitor->qrcode->update(['is_active' => false]);
                $visitor->load('qrcode'); // Reload to get updated data
            }
            
            // Effective active status considers expiry
            $isActive = $visitor->qrcode->is_active && (!$expiresAt || !$now->greaterThan($expiresAt));
        }

        return response()->json([
            'valid' => true,
            'is_active' => $isActive,
            'visitor' => [
                'visitor_id' => $visitor->visitor_id,
                'name' => $visitor->name,
                'visitor_type' => $visitor->visitor_type,
                'visitor_code' => $visitor->visitor_code,
                'phone' => $visitor->phone,
                'vehicle_type' => $visitor->vehicle_type,
                'vehicle_no' => $visitor->vehicle_no,
                'purpose' => $visitor->purpose,
            ],
            'qrcode' => $visitor->qrcode ? [
                'issued_at' => optional($visitor->qrcode->issued_at)->toDateTimeString(),
                'expires_at' => optional($visitor->qrcode->expires_at)->toDateTimeString(),
                'is_active' => $isActive,
            ] : null,
        ]);
    }

    private function authorizeAdmin(): void
    {
        $user = auth()->user();
        if (!$user || strtolower($user->role) !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }
}
