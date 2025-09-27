<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'user_id', 'course_id', 'paid_amount', 'amount', 'payment_method', 'status', 
        'enrolled_at', 'completed_at', 'approved_at', 'approved_by', 'payment_status', 'teacher_id'
    ];

    protected function casts(): array
    {
        return [
            'paid_amount' => 'decimal:2',
            'amount' => 'decimal:2',
            'enrolled_at' => 'datetime',
            'completed_at' => 'datetime',
            'payment_date' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }
    
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    
    public function isPaymentVerified()
    {
        return $this->paid_amount > 0 && $this->payment_status === 'paid';
    }
    
    public function canBeApproved()
    {
        return $this->status === 'payment_pending' && $this->isPaymentVerified();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    // Legacy relationships for backward compatibility
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }
    
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}