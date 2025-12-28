<?php

namespace App\Services;

use App\Models\Unit;
use App\Models\Resident;
use App\Models\ResidentHistory;
use App\Models\Owner;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class BulkInsertService
{
    public function processGuards(array $rows): array
    {
        $inserted = 0;
        $skipped = [];

        foreach ($rows as $index => $row) {
            $email = trim($row['email'] ?? '');

            if (DB::table('users')->where('email', $email)->exists()) {
                $skipped[] = $this->skipEntry($index, $row, 'Duplicate email');
                continue;
            }

            DB::transaction(function () use ($row, &$inserted, $index, &$skipped) {
                $now = now();

                $userId = DB::table('users')->insertGetId([
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'email_verified_at' => null,
                    'password' => Hash::make('abcd1234'),
                    'role' => 'Guard',
                    'remember_token' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $nextIdNum = (DB::table('guards')->max('id_num') ?? 0) + 1;

                DB::table('guards')->insert([
                    'user_id' => $userId,
                    'id_num' => $nextIdNum,
                    'name' => $row['name'],
                    'phone' => $row['phone'] ?? null,
                    'ic_number' => $row['ic_number'] ?? null,
                    'shift' => $row['shift'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $inserted++;
            });
        }

        return [
            'inserted' => $inserted,
            'skipped' => $skipped,
        ];
    }

    public function processResidents(array $rows): array
    {
        $inserted = 0;
        $skipped = [];

        foreach ($rows as $index => $row) {
            $email = trim($row['email'] ?? '');
            $unitNumber = trim($row['unit_number'] ?? '');
            $residentType = strtolower(trim($row['resident_type'] ?? ''));

            // Duplicate email
            if (DB::table('users')->where('email', $email)->exists()) {
                $skipped[] = $this->skipEntry($index, $row, 'Duplicate email');
                continue;
            }

            // Unit must exist in units table
            $unit = Unit::where('unit_number', $unitNumber)->first();
            if (!$unit) {
                $skipped[] = $this->skipEntry($index, $row, 'Unit does not exist in units table');
                continue;
            }

            // Same unit & same status already exists
            $exists = DB::table('residents')
                ->where('unit_no', $unitNumber)
                ->where('resident_type', $residentType)
                ->exists();
            if ($exists) {
                $skipped[] = $this->skipEntry($index, $row, 'Same unit & same status already exists');
                continue;
            }

            DB::transaction(function () use ($row, $unit, $residentType, &$inserted, $index, &$skipped) {
                $now = Carbon::now();

                $userId = DB::table('users')->insertGetId([
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'email_verified_at' => null,
                    'password' => Hash::make('abcd1234'),
                    'role' => 'Resident',
                    'remember_token' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $residentId = DB::table('residents')->insertGetId([
                    'user_id' => $userId,
                    'name' => $row['name'],
                    'phone' => $row['phone'] ?? null,
                    'unit_no' => $unit->unit_number,
                    'vehicle_type' => null,
                    'vehicle_no_plate' => null,
                    'resident_type' => $residentType,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // History
                ResidentHistory::create([
                    'unit_id' => $unit->id,
                    'resident_id' => $residentId,
                    'start_date' => $now,
                    'end_date' => null,
                    'status' => $residentType,
                ]);

                // Owners table link for owner-type
                if ($residentType === 'owner') {
                    Owner::create([
                        'resident_id' => $residentId,
                        'address' => 'Address for ' . $unit->unit_number,
                        'additional_info' => null,
                    ]);

                    $unit->ownership_status = 'owner';
                    $unit->current_resident_id = $residentId;
                    $unit->save();
                } else {
                    // tenant
                    $unit->ownership_status = 'rented';
                    $unit->current_resident_id = $residentId;
                    $unit->save();
                }

                $inserted++;
            });
        }

        return [
            'inserted' => $inserted,
            'skipped' => $skipped,
        ];
    }

    protected function skipEntry(int $index, array $row, string $reason): array
    {
        return [
            'row' => $index + 2, // +2 to account for header and 0-index
            'data' => $row,
            'reason' => $reason,
        ];
    }
}
