<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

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
            'type' => 'nullable|in:video,text,assignment,quiz',
            'video_url' => 'nullable|url',
            'content' => 'nullable|string',
            'duration_minutes' => 'nullable|integer|min:1',
            'order_index' => 'integer|min:1',
            'attachment' => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx,jpg,jpeg,png,webp,mp4|max:51200',
        ]);

        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('lesson-materials', 'public');
            $attachmentName = $file->getClientOriginalName();
        }

        $lesson = Lesson::create([
            'section_id' => $section->id,
            'title' => $validated['title'],
            'type' => $validated['type'] ?? (!empty($validated['video_url']) ? 'video' : 'text'),
            'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(5)),
            'video_url' => $validated['video_url'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'content' => $validated['content'] ?? null,
            'duration_minutes' => $validated['duration_minutes'] ?? 0,
            'order_index' => $validated['order_index'] ?? ($section->lessons()->count() + 1),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Materi baru berhasil ditambahkan',
            'data' => $lesson,
        ], 201);
    }

    public function updateSection(Request $request, Section $section)
    {
        $course = $section->course;
        if ($request->user()->role !== 'admin' && $course->mentor_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $section->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Bab berhasil diperbarui.',
            'data' => $section,
        ]);
    }

    public function destroySection(Request $request, Section $section)
    {
        $course = $section->course;
        if ($request->user()->role !== 'admin' && $course->mentor_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        // Hapus file lampiran di setiap lesson dalam bab ini terlebih dahulu
        foreach ($section->lessons as $lesson) {
            if ($lesson->attachment_path) {
                Storage::disk('public')->delete($lesson->attachment_path);
            }
        }

        $section->lessons()->delete();
        $section->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Bab dan seluruh materinya berhasil dihapus.',
        ]);
    }

    public function updateLesson(Request $request, Lesson $lesson)
    {
        $course = $lesson->section->course;
        if ($request->user()->role !== 'admin' && $course->mentor_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|in:video,text,assignment,quiz',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'nullable|integer|min:1',
            'content' => 'required|string',
            'attachment' => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx,jpg,jpeg,png,webp,mp4|max:51200',
        ]);

        if ($request->hasFile('attachment')) {
            if ($lesson->attachment_path) {
                Storage::disk('public')->delete($lesson->attachment_path);
            }
            $file = $request->file('attachment');
            $validated['attachment_path'] = $file->store('lesson-materials', 'public');
            $validated['attachment_name'] = $file->getClientOriginalName();
        }

        $lesson->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Materi berhasil diperbarui.',
            'data' => $lesson,
        ]);
    }

    public function destroyLesson(Request $request, Lesson $lesson)
    {
        $course = $lesson->section->course;
        if ($request->user()->role !== 'admin' && $course->mentor_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        if ($lesson->attachment_path) {
            Storage::disk('public')->delete($lesson->attachment_path);
        }

        $lesson->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Materi berhasil dihapus.',
        ]);
    }

    // Import Materi (Lessons) secara massal dari file CSV ke dalam Bab
    public function importLessonsCsv(Request $request, Section $section)
    {
        $course = $section->course;
        if ($request->user()->role !== 'admin' && $course->mentor_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
        }

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');

        if ($handle === false) {
            return response()->json(['status' => 'error', 'message' => 'Gagal membuka file CSV.'], 422);
        }

        $header = fgetcsv($handle, 0, ',');
        if (!$header) {
            fclose($handle);
            return response()->json(['status' => 'error', 'message' => 'File CSV kosong atau format tidak valid.'], 422);
        }

        // Normalisasi nama kolom header (trim, lowercase, hapus BOM UTF-8 jika ada)
        $header = array_map(function ($col) {
            return strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $col)));
        }, $header);

        $imported = [];
        $nextOrder = $section->lessons()->count() + 1;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                if (count(array_filter($row, fn($v) => trim((string) $v) !== '')) === 0) {
                    continue; // Lewati baris kosong
                }

                $data = array_combine($header, array_pad($row, count($header), null));
                $title = trim((string) ($data['title'] ?? ''));

                if ($title === '') {
                    continue;
                }

                $lesson = Lesson::create([
                    'section_id' => $section->id,
                    'title' => $title,
                    'type' => in_array($data['type'] ?? '', ['video', 'text', 'assignment', 'quiz']) ? $data['type'] : (!empty(trim((string) ($data['video_url'] ?? ''))) ? 'video' : 'text'),
                    'slug' => Str::slug($title) . '-' . Str::lower(Str::random(5)),
                    'video_url' => !empty(trim((string) ($data['video_url'] ?? ''))) ? trim($data['video_url']) : null,
                    'content' => $data['content'] ?? null,
                    'duration_minutes' => !empty($data['duration_minutes']) ? (int) $data['duration_minutes'] : 0,
                    'order_index' => !empty($data['order_index']) ? (int) $data['order_index'] : $nextOrder++,
                ]);

                $imported[] = $lesson;
            }

            fclose($handle);
            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => count($imported) . ' materi berhasil diimpor dari CSV.',
                'data' => $imported,
            ], 201);
        } catch (\Throwable $e) {
            fclose($handle);
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat memproses file CSV: ' . $e->getMessage(),
            ], 500);
        }
    }
}