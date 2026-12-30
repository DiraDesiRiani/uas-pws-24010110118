<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'customer@studio.test'],
            [
                'name' => 'Customer Demo',
                'password' => bcrypt('password'),
            ]
        );

        $roomA = Room::where('name', 'Studio A - Reguler')->first() ?? Room::first();
        $roomB = Room::where('name', 'Studio B - Deluxe')->first() ?? $roomA;

        if (! $roomA) {
            return;
        }

        $bookings = [
            [
                'user_id' => $user->id,
                'room_id' => $roomA->id,
                'booking_date' => '2027-01-05',
                'start_time' => '14:00:00',
                'end_time' => '16:00:00',
                'duration_hours' => 2,
                'total_price' => $roomA->hourly_rate * 2,
                'status' => 'confirmed',
                'notes' => 'Latihan band rutin',
            ],
            [
                'user_id' => $user->id,
                'room_id' => $roomB->id,
                'booking_date' => '2027-01-06',
                'start_time' => '19:00:00',
                'end_time' => '21:00:00',
                'duration_hours' => 2,
                'total_price' => $roomB->hourly_rate * 2,
                'status' => 'pending',
                'notes' => 'Rekaman demo akustik',
            ],
        ];

        foreach ($bookings as $booking) {
            Booking::firstOrCreate(
                [
                    'user_id' => $booking['user_id'],
                    'room_id' => $booking['room_id'],
                    'booking_date' => $booking['booking_date'],
                    'start_time' => $booking['start_time'],
                ],
                $booking
            );
        }
    }
}