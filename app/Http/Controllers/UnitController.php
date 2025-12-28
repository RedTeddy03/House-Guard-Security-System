<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Resident;
use App\Models\ResidentHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UnitController extends Controller
{
    private function ensureAdmin(): void
    {
        $user = Auth::user();
        if (!$user || strtolower($user->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized access. Admin role required.');
        }
    }

    /**
     * GET /admin/units
     * Return all units with current resident and ownership status.
     */
    public function index()
    {
        $this->ensureAdmin();

        $units = Unit::with(['currentResident'])
            ->orderBy('unit_number')
            ->get()
            ->map(function (Unit $unit) {
                $resident = $unit->currentResident;

                return [
                    'id' => $unit->id,
                    'unit_number' => $unit->unit_number,
                    'ownership_status' => $unit->ownership_status,
                    'current_resident' => $resident ? [
                        'id' => $resident->resident_id,
                        'name' => $resident->name,
                        'phone' => $resident->phone,
                        'unit_no' => $resident->unit_no,
                        'resident_type' => $resident->resident_type,
                    ] : null,
                ];
            });

        return response()->json(['data' => $units]);
    }

    /**
     * GET /admin/units/{id}
     * Detailed info, including current resident, owner (if rented), and history.
     */
    public function show($id)
    {
        $this->ensureAdmin();

        $unit = Unit::with(['currentResident', 'histories.resident'])
            ->findOrFail($id);

        // Derive owner based on residents with resident_type = owner and same unit_no
        $ownerResident = Resident::where('unit_no', $unit->unit_number)
            ->where('resident_type', 'owner')
            ->first();

        $ownerDetails = null;
        if ($ownerResident) {
            $ownerDetails = [
                'id' => $ownerResident->resident_id,
                'name' => $ownerResident->name,
                'phone' => $ownerResident->phone,
                'unit_no' => $ownerResident->unit_no,
                // Extend later with email / emergency contact if you add those columns
            ];
        }

        $history = $unit->histories
            ->sortByDesc('start_date')
            ->map(function (ResidentHistory $row) {
                return [
                    'id' => $row->id,
                    'resident_id' => $row->resident_id,
                    'resident_name' => optional($row->resident)->name,
                    'status' => $row->status, // owner / tenant
                    'start_date' => $row->start_date ? $row->start_date->toDateTimeString() : null,
                    'end_date' => $row->end_date ? $row->end_date->toDateTimeString() : null,
                ];
            })
            ->values();

        return response()->json([
            'data' => [
                'id' => $unit->id,
                'unit_number' => $unit->unit_number,
                'ownership_status' => $unit->ownership_status,
                'current_resident' => $unit->currentResident ? [
                    'id' => $unit->currentResident->resident_id,
                    'name' => $unit->currentResident->name,
                    'phone' => $unit->currentResident->phone,
                    'unit_no' => $unit->currentResident->unit_no,
                    'resident_type' => $unit->currentResident->resident_type,
                ] : null,
                'owner' => $ownerDetails,
                'history' => $history,
            ],
        ]);
    }

    /**
     * POST /admin/units/{id}/assign-resident
     * Assign an owner or tenant and update history.
     */
    public function assignResident(Request $request, $id)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'resident_id' => 'required|integer|exists:residents,resident_id',
            'status' => 'required|in:owner,tenant',
            'start_date' => 'nullable|date',
        ]);

        $unit = Unit::findOrFail($id);
        $startDate = $validated['start_date'] ? Carbon::parse($validated['start_date']) : Carbon::now();

        DB::transaction(function () use ($unit, $validated, $startDate) {
            // Close any open history for this unit
            ResidentHistory::where('unit_id', $unit->id)
                ->whereNull('end_date')
                ->update(['end_date' => Carbon::now()]);

            // Create new history record
            ResidentHistory::create([
                'unit_id' => $unit->id,
                'resident_id' => $validated['resident_id'],
                'start_date' => $startDate,
                'end_date' => null,
                'status' => $validated['status'],
            ]);

            // Update unit
            $unit->current_resident_id = $validated['resident_id'];
            $unit->ownership_status = $validated['status'] === 'owner' ? 'owner' : 'rented';
            $unit->save();
        });

        return response()->json([
            'success' => true,
            'message' => 'Resident assigned to unit successfully.',
        ]);
    }

    /**
     * POST /admin/units/{id}/update-status
     * Change ownership status (owner / rented).
     */
    public function updateStatus(Request $request, $id)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'ownership_status' => 'required|in:owner,rented',
        ]);

        $unit = Unit::findOrFail($id);
        $unit->ownership_status = $validated['ownership_status'];
        $unit->save();

        return response()->json([
            'success' => true,
            'message' => 'Unit ownership status updated.',
        ]);
    }

    /**
     * GET /admin/residents/history/{unitId}
     * Get full resident history for a unit.
     */
    public function history($unitId)
    {
        $this->ensureAdmin();

        try {
            $unit = Unit::findOrFail($unitId);

            $history = ResidentHistory::with('resident')
                ->where('unit_id', $unit->id)
                ->orderByDesc('start_date')
                ->get()
                ->map(function (ResidentHistory $row) {
                    return [
                        'id' => $row->id,
                        'resident_id' => $row->resident_id,
                        'resident_name' => optional($row->resident)->name,
                        'status' => $row->status,
                        'start_date' => $row->start_date ? $row->start_date->toDateTimeString() : null,
                        'end_date' => $row->end_date ? $row->end_date->toDateTimeString() : null,
                    ];
                });

            return response()->json([
                'data' => [
                    'unit' => [
                        'id' => $unit->id,
                        'unit_number' => $unit->unit_number,
                    ],
                    'history' => $history,
                ],
            ]);
        } catch (\Throwable $e) {
            // Fallback: return empty history rather than a 500 error
            return response()->json([
                'data' => [
                    'unit' => [
                        'id' => (int) $unitId,
                        'unit_number' => null,
                    ],
                    'history' => [],
                ],
            ]);
        }
    }

    public function indexPage()
    {
        $this->ensureAdmin();

        $units = Unit::with('currentResident')
            ->orderBy('unit_number')
            ->get();

        return view('admin.units', [
            'units' => $units,
        ]);
    }

    public function showPage($id)
    {
        $this->ensureAdmin();

        $unit = Unit::with(['currentResident', 'histories.resident'])
            ->findOrFail($id);

        $ownerResident = Resident::where('unit_no', $unit->unit_number)
            ->where('resident_type', 'owner')
            ->first();

        return view('admin.unitDetails', [
            'unit' => $unit,
            'ownerResident' => $ownerResident,
        ]);
    }
}
