<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Show booking form for residents
    public function showForm(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'Resident') {
            abort(403, 'Unauthorized access. Resident role required.');
        }

        $resident = DB::table('residents')->where('user_id', $user->id)->first();
        if (!$resident) abort(403, 'Resident not found.');

        // Facilities with optional operation hours
        $facilities = DB::table('facilities')
            ->leftJoin('access_rules', 'facilities.rule_id', '=', 'access_rules.rule_id')
            ->select(
                'facilities.*',
                'access_rules.start_hour',
                'access_rules.end_hour'
            )
            ->orderBy('facilities.name')
            ->get();

        return view('resident.bookFacility', compact('user', 'facilities'));
    }

    // Show single facility details and booking UI
    public function showFacility(Request $request, $facilityId)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'Resident') {
            abort(403, 'Unauthorized access. Resident role required.');
        }

        $facility = DB::table('facilities')
            ->leftJoin('access_rules', 'facilities.rule_id', '=', 'access_rules.rule_id')
            ->where('facility_id', (int)$facilityId)
            ->select('facilities.*', 'access_rules.start_hour', 'access_rules.end_hour')
            ->first();
        if (!$facility) abort(404, 'Facility not found');

        return view('resident.facilityDetails', compact('user', 'facility'));
    }

    // Return courts for a COURT-type facility (JSON)
    public function getCourts(Request $request)
    {
        $facilityId = (int) $request->query('facility_id');
        $facility = DB::table('facilities')->where('facility_id', $facilityId)->first();
        if (!$facility) return response()->json(['courts' => []]);
        if (($facility->type ?? 'OPEN') !== 'COURT') return response()->json(['courts' => []]);

        $courts = DB::table('courts')
            ->where('facility_id', $facilityId)
            ->orderBy('court_number')
            ->get(['id', 'court_number']);
        return response()->json(['courts' => $courts]);
    }

    // Return 1-hour slots for given facility (+ optional court) and date (JSON)
    public function getSlots(Request $request)
    {
        try {
            $facilityId = (int) $request->query('facility_id');
            $courtId = $request->query('court_id');
            $date = $request->query('booking_date');
            if (!$facilityId || !$date) return response()->json(['slots' => []]);

            $facility = DB::table('facilities')
                ->leftJoin('access_rules', 'facilities.rule_id', '=', 'access_rules.rule_id')
                ->where('facilities.facility_id', $facilityId)
                ->select('facilities.*', 'access_rules.start_hour', 'access_rules.end_hour')
                ->first();
            if (!$facility) return response()->json(['slots' => []]);

            // Option B: For OPEN facilities, we do not show slots at all
            if (($facility->type ?? 'OPEN') === 'OPEN') {
                return response()->json(['slots' => []]);
            }

            // Generate 1-hour slots between start_hour and end_hour (with safe fallback)
            $startHour = $facility->start_hour ?: '08:00';
            $endHour = $facility->end_hour ?: '22:00';
            // Use Carbon::parse to accept HH:mm or HH:mm:ss
            $start = Carbon::parse($date.' '.$startHour);
            $end = Carbon::parse($date.' '.$endHour);
            // If end is midnight (00:00) and start is later in the day, treat as next-day midnight (overnight window)
            if ($end->format('H:i') === '00:00' && $start->format('H:i') !== '00:00') {
                $end = $end->addDay();
            }
            if (!$start || !$end || $end->lte($start)) {
                // Fallback to defaults if hours invalid or reversed
                $start = Carbon::parse($date.' 08:00');
                $end = Carbon::parse($date.' 22:00');
            }

            $slots = [];
            $cursor = $start->copy();
            while ($cursor->lt($end)) {
                $slotStart = $cursor->copy();
                $slotEnd = $cursor->copy()->addHour();
                if ($slotEnd->gt($end)) break;
                $slots[] = [
                    'start' => $slotStart->format('H:i'),
                    'end' => $slotEnd->format('H:i'),
                    'available' => true,
                ];
                $cursor->addHour();
            }

            // For COURT type: mark unavailable if booked for selected court
            if (($facility->type ?? 'OPEN') === 'COURT' && $courtId && Schema::hasTable('bookings')) {
                $bookings = DB::table('bookings')
                    ->where('facility_id', $facilityId)
                    ->whereDate('booking_date', $date)
                    ->where('court_id', (int)$courtId)
                    ->get(['start_time', 'end_time']);

                foreach ($slots as &$slot) {
                    foreach ($bookings as $b) {
                        $bStart = substr((string)$b->start_time, 0, 5); // normalize to H:i
                        $bEnd = substr((string)$b->end_time, 0, 5);
                        // overlap if (slotStart < b.end) && (slotEnd > b.start)
                        if ($slot['start'] < $bEnd && $slot['end'] > $bStart) {
                            $slot['available'] = false;
                            break;
                        }
                    }
                }
                unset($slot);
            }

            return response()->json(['slots' => $slots]);
        } catch (\Throwable $e) {
            // Fail-safe: do not 500 the UI; return empty slots
            return response()->json(['slots' => []]);
        }
    }

    // Store booking with validation per type
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'Resident') {
            abort(403, 'Unauthorized access. Resident role required.');
        }
        $resident = DB::table('residents')->where('user_id', $user->id)->first();
        if (!$resident) return back()->with('error', 'Resident not found');

        $validated = $request->validate([
            'facility_id' => 'required|integer|exists:facilities,facility_id',
            'booking_date' => 'required|date_format:Y-m-d|after_or_equal:'.Carbon::today()->format('Y-m-d'),
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'court_id' => 'nullable|integer',
            'pax' => 'nullable|integer|min:1',
        ]);

        $facility = DB::table('facilities')->where('facility_id', $validated['facility_id'])->first();
        if (!$facility) return back()->with('error', 'Facility not found');

        // Booking must be exactly 1 hour (COURT: user-selected slot; OPEN: we may auto-fill below)
        $st = isset($validated['start_time']) ? Carbon::createFromFormat('H:i', $validated['start_time']) : null;
        $et = isset($validated['end_time']) ? Carbon::createFromFormat('H:i', $validated['end_time']) : null;

        if (($facility->type ?? 'OPEN') === 'COURT') {
            if (!$st || !$et || !$st->copy()->addHour()->equalTo($et)) {
                return back()->with('error', 'Booking duration must be exactly 1 hour.')->withInput();
            }
            // COURT rules: require court_id, pax must be null
            if (empty($validated['court_id'])) {
                return back()->with('error', 'Court selection is required for court facilities.')->withInput();
            }
            if (!empty($validated['pax'])) {
                return back()->with('error', 'Pax should not be provided for court facilities.')->withInput();
            }

            // Prevent double booking on same court/date overlapping time
            $overlap = DB::table('bookings')
                ->where('facility_id', $validated['facility_id'])
                ->whereDate('booking_date', $validated['booking_date'])
                ->where('court_id', (int)$validated['court_id'])
                // overlap if (start_time < new_end) && (end_time > new_start)
                ->where('start_time', '<', $validated['end_time'])
                ->where('end_time', '>', $validated['start_time'])
                ->exists();
            if ($overlap) {
                return back()->with('error', 'Selected court/time slot is already booked.')->withInput();
            }

            DB::table('bookings')->insert([
                'facility_id' => $validated['facility_id'],
                'court_id' => (int)$validated['court_id'],
                'booking_date' => $validated['booking_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'pax' => null,
                'resident_id' => $resident->resident_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            // OPEN rules: require pax > 0, court_id must be null
            if (empty($validated['pax']) || (int)$validated['pax'] <= 0) {
                return back()->with('error', 'Pax is required for open facilities.')->withInput();
            }
            if (!empty($validated['court_id'])) {
                return back()->with('error', 'Court selection should not be provided for open facilities.')->withInput();
            }

            // Option B: No slots for OPEN. If start/end not provided, auto-derive 1-hour window from access rules (or default 08:00-22:00)
            if (!$st || !$et) {
                $facilityWithHours = DB::table('facilities')
                    ->leftJoin('access_rules', 'facilities.rule_id', '=', 'access_rules.rule_id')
                    ->where('facilities.facility_id', $validated['facility_id'])
                    ->select('access_rules.start_hour', 'access_rules.end_hour')
                    ->first();
                $startHour = $facilityWithHours->start_hour ?? '08:00';
                $endHour = $facilityWithHours->end_hour ?? '22:00';
                // Robust parse for HH:mm or HH:mm:ss
                $st = Carbon::parse($startHour);
                $et = (clone $st)->addHour();
                // clamp to endHour if needed
                $endLimit = Carbon::parse($endHour);
                if ($et->gt($endLimit)) {
                    $et = $endLimit;
                }
            }

            DB::table('bookings')->insert([
                'facility_id' => $validated['facility_id'],
                'court_id' => null,
                'booking_date' => $validated['booking_date'],
                'start_time' => $st->format('H:i'),
                'end_time' => $et->format('H:i'),
                'pax' => (int)$validated['pax'],
                'resident_id' => $resident->resident_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('resident.booking.list')->with('success', 'Booking created successfully.');
    }

    // List bookings for resident
    public function list(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'Resident') {
            abort(403, 'Unauthorized access. Resident role required.');
        }
        $resident = DB::table('residents')->where('user_id', $user->id)->first();
        if (!$resident) abort(403, 'Resident not found.');

        $bookings = DB::table('bookings')
            ->join('facilities', 'bookings.facility_id', '=', 'facilities.facility_id')
            ->leftJoin('courts', 'bookings.court_id', '=', 'courts.id')
            ->where('bookings.resident_id', $resident->resident_id)
            ->orderByDesc('bookings.booking_date')
            ->orderBy('bookings.start_time')
            ->select(
                'bookings.*',
                'facilities.name as facility_name',
                'facilities.type as facility_type',
                'courts.court_number'
            )
            ->get();

        return view('resident.bookList', compact('user', 'bookings'));
    }
}
