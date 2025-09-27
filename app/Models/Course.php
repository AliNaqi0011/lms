<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'short_description', 'thumbnail',
        'price', 'duration_hours', 'duration_weeks', 'level', 'status', 'category_id', 'category',
        'instructor_id', 'max_students', 'start_date', 'end_date'
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function featuredCourse()
    {
        return $this->hasOne(FeaturedCourse::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments')
                    ->withPivot('paid_amount', 'status', 'enrolled_at')
                    ->withTimestamps();
    }

    public function activeEnrollments()
    {
        return $this->enrollments()->where('status', 'active');
    }
}