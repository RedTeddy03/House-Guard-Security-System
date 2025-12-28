<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FacilitiesController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = DB::table('facilities')
            ->leftJoin('access_rules', 'facilities.rule_id', '=', 'access_rules.rule_id')
            ->select('facilities.*', 'access_rules.start_hour', 'access_rules.end_hour');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Location filter
        if ($request->filled('location')) {
            $query->where('location', $request->get('location'));
        }

        $facilities = $query->orderBy('created_at', 'desc')->paginate(10);

        $templates = DB::table('access_rules')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.facilities', [
            'facilities' => $facilities,
            'templates' => $templates,
        ]);
    }


    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'location' => 'nullable|string|max:100',
            'capacity' => 'nullable|integer|min:0',
            'type' => 'required|in:OPEN,COURT',
            'numberOfCourts' => 'nullable|integer|min:1|required_if:type,COURT',
            'image' => 'nullable|image|max:4096',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('facilities', 'public');
            $imageUrl = asset('storage/'.$path);
        }

        $facilityId = DB::table('facilities')->insertGetId([
            'name' => $validated['name'],
            'location' => $validated['location'] ?? null,
            'capacity' => $validated['capacity'] ?? null,
            'type' => $validated['type'],
            'number_of_courts' => ($validated['type'] === 'COURT') ? ($validated['numberOfCourts'] ?? null) : null,
            'image_url' => $imageUrl,
            'created_at' => now(),
            'updated_at' => now(),
        ], 'facility_id');

        // Auto-create courts for COURT type
        if ($validated['type'] === 'COURT') {
            $count = (int) ($validated['numberOfCourts'] ?? 0);
            for ($i = 1; $i <= $count; $i++) {
                DB::table('courts')->insert([
                    'facility_id' => $facilityId,
                    'court_number' => $i,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->route('admin.facilities.index')->with('success', 'Facility registered successfully.');
    }

    public function show($id)
    {
        $this->authorizeAdmin();
        
        $facility = DB::table('facilities')->where('facility_id', $id)->first();
        
        if (!$facility) {
            abort(404, 'Facility not found');
        }

        return response()->json($facility);
    }

    public function edit($id)
    {
        $this->authorizeAdmin();
        
        $facility = DB::table('facilities')->where('facility_id', $id)->first();
        
        if (!$facility) {
            abort(404, 'Facility not found');
        }

        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'location' => 'nullable|string|max:100',
            'capacity' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:4096',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'location' => $validated['location'] ?? null,
            'capacity' => $validated['capacity'] ?? null,
            'updated_at' => now(),
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('facilities', 'public');
            $updateData['image_url'] = asset('storage/'.$path);
        }

        DB::table('facilities')->where('facility_id', $id)->update($updateData);

        return redirect()->route('admin.facilities.index')->with('success', 'Facility updated successfully.');
    }

    public function destroy($id)
    {
        $this->authorizeAdmin();

        $facility = DB::table('facilities')->where('facility_id', $id)->first();
        
        if (!$facility) {
            return redirect()->route('admin.facilities.index')->with('error', 'Facility not found.');
        }

        DB::table('facilities')->where('facility_id', $id)->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Facility deleted successfully.');
    }

    public function setHours(Request $request)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'facility_id' => 'required|integer|exists:facilities,facility_id',
            'start_hour' => 'required|date_format:H:i',
            'end_hour' => 'required|date_format:H:i',
            'description' => 'nullable|string|max:255',
        ]);

        // Create a new access rule for this facility
        $ruleId = DB::table('access_rules')->insertGetId([
            
            'description' => $validated['description'],
            'start_hour' => $validated['start_hour'],
            'end_hour' => $validated['end_hour'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Link the facility to the new access rule
        DB::table('facilities')->where('facility_id', $validated['facility_id'])->update([
            'rule_id' => $ruleId,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.facilities.index')->with('success', 'Operation hours set successfully.');
    }

    private function authorizeAdmin(): void
    {
        $user = auth()->user();
        if (!$user || strtolower($user->role) !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }
}


