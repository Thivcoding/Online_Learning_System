<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // បង្ហាញ Courses ទាំងអស់
    public function index()
    {
        $courses = Courses::with('lessons')->get();

        return response()->json([
            'status' => 'success',
            'data' => $courses
        ], 200);
    }

    // បង្ហាញ Course តែមួយ
    public function show($id)
    {
        $course = Courses::with('lessons')->find($id);

        if (!$course) {
            return response()->json([
                'status' => 'error',
                'message' => 'Course not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $course
        ], 200);
    }

    // បន្ថែម Course (Teacher only)
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'teacher') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only teachers can create courses'
            ], 403);
        }

        $input = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable',
            'video' => 'nullable',
        ]);

        // Upload Thumbnail
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/thumbnails'), $fileName);
            $input['thumbnail'] = url('upload/thumbnails/' . $fileName);
        }

        // Upload Video
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/videos'), $fileName);
            $input['video'] = url('upload/videos/' . $fileName);
        }

        $input['teacher_id'] = $user->id;

        $course = Courses::create($input);

        return response()->json([
            'status' => 'success',
            'data' => $course
        ], 201);
    }

    // កែប្រែ Course (Teacher only)
    public function update(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role !== 'teacher') {
            return response()->json([
                'status' => 'error',
                'message' => 'គ្រូប៉ុណ្ណោះដែលអាច update course បាន'
            ], 403);
        }

        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|file',
            'video' => 'nullable|file',
        ]);

        // ប្ដូរ Thumbnail
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/thumbnails'), $fileName);
            $data['thumbnail'] = url('upload/thumbnails/' . $fileName);
        }

        // ប្ដូរ Video
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/videos'), $fileName);
            $data['video'] = url('upload/videos/' . $fileName);
        }

        // ប្រើ where ព្រោះត្រូវត្រួតពិនិត្យ id និង teacher_id
        $updatedRows = Courses::where('id', $id)
            ->where('teacher_id', $user->id)
            ->update($data);

        if ($updatedRows === 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'Course មិនមាន ឬ អ្នកមិនមានសិទ្ធិ'
            ], 404);
        }

        $course = Courses::with('lessons')->find($id);

        return response()->json([
            'status' => 'success',
            'data' => $course
        ], 200);
    }

    // លុប Course (Teacher only)
    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role !== 'teacher') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only teachers can delete courses'
            ], 403);
        }

        // ប្រើ find() ដើម្បីពិនិត្យមុននឹងលុប
        $course = Courses::find($id);

        if (!$course) {
            return response()->json([
                'status' => 'error',
                'message' => 'Course not found'
            ], 404);
        }

        // អាចត្រួតពិនិត្យសិទ្ធិ (teacher_id)
        if ($course->teacher_id !== $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are not allowed to delete this course'
            ], 403);
        }

        $course->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Course deleted successfully'
        ], 200);
    }
}
