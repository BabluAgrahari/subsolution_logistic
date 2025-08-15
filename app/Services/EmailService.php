<?php


namespace App\Services;

use Webklex\PHPIMAP\Client;
use Webklex\PHPIMAP\Query\WhereQuery;

class EmailService
{
    private $client;

    public function getEmailReplay($email)
    {
        $client = \Webklex\IMAP\Facades\Client::account('default');
        //Connect to the IMAP Server
        $client->connect();
        $folders = $client->getFolders('INBOX');
        $messageM = '';
        $message_id = '';
        foreach ($folders as $folder) {
            $messages = $folder->query()->from($email)->all()->get();
            foreach ($messages as $message) {
                $messageM = $message->getHtmlBody();
                $message_id = $message->getMessageId();
            }
        }
        return ['message' => $messageM, 'message_id' => $message_id];
        // pr($folders);
    }

    public function getInboxMessages()
    {
        // echo $this->getEmailReplay('bagrahari21@gmail.com');
        // die;
        $client = \Webklex\IMAP\Facades\Client::account('default');
        //Connect to the IMAP Server
        $client->connect();

        $folders = $client->getFolders();
        $table = "<table border='1'><tr><th>UID</th><th>FROM</th><th>Sender</th><th>Subject</th><th>Message</th></tr>";
        foreach ($folders as $folder) {
            $messages = $folder->query()->from('bagrahari21@gmail.com')->setFetchOrderDesc()->all()->get();
            foreach ($messages as $message) {
                $from_mail = !empty($message->from[0]->mail) ? $message->from[0]->mail : '';
                $table .= '<tr>
                <td>' . $message->getUid() . '/' . $message->getMessageId() . '</td>
                <td>' . $message->getFrom() . '</td>
                <td>' . $from_mail . '</td>
                <td>' . $message->getSubject() . '</td>
                <td>' . $message->getHtmlBody() . '</td></tr>';
                // echo "dfdf";

            }
        }
        $table .= "</table>";
        echo $table;
    }


}