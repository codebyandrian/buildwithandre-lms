<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // Daftar ke sebuah kelas
    public function enroll(Request $request, Course $course)
    {
        $user = $request->user();

        $existing = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah terdaftar di kelas ini.',
            ], 409);
        }

        $enrollment = Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil mendaftar ke kelas ' . $course->title,
            'data' => $enrollment,
        ], 201);
    }

    // Lihat daftar kelas yang diikuti user login beserta persentase progress
    public function myCourses(Request $request)
    {
        $user = $request->user();

        $enrollments = Enrollment::with(['course.category:id,name', 'course.mentor:id,name'])
            ->where('user_id', $user->id)
            ->latest('enrolled_at')
            ->get()
            ->map(function ($enrollment) use ($user) {
                $course = $enrollment->course;
                $lessonIds = $course->lessons()->pluck('lessons.id');
                $totalLessons = $lessonIds->count();

                $completedLessons = LessonProgress::where('user_id', $user->id)
                    ->whereIn('lesson_id', $lessonIds)
                    ->where('is_completed', true)
                    ->count();

                $percentage = $totalLessons > 0
                    ? (int) round(($completedLessons / $totalLessons) * 100)
                    : 0;

                return [
                    'enrollment_id' => $enrollment->id,
                    'course' => $course,
                    'enrolled_at' => $enrollment->enrolled_at,
                    'completed_at' => $enrollment->completed_at,
                    'progress' => [
                        'completed_lessons' => $completedLessons,
                        'total_lessons' => $totalLessons,
                        'percentage' => $percentage,
                    ],
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $enrollments,
        ]);
    }
}