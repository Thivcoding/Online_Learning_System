<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use App\Models\Enrollments;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // Student enroll to a course
    public function enroll(Request $request, $id)
    {
        $user = $request->user();

        // Check role
        if ($user->role !== 'student') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only students can enroll'
            ], 403);
        }

        // Check course existence
        $course = Courses::find($id);
        if (!$course) {
            return response()->json([
                'status' => 'error',
                'message' => 'Course not found'
            ], 404);
        }

        // Check if already enrolled
        $exists = Enrollments::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 'error',
                'message' => 'Already enrolled'
            ], 400);
        }

        // Create enrollment
        $enrollment = Enrollments::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'progress' => 0
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $enrollment,
            'message' => 'Enrolled successfully'
        ], 201);
    }

    // Optional: List all enrollments for a student
    public function myEnrollments(Request $request)
    {
        $user = $request->user();

        $enrollments = Enrollments::with('course')->where('user_id', $user->id)->get();

        return response()->json([
            'status' => 'success',
            'data' => $enrollments
        ], 200);
    }

    // Optional: List students of a course (Teacher/Admin)
    public function students($course_id)
    {
        $course = Courses::find($course_id);
        if (!$course) {
            return response()->json([
                'status' => 'error',
                'message' => 'Course not found'
            ], 404);
        }

        $students = $course->enrollments()->with('user')->get();

        return response()->json([
            'status' => 'success',
            'data' => $students
        ], 200);
    }
}
