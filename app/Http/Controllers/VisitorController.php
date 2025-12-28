<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Visitor;

class VisitorController extends Controller
{
    public function verify(Request $request)
    {
        $request->validate([
            'visitor_code' => 'required|string'
        ]);

        $code = trim($request->input('visitor_code'));
        $visitor = Visitor::with('qrcode')->where('visitor_code', $code)->first();

        if (!$visitor) {
            // All available visitor slots for manual assignment
        $availableSlots = DB::table('parkinglot')
            ->where('type', 'visitor')
            ->where('status', 'available')
            ->orderBy('location')
            ->orderBy('lot_no')
            ->get();

        return back()->with([
                'verify_success' => false,
                'verify_message' => 'Visitor not found for the provided code.'
            ])->withInput();
        }

    

        $qr = $visitor->qrcode;
        if (!$qr) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'QR record not found for this visitor.'
            ])->withInput();
        }

        $now = Carbon::now();
        if (!$qr->is_active) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'QR Code is inactive.'
            ])->withInput();
        }
        if ($qr->expires_at && $now->greaterThan(Carbon::parse($qr->expires_at))) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'QR Code has expired.'
            ])->withInput();
        }

        // Fetch resident details
        $resident = DB::table('residents')->where('resident_id', $visitor->resident_id)->first();

        // Check if visitor already has active parking (no end_date)
        $existingParking = DB::table('parking')
            ->join('parkinglot', 'parking.parkinglot_id', '=', 'parkinglot.id')
            ->where('parking.visitor_id', $visitor->visitor_id)
            ->whereNull('parking.end_date')
            ->orderByDesc('parking.start_date')
            ->select('parking.parking_id', 'parkinglot.lot_no', 'parkinglot.location', 'parkinglot.type')
            ->first();

        $assignedParking = $existingParking ? [
            'parking_id' => $existingParking->parking_id,
            'lot_no' => $existingParking->lot_no,
            'location' => $existingParking->location,
            'type' => $existingParking->type,
        ] : null;

        // All available visitor slots for manual assignment
        $availableSlots = DB::table('parkinglot')
            ->where('type', 'visitor')
            ->where('status', 'available')
            ->orderBy('location')
            ->orderBy('lot_no')
            ->get();

        return back()->with([
            'verify_success' => true,
            'verify_message' => 'Visitor verified successfully.',
            'verify_visitor' => [
                'name' => $visitor->name,
                'visitor_type' => $visitor->visitor_type,
                'visitor_code' => $visitor->visitor_code,
                'phone' => $visitor->phone,
                'vehicle_type' => $visitor->vehicle_type,
                'vehicle_no' => $visitor->vehicle_no,
                'purpose' => $visitor->purpose,
            ],
            'verify_resident' => $resident ? [
                'name' => $resident->name,
                'unit_no' => $resident->unit_no,
            ] : null,
            'verify_qr' => [
                'issued_at' => $qr->issued_at ? Carbon::parse($qr->issued_at)->toDateTimeString() : null,
                'expires_at' => $qr->expires_at ? Carbon::parse($qr->expires_at)->toDateTimeString() : null,
                'is_active' => (bool) $qr->is_active,
                'qr_image_url' => $qr->qr_image_url,
            ],
            'assigned_parking' => $assignedParking,
            'available_slots' => $availableSlots,
        ])->withInput();
    }

    public function assignParking(Request $request)
    {
        $request->validate([
            'visitor_code' => 'required|string',
        ]);

        $code = trim($request->input('visitor_code'));
        $visitor = Visitor::with('qrcode')->where('visitor_code', $code)->first();

        if (!$visitor) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'Visitor not found for the provided code.',
            ])->withInput();
        }

        $qr = $visitor->qrcode;
        if (!$qr) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'QR record not found for this visitor.',
            ])->withInput();
        }

        $now = Carbon::now();
        if (!$qr->is_active) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'QR Code is inactive.',
            ])->withInput();
        }
        if ($qr->expires_at && $now->greaterThan(Carbon::parse($qr->expires_at))) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'QR Code has expired.',
            ])->withInput();
        }

        $resident = DB::table('residents')->where('resident_id', $visitor->resident_id)->first();
        $assignedParking = null;

        // First, check if there's already active parking for this visitor
        $existingParking = DB::table('parking')
            ->join('parkinglot', 'parking.parkinglot_id', '=', 'parkinglot.id')
            ->where('parking.visitor_id', $visitor->visitor_id)
            ->whereNull('parking.end_date')
            ->orderByDesc('parking.start_date')
            ->select('parking.parking_id', 'parkinglot.lot_no', 'parkinglot.location', 'parkinglot.type')
            ->first();

        if ($existingParking) {
            $assignedParking = [
                'parking_id' => $existingParking->parking_id,
                'lot_no' => $existingParking->lot_no,
                'location' => $existingParking->location,
                'type' => $existingParking->type,
            ];
        } elseif ($resident && $resident->unit_no) {
            $tower = substr($resident->unit_no, 0, 1);

            DB::transaction(function () use ($tower, $resident, $visitor, &$assignedParking) {
                $slot = DB::table('parkinglot')
                    ->where('type', 'visitor')
                    ->where('status', 'available')
                    ->where('location', 'like', 'Tower ' . $tower . ' - %')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->first();

                if (!$slot) {
                    return; // no available slot
                }

                $start = Carbon::now();

                $parkingId = DB::table('parking')->insertGetId([
                    'parkinglot_id' => $slot->id,
                    'resident_id' => $resident->resident_id,
                    'visitor_id' => $visitor->visitor_id,
                    'start_date' => $start,
                    'end_date' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('parkinglot')
                    ->where('id', $slot->id)
                    ->update([
                        'status' => 'occupied',
                        'updated_at' => now(),
                    ]);

                $assignedParking = [
                    'parking_id' => $parkingId,
                    'lot_no' => $slot->lot_no,
                    'location' => $slot->location,
                    'type' => $slot->type,
                ];
            });
        }

        // All available visitor slots for manual assignment
        $availableSlots = DB::table('parkinglot')
            ->where('type', 'visitor')
            ->where('status', 'available')
            ->orderBy('location')
            ->orderBy('lot_no')
            ->get();

        return back()->with([
            'verify_success' => true,
            'verify_message' => 'Visitor verified successfully.',
            'verify_visitor' => [
                'name' => $visitor->name,
                'visitor_type' => $visitor->visitor_type,
                'visitor_code' => $visitor->visitor_code,
                'phone' => $visitor->phone,
                'vehicle_type' => $visitor->vehicle_type,
                'vehicle_no' => $visitor->vehicle_no,
                'purpose' => $visitor->purpose,
            ],
            'verify_resident' => $resident ? [
                'name' => $resident->name,
                'unit_no' => $resident->unit_no,
            ] : null,
            'verify_qr' => [
                'issued_at' => $qr->issued_at ? Carbon::parse($qr->issued_at)->toDateTimeString() : null,
                'expires_at' => $qr->expires_at ? Carbon::parse($qr->expires_at)->toDateTimeString() : null,
                'is_active' => (bool) $qr->is_active,
                'qr_image_url' => $qr->qr_image_url,
            ],
            'assigned_parking' => $assignedParking,
            'available_slots' => $availableSlots,
        ])->withInput();
    }

    public function manualAssignParking(Request $request)
    {
        $request->validate([
            'visitor_code' => 'required|string',
            'parkinglot_id' => 'required|integer',
        ]);

        $code = trim($request->input('visitor_code'));
        $parkinglotId = (int) $request->input('parkinglot_id');

        $visitor = Visitor::with('qrcode')->where('visitor_code', $code)->first();

        if (!$visitor) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'Visitor not found for the provided code.',
            ])->withInput();
        }

        $qr = $visitor->qrcode;
        if (!$qr) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'QR record not found for this visitor.',
            ])->withInput();
        }

        $now = Carbon::now();
        if (!$qr->is_active) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'QR Code is inactive.',
            ])->withInput();
        }
        if ($qr->expires_at && $now->greaterThan(Carbon::parse($qr->expires_at))) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'QR Code has expired.',
            ])->withInput();
        }

        $resident = DB::table('residents')->where('resident_id', $visitor->resident_id)->first();
        $assignedParking = null;

        DB::transaction(function () use ($parkinglotId, $resident, $visitor, &$assignedParking) {
            // Ensure chosen slot is still available visitor slot
            $slot = DB::table('parkinglot')
                ->where('id', $parkinglotId)
                ->where('type', 'visitor')
                ->where('status', 'available')
                ->lockForUpdate()
                ->first();

            if (!$slot) {
                return; // invalid or already taken
            }

            $start = Carbon::now();

            $parkingId = DB::table('parking')->insertGetId([
                'parkinglot_id' => $slot->id,
                'resident_id' => $resident ? $resident->resident_id : null,
                'visitor_id' => $visitor->visitor_id,
                'start_date' => $start,
                'end_date' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('parkinglot')
                ->where('id', $slot->id)
                ->update([
                    'status' => 'occupied',
                    'updated_at' => now(),
                ]);

            $assignedParking = [
                'parking_id' => $parkingId,
                'lot_no' => $slot->lot_no,
                'location' => $slot->location,
                'type' => $slot->type,
            ];
        });

        // All available visitor slots for manual assignment after this operation
        $availableSlots = DB::table('parkinglot')
            ->where('type', 'visitor')
            ->where('status', 'available')
            ->orderBy('location')
            ->orderBy('lot_no')
            ->get();

        return back()->with([
            'verify_success' => (bool) $assignedParking,
            'verify_message' => $assignedParking
                ? 'Visitor parking assigned successfully.'
                : 'Selected parking slot is no longer available.',
            'verify_visitor' => [
                'name' => $visitor->name,
                'visitor_type' => $visitor->visitor_type,
                'visitor_code' => $visitor->visitor_code,
                'phone' => $visitor->phone,
                'vehicle_type' => $visitor->vehicle_type,
                'vehicle_no' => $visitor->vehicle_no,
                'purpose' => $visitor->purpose,
            ],
            'verify_resident' => $resident ? [
                'name' => $resident->name,
                'unit_no' => $resident->unit_no,
            ] : null,
            'verify_qr' => [
                'issued_at' => $qr->issued_at ? Carbon::parse($qr->issued_at)->toDateTimeString() : null,
                'expires_at' => $qr->expires_at ? Carbon::parse($qr->expires_at)->toDateTimeString() : null,
                'is_active' => (bool) $qr->is_active,
                'qr_image_url' => $qr->qr_image_url,
            ],
            'assigned_parking' => $assignedParking,
            'available_slots' => $availableSlots,
        ])->withInput();
    }

    public function findResident(Request $request)
    {
        try {
            $request->validate([
                'unit_no' => 'required|string'
            ]);

            $unitNo = $request->input('unit_no');
            
            // Debug: Log the unit number being searched
            \Log::info('Searching for resident with unit_no: ' . $unitNo);
            
            $resident = DB::table('residents')
                ->where('unit_no', $unitNo)
                ->first();

            if ($resident) {
                return response()->json([
                    'success' => true,
                    'resident' => [
                        'resident_id' => $resident->resident_id,
                        'name' => $resident->name,
                        'unit_no' => $resident->unit_no,
                        'phone' => $resident->phone
                    ]
                ]);
            }

            // Debug: Check if any residents exist and show sample unit numbers
            $allResidents = DB::table('residents')->limit(5)->get(['unit_no', 'name']);
            \Log::info('Sample residents:', $allResidents->toArray());

            return response()->json([
                'success' => false,
                'message' => 'No resident found for unit number: ' . $unitNo . '. Please check the unit format.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in findResident: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while searching for the resident: ' . $e->getMessage()
            ]);
        }
    }

    public function searchVisitorCode(Request $request)
    {
        try {
            $request->validate([
                'visitor_code' => 'required|string|max:50'
            ]);

            $visitorCode = $request->input('visitor_code');
            
            // Debug: Log the visitor code being searched
            \Log::info('Searching for visitor with code: ' . $visitorCode);
            
            $visitor = DB::table('visitors')
                ->leftJoin('residents', 'visitors.resident_id', '=', 'residents.resident_id')
                ->leftJoin('qrcodes', 'visitors.visitor_id', '=', 'qrcodes.visitor_id')
                ->where('visitors.visitor_code', $visitorCode)
                ->select([
                    'visitors.visitor_id',
                    'visitors.name',
                    'visitors.visitor_code',
                    'visitors.status',
                    'visitors.visitor_type',
                    'visitors.purpose',
                    'visitors.created_at',
                    'residents.name as resident_name',
                    'residents.unit_no',
                    'qrcodes.qr_image_url',
                    'qrcodes.issued_at',
                    'qrcodes.expires_at',
                    'qrcodes.is_active'
                ])
                ->first();

            if ($visitor) {
                return response()->json([
                    'success' => true,
                    'visitor' => [
                        'visitor_id' => $visitor->visitor_id,
                        'name' => $visitor->name,
                        'visitor_code' => $visitor->visitor_code,
                        'status' => $visitor->status,
                        'visitor_type' => $visitor->visitor_type,
                        'purpose' => $visitor->purpose,
                        'resident_name' => $visitor->resident_name,
                        'unit_no' => $visitor->unit_no,
                        'qr_image_url' => $visitor->qr_image_url,
                        'issued_at' => $visitor->issued_at,
                        'expires_at' => $visitor->expires_at,
                        'is_active' => (bool) $visitor->is_active,
                        'created_at' => $visitor->created_at
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'No visitor found with code: ' . $visitorCode . '. Please check the code and try again.'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error in searchVisitorCode: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', $e->errors())
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in searchVisitorCode: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while searching for the visitor: ' . $e->getMessage()
            ]);
        }
    }

    public function submitVisitRequest(Request $request)
    {
        try {
            $request->validate([
                'unit_no' => 'required|string',
                'visitor_name' => 'required|string|max:255',
                'visitor_phone' => 'required|string|max:20',
                'visitor_email' => 'required|email|max:255',
                'visitor_type' => 'required|string|in:Relative,Family,Guest,Contractor,Maintenance',
                'purpose' => 'required|string|max:500',
                'vehicle_type' => 'nullable|string|in:Car,Motorcycle,Lorry,Van',
                'vehicle_no' => 'nullable|string|max:20'
            ]);

            // Debug: Log all incoming data
            \Log::info('Submit visit request data:', $request->all());

            // Find the resident
            $resident = DB::table('residents')
                ->where('unit_no', $request->input('unit_no'))
                ->first();

            if (!$resident) {
                return response()->json([
                    'success' => false,
                    'message' => 'Resident not found for the specified unit: ' . $request->input('unit_no')
                ]);
            }

            // Generate unique visitor code
            $visitorCode = 'VIS' . strtoupper(uniqid()) . rand(1000, 9999);

            // Prepare visitor data
            $visitorData = [
                'resident_id' => $resident->resident_id,
                'name' => $request->input('visitor_name'),
                'phone' => $request->input('visitor_phone'),
                'email' => $request->input('visitor_email'),
                'visitor_type' => $request->input('visitor_type'),
                'purpose' => $request->input('purpose'),
                'vehicle_type' => $request->input('vehicle_type'),
                'vehicle_no' => $request->input('vehicle_no'),
                'visitor_code' => $visitorCode,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Add ic_passport only if provided (optional field)
            if ($request->input('ic_passport')) {
                $visitorData['ic_passport'] = $request->input('ic_passport');
            }

            \Log::info('Visitor data to insert:', $visitorData);

            // Insert visitor record
            $visitorId = DB::table('visitors')->insertGetId($visitorData);

            // Create QR code record (inactive until resident approval)
            // Generate QR image using an external API and store it locally
            $qrCodeData = $visitorCode; // content should only be the visitor code
            $qrPublicUrl = null;

            try {
                $fileName = 'qr_' . $visitorCode . '_' . time() . '.png';
                $relativePath = 'qrcodes/' . $fileName;

                // Ensure the directory exists
                $diskPath = storage_path('app/public/qrcodes');
                if (!is_dir($diskPath)) {
                    mkdir($diskPath, 0755, true);
                }

                // Build QR image using a public QR API (no extra PHP deps required)
                $apiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($qrCodeData);
                $imageData = @file_get_contents($apiUrl);

                if ($imageData !== false) {
                    file_put_contents($diskPath . '/' . $fileName, $imageData);
                    // Public URL (requires storage:link already set up)
                    $qrPublicUrl = asset('storage/' . $relativePath);
                } else {
                    \Log::warning('QR image generation returned empty content for code: ' . $qrCodeData);
                }
            } catch (\Exception $e) {
                \Log::error('QR image generation error: ' . $e->getMessage());
                $qrPublicUrl = null;
            }

            DB::table('qrcodes')->insert([
                'visitor_id' => $visitorId,
                'content' => $qrCodeData,
                'qr_image_url' => $qrPublicUrl, // stored image URL (may be null if generation failed)
                'issued_at' => now(),
                'expires_at' => Carbon::now()->addDays(7),
                'is_active' => false, // invalid until resident approves
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Visit request submitted successfully! Your request is now pending approval.',
                'visitor_code' => $visitorCode,
                'redirect_url' => route('visitor.dashboard') . '?success=' . urlencode('Visit request submitted successfully! Your request is now pending approval.')
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error in submitVisitRequest: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', $e->errors())
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in submitVisitRequest: ' . $e->getMessage());
            \Log::error('Error trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while submitting your request: ' . $e->getMessage()
            ]);
        }
    }

    public function checkoutParking(Request $request)
    {
        $request->validate([
            'parking_id' => 'required|integer',
        ]);

        $parkingId = (int) $request->input('parking_id');

        $parking = DB::table('parking')->where('parking_id', $parkingId)->first();

        if (!$parking) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'Parking record not found.',
            ]);
        }

        DB::transaction(function () use ($parkingId, $parking) {
            $now = Carbon::now();

            // Close the parking session
            DB::table('parking')->where('parking_id', $parkingId)->update([
                'end_date' => $now,
                'updated_at' => $now,
            ]);

            // Free the parking lot slot
            DB::table('parkinglot')
                ->where('id', $parking->parkinglot_id)
                ->update([
                    'status' => 'available',
                    'updated_at' => $now,
                ]);

            // Mark the visitor's QR code as inactive immediately
            DB::table('qrcodes')
                ->where('visitor_id', $parking->visitor_id)
                ->update([
                    'is_active' => false,
                    'updated_at' => $now,
                ]);
        });

        // Reload visitor/resident/qr data for the modal
        $visitor = Visitor::with('qrcode')->find($parking->visitor_id);

        if (!$visitor || !$visitor->qrcode) {
            return back()->with([
                'verify_success' => false,
                'verify_message' => 'Visitor or QR data missing after checkout.',
            ]);
        }

        $qr = $visitor->qrcode;
        $resident = DB::table('residents')->where('resident_id', $parking->resident_id)->first();

        // All available visitor slots for manual assignment
        $availableSlots = DB::table('parkinglot')
            ->where('type', 'visitor')
            ->where('status', 'available')
            ->orderBy('location')
            ->orderBy('lot_no')
            ->get();

        return back()->with([
            'verify_success' => true,
            'verify_message' => 'Visitor parking checked out successfully.',
            'verify_visitor' => [
                'name' => $visitor->name,
                'visitor_type' => $visitor->visitor_type,
                'visitor_code' => $visitor->visitor_code,
                'phone' => $visitor->phone,
                'vehicle_type' => $visitor->vehicle_type,
                'vehicle_no' => $visitor->vehicle_no,
                'purpose' => $visitor->purpose,
            ],
            'verify_resident' => $resident ? [
                'name' => $resident->name,
                'unit_no' => $resident->unit_no,
            ] : null,
            'verify_qr' => [
                'issued_at' => $qr->issued_at ? Carbon::parse($qr->issued_at)->toDateTimeString() : null,
                'expires_at' => $qr->expires_at ? Carbon::parse($qr->expires_at)->toDateTimeString() : null,
                'is_active' => (bool) $qr->is_active,
                'qr_image_url' => $qr->qr_image_url,
            ],
            'assigned_parking' => null,
            'available_slots' => $availableSlots,
        ]);
    }

    // Resident actions: approve/reject a visitor request
    public function approveVisitor(Request $request, int $id)
    {
        try {
            $result = DB::transaction(function () use ($id) {
                // Lock QR row (if exists) to prevent concurrent updates
                $qrRow = DB::table('qrcodes')
                    ->where('visitor_id', $id)
                    ->lockForUpdate()
                    ->select('issued_at', 'expires_at', 'is_active')
                    ->first();

                // 1) Approve the visitor
                $updated = DB::table('visitors')
                    ->where('visitor_id', $id)
                    ->update([
                        'status' => 'approved',
                        'updated_at' => now(),
                    ]);

                // 2) Activate QR upon approval (as requested)
                if ($qrRow !== null) {
                    DB::table('qrcodes')
                        ->where('visitor_id', $id)
                        ->update([
                            'is_active' => true,
                            // ensure issued_at is set if it was null
                            'issued_at' => $qrRow->issued_at ?: now(),
                            // keep existing expires_at as-is
                            'updated_at' => now(),
                        ]);
                }

                return (bool) $updated;
            });

            return back()->with(
                $result ? ['success' => 'Visitor approved and QR activated.']
                        : ['error' => 'Visitor not found or already processed.']
            );
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to approve visitor.']);
        }
    }

    public function rejectVisitor(Request $request, int $id)
    {
        try {
            $updated = DB::table('visitors')
                ->where('visitor_id', $id)
                ->update([
                    'status' => 'rejected',
                    'updated_at' => now(),
                ]);

            // Ensure QR stays inactive
            DB::table('qrcodes')->where('visitor_id', $id)->update([
                'is_active' => false,
                'updated_at' => now(),
            ]);

            return back()->with(
                $updated ? ['success' => 'Visitor rejected successfully.']
                         : ['error' => 'Visitor not found or already processed.']
            );
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to reject visitor.']);
        }
    }
}

