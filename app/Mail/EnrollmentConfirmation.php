<?php

namespace App\Mail;

use App\Models\Enrollment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EnrollmentConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Enrollment $enrollment) {}

    public function build()
    {
        return $this->subject('Course Enrollment Confirmation')
                    ->view('emails.enrollment-confirmation')
                    ->with([
                        'studentName' => $this->enrollment->user->name,
                        'courseName' => $this->enrollment->course->title,
                        'instructorName' => $this->enrollment->course->instructor->name,
                        'enrollmentDate' => $this->enrollment->enrolled_at->format('M d, Y')
                    ]);
    }
}