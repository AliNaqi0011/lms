<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ClassScheduled extends Mailable
{
    use Queueable, SerializesModels;

    public $liveClass;
    public $student;

    public function __construct($liveClass, $student)
    {
        $this->liveClass = $liveClass;
        $this->student = $student;
    }

    public function build()
    {
        return $this->subject('Live Class Scheduled - ' . $this->liveClass->title)
                    ->view('emails.class-scheduled');
    }
}