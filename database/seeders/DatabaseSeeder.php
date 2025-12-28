<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $sampleNames = [
            'Alex Tan', 'Maria Garcia', 'John Smith', 'Aisha Khan', 'Liu Wei',
            'Sofia Rossi', 'David Kim', 'Fatima Ali', 'James Brown', 'Elena Petrova',
            'Omar Hassan', 'Isabella Martinez', 'Noah Johnson', 'Emma Wilson', 'Lucas Silva'
        ];

        // Core users: 1 admin, 1 guard
        $adminUserId = DB::table('users')->insertGetId([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'email_verified_at' => null,
            'password' => Hash::make('abcd1234'),
            'role' => 'admin',
            'remember_token' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $guardUserId = DB::table('users')->insertGetId([
            'name' => 'Guard User',
            'email' => 'guard@example.com',
            'email_verified_at' => null,
            'password' => Hash::make('abcd1234'),
            'role' => 'guard',
            'remember_token' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create a guard record
        DB::table('guards')->insert([
            'user_id' => $guardUserId,
            'id_num' => 1,
            'name' => 'Guard User',
            'shift' => 'morning',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create at least 10 residents + users
        $unitBaseLevel = 4;
        $residentIds = [];

        for ($i = 1; $i <= 10; $i++) {
            $name = $sampleNames[($i - 1) % count($sampleNames)];
            $userId = DB::table('users')->insertGetId([
                'name' => $name,
                'email' => 'resident' . $i . '@example.com',
                'email_verified_at' => null,
                'password' => Hash::make('abcd1234'),
                'role' => 'Resident',
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Simple unit pattern: A-0{level}-{house}
            $level = $unitBaseLevel + intdiv($i - 1, 2); // spread residents across levels
            $house = ($i - 1) % 2 + 1;
            $unitNo = sprintf('A-%02d-%02d', $level, $house);

            $residentType = $i <= 5 ? 'owner' : 'tenant';

            $residentId = DB::table('residents')->insertGetId([
                'user_id' => $userId,
                'name' => $name,
                'phone' => '0123' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'unit_no' => $unitNo,
                'vehicle_type' => null,
                'vehicle_no_plate' => null,
                'resident_type' => $residentType,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $residentIds[] = [
                'resident_id' => $residentId,
                'unit_no' => $unitNo,
                'resident_type' => $residentType,
            ];
        }

        // Create units and resident history
        $units = [];
        foreach ($residentIds as $index => $info) {
            $ownershipStatus = $info['resident_type'] === 'owner' ? 'owner' : 'rented';

            $unitId = DB::table('units')->insertGetId([
                'unit_number' => $info['unit_no'],
                'current_resident_id' => $info['resident_id'],
                'ownership_status' => $ownershipStatus,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $units[] = [
                'id' => $unitId,
                'unit_number' => $info['unit_no'],
                'resident_id' => $info['resident_id'],
                'resident_type' => $info['resident_type'],
            ];
        }

        // Owners table and resident history entries
        foreach ($units as $unit) {
            $now = now();

            if ($unit['resident_type'] === 'owner') {
                // Owner-occupied: owner is the current resident
                DB::table('owners')->insert([
                    'resident_id' => $unit['resident_id'],
                    'address' => 'Address for ' . $unit['unit_number'],
                    'additional_info' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('resident_history')->insert([
                    'unit_id' => $unit['id'],
                    'resident_id' => $unit['resident_id'],
                    'start_date' => $now->copy()->subYear(),
                    'end_date' => null,
                    'status' => 'owner',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                // Rented: create an owner record and history + tenant history
                // Create a user + resident entry for the owner of this unit
                $ownerUserId = DB::table('users')->insertGetId([
                    'name' => $sampleNames[($unit['id'] + 4) % count($sampleNames)],
                    'email' => 'owner_' . str_replace(['-', ' '], '_', strtolower($unit['unit_number'])) . '@example.com',
                    'email_verified_at' => null,
                    'password' => Hash::make('abcd1234'),
                    'role' => 'Resident',
                    'remember_token' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $ownerResidentId = DB::table('residents')->insertGetId([
                    'user_id' => $ownerUserId,
                    'name' => $sampleNames[($unit['id'] + 4) % count($sampleNames)],
                    'phone' => null,
                    'unit_no' => $unit['unit_number'],
                    'vehicle_type' => null,
                    'vehicle_no_plate' => null,
                    'resident_type' => 'owner',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('owners')->insert([
                    'resident_id' => $ownerResidentId,
                    'address' => 'Address for ' . $unit['unit_number'],
                    'additional_info' => 'Auto-seeded owner for rented unit.',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // Owner lived first
                DB::table('resident_history')->insert([
                    'unit_id' => $unit['id'],
                    'resident_id' => $ownerResidentId,
                    'start_date' => $now->copy()->subYears(2),
                    'end_date' => $now->copy()->subMonths(6),
                    'status' => 'owner',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // Then the seeded tenant moves in (current tenant)
                DB::table('resident_history')->insert([
                    'unit_id' => $unit['id'],
                    'resident_id' => $unit['resident_id'],
                    'start_date' => $now->copy()->subMonths(6),
                    'end_date' => null,
                    'status' => 'tenant',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Add extra rental history for a few units so multiple people have rented the same house
        $rentedUnits = array_values(array_filter($units, function ($u) {
            return $u['resident_type'] === 'tenant';
        }));

        // Take up to 3 rented units and create past tenants for each
        $sampleRentedUnits = array_slice($rentedUnits, 0, 3);

        foreach ($sampleRentedUnits as $index => $unit) {
            $now = now();

            // Create two previous tenants for this same unit with non-overlapping date ranges
            for ($n = 1; $n <= 2; $n++) {
                $nameIndex = ($index * 2 + $n + 6) % count($sampleNames);
                $personName = $sampleNames[$nameIndex];

                $tenantUserId = DB::table('users')->insertGetId([
                    'name' => $personName,
                    'email' => 'tenant' . (($index * 2) + $n) . '@example.com',
                    'email_verified_at' => null,
                    'password' => Hash::make('abcd1234'),
                    'role' => 'Resident',
                    'remember_token' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $pastTenantResidentId = DB::table('residents')->insertGetId([
                    'user_id' => $tenantUserId,
                    'name' => $personName,
                    'phone' => null,
                    'unit_no' => $unit['unit_number'],
                    'vehicle_type' => null,
                    'vehicle_no_plate' => null,
                    'resident_type' => 'past_tenant',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // Create a history window further in the past so it doesn't overlap the current tenant
                $startOffsetMonths = 6 + ($n * 6); // 12, 18 months ago, etc.
                $endOffsetMonths = 6 + (($n - 1) * 6); // 6, 12 months ago, etc.

                DB::table('resident_history')->insert([
                    'unit_id' => $unit['id'],
                    'resident_id' => $pastTenantResidentId,
                    'start_date' => $now->copy()->subMonths($startOffsetMonths),
                    'end_date' => $now->copy()->subMonths($endOffsetMonths),
                    'status' => 'past_tenant',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Seed houselots and parking lots
        $this->call([
            HouselotSeeder::class,
            ParkinglotSeeder::class,
        ]);
    }
}
