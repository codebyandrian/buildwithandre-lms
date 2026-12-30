<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\LessonProgress;

class QuizController extends Controller
{
    // STUDENT: Ambil kuis beserta soal (correct_answer otomatis disembunyikan oleh $hidden di model)
    public function show($courseId)
    {
        $quiz = Quiz::with('questions')
            ->where('course_id', $courseId)
            ->first();

        if (!$quiz) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ujian belum tersedia untuk kelas ini.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $quiz
        ]);
    }

    // STUDENT: Submit jawaban & evaluasi otomatis
    public function submit(Request $request, $courseId)
    {
        $request->validate([
            'answers' => 'required|array',
        ]);

        $quiz = Quiz::with('questions')
            ->where('course_id', $courseId)
            ->firstOrFail();

        $totalQuestions = $quiz->questions->count();
        if ($totalQuestions === 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'Belum ada soal pada ujian ini.'
            ], 422);
        }

        $correctCount = 0;
        $userAnswers = $request->input('answers'); // Format: { "1": "Pilihan A", "2": "Pilihan C" }

        foreach ($quiz->questions as $question) {
            $submitted = $userAnswers[$question->id] ?? null;
            if ($submitted !== null && $submitted === $question->correct_answer) {
                $correctCount++;
            }
        }

        $score = (int) round(($correctCount / $totalQuestions) * 100);
        $isPassed = $score >= $quiz->passing_score;

        $attempt = QuizAttempt::create([
            'user_id' => $request->user()->id,
            'quiz_id' => $quiz->id,
            'score' => $score,
            'is_passed' => $isPassed,
            'answers' => $userAnswers,
        ]);

        // Tandai materi bertipe 'quiz' di kelas ini sebagai selesai agar ikon di sidebar jadi centang hijau
        if ($isPassed) {
            $quizLessons = \App\Models\Lesson::whereHas('section', function ($q) use ($courseId) {
                $q->where('course_id', $courseId);
            })->where('type', 'quiz')->get();

            foreach ($quizLessons as $quizLesson) {
                \App\Models\LessonProgress::updateOrCreate(
                    [
                        'user_id' => $request->user()->id,
                        'lesson_id' => $quizLesson->id,
                    ],
                    [
                        'is_completed' => true,
                    ]
                );
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => $isPassed ? 'Selamat! Anda lulus ujian.' : 'Belum lulus, silakan coba lagi.',
            'data' => [
                'score' => $score,
                'correct_count' => $correctCount,
                'total_questions' => $totalQuestions,
                'passing_score' => $quiz->passing_score,
                'is_passed' => $isPassed,
                'attempt_id' => $attempt->id,
            ]
        ]);
    }
    
    // STUDENT: Lihat riwayat percobaan ujian
    public function attempts(Request $request, $courseId)
    {
        $quiz = Quiz::where('course_id', $courseId)->firstOrFail();

        $attempts = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $attempts
        ]);
    }

    // MENTOR: Buat kuis (jika belum ada) & tambah soal
    public function storeQuestion(Request $request, $courseId)
    {
        $course = Course::findOrFail($courseId);

        if ($request->user()->role !== 'admin' && $course->mentor_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki akses untuk mengelola ujian kelas ini.'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'passing_score' => 'sometimes|integer|min:1|max:100',
            'question' => 'required|string',
            'options' => 'required|array|min:2',
            'correct_answer' => 'required|string',
        ]);

        $quiz = Quiz::firstOrCreate(
            ['course_id' => $course->id],
            [
                'title' => $validated['title'] ?? 'Ujian Akhir: ' . $course->title,
                'passing_score' => $validated['passing_score'] ?? 70,
            ]
        );

        $question = $quiz->questions()->create([
            'question' => $validated['question'],
            'options' => $validated['options'],
            'correct_answer' => $validated['correct_answer'],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Soal berhasil ditambahkan.',
            'data' => $question
        ], 201);
    }

    // MENTOR / ADMIN: Bulk import soal ujian dari file CSV
    public function importCsv(Request $request, $courseId)
    {
        $course = Course::findOrFail($courseId);

        if ($request->user()->role !== 'admin' && $course->mentor_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki akses untuk mengelola ujian kelas ini.'
            ], 403);
        }

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
            'title' => 'sometimes|string|max:255',
            'passing_score' => 'sometimes|integer|min:1|max:100',
        ]);

        $quiz = Quiz::firstOrCreate(
            ['course_id' => $course->id],
            [
                'title' => $request->input('title', 'Ujian Akhir: ' . $course->title),
                'passing_score' => $request->input('passing_score', 70),
            ]
        );

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle); // Skip baris header pertama

        $imported = 0;
        while (($row = fgetcsv($handle)) !== false) {
            // Format kolom: question, option_a, option_b, option_c, option_d, correct_answer
            if (count($row) < 6 || trim($row[0]) === '') {
                continue;
            }

            $options = [
                trim($row[1]),
                trim($row[2]),
                trim($row[3]),
                trim($row[4]),
            ];

            $correctRaw = trim($row[5]);
            // Fleksibel: correct_answer boleh diisi huruf (A/B/C/D) atau teks jawaban persis
            $map = ['A' => 0, 'B' => 1, 'C' => 2, 'D' => 3];
            $correctAnswer = isset($map[strtoupper($correctRaw)])
                ? $options[$map[strtoupper($correctRaw)]]
                : $correctRaw;

            $quiz->questions()->create([
                'question' => trim($row[0]),
                'options' => $options,
                'correct_answer' => $correctAnswer,
            ]);

            $imported++;
        }
        fclose($handle);

        return response()->json([
            'status' => 'success',
            'message' => "Berhasil mengimpor {$imported} soal dari CSV.",
            'data' => [
                'quiz_id' => $quiz->id,
                'imported_count' => $imported,
            ]
        ], 201);
    }
}