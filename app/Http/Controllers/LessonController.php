<?php

namespace App\Http\Controllers;

use App\Models\Lessons;
use App\Models\Courses;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    // បង្ហាញ lesson ទាំងអស់
    public function index()
    {
        $lessons = Lessons::with('course')->get();

        return response()->json([
            'status' => 'success',
            'data' => $lessons
        ], 200);
    }

    // បង្ហាញ lesson តែមួយ
    public function show($id)
    {
        $lesson = Lessons::with('course')->find($id);

        if (!$lesson) {
            return response()->json([
                'status' => 'error',
                'message' => 'Lesson not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $lesson
        ], 200);
    }

    // Create lesson (Teacher only)
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'teacher') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only teachers can create lessons'
            ], 403);
        }

        // ប្រើ $request->validate ជំនួស Validator::make
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'course_id' => 'required|exists:courses,id',
            'image'=>'nullable|file'
        ]);

        // ប្ដូរ image
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/thumbnails'), $fileName);
            $validated['image'] = url('upload/thumbnails/' . $fileName);
        }

        $lesson = Lessons::create($validated);

        return response()->json([
            'status' => 'success',
            'data' => $lesson
        ], 201);
    }

    // Update lesson (Teacher only)
    public function update(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role !== 'teacher') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only teachers can update lessons'
            ], 403);
        }

        $lesson = Lessons::find($id);
        if (!$lesson) {
            return response()->json([
                'status' => 'error',
                'message' => 'Lesson not found'
            ], 404);
        }

        // ប្រើ $request->validate
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'course_id' => 'sometimes|exists:courses,id',
            'image'=>'nullable|file'
        ]);

        // ប្ដូរ image
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/thumbnails'), $fileName);
            $validated['image'] = url('upload/thumbnails/' . $fileName);
        }

        $lesson->update($validated);

        return response()->json([
            'status' => 'success',
            'data' => $lesson
        ], 200);
    }

    // Delete lesson (Teacher only)
    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role !== 'teacher') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only teachers can delete lessons'
            ], 403);
        }

        $lesson = Lessons::find($id);
        if (!$lesson) {
            return response()->json([
                'status' => 'error',
                'message' => 'Lesson not found'
            ], 404);
        }

        $lesson->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Lesson deleted successfully'
        ], 200);
    }

    // Get lessons by course
    public function getLessonsByCourse($course_id)
    {
        $course = Courses::find($course_id);
        if (!$course) {
            return response()->json([
                'status' => 'error',
                'message' => 'Course not found'
            ], 404);
        }

        $lessons = $course->lessons()->get();

        return response()->json([
            'status' => 'success',
            'data' => $lessons
        ], 200);
    }
}
