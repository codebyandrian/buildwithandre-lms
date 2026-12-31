<?php

use Illuminate\Support\Facades\Route;

// Landing Page & Katalog Kelas
Route::view('/', 'home.index')->name('home');
Route::get('/courses', function () {
    $categories = \App\Models\Category::orderBy('name')->get();
    return view('courses.index', compact('categories'));
})->name('courses.index');
Route::view('/courses/{slug}', 'courses.show')->name('courses.show');

// Auth
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Dashboard Siswa & Ruang Belajar
Route::view('/dashboard', 'learning.dashboard')->name('dashboard');
Route::view('/learn/{lessonId}', 'learning.watch')->name('learning.watch');

// Verifikasi Sertifikat Publik
Route::view('/verify', 'certificates.verify')->name('certificates.verify');

Route::get('/mentor', function () {
    $categories = \App\Models\Category::orderBy('name')->get();
    return view('mentor.index', compact('categories'));
})->name('mentor.index');

// Admin Dashboard
Route::view('/admin', 'admin.dashboard')->name('admin.dashboard');

Route::get('/courses/{courseId}/quiz', function ($courseId) {
    return view('student.quiz', ['courseId' => $courseId]);
});

Route::view('/mentor/projects', 'mentor.projects')->name('mentor.projects');