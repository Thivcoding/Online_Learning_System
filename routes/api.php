<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Get current user
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Auth routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Courses routes
Route::prefix('courses')->group(function () {
    // Public
    Route::get('/', [CourseController::class, 'index']);
    Route::get('{id}', [CourseController::class, 'show']);
    Route::get('{id}/lessons', [LessonController::class, 'getLessonsByCourse']); // lessons per course

    // Protected
    Route::middleware(['auth:api'])->group(function () {
        // Teacher/Admin only
        Route::middleware('role:teacher')->group(function () {
            Route::post('/', [CourseController::class, 'store']);
            Route::post('{id}', [CourseController::class, 'update']);
            Route::delete('{id}', [CourseController::class, 'destroy']);

            // View enrolled students
            Route::get('{id}/students', [EnrollmentController::class, 'students']);
            Route::get('{id}/students/{student_id}', [EnrollmentController::class, 'studentDetail']); // Optional
        });

        // Student only
        Route::middleware('role:student')->group(function () {
            Route::post('{id}/enroll', [EnrollmentController::class, 'enroll']);
            Route::get('/my-enrollments', [EnrollmentController::class, 'myEnrollments']); // view my enrollments
        });
    });
});

// Lessons routes
Route::prefix('lessons')->group(function () {
    // Public
    Route::get('/', [LessonController::class, 'index']);
    Route::get('{id}', [LessonController::class, 'show']);

    // Protected (Teacher/Admin only)
    Route::middleware(['auth:api', 'role:teacher'])->group(function () {
        Route::post('/', [LessonController::class, 'store']);
        Route::post('{id}', [LessonController::class, 'update']);
        Route::delete('{id}', [LessonController::class, 'destroy']);
    });

    // Optional: Student update progress
    Route::middleware(['auth:api', 'role:student'])->post('{id}/progress', [EnrollmentController::class, 'updateProgress']);
});
