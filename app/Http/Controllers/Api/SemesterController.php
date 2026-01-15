<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    /**
     * Display a listing of semesters.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Semester::with(['year', 'levels']);

        if ($request->has('year_id')) {
            $query->where('year_id', $request->year_id);
        }

        $semesters = $query->orderBy('start_date', 'desc')->get();

        return response()->json([
            'data' => $semesters,
            'meta' => ['total' => $semesters->count()],
        ]);
    }

    /**
     * Store a newly created semester.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year_id' => 'required|exists:years,id',
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $semester = Semester::create($validated);

        return response()->json([
            'data' => $semester->load('year'),
            'message' => 'Semester created successfully',
        ], 201);
    }

    /**
     * Display the specified semester.
     */
    public function show(Semester $semester): JsonResponse
    {
        return response()->json([
            'data' => $semester->load(['year', 'levels']),
        ]);
    }

    /**
     * Update the specified semester.
     */
    public function update(Request $request, Semester $semester): JsonResponse
    {
        $validated = $request->validate([
            'year_id' => 'sometimes|required|exists:years,id',
            'name' => 'sometimes|required|string|max:255',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after:start_date',
        ]);

        $semester->update($validated);

        return response()->json([
            'data' => $semester->load('year'),
            'message' => 'Semester updated successfully',
        ]);
    }

    /**
     * Remove the specified semester.
     */
    public function destroy(Semester $semester): JsonResponse
    {
        $semester->delete();

        return response()->json([
            'message' => 'Semester deleted successfully',
        ]);
    }
}
