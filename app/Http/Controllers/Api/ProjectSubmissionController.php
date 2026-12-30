<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\ProjectSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectSubmissionController extends Controller
{
    // Student: lihat status project miliknya di kelas tertentu
    public function show(Request $request, Course $course): JsonResponse
    {
        $submission = ProjectSubmission::where('course_id', $course->id)
            ->where('user_id', $request->user()->id)
            ->first();

        return response()->json([
            'message' => 'Data submission berhasil diambil.',
            'data' => $submission,
        ]);
    }

    // Student: submit atau kirim ulang revisi link project
    public function store(Request $request, Course $course): JsonResponse
    {
        $validated = $request->validate([
            'submission_url' => ['required', 'url', 'max:500'],
            'student_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $submission = ProjectSubmission::updateOrCreate(
            [
                'course_id' => $course->id,
                'user_id' => $request->user()->id,
            ],
            [
                'submission_url' => $validated['submission_url'],
                'student_notes' => $validated['student_notes'] ?? null,
                'status' => 'pending',
                'mentor_feedback' => null,
                'reviewed_at' => null,
            ],
            
        );

        return response()->json([
            'message' => 'Project berhasil dikirim dan menunggu review mentor.',
            'data' => $submission,
        ], 201);
    }

    // Mentor/Admin: daftar semua project yang masuk (opsional filter status)
    public function mentorIndex(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!in_array($user->role, ['mentor', 'admin'], true)) {
            return response()->json(['message' => 'Akses khusus mentor/admin.'], 403);
        }

        $query = ProjectSubmission::with([
            'course:id,title,slug,mentor_id',
            'user:id,name,email',
        ])->latest();

        // Mentor hanya melihat kelas miliknya (admin bisa lihat semua)
        if ($user->role === 'mentor') {
            $query->whereHas('course', fn ($q) => $q->where('mentor_id', $user->id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        return response()->json([
            'message' => 'Daftar submission project berhasil diambil.',
            'data' => $query->get(),
        ]);
    }

    // Mentor/Admin: approve atau minta revisi project
    public function review(Request $request, ProjectSubmission $submission): JsonResponse
    {
        $user = $request->user();

        if (!in_array($user->role, ['mentor', 'admin'], true)) {
            return response()->json(['message' => 'Akses khusus mentor/admin.'], 403);
        }

        if ($user->role === 'mentor' && $submission->course->mentor_id !== $user->id) {
            return response()->json(['message' => 'Kamu tidak berhak mereview kelas ini.'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:approved,revision'],
            'mentor_feedback' => ['nullable', 'string', 'max:1000'],
        ]);

        $submission->update([
            'status' => $validated['status'],
            'mentor_feedback' => $validated['mentor_feedback'] ?? null,
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'message' => $validated['status'] === 'approved'
                ? 'Project berhasil disetujui.'
                : 'Permintaan revisi berhasil dikirim ke student.',
            'data' => $submission->fresh(['course:id,title', 'user:id,name']),
        ]);
    }
}