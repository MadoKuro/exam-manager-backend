<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display a listing of notifications for the authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $notifications = Notification::forUser($user)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'type' => $notification->type,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'date' => $notification->created_at->toISOString(),
                    'read' => $notification->read,
                    'targetRoles' => $notification->target_roles,
                    'targetUserId' => $notification->target_user_id,
                ];
            });

        return response()->json([
            'data' => $notifications,
            'meta' => [
                'total' => $notifications->count(),
                'unread' => $notifications->where('read', false)->count(),
            ],
        ]);
    }

    /**
     * Store a newly created notification (Admin only).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'target_roles' => 'required|array',
            'target_roles.*' => 'in:admin,teacher,student',
            'target_user_id' => 'nullable|exists:users,id',
        ]);

        $notification = Notification::create($validated);

        return response()->json([
            'data' => [
                'id' => $notification->id,
                'type' => $notification->type,
                'title' => $notification->title,
                'message' => $notification->message,
                'date' => $notification->created_at->toISOString(),
                'read' => false,
                'targetRoles' => $notification->target_roles,
                'targetUserId' => $notification->target_user_id,
            ],
            'message' => 'Notification created successfully',
        ], 201);
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead(Request $request, Notification $notification): JsonResponse
    {
        $user = $request->user();

        // Verify the notification is for this user
        if ($notification->target_user_id && $notification->target_user_id !== $user->id) {
            return response()->json([
                'message' => 'Forbidden',
            ], 403);
        }

        if (!in_array($user->role, $notification->target_roles ?? [])) {
            return response()->json([
                'message' => 'Forbidden',
            ], 403);
        }

        $notification->markAsRead();

        return response()->json([
            'data' => [
                'id' => $notification->id,
                'read' => true,
            ],
            'message' => 'Notification marked as read',
        ]);
    }

    /**
     * Mark all notifications as read for the authenticated user.
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $user = $request->user();

        Notification::forUser($user)
            ->unread()
            ->update(['read_at' => now()]);

        return response()->json([
            'message' => 'All notifications marked as read',
        ]);
    }
}
