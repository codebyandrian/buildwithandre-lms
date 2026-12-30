<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\CertificateController;
use App\Http\Controllers\Api\LearningController;
use App\Http\Controllers\Api\MentorContentController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\ProjectSubmissionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public Auth Routes (Throttled: max 5 req/menit)
Route::middleware('throttle:auth')->prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Public Course Catalog & Certificate Verification
Route::middleware('throttle:api')->group(function () {
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{slug}', [CourseController::class, 'show']);
    Route::get('/certificates/verify/{certificateCode}', [CertificateController::class, 'verify']);
});

// Protected Routes (Throttled: max 60 req/menit)
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Course Management (Mentor & Admin)
    Route::post('/courses', [CourseController::class, 'store']);
    Route::put('/courses/{course}', [CourseController::class, 'update']);
    Route::delete('/courses/{course}', [CourseController::class, 'destroy']);

    // Mentor Content Management
    Route::get('/mentor/courses', [MentorContentController::class, 'myMentoredCourses']);
    Route::get('/mentor/courses/{course}/students', [CourseController::class, 'students']);
    Route::post('/courses/{course}/sections', [MentorContentController::class, 'storeSection']);
    Route::post('/sections/{section}/lessons', [MentorContentController::class, 'storeLesson']);

    // Student Enrollment
    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'enroll']);
    Route::get('/my-courses', [EnrollmentController::class, 'myCourses']);

    // Learning & Progress
    Route::get('/lessons/{lesson}', [LearningController::class, 'showLesson']);
    Route::post('/lessons/{lesson}/complete', [LearningController::class, 'completeLesson']);

    // Certificates
    Route::get('/my-certificates', [CertificateController::class, 'myCertificates']);
    Route::get('/certificates/{certificateCode}/download', [CertificateController::class, 'download']);

    // Mentor Content Management (Full CRUD)
    Route::get('/mentor/courses', [MentorContentController::class, 'myMentoredCourses']);
    Route::post('/courses/{course}/sections', [MentorContentController::class, 'storeSection']);
    Route::put('/sections/{section}', [MentorContentController::class, 'updateSection']);
    Route::delete('/sections/{section}', [MentorContentController::class, 'destroySection']);
    Route::post('/sections/{section}/lessons', [MentorContentController::class, 'storeLesson']);
    Route::post('/sections/{section}/lessons/import-csv', [MentorContentController::class, 'importLessonsCsv']);
    Route::match(['put', 'post'], '/lessons/{lesson}', [MentorContentController::class, 'updateLesson']);
    Route::delete('/lessons/{lesson}', [MentorContentController::class, 'destroyLesson']);
    
    // Admin Panel Routes
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/categories', [AdminController::class, 'categories']);
        Route::post('/categories', [AdminController::class, 'storeCategory']);
        Route::put('/categories/{id}', [AdminController::class, 'updateCategory']);
        Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory']);
        Route::get('/courses', [AdminController::class, 'courses']);
        Route::delete('/courses/{id}', [AdminController::class, 'destroyCourse']);
        Route::get('/students', [AdminController::class, 'students']);
    });

    // Ujian & Evaluasi (Student)
    Route::get('/courses/{courseId}/quiz', [QuizController::class, 'show']);
    Route::post('/courses/{courseId}/quiz/submit', [QuizController::class, 'submit']);
    Route::get('/courses/{courseId}/quiz/attempts', [QuizController::class, 'attempts']);

    // Kelola Soal Ujian (Mentor / Admin)
    Route::post('/mentor/courses/{courseId}/quiz/questions', [QuizController::class, 'storeQuestion']);
    Route::post('/mentor/courses/{courseId}/quiz/import-csv', [QuizController::class, 'importCsv']);

    // Student Project Submission
    Route::get('/courses/{course}/project', [ProjectSubmissionController::class, 'show']);
    Route::post('/courses/{course}/project', [ProjectSubmissionController::class, 'store']);

    // Mentor Review Project
    Route::get('/mentor/projects', [ProjectSubmissionController::class, 'mentorIndex']);
    Route::post('/mentor/projects/{submission}/review', [ProjectSubmissionController::class, 'review']);
});