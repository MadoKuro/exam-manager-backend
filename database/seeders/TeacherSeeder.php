<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get teacher users (skip admin, get users with teacher role)
        $teacherUsers = User::where('role', 'teacher')->get();

        $departments = ['Computer Science', 'Mathematics', 'Physics'];
        $offices = ['A101', 'B202', 'C303'];

        foreach ($teacherUsers as $index => $user) {
            Teacher::create([
                'user_id' => $user->id,
                'department' => $departments[$index % count($departments)],
                'phone' => '+1-555-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'office' => $offices[$index % count($offices)],
            ]);
        }
    }
}
