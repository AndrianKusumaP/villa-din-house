<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            [
                'location_name' => 'Jimbaran',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_name' => 'Jembrana',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('locations')->insert($locations);
    }
}
