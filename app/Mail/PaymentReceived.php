<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentReceived extends Mailable
{
    use Queueable, SerializesModels;

    public $enrollment;
    public $student;

    public function __construct($enrollment, $student)
    {
        $this->enrollment = $enrollment;
        $this->student = $student;
    }

    public function build()
    {
        return $this->subject('Payment Received - Enrollment Under Review')
                    ->view('emails.payment-received')
                    ->with([
                        'studentName' => $this->student->name,
                        'courseName' => $this->enrollment->course_name,
                        'amount' => $this->enrollment->amount,
                        'transactionId' => $this->enrollment->transaction_id,
                        'paymentDate' => $this->enrollment->payment_date->format('M d, Y')
                    ]);
    }
}