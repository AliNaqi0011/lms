<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'title', 'slug', 'content', 'video_url', 'duration_minutes', 
        'order', 'is_free', 'course_id'
    ];

    protected function casts(): array
    {
        return ['is_free' => 'boolean'];
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function progress()
    {
        return $this->hasMany(LessonProgress::class);
    }
}