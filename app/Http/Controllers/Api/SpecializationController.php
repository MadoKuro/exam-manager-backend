<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Specialization;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SpecializationController extends Controller
{
    /**
     * Display a listing of specializations.
     */
    public function index(): JsonResponse
    {
        $specializations = Specialization::orderBy('name')->get()->map(function ($spec) {
            return [
                'id' => $spec->id,
                'name' => $spec->name,
                'code' => $spec->code,
                'description' => $spec->description,
            ];
        });

        return response()->json([
            'data' => $specializations,
        ]);
    }

    /**
     * Store a newly created specialization.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:specializations,name',
            'code' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        $specialization = Specialization::create($validated);

        return response()->json([
            'data' => [
                'id' => $specialization->id,
                'name' => $specialization->name,
                'code' => $specialization->code,
                'description' => $specialization->description,
            ],
            'message' => 'Specialization created successfully',
        ], 201);
    }

    /**
     * Display the specified specialization.
     */
    public function show(Specialization $specialization): JsonResponse
    {
        return response()->json([
            'data' => [
                'id' => $specialization->id,
                'name' => $specialization->name,
                'code' => $specialization->code,
                'description' => $specialization->description,
            ],
        ]);
    }

    /**
     * Update the specified specialization.
     */
    public function update(Request $request, Specialization $specialization): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:specializations,name,' . $specialization->id,
            'code' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        $specialization->update($validated);

        return response()->json([
            'data' => [
                'id' => $specialization->id,
                'name' => $specialization->name,
                'code' => $specialization->code,
                'description' => $specialization->description,
            ],
            'message' => 'Specialization updated successfully',
        ]);
    }

    /**
     * Remove the specified specialization.
     */
    public function destroy(Specialization $specialization): JsonResponse
    {
        // Check if any students have this specialization
        if ($specialization->students()->exists()) {
            return response()->json([
                'message' => 'Cannot delete specialization that is assigned to students',
            ], 422);
        }

        $specialization->delete();

        return response()->json([
            'message' => 'Specialization deleted successfully',
        ]);
    }
}
