<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExamRequest;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamRequestController extends Controller
{
    /**
     * Display a listing of exam requests.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = ExamRequest::with('teacher.user');

        // If teacher, only show their requests
        if ($user->isTeacher() && $user->teacher) {
            $query->where('teacher_id', $user->teacher->id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->orderBy('created_at', 'desc')->get()->map(function ($req) {
            return [
                'id' => $req->id,
                'module' => $req->module_name,
                'module_name' => $req->module_name,
                'date' => $req->date->format('Y-m-d'),
                'time' => $req->time,
                'duration' => $req->duration,
                'room' => $req->room,
                'status' => $req->status,
                'refusalReason' => $req->refusal_reason,
                'refusal_reason' => $req->refusal_reason,
                'teacherId' => $req->teacher_id,
                'teacher_id' => $req->teacher_id,
                'teacherName' => $req->teacher_name,
                'teacher_name' => $req->teacher_name,
            ];
        });

        return response()->json([
            'data' => $requests,
            'meta' => ['total' => $requests->count()],
        ]);
    }

    /**
     * Store a newly created exam request.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        // Ensure user is a teacher
        if (!$user->isTeacher() || !$user->teacher) {
            return response()->json([
                'message' => 'Only teachers can create exam requests',
            ], 403);
        }

        $validated = $request->validate([
            'module_name' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'duration' => 'required|integer|min:30',
            'room' => 'required|string|max:255',
        ]);

        $examRequest = ExamRequest::create([
            'teacher_id' => $user->teacher->id,
            'module_name' => $validated['module_name'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'duration' => $validated['duration'],
            'room' => $validated['room'],
            'status' => 'Pending',
        ]);

        return response()->json([
            'data' => [
                'id' => $examRequest->id,
                'module' => $examRequest->module_name,
                'date' => $examRequest->date->format('Y-m-d'),
                'time' => $examRequest->time,
                'duration' => $examRequest->duration,
                'room' => $examRequest->room,
                'status' => $examRequest->status,
                'teacherId' => $examRequest->teacher_id,
                'teacherName' => $examRequest->teacher_name,
            ],
            'message' => 'Exam request created successfully',
        ], 201);
    }

    /**
     * Display the specified exam request.
     */
    public function show(ExamRequest $examRequest): JsonResponse
    {
        return response()->json([
            'data' => [
                'id' => $examRequest->id,
                'module' => $examRequest->module_name,
                'date' => $examRequest->date->format('Y-m-d'),
                'time' => $examRequest->time,
                'duration' => $examRequest->duration,
                'room' => $examRequest->room,
                'status' => $examRequest->status,
                'refusalReason' => $examRequest->refusal_reason,
                'teacherId' => $examRequest->teacher_id,
                'teacherName' => $examRequest->teacher_name,
            ],
        ]);
    }

    /**
     * Update the status of an exam request (Admin only).
     */
    public function updateStatus(Request $request, ExamRequest $examRequest): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:Approved,Refused',
            'refusal_reason' => 'required_if:status,Refused|nullable|string',
        ]);

        $examRequest->update([
            'status' => $validated['status'],
            'refusal_reason' => $validated['refusal_reason'] ?? null,
        ]);

        // Create notification for the teacher
        $notificationType = $validated['status'] === 'Approved'
            ? 'REQUEST_APPROVED'
            : 'REQUEST_REFUSED';

        $message = $validated['status'] === 'Approved'
            ? "Your exam request for \"{$examRequest->module_name}\" has been approved and scheduled for {$examRequest->date->format('Y-m-d')} at {$examRequest->time}."
            : "Your exam request for \"{$examRequest->module_name}\" was refused. Reason: {$validated['refusal_reason']}";

        Notification::create([
            'type' => $notificationType,
            'title' => $validated['status'] === 'Approved' ? 'Request Approved' : 'Request Refused',
            'message' => $message,
            'target_roles' => ['teacher'],
            'target_user_id' => $examRequest->teacher->user_id,
        ]);

        return response()->json([
            'data' => [
                'id' => $examRequest->id,
                'status' => $examRequest->status,
                'refusalReason' => $examRequest->refusal_reason,
            ],
            'message' => "Exam request {$validated['status']} successfully",
        ]);
    }
}
