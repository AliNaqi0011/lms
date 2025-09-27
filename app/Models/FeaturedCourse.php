<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeaturedCourse extends Model
{
    protected $fillable = ['course_id', 'order'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}