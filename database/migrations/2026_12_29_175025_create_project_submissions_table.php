<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('project_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('submission_url');
            $table->text('student_notes')->nullable();
            $table->enum('status', ['pending', 'approved', 'revision'])->default('pending');
            $table->text('mentor_feedback')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            // 1 student cukup punya 1 submission aktif per kelas (bisa update/revisi)
            $table->unique(['course_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_submissions');
    }
};
