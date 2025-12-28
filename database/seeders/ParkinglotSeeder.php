<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParkinglotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Generate identical layout for Towers A, B, and C
        $towers = ['A', 'B', 'C'];

        $levels = [];
        // Level G: 24 resident units * 2 slots each = 48 slots per tower
        $levels[] = ['label' => 'G', 'slots' => 48, 'ground' => true];

        $levelCodes = ['1A', '1B', '2A', '2B', '3A', '3B', '4A', '4B', '5A', '5B', '6A', '6B', '7A', '7B', '8A', '8B'];

        foreach ($levelCodes as $code) {
            $levels[] = ['label' => $code, 'slots' => 66, 'ground' => false];
        }

        $data = [];

        foreach ($towers as $tower) {
            $baseNumber = 1;

            foreach ($levels as $level) {
                $label = $level['label'];
                $totalSlots = $level['slots'];

                if ($level['ground']) {
                    // All slots on Level G are resident-only
                    $residentUnits = intdiv($totalSlots, 2);
                    for ($i = 0; $i < $residentUnits; $i++) {
                        $number = str_pad((string)$baseNumber, 3, '0', STR_PAD_LEFT);
                        $location = 'Tower ' . $tower . ' - ' . $label;

                        $data[] = [
                            'lot_no' => $label . '-' . $number,
                            'type' => 'resident',
                            'status' => 'occupied',
                            'location' => $location,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        $data[] = [
                            'lot_no' => $label . '-' . $number . 'A',
                            'type' => 'resident',
                            'status' => 'occupied',
                            'location' => $location,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        $baseNumber++;
                    }
                } else {
                    $residentUnits = 24;
                    $residentSlots = $residentUnits * 2;
                    $visitorSlots = $totalSlots - $residentSlots;

                    for ($i = 0; $i < $residentUnits; $i++) {
                        $number = str_pad((string)$baseNumber, 3, '0', STR_PAD_LEFT);
                        $location = 'Tower ' . $tower . ' - ' . $label;

                        $data[] = [
                            'lot_no' => $label . '-' . $number,
                            'type' => 'resident',
                            'status' => 'occupied',
                            'location' => $location,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        $data[] = [
                            'lot_no' => $label . '-' . $number . 'A',
                            'type' => 'resident',
                            'status' => 'occupied',
                            'location' => $location,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        $baseNumber++;
                    }

                    for ($i = 0; $i < $visitorSlots; $i++) {
                        $number = str_pad((string)$baseNumber, 3, '0', STR_PAD_LEFT);
                        $location = 'Tower ' . $tower . ' - ' . $label;

                        $data[] = [
                            'lot_no' => $number,
                            'type' => 'visitor',
                            'status' => 'available',
                            'location' => $location,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        $baseNumber++;
                    }
                }
            }
        }

        DB::table('parkinglot')->insert($data);
    }
}
