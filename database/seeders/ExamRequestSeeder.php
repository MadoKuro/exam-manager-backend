<?php

namespace Database\Seeders;

use App\Models\ExamRequest;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class ExamRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = Teacher::all();

        if ($teachers->isEmpty()) {
            return;
        }

        $requests = [
            [
                'module_name' => 'CS101 - Intro to Computer Science',
                'date' => '2026-01-25',
                'time' => '09:00',
                'duration' => 120,
                'room' => 'A101',
                'status' => 'Pending',
            ],
            [
                'module_name' => 'DB201 - Database Systems',
                'date' => '2026-01-28',
                'time' => '14:00',
                'duration' => 90,
                'room' => 'B205',
                'status' => 'Approved',
            ],
            [
                'module_name' => 'ALG102 - Algorithms & Data Structures',
                'date' => '2026-01-30',
                'time' => '10:30',
                'duration' => 150,
                'room' => 'C103',
                'status' => 'Pending',
            ],
            [
                'module_name' => 'WEB301 - Web Development',
                'date' => '2026-02-01',
                'time' => '13:00',
                'duration' => 120,
                'room' => 'A202',
                'status' => 'Approved',
            ],
        ];

        foreach ($requests as $index => $requestData) {
            ExamRequest::create([
                'teacher_id' => $teachers[$index % $teachers->count()]->id,
                'module_name' => $requestData['module_name'],
                'date' => $requestData['date'],
                'time' => $requestData['time'],
                'duration' => $requestData['duration'],
                'room' => $requestData['room'],
                'status' => $requestData['status'],
            ]);
        }
    }
}
