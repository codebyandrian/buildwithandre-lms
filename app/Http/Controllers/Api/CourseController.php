<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    // Publik: List semua kelas + Filtering + Pagination
    public function index(Request $request)
    {
        $query = Course::with(['category:id,name,slug', 'mentor:id,name'])
            ->withCount('lessons')
            ->where('is_published', true);

        // Filter berdasarkan slug kategori (?category=web-development)
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter berdasarkan level (?level=beginner)
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Pencarian judul atau deskripsi (?search=laravel)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $perPage = $request->input('per_page', 10);
        $courses = $query->latest()->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar kelas berhasil diambil',
            'data' => $courses,
        ]);
    }

    // Publik: Detail kelas beserta daftar bab & judul materi
    public function show(Request $request, $slug)
    {
        $course = Course::with([
            'category:id,name,slug',
            'mentor:id,name',
            'sections.lessons:id,section_id,title,slug,type,video_url,order_index',
        ])->where('slug', $slug)->firstOrFail();

        $user = auth('sanctum')->user();
        $isEnrolled = false;
        $completedLessonIds = [];
        $quiz = \App\Models\Quiz::where('course_id', $course->id)->first();
        $hasQuiz = (bool) $quiz;
        $isQuizPassed = false;

        if ($user) {
            $isEnrolled = \App\Models\Enrollment::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->exists();

            if ($isEnrolled) {
                $lessonIds = $course->lessons()->pluck('lessons.id');
                $completedLessonIds = \App\Models\LessonProgress::where('user_id', $user->id)
                    ->whereIn('lesson_id', $lessonIds)
                    ->where('is_completed', true)
                    ->pluck('lesson_id')
                    ->toArray();

                if ($quiz) {
                    $isQuizPassed = \App\Models\QuizAttempt::where('quiz_id', $quiz->id)
                        ->where('user_id', $user->id)
                        ->where('is_passed', true)
                        ->exists();
                }
            }
        }

        $courseData = $course->toArray();
        $courseData['is_enrolled'] = $isEnrolled;
        $courseData['completed_lesson_ids'] = $completedLessonIds;
        $courseData['has_quiz'] = $hasQuiz;
        $courseData['is_quiz_passed'] = $isQuizPassed;

        return response()->json([
            'status' => 'success',
            'data' => $courseData,
        ]);
    }

    // Protected (Mentor/Admin): Tambah kelas baru
    public function store(Request $request)
    {
        if (! in_array($request->user()->role, ['admin', 'mentor'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Hanya mentor atau admin yang dapat membuat kelas.',
            ], 403);
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'level' => 'required|in:beginner,intermediate,advanced',
            'is_published' => 'boolean',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $thumbnailPath = '/storage/' . $path;
        }

        $course = Course::create([
            'category_id' => $validated['category_id'],
            'mentor_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(5)),
            'description' => $validated['description'],
            'level' => $validated['level'],
            'is_published' => $validated['is_published'] ?? true,
            'thumbnail' => $thumbnailPath,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kelas berhasil dibuat',
            'data' => $course,
        ], 201);
    }

    // Protected (Mentor pemilik kelas / Admin): Update kelas
    public function update(Request $request, Course $course)
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $course->mentor_id !== $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin mengubah kelas ini.',
            ], 403);
        }

        $validated = $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'level' => 'sometimes|in:beginner,intermediate,advanced',
            'is_published' => 'sometimes|boolean',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . Str::lower(Str::random(5));
        }

        if ($request->hasFile('thumbnail')) {
            // Hapus file thumbnail lama jika tersimpan di storage lokal
            if ($course->thumbnail && Str::startsWith($course->thumbnail, '/storage/')) {
                $oldPath = Str::replaceFirst('/storage/', '', $course->thumbnail);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $validated['thumbnail'] = '/storage/' . $path;
        }

        $course->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Kelas berhasil diperbarui',
            'data' => $course,
        ]);
    }

    // Protected (Mentor pemilik kelas / Admin): Hapus kelas
    public function destroy(Request $request, Course $course)
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $course->mentor_id !== $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin menghapus kelas ini.',
            ], 403);
        }

        if ($course->thumbnail && Str::startsWith($course->thumbnail, '/storage/')) {
            $oldPath = Str::replaceFirst('/storage/', '', $course->thumbnail);
            Storage::disk('public')->delete($oldPath);
        }

        $course->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Kelas berhasil dihapus',
        ]);
    }

    // Protected (Mentor pemilik kelas / Admin): Daftar student & progres pada suatu kelas
    public function students(Request $request, Course $course)
    {
        $user = $request->user();
        if ($user->role !== 'admin' && $course->mentor_id !== $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin melihat peserta kelas ini.',
            ], 403);
        }

        $lessonIds = $course->lessons()->pluck('lessons.id');
        $totalLessons = $lessonIds->count();

        $enrollments = \App\Models\Enrollment::with('user:id,name,email')
            ->where('course_id', $course->id)
            ->latest()
            ->get();

        $certificates = \App\Models\Certificate::where('course_id', $course->id)
            ->pluck('certificate_code', 'user_id');

        $students = $enrollments->map(function ($enrollment) use ($lessonIds, $totalLessons, $certificates) {
            $completed = \App\Models\LessonProgress::where('user_id', $enrollment->user_id)
                ->whereIn('lesson_id', $lessonIds)
                ->where('is_completed', true)
                ->count();

            $percentage = $totalLessons > 0 ? (int) round(($completed / $totalLessons) * 100) : 0;

            return [
                'user_id' => $enrollment->user_id,
                'name' => $enrollment->user->name ?? 'Student',
                'email' => $enrollment->user->email ?? '-',
                'enrolled_at' => $enrollment->created_at?->format('d M Y'),
                'completed_lessons' => $completed,
                'total_lessons' => $totalLessons,
                'percentage' => $percentage,
                'is_completed' => $percentage === 100,
                'certificate_code' => $certificates[$enrollment->user_id] ?? null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'course_title' => $course->title,
                'total_students' => $students->count(),
                'completed_students' => $students->where('is_completed', true)->count(),
                'in_progress_students' => $students->where('is_completed', false)->count(),
                'students' => $students->values(),
            ],
        ]);
    }
}