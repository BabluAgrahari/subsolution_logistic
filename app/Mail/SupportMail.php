<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SupportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $emailData;

    public function __construct($emailData)
    {
        $this->emailData = $emailData;
    }

    public function build()
    {
        $email = $this->subject($this->emailData['subject'] ?? '')->view('ticket.mail_template', ['record' => $this->emailData]);

        // Attach the CSV file;
        if (!empty($this->emailData['attachment'])) {
            $typeArr = explode('.', $this->emailData['attachment']);
            $type = $typeArr[0];
            $email->attach($this->emailData['attachment'], [
                'as' => 'B2B Shipment Bill.' . $type,
                'mime' => 'application/csv',
            ]);
        }

        return $email;
    }
}
