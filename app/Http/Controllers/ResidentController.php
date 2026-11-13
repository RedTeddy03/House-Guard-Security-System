<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Visitor;
use App\Models\QrCode;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeGenerator;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\TemporaryPasswordMail;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAccess();

        // Subquery: rental history per resident (tenant or past_tenant) used for rental start/end dates
        $latestTenantHistory = DB::table('resident_history as rh')
            ->select(
                'rh.resident_id',
                DB::raw('MIN(rh.start_date) as earliest_start_date'),
                DB::raw('MAX(rh.end_date) as latest_end_date')
            )
            ->whereIn('rh.status', ['tenant', 'past_tenant'])
            ->groupBy('rh.resident_id');

        $query = DB::table('residents')
            ->leftJoin('users', 'users.id', '=', 'residents.user_id')
            ->leftJoin('units', 'units.unit_number', '=', 'residents.unit_no')
            // Join owner resident (same unit_no, resident_type = owner) to show owner details for tenants
            ->leftJoin('residents as owner_residents', function ($join) {
                $join->on('owner_residents.unit_no', '=', 'residents.unit_no')
                     ->where('owner_residents.resident_type', '=', 'owner');
            })
            ->leftJoin('users as owner_users', 'owner_users.id', '=', 'owner_residents.user_id')
            ->leftJoinSub($latestTenantHistory, 'tenant_history', function ($join) {
                $join->on('tenant_history.resident_id', '=', 'residents.resident_id');
            })
            ->select(
                'residents.*',
                'users.email',
                'owner_residents.name as owner_name',
                'owner_residents.phone as owner_phone',
                'owner_residents.unit_no as owner_unit_no',
                'owner_users.email as owner_email',
                'units.id as unit_id',
                // rental period for this resident (if any history exists)
                'tenant_history.earliest_start_date as start_date',
                'tenant_history.latest_end_date as end_date'
            );

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('residents.name', 'like', "%{$search}%")
                  ->orWhere('residents.unit_no', 'like', "%{$search}%")
                  ->orWhere('residents.phone', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        $type = $request->query('type', 'owner');
        if (!in_array($type, ['owner', 'tenant', 'past_tenant'], true)) {
            $type = 'owner';
        }

        $query->where('residents.resident_type', $type);

        $residents = $query->orderBy('residents.created_at', 'desc')->paginate(10);

        return view('admin.listResident', [
            'residents' => $residents,
            'type' => $type,
        ]);
    }

    public function dashboard()
    {
        $user = auth()->user();
        if (!$user || $user->role !== 'Resident') {
            abort(403, 'Unauthorized access. Resident role required.');
        }
        // Fetch unit_no from residents table
        $resident = \DB::table('residents')->where('user_id', $user->id)->first();
        $unit_no = $resident ? $resident->unit_no : null;

        // Simple placeholder for notifications count (no notifications table yet)
        $notificationsCount = 0;

        // If we have a resident record, compute visitor and booking-related counts
        $visitorsLeftToday = 0;
        $activeBookings = 0;
        if ($resident) {
            $today = Carbon::today();

            // Count visitors for this resident whose QR is still active (today)
            $visitorsLeftToday = DB::table('visitors')
                ->join('qrcodes', 'visitors.visitor_id', '=', 'qrcodes.visitor_id')
                ->where('visitors.resident_id', $resident->resident_id)
                ->where('qrcodes.is_active', true)
                ->whereDate('qrcodes.issued_at', $today)
                ->count();

            // Count facility access entries for this resident's visitors today
            $activeBookings = DB::table('visitor_facility_access')
                ->join('visitors', 'visitor_facility_access.visitor_id', '=', 'visitors.visitor_id')
                ->where('visitors.resident_id', $resident->resident_id)
                ->whereDate('visitor_facility_access.access_time', $today)
                ->count();
        }

        return view('resident.dashboard', [
            'user' => $user,
            'unit_no' => $unit_no,
            'notificationsCount' => $notificationsCount,
            'visitorsLeftToday' => $visitorsLeftToday,
            'activeBookings' => $activeBookings,
        ]);
    }

    public function facilities()
    {
        $user = auth()->user();
        if (!$user || $user->role !== 'Resident') {
            abort(403, 'Unauthorized access. Resident role required.');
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

        return view('resident.facilities', [
            'user' => $user,
            'facilities' => $facilities,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'resident_name' => 'required|string|max:100',
            'tower' => 'required|string|in:A,B,C',
            'level' => 'required|integer|min:4|max:40',
            'house_no' => 'required|integer|min:1|max:12',
            'resident_type' => 'required|in:owner,tenant,past_tenant',
            'phone' => 'nullable|string|max:20',
            'email' => 'required|email|unique:users,email',
            'vehicle_type' => 'nullable|string|max:30',
            'vehicle_no_plate' => 'nullable|string|max:20',
        ]);

        $unitNo = sprintf('%s-%02d-%02d', $validated['tower'], $validated['level'], $validated['house_no']);

        $generatedPassword = Str::random(10);

        return DB::transaction(function () use ($validated, $generatedPassword, $unitNo) {
            $user = User::create([
                'name' => $validated['resident_name'],
                'email' => $validated['email'],
                'password' => Hash::make($generatedPassword),
                'role' => 'Resident',
                'must_change_password' => true,
            ]);

            // Send custom email with temporary password
            try {
                Mail::to($validated['email'])->send(new TemporaryPasswordMail($user, $generatedPassword));
            } catch (\Throwable $e) {
                \Log::error('Failed to send temporary password email: ' . $e->getMessage(), [
                    'user_id' => $user->id,
                    'email' => $validated['email'],
                ]);
            }

            DB::table('residents')->insert([
                'user_id' => $user->id,
                'name' => $validated['resident_name'],
                'phone' => $validated['phone'] ?? null,
                'unit_no' => $unitNo,
                'resident_type' => $validated['resident_type'],
                'vehicle_type' => $validated['vehicle_type'] ?? null,
                'vehicle_no_plate' => $validated['vehicle_no_plate'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Optionally store vehicle info in a separate table later

            return back()->with('success', 'Resident created successfully. A temporary password has been emailed to the user.');
        });
    }

    public function update(Request $request, $id)
    {
        $this->authorizeAccess();

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'unit_no' => 'nullable|string|max:20',
                'phone' => 'nullable|string|max:20',
                'email' => 'required|email',
                'vehicle_type' => 'nullable|string|max:30',
                'vehicle_no_plate' => 'nullable|string|max:20',
            ]);

            return DB::transaction(function () use ($validated, $id) {
                // Get the resident to find the associated user
                $resident = DB::table('residents')->where('resident_id', $id)->first();
                
                if (!$resident) {
                    return response()->json(['success' => false, 'message' => 'Resident not found'], 404);
                }

                // Update the user's email if it changed
                DB::table('users')->where('id', $resident->user_id)->update([
                    'email' => $validated['email'],
                    'updated_at' => now(),
                ]);

                // Update the resident record
                DB::table('residents')->where('resident_id', $id)->update([
                    'name' => $validated['name'],
                    'unit_no' => $validated['unit_no'] ?? $resident->unit_no, // Keep existing if not provided
                    'phone' => $validated['phone'] ?? null,
                    'vehicle_type' => $validated['vehicle_type'] ?? null,
                    'vehicle_no_plate' => $validated['vehicle_no_plate'] ?? null,
                    'updated_at' => now(),
                ]);

                return response()->json(['success' => true, 'message' => 'Resident updated successfully']);
            });
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $this->authorizeAccess();

        return DB::transaction(function () use ($id) {
            // Get the resident to find the associated user
            $resident = DB::table('residents')->where('resident_id', $id)->first();
            
            if (!$resident) {
                return back()->with('error', 'Resident not found');
            }

            // Delete the resident record
            DB::table('residents')->where('resident_id', $id)->delete();

            // Delete the associated user
            DB::table('users')->where('id', $resident->user_id)->delete();

            return back()->with('success', 'Resident deleted successfully');
        });
    }

    public function changeStatus(Request $request, $id)
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'resident_type' => 'required|in:owner,tenant,past_tenant',
        ]);

        DB::table('residents')->where('resident_id', $id)->update([
            'resident_type' => $validated['resident_type'],
            'updated_at' => now(),
        ]);

        // If marking as past tenant, close any open tenant history rows
        if ($validated['resident_type'] === 'past_tenant') {
            DB::table('resident_history')
                ->where('resident_id', $id)
                ->whereNull('end_date')
                ->where('status', 'tenant')
                ->update([
                    'end_date' => Carbon::now(),
                    'status' => 'past_tenant',
                    'updated_at' => Carbon::now(),
                ]);
        }

        return back()->with('success', 'Resident status updated to ' . ucfirst(str_replace('_', ' ', $validated['resident_type'])) . '.');
    }

    public function showAddVisitorForm()
    {
        $user = auth()->user();
        $resident = \DB::table('residents')->where('user_id', $user->id)->first();
        $unit_no = $resident ? $resident->unit_no : '';
        return view('resident.addVisitor', compact('unit_no', 'user'));
    }

    public function storeVisitor(Request $request)
    {
        $user = auth()->user();
        $resident = \DB::table('residents')->where('user_id', $user->id)->first();
        if (!$resident) {
            return back()->with('error', 'Resident not found.');
        }
        $validated = $request->validate([
            'visitor_name' => 'required|string|max:100',
            'visitor_type' => 'required|string|max:30',
            'resident_house' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'ic_passport' => 'required|string|max:30',
            'vehicle_type' => 'nullable|string|max:30',
            'vehicle_no' => 'nullable|string|max:20',
            'purpose' => 'nullable|string|max:500',
        ]);

        // Generate unique numeric visitor_code (5-10 digits)
        $generateVisitorCode = function (): string {
            $length = random_int(5, 10);
            $min = (int) pow(10, $length - 1);
            $max = (int) pow(10, $length) - 1;
            return (string) random_int($min, $max);
        };

        $visitorCode = $generateVisitorCode();
        while (\DB::table('visitors')->where('visitor_code', $visitorCode)->exists()) {
            $visitorCode = $generateVisitorCode();
        }

        $visitor = Visitor::create([
            'resident_id' => $resident->resident_id,
            'name' => $validated['visitor_name'],
            'visitor_type' => $validated['visitor_type'],
            'visitor_code' => $visitorCode,
            'ic_passport' => $validated['ic_passport'],
            'phone' => $validated['phone'],
            'vehicle_type' => $validated['vehicle_type'] ?? null,
            'vehicle_no' => $validated['vehicle_no'] ?? null,
            'purpose' => $validated['purpose'] ?? null,
        ]);

        // QR Content (only visitor_code)
        $issuedAt = Carbon::now();
        $qrContent = (string) $visitorCode;

        // Generate QR code SVG named by visitor_code (SVG works natively without imagick)
        $fileName = $visitorCode . '.svg';
        $qrPath = 'qrcodes/' . $fileName;
        $qrImage = QrCodeGenerator::format('svg')->size(300)->generate($qrContent);
        Storage::disk('public')->put($qrPath, $qrImage);

        // Save QR details
        $expiresAt = $issuedAt->copy()->addDay();
        QrCode::create([
            'visitor_id' => $visitor->visitor_id,
            'content' => $qrContent,
            'qr_image_url' => 'storage/' . $qrPath,
            'issued_at' => $issuedAt,
            'expires_at' => $expiresAt,
            'is_active' => true,
        ]);

        return redirect()->route('resident.visitor.qr', ['visitor' => $visitor->visitor_id]);
    }

    public function showVisitorQr($visitorId)
    {
        $user = auth()->user();
        $visitor = Visitor::with('qrcode')->findOrFail($visitorId);
        
        // Check if QR code exists and if it has expired
        if ($visitor->qrcode) {
            $now = Carbon::now();
            $expiresAt = Carbon::parse($visitor->qrcode->expires_at);
            
            // If expired, update is_active to false
            if ($now->greaterThan($expiresAt) && $visitor->qrcode->is_active) {
                $visitor->qrcode->update(['is_active' => false]);
                $visitor->load('qrcode'); // Reload to get updated data
            }
        }
        
        return view('resident.qr', compact('visitor', 'user'));
    }

    public function downloadVisitorQrPdf($visitorId)
    {
        $user = auth()->user();
        if (!$user || $user->role !== 'Resident') {
            abort(403, 'Unauthorized access. Resident role required.');
        }

        $visitor = Visitor::with('qrcode')->findOrFail($visitorId);

        // Ensure this visitor belongs to the logged-in resident
        $resident = \DB::table('residents')->where('user_id', $user->id)->first();
        if (!$resident || $visitor->resident_id !== $resident->resident_id) {
            abort(403, 'You are not allowed to access this visitor.');
        }

        $now = Carbon::now();

        $pdf = Pdf::loadView('resident.reports.visitor-qr-pdf', [
            'user' => $user,
            'visitor' => $visitor,
            'generatedAt' => $now,
        ])->setPaper('a4', 'portrait');

        $fileName = 'visitor-qr-' . ($visitor->visitor_code ?? $visitor->visitor_id) . '.pdf';

        return $pdf->download($fileName);
    }

    public function visitorList()
    {
        $user = auth()->user();
        $resident = \DB::table('residents')->where('user_id', $user->id)->first();
        if (!$resident) {
            return back()->with('error', 'Resident not found.');
        }
        $visitors = \App\Models\Visitor::where('resident_id', $resident->resident_id)
            ->with('qrcode')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Update expired QR codes and compute status based on parking + QR
        $now = Carbon::now();
        foreach ($visitors as $visitor) {
            if ($visitor->qrcode && $visitor->qrcode->is_active) {
                $expiresAt = Carbon::parse($visitor->qrcode->expires_at);
                if ($now->greaterThan($expiresAt)) {
                    $visitor->qrcode->update(['is_active' => false]);
                    $visitor->load('qrcode'); // Reload to get updated data
                }
            }

            $hasActiveParking = DB::table('parking')
                ->where('visitor_id', $visitor->visitor_id)
                ->whereNull('end_date')
                ->exists();

            $isExpired = $visitor->qrcode && $visitor->qrcode->expires_at && $now->greaterThan(Carbon::parse($visitor->qrcode->expires_at));
            $isActive = $visitor->qrcode && $visitor->qrcode->is_active && !$isExpired;

            if ($hasActiveParking) {
                $visitor->status_label = 'Checked-In';
                $visitor->status_class = '';
            } elseif ($isActive) {
                $visitor->status_label = 'Active';
                $visitor->status_class = 'bg-green-100 text-green-800';
            } else {
                $visitor->status_label = 'Inactive';
                $visitor->status_class = 'bg-red-100 text-red-800';
            }
        }
        
        return view('resident.visitorList', compact('visitors', 'user'));
    }

    private function authorizeAccess(): void
    {
        $user = auth()->user();
        if (!$user || $user->role !== 'Admin') {
            abort(403, 'Unauthorized');
        }
    }
}
