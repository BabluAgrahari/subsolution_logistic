<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class ForgetPassword extends Mailable
{
    use Queueable, SerializesModels;

    public $emailData;

    public function __construct($emailData)
    {
        $this->emailData = $emailData;
    }

    public function build()
    {
        $email = $this->subject('Forgot password Link')->view('mail.forget_password', ['data' => $this->emailData]);
        // Attach the CSV file;
        if (!empty($this->emailData['attachment'])) {
            $typeArr = explode('.', $this->emailData['attachment']);
            $type = $typeArr[0];
            $email->attach($this->emailData['attachment'], [
                'as' => 'attachment.' . $type,
                'mime' => 'application/csv',
            ]);
        }

        return $email;
    }
}
