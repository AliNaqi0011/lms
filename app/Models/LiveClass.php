<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveClass extends Model
{
    protected $fillable = [
        'teacher_id', 'course_id', 'title', 'description',
        'scheduled_at', 'duration', 'zoom_meeting_id',
        'join_url', 'start_url', 'password', 'status'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    public function students()
    {
        return $this->belongsToMany(User::class, 'live_class_students', 'live_class_id', 'student_id');
    }
}