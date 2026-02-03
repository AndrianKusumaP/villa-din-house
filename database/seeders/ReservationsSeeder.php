<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReservationsSeeder extends Seeder
{
    public function run()
    {
        // Data kamar untuk referensi harga
        $rooms = [
            1 => [
                'name' => 'Room A',
                'type' => 'Standard',
                'price_per_night' => 350000,
                'location_id' => 1,
                'capacity' => 2
            ],
            2 => [
                'name' => 'Room B',
                'type' => 'Standard',
                'price_per_night' => 350000,
                'location_id' => 1,
                'capacity' => 2
            ],
            3 => [
                'name' => 'Room C',
                'type' => 'Superior',
                'price_per_night' => 400000,
                'location_id' => 1,
                'capacity' => 2
            ],
            4 => [
                'name' => 'Room A',
                'type' => 'Deluxe',
                'price_per_night' => 600000,
                'location_id' => 2,
                'capacity' => 2
            ],
            5 => [
                'name' => 'Room B',
                'type' => 'Suite',
                'price_per_night' => 700000,
                'location_id' => 2,
                'capacity' => 2
            ]
        ];

        // Data tamu untuk keperluan seeding
        $guests = [
            ['name' => 'John Doe', 'city' => 'Jakarta', 'country' => 'Indonesia'],
            ['name' => 'Jane Smith', 'city' => 'Surabaya', 'country' => 'Indonesia'],
            ['name' => 'Robert Johnson', 'city' => 'Bandung', 'country' => 'Indonesia'],
            ['name' => 'Lisa Wong', 'city' => 'Singapore', 'country' => 'Singapore'],
            ['name' => 'Michael Brown', 'city' => 'Kuala Lumpur', 'country' => 'Malaysia'],
            ['name' => 'Sarah Lee', 'city' => 'Bangkok', 'country' => 'Thailand'],
            ['name' => 'David Wilson', 'city' => 'Sydney', 'country' => 'Australia'],
            ['name' => 'Maria Garcia', 'city' => 'Manila', 'country' => 'Philippines'],
            ['name' => 'James Miller', 'city' => 'Tokyo', 'country' => 'Japan'],
            ['name' => 'Emily Davis', 'city' => 'Seoul', 'country' => 'South Korea'],
        ];

        // Data reservasi
        $reservations = [];

        // Untuk melacak reservasi per kamar agar tidak overlap
        $roomBookings = [
            1 => [],
            2 => [],
            3 => [],
            4 => [],
            5 => []
        ];

        $reservationId = 1;
        $currentYear = 2026;

        // Buat reservasi untuk setiap kamar
        for ($roomId = 1; $roomId <= 5; $roomId++) {
            $room = $rooms[$roomId];
            $reservationsPerRoom = rand(3, 6); // Masing-masing kamar punya 3-6 reservasi

            for ($i = 0; $i < $reservationsPerRoom; $i++) {
                $guest = $guests[array_rand($guests)];
                $email = strtolower(str_replace(' ', '.', $guest['name'])) . '@example.com';
                $phone = '+62' . rand(811, 899) . rand(1000000, 9999999);

                // Cari tanggal yang tidak overlap
                do {
                    $checkIn = Carbon::create($currentYear, rand(1, 12), rand(1, 20));
                    $nights = rand(1, 5);
                    $checkOut = $checkIn->copy()->addDays($nights);

                    $isOverlap = false;
                    foreach ($roomBookings[$roomId] as $booking) {
                        if (($checkIn >= $booking['check_in'] && $checkIn < $booking['check_out']) ||
                            ($checkOut > $booking['check_in'] && $checkOut <= $booking['check_out']) ||
                            ($checkIn <= $booking['check_in'] && $checkOut >= $booking['check_out'])
                        ) {
                            $isOverlap = true;
                            break;
                        }
                    }
                } while ($isOverlap);

                // Tambahkan ke tracking
                $roomBookings[$roomId][] = [
                    'check_in' => $checkIn->copy(),
                    'check_out' => $checkOut->copy()
                ];

                // Generate waktu check-in (antara 14:00 - 18:00)
                $checkInHour = rand(14, 18);
                $checkInMinute = rand(0, 3) * 15; // 0, 15, 30, atau 45
                $checkInTime = sprintf('%02d:%02d:00', $checkInHour, $checkInMinute);

                // Generate waktu check-out (antara 08:00 - 12:00)
                $checkOutHour = rand(8, 12);
                $checkOutMinute = rand(0, 3) * 15; // 0, 15, 30, atau 45
                $checkOutTime = sprintf('%02d:%02d:00', $checkOutHour, $checkOutMinute);

                // Pilih status secara random dengan probability tertentu
                $statusOptions = ['confirmed', 'cancelled', 'checked-in', 'checked-out'];
                $statusWeights = [40, 10, 20, 30]; // Persentase probability
                $status = $this->weightedRandom($statusOptions, $statusWeights);

                // Atur waktu check-in dan check-out berdasarkan status
                if ($status === 'confirmed') {
                    // Status confirmed: belum ada waktu check-in dan check-out
                    $checkInTime = null;
                    $checkOutTime = null;
                } elseif ($status === 'checked-in') {
                    // Status checked-in: hanya ada waktu check-in
                    $checkOutTime = null;
                }
                // Status checked-out: ada kedua waktu (check-in dan check-out)
                // Status cancelled: tidak ada waktu check-in dan check-out
                if ($status === 'cancelled') {
                    $checkInTime = null;
                    $checkOutTime = null;
                }

                // Hitung total price
                $totalPrice = $room['price_per_night'] * $nights;

                // Pilih payment status berdasarkan reservation status
                $paymentStatus = 'unpaid';
                if (in_array($status, ['confirmed', 'checked-in', 'checked-out'])) {
                    $paymentOptions = ['paid'];
                    $paymentStatus = $paymentOptions[array_rand($paymentOptions)];
                } elseif ($status == 'cancelled') {
                    $paymentStatus = 'unpaid';
                }

                // Special requests
                $specialRequests = null;
                if (rand(0, 1)) {
                    $requests = [
                        'Please provide extra towels',
                        'I need a late check-out if possible',
                        'Please prepare the room before 12 PM',
                        'I have food allergies, please take note',
                        'Need airport pickup service',
                        'Please prepare welcome drink',
                        'Room should be non-smoking',
                        'Need baby cot if available'
                    ];
                    $specialRequests = $requests[array_rand($requests)];
                }

                // Generate tanggal booking (1-30 hari sebelum check-in)
                $bookingDate = $checkIn->copy()->subDays(rand(1, 30));

                $reservations[] = [
                    'room_id' => $roomId,
                    'guest_name' => $guest['name'],
                    'phone' => $phone,
                    'email' => $email,
                    'address' => 'Jl. Example No. ' . rand(1, 100) . ', ' . $guest['city'],
                    'city' => $guest['city'],
                    'country' => $guest['country'],
                    'birth_date' => Carbon::now()->subYears(rand(20, 60))->subMonths(rand(0, 11))->subDays(rand(0, 30)),
                    'gender' => rand(0, 1) ? 'male' : 'female',
                    'document_type' => rand(0, 1) ? 'ktp' : 'passport',
                    'document_number' => $this->generateDocumentNumber(),
                    'check_in' => $checkIn->format('Y-m-d'),
                    'check_out' => $checkOut->format('Y-m-d'),
                    'check_in_time' => $checkInTime,
                    'check_out_time' => $checkOutTime,
                    'guests' => rand(1, min(2, $room['capacity'])), // Max sesuai kapasitas kamar
                    'nights' => $nights,
                    'status' => $status,
                    'payment_status' => $paymentStatus,
                    'total_price' => $totalPrice,
                    'special_requests' => $specialRequests,
                    'booking_date' => $bookingDate->format('Y-m-d'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $reservationId++;
            }
        }

        // Insert data ke database
        DB::table('reservations')->insert($reservations);

        $this->command->info('Reservations table seeded successfully!');
        $this->command->info('Total reservations created: ' . count($reservations));

        // Tampilkan summary per status
        $this->command->info("\nReservations per status:");
        $statusCounts = array_count_values(array_column($reservations, 'status'));
        foreach ($statusCounts as $status => $count) {
            $this->command->info("{$status}: {$count} reservations");
        }

        // Tampilkan summary per kamar
        $this->command->info("\nReservations per room:");
        foreach ($roomBookings as $roomId => $bookings) {
            $this->command->info("Room {$roomId}: " . count($bookings) . " reservations");
        }
    }

    /**
     * Fungsi untuk memilih item dengan probability berbeda
     */
    private function weightedRandom($items, $weights)
    {
        $totalWeight = array_sum($weights);
        $random = rand(1, $totalWeight);
        $currentWeight = 0;

        foreach ($items as $index => $item) {
            $currentWeight += $weights[$index];
            if ($random <= $currentWeight) {
                return $item;
            }
        }

        return $items[0];
    }

    /**
     * Fungsi untuk generate nomor dokumen
     */
    private function generateDocumentNumber()
    {
        if (rand(0, 1)) {
            // KTP format: 16 digit
            return rand(1000000000000000, 9999999999999999);
        } else {
            // Passport format: 9 karakter (2 huruf + 7 angka)
            $letters = chr(rand(65, 90)) . chr(rand(65, 90));
            $numbers = rand(1000000, 9999999);
            return $letters . $numbers;
        }
    }
}
