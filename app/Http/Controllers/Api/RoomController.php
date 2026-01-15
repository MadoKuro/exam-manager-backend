<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display a listing of rooms.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Room::query();

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('building')) {
            $query->where('building', $request->building);
        }

        $rooms = $query->orderBy('name')->get();

        return response()->json([
            'data' => $rooms,
            'meta' => ['total' => $rooms->count()],
        ]);
    }

    /**
     * Store a newly created room.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'building' => 'nullable|string|max:255',
            'capacity' => 'integer|min:1',
            'type' => 'in:classroom,amphitheater,lab,other',
        ]);

        $room = Room::create($validated);

        return response()->json([
            'data' => $room,
            'message' => 'Room created successfully',
        ], 201);
    }

    /**
     * Display the specified room.
     */
    public function show(Room $room): JsonResponse
    {
        return response()->json([
            'data' => $room,
        ]);
    }

    /**
     * Update the specified room.
     */
    public function update(Request $request, Room $room): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'building' => 'nullable|string|max:255',
            'capacity' => 'integer|min:1',
            'type' => 'in:classroom,amphitheater,lab,other',
        ]);

        $room->update($validated);

        return response()->json([
            'data' => $room,
            'message' => 'Room updated successfully',
        ]);
    }

    /**
     * Remove the specified room.
     */
    public function destroy(Room $room): JsonResponse
    {
        $room->delete();

        return response()->json([
            'message' => 'Room deleted successfully',
        ]);
    }

    /**
     * Import multiple rooms.
     */
    public function import(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'rooms' => 'required|array',
            'rooms.*.name' => 'required|string|max:255',
            'rooms.*.building' => 'nullable|string|max:255',
            'rooms.*.capacity' => 'integer|min:1',
            'rooms.*.type' => 'in:classroom,amphitheater,lab,other',
        ]);

        $imported = [];
        foreach ($validated['rooms'] as $data) {
            $imported[] = Room::create($data);
        }

        return response()->json([
            'data' => $imported,
            'message' => count($imported) . ' rooms imported successfully',
        ], 201);
    }
}
