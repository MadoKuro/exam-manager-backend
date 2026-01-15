<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call seeders in order (respecting foreign key dependencies)
        $this->call([
            UserSeeder::class,
            AcademicSeeder::class,
            TeacherSeeder::class,
            StudentSeeder::class,
            RoomSeeder::class,
            ModuleSeeder::class,
            ExamSeeder::class,
            ExamRequestSeeder::class,
            NotificationSeeder::class,
        ]);
    }
}
