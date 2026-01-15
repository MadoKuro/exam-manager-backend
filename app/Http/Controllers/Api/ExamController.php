<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    /**
     * Display a listing of exams.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Exam::with(['module.teacher.user', 'rooms', 'surveillants.user', 'groups']);

        // Filter by date range
        if ($request->has('start_date')) {
            $query->where('date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }

        // Filter by module
        if ($request->has('module_id')) {
            $query->where('module_id', $request->module_id);
        }

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $exams = $query->orderBy('date')->orderBy('start_time')->get()->map(function ($exam) {
            return [
                'id' => $exam->id,
                'moduleId' => $exam->module_id,
                'module_id' => $exam->module_id,
                'module' => $exam->module,
                'date' => $exam->date->format('Y-m-d'),
                'startTime' => $exam->start_time,
                'start_time' => $exam->start_time,
                'duration' => $exam->duration,
                'type' => $exam->type,
                'notes' => $exam->notes,
                'roomIds' => $exam->room_ids,
                'room_ids' => $exam->room_ids,
                'rooms' => $exam->rooms,
                'surveillantIds' => $exam->surveillant_ids,
                'surveillant_ids' => $exam->surveillant_ids,
                'surveillants' => $exam->surveillants->map(fn($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                ]),
                'groupIds' => $exam->group_ids,
                'group_ids' => $exam->group_ids,
                'groups' => $exam->groups,
                'status' => $exam->status ?? 'Scheduled', // Use actual status from database
            ];
        });

        return response()->json([
            'data' => $exams,
            'meta' => ['total' => $exams->count()],
        ]);
    }

    /**
     * Store a newly created exam.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'duration' => 'required|integer|min:30',
            'type' => 'in:final,midterm,quiz,practical,Written,Oral,Practical,TP,Online',
            'notes' => 'nullable|string',
            'room_ids' => 'array',
            'room_ids.*' => 'exists:rooms,id',
            'surveillant_ids' => 'array',
            'surveillant_ids.*' => 'exists:teachers,id',
            'group_ids' => 'array',
            'group_ids.*' => 'exists:groups,id',
        ]);

        $exam = Exam::create([
            'module_id' => $validated['module_id'],
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'duration' => $validated['duration'],
            'type' => $validated['type'] ?? 'final',
            'notes' => $validated['notes'] ?? null,
        ]);

        // Attach rooms
        if (!empty($validated['room_ids'])) {
            $exam->rooms()->attach($validated['room_ids']);
        }

        // Attach surveillants
        if (!empty($validated['surveillant_ids'])) {
            $exam->surveillants()->attach($validated['surveillant_ids']);
        }

        // Attach groups
        if (!empty($validated['group_ids'])) {
            $exam->groups()->attach($validated['group_ids']);
        }

        // Load relationships for response
        $exam->load(['module.teacher.user', 'rooms', 'surveillants.user', 'groups']);

        // Return transformed data matching index format
        return response()->json([
            'data' => [
                'id' => $exam->id,
                'moduleId' => $exam->module_id,
                'module_id' => $exam->module_id,
                'module' => $exam->module,
                'date' => $exam->date->format('Y-m-d'),
                'startTime' => $exam->start_time,
                'start_time' => $exam->start_time,
                'duration' => $exam->duration,
                'type' => $exam->type,
                'notes' => $exam->notes,
                'roomIds' => $exam->room_ids,
                'room_ids' => $exam->room_ids,
                'rooms' => $exam->rooms,
                'surveillantIds' => $exam->surveillant_ids,
                'surveillant_ids' => $exam->surveillant_ids,
                'surveillants' => $exam->surveillants->map(fn($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                ]),
                'groupIds' => $exam->group_ids,
                'group_ids' => $exam->group_ids,
                'groups' => $exam->groups,
                'status' => $exam->status ?? 'Scheduled',
            ],
            'message' => 'Exam created successfully',
        ], 201);
    }

    /**
     * Display the specified exam.
     */
    public function show(Exam $exam): JsonResponse
    {
        $exam->load(['module.teacher.user', 'rooms', 'surveillants.user', 'groups']);

        return response()->json([
            'data' => [
                'id' => $exam->id,
                'moduleId' => $exam->module_id,
                'module' => $exam->module,
                'date' => $exam->date->format('Y-m-d'),
                'startTime' => $exam->start_time,
                'duration' => $exam->duration,
                'type' => $exam->type,
                'notes' => $exam->notes,
                'roomIds' => $exam->room_ids,
                'rooms' => $exam->rooms,
                'surveillantIds' => $exam->surveillant_ids,
                'surveillants' => $exam->surveillants->map(fn($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                ]),
                'groupIds' => $exam->group_ids,
                'groups' => $exam->groups,
            ],
        ]);
    }

    /**
     * Update the specified exam.
     */
    public function update(Request $request, Exam $exam): JsonResponse
    {
        $validated = $request->validate([
            'module_id' => 'sometimes|required|exists:modules,id',
            'date' => 'sometimes|required|date',
            'start_time' => 'sometimes|required|date_format:H:i',
            'duration' => 'sometimes|required|integer|min:30',
            'type' => 'in:final,midterm,quiz,practical,Written,Oral,Practical,TP,Online',
            'notes' => 'nullable|string',
            'room_ids' => 'array',
            'room_ids.*' => 'exists:rooms,id',
            'surveillant_ids' => 'array',
            'surveillant_ids.*' => 'exists:teachers,id',
            'group_ids' => 'array',
            'group_ids.*' => 'exists:groups,id',
        ]);

        $exam->update([
            'module_id' => $validated['module_id'] ?? $exam->module_id,
            'date' => $validated['date'] ?? $exam->date,
            'start_time' => $validated['start_time'] ?? $exam->start_time,
            'duration' => $validated['duration'] ?? $exam->duration,
            'type' => $validated['type'] ?? $exam->type,
            'notes' => array_key_exists('notes', $validated) ? $validated['notes'] : $exam->notes,
        ]);

        // Sync rooms if provided
        if (array_key_exists('room_ids', $validated)) {
            $exam->rooms()->sync($validated['room_ids']);
        }

        // Sync surveillants if provided
        if (array_key_exists('surveillant_ids', $validated)) {
            $exam->surveillants()->sync($validated['surveillant_ids']);
        }

        // Sync groups if provided
        if (array_key_exists('group_ids', $validated)) {
            $exam->groups()->sync($validated['group_ids']);
        }

        // Load relationships for response
        $exam->load(['module.teacher.user', 'rooms', 'surveillants.user', 'groups']);

        // Return transformed data matching index format
        return response()->json([
            'data' => [
                'id' => $exam->id,
                'moduleId' => $exam->module_id,
                'module_id' => $exam->module_id,
                'module' => $exam->module,
                'date' => $exam->date->format('Y-m-d'),
                'startTime' => $exam->start_time,
                'start_time' => $exam->start_time,
                'duration' => $exam->duration,
                'type' => $exam->type,
                'notes' => $exam->notes,
                'roomIds' => $exam->room_ids,
                'room_ids' => $exam->room_ids,
                'rooms' => $exam->rooms,
                'surveillantIds' => $exam->surveillant_ids,
                'surveillant_ids' => $exam->surveillant_ids,
                'surveillants' => $exam->surveillants->map(fn($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                ]),
                'groupIds' => $exam->group_ids,
                'group_ids' => $exam->group_ids,
                'groups' => $exam->groups,
                'status' => $exam->status ?? 'Scheduled',
            ],
            'message' => 'Exam updated successfully',
        ]);
    }

    /**
     * Remove the specified exam.
     */
    public function destroy(Exam $exam): JsonResponse
    {
        $exam->delete();

        return response()->json([
            'message' => 'Exam deleted successfully',
        ]);
    }

    /**
     * Assign surveillants to an exam.
     */
    public function assignSurveillants(Request $request, Exam $exam): JsonResponse
    {
        $validated = $request->validate([
            'surveillant_ids' => 'required|array',
            'surveillant_ids.*' => 'exists:teachers,id',
        ]);

        $exam->surveillants()->sync($validated['surveillant_ids']);

        return response()->json([
            'data' => $exam->load(['surveillants.user']),
            'message' => 'Surveillants assigned successfully',
        ]);
    }
}
