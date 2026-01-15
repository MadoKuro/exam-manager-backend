<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use App\Models\Group;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get student users
        $studentUsers = User::where('role', 'student')->get();

        // Get first group for assignment
        $groups = Group::all();

        foreach ($studentUsers as $index => $user) {
            Student::create([
                'user_id' => $user->id,
                'group_id' => $groups[$index % $groups->count()]->id,
                'student_number' => 'STU' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                'enrollment_date' => now()->subYears(rand(0, 2))->subMonths(rand(0, 11)),
            ]);
        }
    }
}
