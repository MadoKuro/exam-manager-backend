<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Year;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class YearController extends Controller
{
    /**
     * Display a listing of years.
     */
    public function index(): JsonResponse
    {
        $years = Year::with('semesters')->orderBy('start_date', 'desc')->get();

        return response()->json([
            'data' => $years,
            'meta' => ['total' => $years->count()],
        ]);
    }

    /**
     * Store a newly created year.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        $year = Year::create($validated);

        return response()->json([
            'data' => $year,
            'message' => 'Year created successfully',
        ], 201);
    }

    /**
     * Display the specified year.
     */
    public function show(Year $year): JsonResponse
    {
        return response()->json([
            'data' => $year->load('semesters'),
        ]);
    }

    /**
     * Update the specified year.
     */
    public function update(Request $request, Year $year): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after:start_date',
            'is_active' => 'boolean',
        ]);

        $year->update($validated);

        return response()->json([
            'data' => $year,
            'message' => 'Year updated successfully',
        ]);
    }

    /**
     * Remove the specified year.
     */
    public function destroy(Year $year): JsonResponse
    {
        $year->delete();

        return response()->json([
            'message' => 'Year deleted successfully',
        ]);
    }
}
