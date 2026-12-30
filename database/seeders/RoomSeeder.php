<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Studio A - Reguler',
                'hourly_rate' => 75000,
                'capacity' => 5,
                'facilities' => 'AC, Drum Pearl, 2 Guitar Amp, 1 Bass Amp, 2 Mic',
                'status' => 'available',
            ],
            [
                'name' => 'Studio B - Deluxe',
                'hourly_rate' => 120000,
                'capacity' => 8,
                'facilities' => 'AC, Drum Tama, 2 Guitar Amp Marshall, Bass Amp Ampeg, Keyboard Roland, 3 Mic',
                'status' => 'available',
            ],
            [
                'name' => 'Studio C - Akustik',
                'hourly_rate' => 55000,
                'capacity' => 4,
                'facilities' => 'AC, Cajon, 2 Mic Condenser, Mixer Mini',
                'status' => 'available',
            ],
        ];

        foreach ($rooms as $room) {
            Room::firstOrCreate(['name' => $room['name']], $room);
        }
    }
}