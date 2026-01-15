<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\YearController;
use App\Http\Controllers\Api\SemesterController;
use App\Http\Controllers\Api\LevelController;
use App\Http\Controllers\Api\GroupController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\ModuleController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\ExamRequestController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\SpecializationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require authentication)
Route::middleware('auth:web')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Notifications (all authenticated users)
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);

    // Exam Requests (teachers can create, admins can manage)
    Route::get('/exam-requests', [ExamRequestController::class, 'index']);
    Route::post('/exam-requests', [ExamRequestController::class, 'store']);
    Route::get('/exam-requests/{examRequest}', [ExamRequestController::class, 'show']);
    
    // Admin only: update request status
    Route::middleware('role:admin')->group(function () {
        Route::patch('/exam-requests/{examRequest}/status', [ExamRequestController::class, 'updateStatus']);
    });

    // Read-only access to resources for all authenticated users
    Route::get('/years', [YearController::class, 'index']);
    Route::get('/years/{year}', [YearController::class, 'show']);
    Route::get('/semesters', [SemesterController::class, 'index']);
    Route::get('/semesters/{semester}', [SemesterController::class, 'show']);
    Route::get('/levels', [LevelController::class, 'index']);
    Route::get('/levels/{level}', [LevelController::class, 'show']);
    Route::get('/groups', [GroupController::class, 'index']);
    Route::get('/groups/{group}', [GroupController::class, 'show']);
    Route::get('/teachers', [TeacherController::class, 'index']);
    Route::get('/teachers/{teacher}', [TeacherController::class, 'show']);
    Route::get('/students', [StudentController::class, 'index']);
    Route::get('/students/{student}', [StudentController::class, 'show']);
    Route::get('/modules', [ModuleController::class, 'index']);
    Route::get('/modules/{module}', [ModuleController::class, 'show']);
    Route::get('/rooms', [RoomController::class, 'index']);
    Route::get('/rooms/{room}', [RoomController::class, 'show']);
    Route::get('/exams', [ExamController::class, 'index']);
    Route::get('/exams/{exam}', [ExamController::class, 'show']);
    Route::get('/specializations', [SpecializationController::class, 'index']);
    Route::get('/specializations/{specialization}', [SpecializationController::class, 'show']);

    // Admin only: Full CRUD operations
    Route::middleware('role:admin')->group(function () {
        // Years
        Route::post('/years', [YearController::class, 'store']);
        Route::put('/years/{year}', [YearController::class, 'update']);
        Route::delete('/years/{year}', [YearController::class, 'destroy']);

        // Semesters
        Route::post('/semesters', [SemesterController::class, 'store']);
        Route::put('/semesters/{semester}', [SemesterController::class, 'update']);
        Route::delete('/semesters/{semester}', [SemesterController::class, 'destroy']);

        // Levels
        Route::post('/levels', [LevelController::class, 'store']);
        Route::put('/levels/{level}', [LevelController::class, 'update']);
        Route::delete('/levels/{level}', [LevelController::class, 'destroy']);

        // Groups
        Route::post('/groups', [GroupController::class, 'store']);
        Route::put('/groups/{group}', [GroupController::class, 'update']);
        Route::delete('/groups/{group}', [GroupController::class, 'destroy']);

        // Teachers
        Route::post('/teachers', [TeacherController::class, 'store']);
        Route::put('/teachers/{teacher}', [TeacherController::class, 'update']);
        Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy']);
        Route::post('/teachers/import', [TeacherController::class, 'import']);

        // Students
        Route::post('/students', [StudentController::class, 'store']);
        Route::put('/students/{student}', [StudentController::class, 'update']);
        Route::delete('/students/{student}', [StudentController::class, 'destroy']);
        Route::post('/students/import', [StudentController::class, 'import']);

        // Modules
        Route::post('/modules', [ModuleController::class, 'store']);
        Route::put('/modules/{module}', [ModuleController::class, 'update']);
        Route::delete('/modules/{module}', [ModuleController::class, 'destroy']);
        Route::post('/modules/import', [ModuleController::class, 'import']);

        // Rooms
        Route::post('/rooms', [RoomController::class, 'store']);
        Route::put('/rooms/{room}', [RoomController::class, 'update']);
        Route::delete('/rooms/{room}', [RoomController::class, 'destroy']);
        Route::post('/rooms/import', [RoomController::class, 'import']);

        // Exams
        Route::post('/exams', [ExamController::class, 'store']);
        Route::put('/exams/{exam}', [ExamController::class, 'update']);
        Route::delete('/exams/{exam}', [ExamController::class, 'destroy']);
        Route::post('/exams/{exam}/surveillants', [ExamController::class, 'assignSurveillants']);

        // Notifications (admin can create)
        Route::post('/notifications', [NotificationController::class, 'store']);

        // Specializations
        Route::post('/specializations', [SpecializationController::class, 'store']);
        Route::put('/specializations/{specialization}', [SpecializationController::class, 'update']);
        Route::delete('/specializations/{specialization}', [SpecializationController::class, 'destroy']);
    });
});
