<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function checkAdmin(Request $request)
    {
        if (!$request->user() || $request->user()->role !== 'admin') {
            abort(response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Khusus Admin.'
            ], 403));
        }
    }

    public function dashboard(Request $request)
    {
        $this->checkAdmin($request);

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_users' => User::count(),
                'total_students' => User::where('role', 'student')->count(),
                'total_mentors' => User::where('role', 'mentor')->count(),
                'total_courses' => Course::count(),
                'total_categories' => Category::count(),
                'total_enrollments' => Enrollment::count(),
                'total_certificates' => Certificate::count(),
            ]
        ]);
    }

    public function categories(Request $request)
    {
        $this->checkAdmin($request);

        return response()->json([
            'status' => 'success',
            'data' => Category::withCount('courses')->orderBy('name')->get()
        ]);
    }

    public function storeCategory(Request $request)
    {
        $this->checkAdmin($request);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori berhasil ditambahkan.',
            'data' => $category
        ], 201);
    }

    public function updateCategory(Request $request, $id)
    {
        $this->checkAdmin($request);

        $category = Category::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $id,
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori berhasil diperbarui.',
            'data' => $category
        ]);
    }

    public function destroyCategory(Request $request, $id)
    {
        $this->checkAdmin($request);

        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori berhasil dihapus.'
        ]);
    }

    public function courses(Request $request)
    {
        $this->checkAdmin($request);

        $courses = Course::with(['mentor:id,name,email', 'category:id,name'])
            ->withCount('sections')
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $courses
        ]);
    }

    public function destroyCourse(Request $request, $id)
    {
        $this->checkAdmin($request);

        $course = Course::findOrFail($id);
        $course->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Kelas berhasil dihapus.'
        ]);
    }

    public function students(Request $request)
    {
        $this->checkAdmin($request);

        $students = User::where('role', 'student')
            ->withCount('enrollments')
            ->latest()
            ->get(['id', 'name', 'email', 'created_at']);

        return response()->json([
            'status' => 'success',
            'data' => $students
        ]);
    }
}