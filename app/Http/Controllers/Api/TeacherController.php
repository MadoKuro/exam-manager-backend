<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    /**
     * Display a listing of teachers.
     */
    public function index(): JsonResponse
    {
        $teachers = Teacher::with(['user', 'modules'])->get()->map(function ($teacher) {
            return [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'email' => $teacher->email,
                'department' => $teacher->department,
                'phone' => $teacher->phone,
                'office' => $teacher->office,
                'modules' => $teacher->modules,
            ];
        });

        return response()->json([
            'data' => $teachers,
            'meta' => ['total' => $teachers->count()],
        ]);
    }

    /**
     * Store a newly created teacher.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'sometimes|string|min:8',
            'department' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'office' => 'nullable|string|max:100',
        ]);

        $teacher = DB::transaction(function () use ($validated) {
            // Create user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password'] ?? 'password'),
                'role' => 'teacher',
            ]);

            // Create teacher profile
            return Teacher::create([
                'user_id' => $user->id,
                'department' => $validated['department'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'office' => $validated['office'] ?? null,
            ]);
        });

        return response()->json([
            'data' => [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'email' => $teacher->email,
                'department' => $teacher->department,
                'phone' => $teacher->phone,
                'office' => $teacher->office,
            ],
            'message' => 'Teacher created successfully',
        ], 201);
    }

    /**
     * Display the specified teacher.
     */
    public function show(Teacher $teacher): JsonResponse
    {
        return response()->json([
            'data' => [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'email' => $teacher->email,
                'department' => $teacher->department,
                'phone' => $teacher->phone,
                'office' => $teacher->office,
                'modules' => $teacher->modules,
            ],
        ]);
    }

    /**
     * Update the specified teacher.
     */
    public function update(Request $request, Teacher $teacher): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $teacher->user_id,
            'department' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'office' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($validated, $teacher) {
            // Update user if name or email changed
            if (isset($validated['name']) || isset($validated['email'])) {
                $teacher->user->update([
                    'name' => $validated['name'] ?? $teacher->user->name,
                    'email' => $validated['email'] ?? $teacher->user->email,
                ]);
            }

            // Update teacher profile
            $teacher->update([
                'department' => $validated['department'] ?? $teacher->department,
                'phone' => $validated['phone'] ?? $teacher->phone,
                'office' => $validated['office'] ?? $teacher->office,
            ]);
        });

        $teacher->refresh();

        return response()->json([
            'data' => [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'email' => $teacher->email,
                'department' => $teacher->department,
                'phone' => $teacher->phone,
                'office' => $teacher->office,
            ],
            'message' => 'Teacher updated successfully',
        ]);
    }

    /**
     * Remove the specified teacher.
     */
    public function destroy(Teacher $teacher): JsonResponse
    {
        // Deleting the user will cascade to teacher due to FK
        $teacher->user->delete();

        return response()->json([
            'message' => 'Teacher deleted successfully',
        ]);
    }

    /**
     * Import multiple teachers.
     */
    public function import(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'teachers' => 'required|array',
            'teachers.*.name' => 'required|string|max:255',
            'teachers.*.email' => 'required|email|unique:users,email',
            'teachers.*.department' => 'nullable|string|max:255',
            'teachers.*.phone' => 'nullable|string|max:50',
            'teachers.*.office' => 'nullable|string|max:100',
        ]);

        $imported = DB::transaction(function () use ($validated) {
            $teachers = [];
            foreach ($validated['teachers'] as $data) {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make('password'),
                    'role' => 'teacher',
                ]);

                $teachers[] = Teacher::create([
                    'user_id' => $user->id,
                    'department' => $data['department'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'office' => $data['office'] ?? null,
                ]);
            }
            return $teachers;
        });

        return response()->json([
            'data' => $imported,
            'message' => count($imported) . ' teachers imported successfully',
        ], 201);
    }
}
