<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * Display a listing of modules.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Module::with(['teacher.user', 'level']);

        if ($request->has('level_id')) {
            $query->where('level_id', $request->level_id);
        }

        if ($request->has('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        $modules = $query->orderBy('name')->get()->map(function ($module) {
            return [
                'id' => $module->id,
                'name' => $module->name,
                'code' => $module->code,
                'credits' => $module->credits,
                'description' => $module->description,
                'teacher_id' => $module->teacher_id,
                'teacherId' => $module->teacher_id, // Frontend compatibility
                'teacher_name' => $module->teacher?->name,
                'level_id' => $module->level_id,
                'level' => $module->level,
            ];
        });

        return response()->json([
            'data' => $modules,
            'meta' => ['total' => $modules->count()],
        ]);
    }

    /**
     * Store a newly created module.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:modules,code',
            'credits' => 'integer|min:1',
            'teacher_id' => 'nullable|exists:teachers,id',
            'level_id' => 'nullable|exists:levels,id',
            'description' => 'nullable|string',
        ]);

        $module = Module::create($validated);

        return response()->json([
            'data' => $module->load(['teacher.user', 'level']),
            'message' => 'Module created successfully',
        ], 201);
    }

    /**
     * Display the specified module.
     */
    public function show(Module $module): JsonResponse
    {
        return response()->json([
            'data' => [
                'id' => $module->id,
                'name' => $module->name,
                'code' => $module->code,
                'credits' => $module->credits,
                'description' => $module->description,
                'teacher_id' => $module->teacher_id,
                'teacherId' => $module->teacher_id,
                'teacher_name' => $module->teacher?->name,
                'level_id' => $module->level_id,
                'level' => $module->level,
                'exams' => $module->exams,
            ],
        ]);
    }

    /**
     * Update the specified module.
     */
    public function update(Request $request, Module $module): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|max:50|unique:modules,code,' . $module->id,
            'credits' => 'integer|min:1',
            'teacher_id' => 'nullable|exists:teachers,id',
            'level_id' => 'nullable|exists:levels,id',
            'description' => 'nullable|string',
        ]);

        $module->update($validated);

        return response()->json([
            'data' => $module->load(['teacher.user', 'level']),
            'message' => 'Module updated successfully',
        ]);
    }

    /**
     * Remove the specified module.
     */
    public function destroy(Module $module): JsonResponse
    {
        $module->delete();

        return response()->json([
            'message' => 'Module deleted successfully',
        ]);
    }

    /**
     * Import multiple modules.
     */
    public function import(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'modules' => 'required|array',
            'modules.*.name' => 'required|string|max:255',
            'modules.*.code' => 'required|string|max:50|unique:modules,code',
            'modules.*.credits' => 'integer|min:1',
            'modules.*.teacher_id' => 'nullable|exists:teachers,id',
            'modules.*.level_id' => 'nullable|exists:levels,id',
        ]);

        $imported = [];
        foreach ($validated['modules'] as $data) {
            $imported[] = Module::create($data);
        }

        return response()->json([
            'data' => $imported,
            'message' => count($imported) . ' modules imported successfully',
        ], 201);
    }
}
