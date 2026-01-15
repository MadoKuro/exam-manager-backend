<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    /**
     * Display a listing of groups.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Group::with(['level', 'students']);

        if ($request->has('level_id')) {
            $query->where('level_id', $request->level_id);
        }

        $groups = $query->orderBy('name')->get();

        return response()->json([
            'data' => $groups,
            'meta' => ['total' => $groups->count()],
        ]);
    }

    /**
     * Store a newly created group.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'level_id' => 'required|exists:levels,id',
            'name' => 'required|string|max:255',
            'capacity' => 'integer|min:1',
        ]);

        $group = Group::create($validated);

        return response()->json([
            'data' => $group->load('level'),
            'message' => 'Group created successfully',
        ], 201);
    }

    /**
     * Display the specified group.
     */
    public function show(Group $group): JsonResponse
    {
        return response()->json([
            'data' => $group->load(['level', 'students']),
        ]);
    }

    /**
     * Update the specified group.
     */
    public function update(Request $request, Group $group): JsonResponse
    {
        $validated = $request->validate([
            'level_id' => 'sometimes|required|exists:levels,id',
            'name' => 'sometimes|required|string|max:255',
            'capacity' => 'integer|min:1',
        ]);

        $group->update($validated);

        return response()->json([
            'data' => $group->load('level'),
            'message' => 'Group updated successfully',
        ]);
    }

    /**
     * Remove the specified group.
     */
    public function destroy(Group $group): JsonResponse
    {
        $group->delete();

        return response()->json([
            'message' => 'Group deleted successfully',
        ]);
    }
}
