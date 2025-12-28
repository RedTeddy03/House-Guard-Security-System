<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HouselotSeeder extends Seeder
{
    public function run(): void
    {
        $towers = ['A', 'B', 'C'];
        $startLevel = 4;
        $endLevel = 40;
        $housesPerLevel = 20;

        $data = [];

        foreach ($towers as $tower) {
            for ($level = $startLevel; $level <= $endLevel; $level++) {
                for ($houseNo = 1; $houseNo <= $housesPerLevel; $houseNo++) {
                    $data[] = [
                        'tower'      => $tower,
                        'level'      => $level,
                        'unit_no'    => $houseNo,
                        'full_unit'  => $tower . '-' . $level . '-' . $houseNo,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        DB::table('houselots')->insert($data);
    }
}
