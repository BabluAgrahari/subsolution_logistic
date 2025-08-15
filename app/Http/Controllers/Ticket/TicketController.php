<?php


namespace App\Http\Controllers\Ticket;

use App\Http\Controllers\Controller;
use App\Http\Validation\TicketValidation;
use App\Mail\ReplyMail;
use App\Mail\SupportMail;
use App\Models\ApiList;
use App\Models\Ticket;
use App\Models\Shipment;
use App\Models\TicketReplyMessage;
use App\Services\EmailService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class TicketController extends Controller
{
    public function index()
    {
        try {
            $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
            $data['records'] = Ticket::with(['Outlet'])->userAccess()->orderBy('created', 'DESC')->paginate($perPage);
            // print_r($records->toArray());
            return view('ticket.list', $data);
        } catch (Exception $e) {
            return redirect('500')->with(['error' => $e->getMessage()]);;
        }
    }

    public function create()
    {
        try {
            if (Auth::user()->isAdmin() || Auth::user()->isSupperAdmin() || Auth::user()->isFranchisee())
                return redirect('ticket-list');

            return view('ticket.create');
        } catch (Exception $e) {
            return redirect('500')->with(['error' => $e->getMessage()]);;
        }
    }

    public function store(TicketValidation $request)
    {
        try {
            $awb = explode(',', $request->awb);

            //validate AWB
            if (!empty($awb)) {
                foreach ($awb  as $awbn) {
                    $count = Shipment::where('awb', $awbn)->orWhere('lrn', $awbn)->count();
                    if ($count <= 0) {
                        return response(['status' => true, 'validation' => ['awb' => $awbn . ' Invalid AWB/LRN No']]);
                    }
                }
            }

            $shipments = Shipment::whereIn('awb', $awb ?? array())->orWhereIn('lrn', $awb ?? array())->get();
            $couriers = [];
            $shipment_ids = [];
            foreach ($shipments as $shipment) {
                $couriers[] = $shipment->courier;
                $couriers[] = ucfirst($shipment->courier);
                $couriers[] = ucwords($shipment->courier);
                $shipment_ids[] = $shipment->_id;
            }

            $apis = ApiList::select('_id', 'email')->whereIn('name', $couriers)->get();
            $toMails = [];
            foreach ($apis as $api) {
                foreach ((array)$api->email as $mail) {
                    $toMails[] = $mail;
                }
            }

            $fromMail = Auth::user()->email;

            $save = new Ticket();
            $save->request_id   = date('yi') . rand(111111, 999999);
            $save->retailer_id  = Auth::user()->_id;
            $save->outlet_id    = Auth::user()->outlet_id;
            if(!empty(Auth::user()->franchisee_id))
            $save->franchisee_id = Auth::user()->franchisee_id;
            $save->shipment_ids = $shipment_ids;
            $save->from_mail    = $fromMail;
            $save->to_mails     = array_unique($toMails);
            $save->cc_mail      = explode(',', $request->cc_mail);
            $save->awbs         = explode(',', $request->awb);
            $save->issue_type   = $request->issue_type;
            $save->sub_issue_type = $request->sub_issue_type;
            $save->message      = $request->message;
            $save->status       = 'open';

            //for user photo
            if (!empty($request->file('attachment'))) {
                $filename  = singleFile($request->file('attachment'), 'ticket');
                $save->attachment = asset('ticket/' . $filename);
            }

            if (!$save->save())
                return response(['status' => false, 'msg' => 'Something went wrong, Ticket Not saved!']);

            //mail send functinlatiy
            $data = [
                'subject' => 'Ticket Raised',
                'record' => $save->toArray(),
                'attachment' => $save->attachment,
            ];
            $cc = $save->cc_mail;
            $cc[] = $save->from_mail;
            $res = Mail::to($save->to_mails)->cc($cc)->send(new SupportMail($data));

            return response(['status' => true, 'msg' => 'Ticket Generated Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    private function getEmailMsg($ticket_id, $email)
    {
        $mailService = new EmailService();
        $messageArr = $mailService->getEmailReplay($email);
        // pr($messageArr);
        if (empty($messageArr['message']) || empty($messageArr['message_id']))
            return false;

        $message = $messageArr['message'] ?? '';
        $message_id = $messageArr['message_id'] ?? '';

        $exist = TicketReplyMessage::where('ticket_id', $ticket_id)->where('message_id', (string) $message_id)->count();

        if ($exist == 0) {
            $save = new TicketReplyMessage();
            $save->ticket_id = $ticket_id;
            $save->message = $message;
            $save->message_id = (string) $message_id;
            $save->replay_by = 'retailer';
            $save->user_id = Auth::user()->_id;
            $save->save();
        }
    }


    public function view($id)
    {

        $ticket = Ticket::find($id);

        $from_mail = (array)$ticket->from_mail;
        $to_mails = $ticket->to_mails;
        $cc_mails = $ticket->cc_mail;

        $mails = array_merge($from_mail, $to_mails, $cc_mails);

        foreach (array_unique($mails) as $mail) {
           $this->getEmailMsg($id, $mail);
        }

        $data['record'] = Ticket::with(['Outlet', 'User', 'Shipment', 'ReplyMessage', 'ReplyMessage.User'])->find($id);
        // pr($data['record']->toArray());
        $replyMessage = TicketReplyMessage::where('ticket_id', $id)->whereNull('is_read')->get();
        foreach ($replyMessage as $msg) {
            $save = TicketReplyMessage::find($msg->_id);
            $save->is_read = 1;
            $save->save();
        }

        $ticket->new_reply = 0;
        $ticket->save();

        return view('ticket.view', $data);
    }

    public function replyMessage(Request $request)
    {
        try {
            $ticket = Ticket::find($request->id);
            if ($ticket->status == 'closed')
                return response(['status' => false, 'msg' => 'You can not send message, Ticket is closed!']);

            $save = new TicketReplyMessage();
            $save->ticket_id   = $request->id;
            $save->shipment_id = $request->shipment_id;
            $save->message     = $request->message;
            $save->replay_by   = Auth::user()->role == 'retailer' ? 'retailer' : 'admin';
            $save->user_id     = Auth::user()->_id;
            if(Auth::user()->isFranchisee())
            $save->franchisee_id = Auth::user()->_id;

            if (!empty($request->file('attachment'))) {
                $filename  = singleFile($request->file('attachment'), 'ticket_replay_msg');
                $save->attachment = asset('ticket_replay_msg/' . $filename);
            }

            // $save->retailer_id = $request->retialer_id;
            // $save->admin_id = $request->admin_id;
            if (!$save->save())
                return response(['status' => false, 'msg' => 'Something went wrong, Message Not saved!']);

            $ticket->new_reply = 1;
            $ticket->save();

            //mail send functinlatiy
            $data = [
                'subject'    => 'Ticket-' . $ticket->request_id,
                'attachment' => $save->attachment,
                'cc_mail'    => $ticket->cc_mail,
                'message'    => $save->message
            ];
            $cc = $ticket->cc_mail;
            $cc[] = $ticket->from_mail;
            $res = Mail::to($ticket->to_mails)->cc($cc)->send(new ReplyMail($data));

            return response(['status' => true, 'msg' => 'Message Sent Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function validateAwb(Request $request)
    {

        // $awbs = explode(',', $request->awb);
        $awbs = $request->awbs;

        if (!empty($awbs)) {
            foreach ($awbs  as $awb) {
                $count = Shipment::where('awb', $awb)->orWhere('lrn', $awb)->count();
                if ($count <= 0) {
                    return response(['status' => true, 'msg' => $awb . ' Invalid AWB/LRN No']);
                }
            }
        }
        return response(['status' => false]);
    }

    public function ticketSubIssue(Request $request)
    {
        try {

            $sub_issue_type = [
                'Delay in delivery / return' => [
                    'Delay in delivery to consignee', 'Delay in return to seller/merchant (RTO)',
                ],
                'Delivery instructions (Reattempt / Hold / Cancel / Self collect)' => [
                    'Reattempt / Reschedule delivery', 'Hold shipment delivery', 'Cancel delivery', 'Sell collect shipment'
                ],
                'Merchant / Seller pickup related issues' => [
                    'Seller / Merchant pickup delayed or not done', 'Pickup done but status not updated', 'Unable to generate PUR'
                ],
                'Shipment not delivered / need POD / Fake remark' => [
                    'Shipment marked delivered incorrectly / Need POD', 'Proof of delivery (POD) incorrect or unavailable', 'Incorrect / fake remark at delivery'
                ],
                'Issue with delivered/returned shipment (damage, missing, wrong, partial, etc.)' => [
                    'Report damage', 'Report missing shipment', 'Report shipment mismatch', 'Shipment delivered to wrong address / interchange', 'Partial / Short shipment delivered'
                ],
                'Update shipment details' => [
                    'Update documents / EWB', 'Update consignee address or phone number', 'Update appointment date and time', 'Update payment mode / COD amount', 'Update other shipment details (MOT, etc.)'
                ],
                'Claims / Finance (disputes, remittance, bank details, etc.)' => [
                    'Raise claim for shipment', 'Rate/ freight dispute', 'Billing / Invoice not received', 'Wallet reconciliation issue', 'COD remittance (cheque/ cash)',
                    'Update bank account details', 'Dispute LM charges (appointment, demurrage or reattempt)', 'Other claim/finance related queries'
                ],
                'Request weight re-QC/weight dispute' => [],
                'Tech Support' => [
                    'Unable to manifest shipment/ create order', 'API / Plugin integration', 'Unable to recharge wallet', 'Request Panel training', 'Schedule report / MIS', 'Other tech related issues'
                ],
                'Account' => [
                    'Require additional services', 'Contract related issue', 'Other account related issues'
                ]
            ];

            $issue_type = $request->issue_type;

            $subIssueArr =  $sub_issue_type[$issue_type];
            if (empty($subIssueArr))
                return response(['status' => false, 'options' => '']);

            $option = '<option value="">Select Sub Issue</option>';
            foreach ($subIssueArr as $subIssue) {
                $option .= '<option value="' . $subIssue . '">' . $subIssue . '</option>';
            }

            return response(['status' => true, 'options' => $option]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function ticketClose($id)
    {
        try {
            $save = Ticket::find($id);
            $save->status = 'closed';
            if ($save->save())
                return response(['status' => true, 'msg' => 'Ticket Marked Closed Successfully!']);

            return response(['status' => false, 'msg' => 'Something went wrong ticket not closed!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
