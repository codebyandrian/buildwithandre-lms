<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Default (Admin, Mentor, Student)
        $admin = User::create([
            'name' => 'Admin BuildWithAndre',
            'email' => 'admin@buildwithandre.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $mentor = User::create([
            'name' => 'Andre (Mentor)',
            'email' => 'mentor@buildwithandre.test',
            'password' => Hash::make('password123'),
            'role' => 'mentor',
        ]);

        $student = User::create([
            'name' => 'Budi Santoso',
            'email' => 'student@buildwithandre.test',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        // 2. Buat Kategori Kelas
        $webDev = Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);

        $uiux = Category::create([
            'name' => 'UI/UX Design',
            'slug' => 'ui-ux-design',
        ]);

        // 3. Buat Kelas 1: Laravel REST API (Lengkap dengan Section & Lesson)
        $course1 = Course::create([
            'category_id' => $webDev->id,
            'mentor_id' => $mentor->id,
            'title' => 'Mastering Laravel REST API dari Nol',
            'slug' => 'mastering-laravel-rest-api-dari-nol',
            'description' => 'Belajar membangun RESTful API modern menggunakan Laravel, Sanctum Auth, Throttling, hingga Unit Testing.',
            'level' => 'intermediate',
            'is_published' => true,
        ]);

        $section1 = Section::create([
            'course_id' => $course1->id,
            'title' => 'Bab 1: Persiapan & Konsep REST API',
            'order_index' => 1,
        ]);

        Lesson::create([
            'section_id' => $section1->id,
            'title' => 'Pengenalan Arsitektur RESTful API',
            'slug' => 'pengenalan-arsitektur-restful-api',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'content' => 'Materi pengenalan standar HTTP Method, Status Code, dan struktur JSON response.',
            'duration_minutes' => 10,
            'order_index' => 1,
        ]);

        Lesson::create([
            'section_id' => $section1->id,
            'title' => 'Instalasi Laravel & Konfigurasi Sanctum',
            'slug' => 'instalasi-laravel-dan-konfigurasi-sanctum',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'content' => 'Langkah-langkah setup scaffolding API menggunakan php artisan install:api.',
            'duration_minutes' => 15,
            'order_index' => 2,
        ]);

        $section2 = Section::create([
            'course_id' => $course1->id,
            'title' => 'Bab 2: Authentication & Security',
            'order_index' => 2,
        ]);

        Lesson::create([
            'section_id' => $section2->id,
            'title' => 'Implementasi Token Authentication',
            'slug' => 'implementasi-token-authentication',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'content' => 'Cara membuat endpoint Register, Login, dan proteksi route menggunakan auth:sanctum.',
            'duration_minutes' => 20,
            'order_index' => 1,
        ]);

        // 4. Buat Kelas 2: Figma UI/UX (Untuk variasi filtering & pagination)
        Course::create([
            'category_id' => $uiux->id,
            'mentor_id' => $mentor->id,
            'title' => 'Clean Minimalist UI Design dengan Figma',
            'slug' => 'clean-minimalist-ui-design-dengan-figma',
            'description' => 'Merancang wireframe hingga interactive prototype dengan gaya Bento Grid dan Clean Minimalist.',
            'level' => 'beginner',
            'is_published' => true,
        ]);

        $this->call([
            ExtraCoursesSeeder::class,
        ]);
    }
}