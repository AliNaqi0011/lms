<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EnrollmentApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $enrollment;
    public $student;
    public $course;
    public $credentials;

    public function __construct($enrollment, $student, $course, $credentials = null)
    {
        $this->enrollment = $enrollment;
        $this->student = $student;
        $this->course = $course;
        $this->credentials = $credentials;
    }

    public function build()
    {
        return $this->subject('Enrollment Approved - ' . $this->course->title)
                    ->view('emails.enrollment-approved')
                    ->with([
                        'studentName' => $this->student->name,
                        'courseName' => $this->course->title,
                        'teacherName' => $this->enrollment->teacher->name ?? 'Not Assigned',
                        'enrollmentDate' => $this->enrollment->created_at->format('M d, Y'),
                        'credentials' => $this->credentials
                    ]);
    }
}