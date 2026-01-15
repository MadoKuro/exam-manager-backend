<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Teacher users (will be linked to teacher profiles)
        User::create([
            'name' => 'John Doe',
            'email' => 'teacher@teacher.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane.smith@university.edu',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        User::create([
            'name' => 'Robert Johnson',
            'email' => 'robert.johnson@university.edu',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        // Student users (will be linked to student profiles)
        User::create([
            'name' => 'Student User',
            'email' => 'student@student.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        User::create([
            'name' => 'Alice Martin',
            'email' => 'alice.martin@student.edu',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        User::create([
            'name' => 'Bob Wilson',
            'email' => 'bob.wilson@student.edu',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
    }
}
