<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Display a listing of students.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Student::with(['user', 'group', 'specialization']);

        if ($request->has('group_id')) {
            $query->where('group_id', $request->group_id);
        }

        $students = $query->get()->map(function ($student) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'student_number' => $student->student_number,
                'group_id' => $student->group_id,
                'group' => $student->group,
                'specialization_id' => $student->specialization_id,
                'specialization' => $student->specialization,
                'enrollment_date' => $student->enrollment_date?->format('Y-m-d'),
            ];
        });

        return response()->json([
            'data' => $students,
            'meta' => ['total' => $students->count()],
        ]);
    }

    /**
     * Store a newly created student.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'sometimes|string|min:8',
            'student_number' => 'required|string|unique:students,student_number',
            'group_id' => 'nullable|exists:groups,id',
            'specialization_id' => 'nullable|exists:specializations,id',
            'enrollment_date' => 'nullable|date',
        ]);

        $student = DB::transaction(function () use ($validated) {
            // Create user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password'] ?? 'password'),
                'role' => 'student',
            ]);

            // Create student profile
            return Student::create([
                'user_id' => $user->id,
                'student_number' => $validated['student_number'],
                'group_id' => $validated['group_id'] ?? null,
                'specialization_id' => $validated['specialization_id'] ?? null,
                'enrollment_date' => $validated['enrollment_date'] ?? now(),
            ]);
        });

        $student->load('specialization');

        return response()->json([
            'data' => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'student_number' => $student->student_number,
                'group_id' => $student->group_id,
                'specialization_id' => $student->specialization_id,
                'specialization' => $student->specialization,
                'enrollment_date' => $student->enrollment_date?->format('Y-m-d'),
            ],
            'message' => 'Student created successfully',
        ], 201);
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student): JsonResponse
    {
        $student->load(['group', 'specialization']);

        return response()->json([
            'data' => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'student_number' => $student->student_number,
                'group_id' => $student->group_id,
                'group' => $student->group,
                'specialization_id' => $student->specialization_id,
                'specialization' => $student->specialization,
                'enrollment_date' => $student->enrollment_date?->format('Y-m-d'),
            ],
        ]);
    }

    /**
     * Update the specified student.
     */
    public function update(Request $request, Student $student): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $student->user_id,
            'student_number' => 'sometimes|required|string|unique:students,student_number,' . $student->id,
            'group_id' => 'nullable|exists:groups,id',
            'specialization_id' => 'nullable|exists:specializations,id',
            'enrollment_date' => 'nullable|date',
        ]);

        DB::transaction(function () use ($validated, $student) {
            // Update user if name or email changed
            if (isset($validated['name']) || isset($validated['email'])) {
                $student->user->update([
                    'name' => $validated['name'] ?? $student->user->name,
                    'email' => $validated['email'] ?? $student->user->email,
                ]);
            }

            // Update student profile
            $student->update([
                'student_number' => $validated['student_number'] ?? $student->student_number,
                'group_id' => array_key_exists('group_id', $validated) ? $validated['group_id'] : $student->group_id,
                'specialization_id' => array_key_exists('specialization_id', $validated) ? $validated['specialization_id'] : $student->specialization_id,
                'enrollment_date' => $validated['enrollment_date'] ?? $student->enrollment_date,
            ]);
        });

        $student->refresh();
        $student->load('specialization');

        return response()->json([
            'data' => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'student_number' => $student->student_number,
                'group_id' => $student->group_id,
                'specialization_id' => $student->specialization_id,
                'specialization' => $student->specialization,
                'enrollment_date' => $student->enrollment_date?->format('Y-m-d'),
            ],
            'message' => 'Student updated successfully',
        ]);
    }

    /**
     * Remove the specified student.
     */
    public function destroy(Student $student): JsonResponse
    {
        DB::transaction(function () use ($student) {
            $user = $student->user;
            $student->delete();
            $user->delete();
        });

        return response()->json([
            'message' => 'Student deleted successfully',
        ]);
    }

    /**
     * Bulk import students.
     */
    public function import(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'students' => 'required|array',
            'students.*.name' => 'required|string|max:255',
            'students.*.email' => 'required|email|unique:users,email',
            'students.*.student_number' => 'required|string|unique:students,student_number',
            'students.*.group_id' => 'nullable|exists:groups,id',
            'students.*.specialization_id' => 'nullable|exists:specializations,id',
        ]);

        $created = [];

        DB::transaction(function () use ($validated, &$created) {
            foreach ($validated['students'] as $data) {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make('password'),
                    'role' => 'student',
                ]);

                $student = Student::create([
                    'user_id' => $user->id,
                    'student_number' => $data['student_number'],
                    'group_id' => $data['group_id'] ?? null,
                    'specialization_id' => $data['specialization_id'] ?? null,
                    'enrollment_date' => now(),
                ]);

                $created[] = [
                    'id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                    'student_number' => $student->student_number,
                ];
            }
        });

        return response()->json([
            'data' => $created,
            'message' => count($created) . ' students imported successfully',
        ], 201);
    }
}
