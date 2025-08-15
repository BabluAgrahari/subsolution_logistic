<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OnBoardingMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailRequest;

    public function __construct($mailRequest)
    {
        $this->mailRequest = $mailRequest;
    }

    public function build()
    {
        return $this->subject($this->mailRequest['subject'] ?? "")->view('mail.on_boarding', ['data' => $this->mailRequest]);
    }
}
