<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Level;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    /**
     * Display a listing of levels.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Level::with(['semester', 'groups', 'modules']);

        if ($request->has('semester_id')) {
            $query->where('semester_id', $request->semester_id);
        }

        $levels = $query->orderBy('name')->get();

        return response()->json([
            'data' => $levels,
            'meta' => ['total' => $levels->count()],
        ]);
    }

    /**
     * Store a newly created level.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50',
        ]);

        $level = Level::create($validated);

        return response()->json([
            'data' => $level->load('semester'),
            'message' => 'Level created successfully',
        ], 201);
    }

    /**
     * Display the specified level.
     */
    public function show(Level $level): JsonResponse
    {
        return response()->json([
            'data' => $level->load(['semester', 'groups', 'modules']),
        ]);
    }

    /**
     * Update the specified level.
     */
    public function update(Request $request, Level $level): JsonResponse
    {
        $validated = $request->validate([
            'semester_id' => 'sometimes|required|exists:semesters,id',
            'name' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|max:50',
        ]);

        $level->update($validated);

        return response()->json([
            'data' => $level->load('semester'),
            'message' => 'Level updated successfully',
        ]);
    }

    /**
     * Remove the specified level.
     */
    public function destroy(Level $level): JsonResponse
    {
        $level->delete();

        return response()->json([
            'message' => 'Level deleted successfully',
        ]);
    }
}
