<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'course',
        'message',
        'image',
        'rating',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];
}