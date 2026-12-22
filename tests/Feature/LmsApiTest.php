<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LmsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_login(): void
    {
        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'Test Student',
            'email' => 'test@student.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerResponse->assertStatus(201)
            ->assertJsonStructure(['status', 'data' => ['user', 'access_token']]);

        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => 'test@student.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonPath('status', 'success');
    }

    public function test_public_can_filter_and_paginate_courses(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $category = Category::create(['name' => 'Web Dev', 'slug' => 'web-dev']);

        Course::create([
            'category_id' => $category->id,
            'mentor_id' => $mentor->id,
            'title' => 'Laravel Masterclass',
            'slug' => 'laravel-masterclass',
            'description' => 'Belajar Laravel',
            'level' => 'beginner',
            'is_published' => true,
        ]);

        $response = $this->getJson('/api/courses?category=web-dev&level=beginner&search=Laravel');

        $response->assertStatus(200)
            ->assertJsonPath('data.data.0.title', 'Laravel Masterclass');
    }

    public function test_student_completing_all_lessons_gets_certificate(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'student']);
        $category = Category::create(['name' => 'Backend', 'slug' => 'backend']);

        $course = Course::create([
            'category_id' => $category->id,
            'mentor_id' => $mentor->id,
            'title' => 'API Testing Course',
            'slug' => 'api-testing-course',
            'description' => 'Testing API',
            'level' => 'intermediate',
            'is_published' => true,
        ]);

        $section = Section::create([
            'course_id' => $course->id,
            'title' => 'Bab 1',
            'order_index' => 1,
        ]);

        $lesson = Lesson::create([
            'section_id' => $section->id,
            'title' => 'Materi 1',
            'slug' => 'materi-1',
            'content' => 'Isi materi',
            'order_index' => 1,
        ]);

        // Enroll kelas
        $this->actingAs($student, 'sanctum')
            ->postJson("/api/courses/{$course->id}/enroll")
            ->assertStatus(201);

        // Selesaikan satu-satunya materi -> progress 100% -> sertifikat terbit
        $completeResponse = $this->actingAs($student, 'sanctum')
            ->postJson("/api/lessons/{$lesson->id}/complete");

        $completeResponse->assertStatus(200)
            ->assertJsonPath('data.progress.percentage', 100)
            ->assertJsonStructure(['data' => ['certificate' => ['certificate_code']]]);

        $certCode = $completeResponse->json('data.certificate.certificate_code');

        // Verifikasi publik sertifikat
        $this->getJson("/api/certificates/verify/{$certCode}")
            ->assertStatus(200)
            ->assertJsonPath('valid', true);
    }
}