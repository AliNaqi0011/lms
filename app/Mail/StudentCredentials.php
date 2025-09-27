<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StudentCredentials extends Mailable
{
    use Queueable, SerializesModels;

    public $student;
    public $password;
    public $courseName;

    public function __construct($student, $password, $courseName)
    {
        $this->student = $student;
        $this->password = $password;
        $this->courseName = $courseName;
    }

    public function build()
    {
        return $this->subject('Welcome to Islamic LMS - Your Login Credentials')
                    ->view('emails.student-credentials');
    }
}