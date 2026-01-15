<?php

namespace Database\Seeders;

use App\Models\Year;
use App\Models\Semester;
use App\Models\Level;
use App\Models\Group;
use Illuminate\Database\Seeder;

class AcademicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Academic Years
        $year2024 = Year::create([
            'name' => '2024-2025',
            'start_date' => '2024-09-01',
            'end_date' => '2025-06-30',
            'is_active' => true,
        ]);

        $year2023 = Year::create([
            'name' => '2023-2024',
            'start_date' => '2023-09-01',
            'end_date' => '2024-06-30',
            'is_active' => false,
        ]);

        // Semesters for 2024-2025
        $fall2024 = Semester::create([
            'year_id' => $year2024->id,
            'name' => 'Fall 2024',
            'start_date' => '2024-09-01',
            'end_date' => '2025-01-31',
        ]);

        $spring2025 = Semester::create([
            'year_id' => $year2024->id,
            'name' => 'Spring 2025',
            'start_date' => '2025-02-01',
            'end_date' => '2025-06-30',
        ]);

        // Levels for Fall 2024
        $l1 = Level::create([
            'semester_id' => $fall2024->id,
            'name' => 'License 1',
            'code' => 'L1',
        ]);

        $l2 = Level::create([
            'semester_id' => $fall2024->id,
            'name' => 'License 2',
            'code' => 'L2',
        ]);

        $l3 = Level::create([
            'semester_id' => $fall2024->id,
            'name' => 'License 3',
            'code' => 'L3',
        ]);

        $m1 = Level::create([
            'semester_id' => $fall2024->id,
            'name' => 'Master 1',
            'code' => 'M1',
        ]);

        $m2 = Level::create([
            'semester_id' => $fall2024->id,
            'name' => 'Master 2',
            'code' => 'M2',
        ]);

        // Groups for each level
        foreach ([$l1, $l2, $l3] as $level) {
            Group::create([
                'level_id' => $level->id,
                'name' => 'Group A',
                'capacity' => 30,
            ]);

            Group::create([
                'level_id' => $level->id,
                'name' => 'Group B',
                'capacity' => 30,
            ]);
        }

        foreach ([$m1, $m2] as $level) {
            Group::create([
                'level_id' => $level->id,
                'name' => 'Group A',
                'capacity' => 25,
            ]);
        }
    }
}
