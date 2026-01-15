<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Module;
use App\Models\Room;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = Module::all();
        $rooms = Room::all();
        $teachers = Teacher::all();

        if ($modules->isEmpty() || $rooms->isEmpty()) {
            return;
        }

        $examDates = [
            '2026-01-15',
            '2026-01-17',
            '2026-01-20',
            '2026-01-22',
            '2026-01-24',
        ];

        $startTimes = ['08:00', '10:00', '14:00', '16:00'];
        $types = ['Written', 'Oral', 'Written', 'Practical'];

        foreach ($modules->take(5) as $index => $module) {
            $exam = Exam::create([
                'module_id' => $module->id,
                'date' => $examDates[$index],
                'start_time' => $startTimes[$index % count($startTimes)],
                'duration' => 120,
                'type' => $types[$index % count($types)],
                'notes' => null,
            ]);

            // Attach 1-2 rooms
            $roomsToAttach = $rooms->random(rand(1, 2))->pluck('id')->toArray();
            $exam->rooms()->attach($roomsToAttach);

            // Attach 1-2 surveillants (excluding module teacher)
            $availableTeachers = $teachers->where('id', '!=', $module->teacher_id);
            if ($availableTeachers->count() > 0) {
                $surveillantsToAttach = $availableTeachers
                    ->random(min(2, $availableTeachers->count()))
                    ->pluck('id')
                    ->toArray();
                $exam->surveillants()->attach($surveillantsToAttach);
            }
        }
    }
}
