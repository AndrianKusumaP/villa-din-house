<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            // Location Jimbaran
            [
                'name' => 'Room A',
                'type' => 'Standard',
                'status' => 'available',
                'capacity' => 2,
                'facilities' => 'Free Parking, Free Wi-Fi, AC, Dapur, Mesin Cuci, Lemari, Toilet, Shower, Double Bed',
                'price_per_night' => 350000.00,
                'location_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Room B',
                'type' => 'Standard',
                'status' => 'available',
                'capacity' => 2,
                'facilities' => 'Free Parking, Free Wi-Fi, AC, Dapur, Mesin Cuci, Lemari, Toilet, Shower, Double Bed',
                'price_per_night' => 350000.00,
                'location_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Room C',
                'type' => 'Superior',
                'status' => 'available',
                'capacity' => 2,
                'facilities' => 'Free Parking, Free Wi-Fi, AC, Dapur, Mesin Cuci, Lemari, Toilet, Shower, Double Bed',
                'price_per_night' => 400000.00,
                'location_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Location Jembrana
            [
                'name' => 'Room A',
                'type' => 'Deluxe',
                'status' => 'available',
                'capacity' => 2,
                'facilities' => 'Shower, Toilet, Lemari, Free Parking, Free Wi-Fi, AC, Dapur, Mesin Cuci, Bathub, Double Bed',
                'price_per_night' => 600000.00,
                'location_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Room B',
                'type' => 'Suite',
                'status' => 'available',
                'capacity' => 2,
                'facilities' => 'Shower, Toilet, Lemari, Free Parking, Free Wi-Fi, AC, Dapur, Mesin Cuci, Bathub, Meja Makan, Ruang Makan, Double Bed',
                'price_per_night' => 700000.00,
                'location_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('rooms')->insert($rooms);
    }
}
