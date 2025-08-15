<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendBill extends Mailable
{
    use Queueable, SerializesModels;

    public $emailData;

    public function __construct($emailData)
    {
        $this->emailData = $emailData;
    }

    public function build()
    {
        if ($this->emailData['attachment'] == 'csv') {
            $config = [
                'as' => 'B2B Shipment Bill.csv',
                'mime' => 'application/csv',
            ];
        } else if ($this->emailData['attachment'] == 'pdf') {
            $config = [
                'as' => 'B2B Shipment Bill.pdf',
                'mime' => 'application/pdf',
            ];
        } else if ($this->emailData['attachment'] == 'both') {
            $config1 = [
                'as' => 'B2B Shipment Bill.pdf',
                'mime' => 'application/pdf',
            ];
        }

        $email = $this->view('admin.b2b_shipment.bill.email_template', $this->emailData);

        // Attach the CSV file
        if ($this->emailData['attachment'] == 'csv') {
            $email->attach($this->emailData['csvAttachmentPath'], [
                'as' => 'B2B Shipment Bill.csv',
                'mime' => 'application/csv',
            ]);
        }

        // Attach the PDF file
        if ($this->emailData['attachment'] == 'pdf') {
            $email->attach($this->emailData['pdfAttachmentPath'], [
                'as' => 'B2B Shipment Bill.pdf',
                'mime' => 'application/pdf',
            ]);
        }

        if ($this->emailData['attachment'] == 'both') {
            $email->attach($this->emailData['pdfAttachmentPath'], [
                'as' => 'B2B Shipment Bill.pdf',
                'mime' => 'application/pdf',
            ]);
            $email->attach($this->emailData['csvAttachmentPath'], [
                'as' => 'B2B Shipment Bill.csv',
                'mime' => 'application/csv',
            ]);
        }

        return $email;

        // return $this->view('admin.b2b_shipment.bill.email_template', $this->emailData) // You can pass any view for the email body
        //     ->attach($this->emailData['attachmentPath'], $config);
    }
}
