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
            ['name' => 'A101', 'building' => 'Building A', 'capacity' => 50, 'type' => 'classroom'],
            ['name' => 'A102', 'building' => 'Building A', 'capacity' => 30, 'type' => 'classroom'],
            ['name' => 'A201', 'building' => 'Building A', 'capacity' => 40, 'type' => 'classroom'],
            ['name' => 'A202', 'building' => 'Building A', 'capacity' => 35, 'type' => 'classroom'],
            ['name' => 'B101', 'building' => 'Building B', 'capacity' => 200, 'type' => 'amphitheater'],
            ['name' => 'B205', 'building' => 'Building B', 'capacity' => 150, 'type' => 'amphitheater'],
            ['name' => 'C103', 'building' => 'Building C', 'capacity' => 25, 'type' => 'lab'],
            ['name' => 'C104', 'building' => 'Building C', 'capacity' => 25, 'type' => 'lab'],
            ['name' => 'D101', 'building' => 'Building D', 'capacity' => 100, 'type' => 'amphitheater'],
        ];

        foreach ($rooms as $roomData) {
            Room::create($roomData);
        }
    }
}
