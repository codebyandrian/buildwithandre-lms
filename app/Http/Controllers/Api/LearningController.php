<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LearningController extends Controller
{
    // Akses detail isi materi (video_url & content) khusus siswa yang sudah enroll
    public function showLesson(Request $request, Lesson $lesson)
    {
        $user = $request->user();
        $course = $lesson->section->course;

        $isEnrolled = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();

        if (! $isEnrolled && $course->mentor_id !== $user->id && $user->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Silakan enroll kelas ini terlebih dahulu untuk membuka materi.',
            ], 403);
        }

        $isCompleted = LessonProgress::where('user_id', $user->id)
            ->where('lesson_id', $lesson->id)
            ->value('is_completed') ?? false;

        // Urutan seluruh materi dalam kelas untuk navigasi Sebelumnya / Selanjutnya
        $orderedLessonIds = $course->lessons()
            ->orderBy('sections.order_index')
            ->orderBy('lessons.order_index')
            ->orderBy('lessons.id')
            ->pluck('lessons.id')
            ->values()
            ->toArray();

        $currentIndex = array_search($lesson->id, $orderedLessonIds);
        $prevLessonId = ($currentIndex !== false && $currentIndex > 0) ? $orderedLessonIds[$currentIndex - 1] : null;
        $nextLessonId = ($currentIndex !== false && $currentIndex < count($orderedLessonIds) - 1) ? $orderedLessonIds[$currentIndex + 1] : null;

        return response()->json([
            'status' => 'success',
            'data' => [
                'lesson' => $lesson,
                'is_completed' => (bool) $isCompleted,
                'course_slug' => $course->slug,
                'prev_lesson_id' => $prevLessonId,
                'next_lesson_id' => $nextLessonId,
            ],
        ]);
    }

    // Tandai materi selesai & otomatis terbitkan sertifikat jika mencapai 100%
    public function completeLesson(Request $request, Lesson $lesson)
    {
        $user = $request->user();
        $course = $lesson->section->course;

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if (! $enrollment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda belum terdaftar di kelas ini.',
            ], 403);
        }

        // Tandai materi selesai
        LessonProgress::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['is_completed' => true, 'completed_at' => now()]
        );

        // Hitung total materi & materi yang sudah diselesaikan
        $lessonIds = $course->lessons()->pluck('lessons.id');
        $totalLessons = $lessonIds->count();

        $completedLessons = LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $lessonIds)
            ->where('is_completed', true)
            ->count();

        $percentage = $totalLessons > 0
            ? (int) round(($completedLessons / $totalLessons) * 100)
            : 0;

        $certificate = null;

        // Jika 100% selesai, tandai enrollment lulus & terbitkan sertifikat otomatis
        if ($totalLessons > 0 && $completedLessons === $totalLessons) {
            if (! $enrollment->completed_at) {
                $enrollment->update(['completed_at' => now()]);
            }

            $certificate = Certificate::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                [
                    'certificate_code' => 'BWA-' . now()->year . '-' . Str::upper(Str::random(6)),
                    'issued_at' => now(),
                ]
            );
        }

        return response()->json([
            'status' => 'success',
            'message' => $percentage === 100
                ? 'Selamat! Semua materi selesai dan sertifikat Anda telah diterbitkan.'
                : 'Materi berhasil ditandai selesai.',
            'data' => [
                'progress' => [
                    'completed_lessons' => $completedLessons,
                    'total_lessons' => $totalLessons,
                    'percentage' => $percentage,
                ],
                'certificate' => $certificate,
            ],
        ]);
    }
}