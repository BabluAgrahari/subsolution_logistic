<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WarehouseRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $emailData;

    public function __construct($emailData)
    {
        $this->emailData = $emailData;
    }

    public function build()
    {
        $email = $this->subject($this->emailData['subject'] ?? '')->view('mail.warehouse_request', ['record' => $this->emailData]);

        // Add CC addresses if provided
        if (!empty($this->mailData['cc'])) {
            $email->cc($this->mailData['cc']);
        }


        return $email;
    }
}
