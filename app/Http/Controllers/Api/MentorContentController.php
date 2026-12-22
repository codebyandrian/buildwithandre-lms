<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MentorContentController extends Controller
{
    // Daftar kelas milik mentor yang sedang login
    public function myMentoredCourses(Request $request)
    {
        $courses = Course::with(['category:id,name', 'sections.lessons'])
            ->where('mentor_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json(['status' => 'success', 'data' => $courses]);
    }

    // Tambah Bab (Section) ke dalam kelas
    public function storeSection(Request $request, Course $course)
    {
        if ($request->user()->role !== 'admin' && $course->mentor_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'order_index' => 'integer|min:1',
        ]);

        $section = Section::create([
            'course_id' => $course->id,
            'title' => $validated['title'],
            'order_index' => $validated['order_index'] ?? ($course->sections()->count() + 1),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Bab baru berhasil ditambahkan',
            'data' => $section,
        ], 201);
    }

    // Tambah Materi (Lesson) ke dalam Bab
    public function storeLesson(Request $request, Section $section)
    {
        $course = $section->course;
        if ($request->user()->role !== 'admin' && $course->mentor_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'video_url' => 'nullable|url',
            'content' => 'nullable|string',
            'duration_minutes' => 'integer|min:1',
            'order_index' => 'integer|min:1',
        ]);

        $lesson = Lesson::create([
            'section_id' => $section->id,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(5)),
            'video_url' => $validated['video_url'] ?? null,
            'content' => $validated['content'] ?? null,
            'duration_minutes' => $validated['duration_minutes'] ?? 10,
            'order_index' => $validated['order_index'] ?? ($section->lessons()->count() + 1),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Materi baru berhasil ditambahkan',
            'data' => $lesson,
        ], 201);
    }

    public function updateSection(Request $request, \App\Models\Section $section)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $section->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Bab berhasil diperbarui.',
            'data' => $section
        ]);
    }

    public function destroySection(\App\Models\Section $section)
    {
        $section->lessons()->delete();
        $section->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Bab dan seluruh materinya berhasil dihapus.'
        ]);
    }

    public function updateLesson(Request $request, \App\Models\Lesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'required|integer|min:1',
            'content' => 'required|string',
        ]);

        $lesson->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Materi berhasil diperbarui.',
            'data' => $lesson
        ]);
    }

    public function destroyLesson(\App\Models\Lesson $lesson)
    {
        $lesson->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Materi berhasil dihapus.'
        ]);
    }
}