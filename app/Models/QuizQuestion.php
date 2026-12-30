<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    protected $fillable = ['quiz_id', 'question', 'options', 'correct_answer'];

    protected $casts = [
        'options' => 'array',
    ];

    protected $hidden = ['correct_answer']; // Agar kunci jawaban tidak pernah bocor ke API publik/student

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}