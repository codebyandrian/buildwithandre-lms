<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'section_id',
        'title',
        'slug',
        'video_url',
        'content',
        'duration_minutes',
        'order_index',
        'attachment_path',
        'attachment_name',
        'type'
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function progress()
    {
        return $this->hasMany(LessonProgress::class);
    }
}