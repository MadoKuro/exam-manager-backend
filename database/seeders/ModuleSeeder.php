<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Teacher;
use App\Models\Level;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = Teacher::all();
        $levels = Level::all();

        $modules = [
            ['name' => 'Introduction to Computer Science', 'code' => 'CS101', 'credits' => 4],
            ['name' => 'Database Systems', 'code' => 'DB201', 'credits' => 3],
            ['name' => 'Algorithms & Data Structures', 'code' => 'ALG102', 'credits' => 4],
            ['name' => 'Web Development', 'code' => 'WEB301', 'credits' => 3],
            ['name' => 'Operating Systems', 'code' => 'OS202', 'credits' => 3],
            ['name' => 'Computer Networks', 'code' => 'NET301', 'credits' => 3],
            ['name' => 'Software Engineering', 'code' => 'SE401', 'credits' => 4],
            ['name' => 'Machine Learning', 'code' => 'ML501', 'credits' => 4],
        ];

        foreach ($modules as $index => $moduleData) {
            Module::create([
                'name' => $moduleData['name'],
                'code' => $moduleData['code'],
                'credits' => $moduleData['credits'],
                'teacher_id' => $teachers->count() > 0 
                    ? $teachers[$index % $teachers->count()]->id 
                    : null,
                'level_id' => $levels->count() > 0 
                    ? $levels[$index % $levels->count()]->id 
                    : null,
                'description' => "Course description for {$moduleData['name']}",
            ]);
        }
    }
}
