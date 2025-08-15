<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use App\Libraries\Payment\PhonePe;
use App\Models\Outlet;
use App\Models\PaymentChannel;
use Illuminate\Support\Facades\Auth;
use App\Models\PaymentMode\BankAccount;
use App\Models\PaymentMode\QrCode;
use App\Models\PaymentMode\Upi;
use App\Models\Topup;
use App\Libraries\Wallet\Wallet;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\MongoTransactionService;

class TopupRequestController extends Controller
{
    public function index(Request $request)
    {
        try {

            $data['paymentMode'] = Topup::groupBy('payment_mode')->get();
            //  $topups = Topup::get();
            $outlets = Outlet::userAccess()->select('_id', 'outlet_name')->whereIn('account_status', [1, '1'])->orderBy('created', 'DESC')->get();

            $query = Topup::query();

            if (!empty($request->outlet_id))
                $query->where('outlet_id', $request->outlet_id);

            if (!empty($request->transaction_id))
                $query->where('payment_id', $request->transaction_id);

            if (!empty($request->payment_mode))
                $query->where('payment_mode', $request->payment_mode);


            $perPage = (!empty($request->perPage)) ? $request->perPage : config('constants.perPage');
            $topups = $query->userAccess()->dateRange($request->date_range)->orderBy('created', 'DESC')->paginate($perPage);

            $data['topup_request'] = $topups;
            $data['outlets']   = $outlets;

            $request->request->remove('page');
            $request->request->remove('perPage');
            $data['filter']  = $request->all();
            $data['payment_channel'] = PaymentChannel::select('_id', 'name')->get();

            return view('admin.topup_request.list', $data);
        } catch (Exception $e) {
            return redirect('500');
        }
    }


    public function topupRequest(Request $request)
    {
        try {
            $topup = Topup::find($request->id);

            if($topup->status == 'success'){
                return response(['status' => 'error', 'msg' => 'Topup already success']);
            }

            $topup->status = $request->status;
            $topup->admin_comment   = $request->comment;
            $topup->payment_channel = $request->payment_channel;
            $topup->admin_action = 1;
            if(!$topup->save()){
                return response(['status' => 'error', 'msg' => 'Something went wrong']);
            }

            if ($topup->status == 'success') {
                // $topups = Topup::select('amount')->where('status', 'success')->where('outlet_id', $topup->outlet_id)->get();
                $amount = 0;
                if (!empty($topup->amount))
                    $amount = $topup->amount;

                //add topup amount in retailer wallet
                addTopupAmount($topup->retailer_id, $amount);

                /*start passbook debit functionality*/
                $para = [
                    'retailer_id' => $topup->retailer_id,
                    'amount'      => $topup->amount,
                    'date'        => $topup->payment_date,
                    'fees'        => 0,
                    'type'        => 'credit',
                    'mode'        => $topup->payment_mode,
                    'remarks'     => '',
                ];
                transferHistory($para);
                /*end passbook debit functionality*/

                $paymentPayload = [
                    "amount" => $topup->amount,
                    "currency" => "INR",
                    "reference_id" => $topup->payment_id,
                    "description" => "Amount Credit by Admin Topup Request approval",
                    "metadata" => "",
                    "remarks" => [
                      "status" => $topup->status,
                      "admin_comment" => $topup->admin_comment,
                      "payment_date" => $topup->payment_date,
                      "payment_mode" => $topup->payment_mode,
                      "payment_channel" => $topup->payment_channel,
                      "payment_id" => $topup->payment_id,
                      'channel'=> 'admin_approval',
                      "topup_id"=> $topup->_id
                    ]
            ];
            $wallet = new Wallet();
            $result = $wallet->creditAmount($paymentPayload,$topup->retailer_id);

            if(!$result['status']){
                return response(['status' => 'error', 'msg' => $result['message']]);
            }

            if(!empty($result['txn_id'])){
                $topup = Topup::find($request->id);
                $topup->wallet_txn_id = $result['txn_id']??'';
                $topup->save();
            }
            return response(['status' => 'success', 'msg' => 'Topup Request Success', 'status_msg' => ucwords($topup->status), 'id' => $topup->id]);
            } else if ($topup->status == 'rejected') {
              
                return response(['status' => 'success', 'msg' => 'Topup Request Rejected', 'status_msg' => ucwords($topup->status), 'id' => $topup->id]);
            } else {
                
                return response(['status' => 'error', 'msg' => 'Something Went Wrong']);
            }
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function topupRequestDetials($id)
    {

        try {
            $topup = Topup::find($id);

            $show_action = (empty($topup->admin_action) && $topup->admin_action == 0) ? 0 : 1;

            switch ($topup->payment_mode) {
                case "bank_account":
                    $payment = BankAccount::find($topup->payment_reference_id);
                    $data = '<div>Request Details</div>
                    <table class="table table-sm table-bordered">
                    <tr>
                        <th>Payment Mode</th>
                        <td>' . ucwords(str_replace('_', ' ', $topup->payment_mode)) . '</td>
                    </tr>
                    <tr>
                        <th>Bnak Name</th>
                        <td>' . ucwords($payment->bank_name) . '</td>
                    </tr>
                    <tr>
                        <th>Amount</th>
                        <td>' . mSign($topup->amount) . '</td>
                    </tr>
                    <tr>
                    <th>Comment</th>
                    <td>' . $topup->comment . '</td>
                </tr>
                <tr>
                <th>Attachment</th>
                <td><a href="' . asset("attachment/payment_request_proff/$topup->attachment") . '" target="_blank">' . $topup->attachment . '</a></td>
            </tr>
                </table>
                    <div><h6>Destination Details</h6></div>
                    <table class="table table-sm table-bordered">
                    <tr>
                        <th>Bank Name</th>
                        <td>' . ucwords($payment->bank_name) . '</td>
                    </tr>
                    <tr>
                        <th>Account Number</th>
                        <td>' . $payment->account_number . '</td>
                    </tr>
                    <tr>
                        <th>IFSC Code</th>
                        <td>' . $payment->ifsc_code . '</td>
                    </tr>
                </table>';
                    break;
                case "upi_id":
                    $payment = Upi::find($topup->payment_reference_id);

                    $data = '<div>Request Details</div>
                    <table class="table table-sm table-bordered">
                    <tr>
                        <th>Payment Mode</th>
                        <td>' . ucwords(str_replace('_', ' ', $topup->payment_mode)) . '</td>
                    </tr>
                    <tr>
                        <th>UPI Name</th>
                        <td>' . ucwords($payment->name) . '</td>
                    </tr>
                    <tr>
                        <th>Amount</th>
                        <td>' . $topup->amount . '</td>
                    </tr>
                    <tr>
                    <th>Comment</th>
                    <td>' . $topup->comment . '</td>
                </tr>
                <tr>
                <th>Attachment</th>
                <td><a href="' . asset("attachment/payment_request_proff/$topup->attachment") . '" target="_blank">' . $topup->attachment . '</a></td>
            </tr>
                </table>
                    <div><h6>Destination Details</h6></div><table class="table table-sm table-bordered">
                    <tr>
                        <th>UPI ID Name</th>
                        <td>' . ucwords($payment->name) . '</td>
                    </tr>
                    <tr>
                        <th>UPI ID</th>
                        <td>' . $payment->upi_id . '</td>
                    </tr>
                </table>';
                    break;
                case "qr_code":
                    $payment = QrCode::find($topup->payment_reference_id);
                    $data = '<div>Request Details</div>
                    <table class="table table-sm table-bordered">
                    <tr>
                        <th>Payment Mode</th>
                        <td>' . ucwords(str_replace('_', ' ', $topup->payment_mode)) . '</td>
                    </tr>
                    <tr>
                        <th>Qrcode Name Name</th>
                        <td>' . ucwords($payment->qr_code) . '</td>
                    </tr>
                    <tr>
                        <th>Amount</th>
                        <td>' . $topup->amount . '</td>
                    </tr>
                    <tr>
                    <th>Comment</th>
                    <td>' . $topup->comment . '</td>
                </tr>
                <tr>
                <th>Attachment</th>
                <td><a href="' . asset("attachment/payment_request_proff/$topup->attachment") . '" target="_blank">' . $topup->attachment . '</a></td>

            </tr>
                </table>
                    <div><h6>Destination Details</h6></div>
                    <div class="card w-50 py-4 m-auto">
                    <img src="' . asset('attachment/payment_mode/' . $payment->qr_code) . '">
                    <div class="text-center"><span>' . ucwords($payment->name) . '</span></div>
                    </div>';
                    break;
                default:
                    $data = '<div>Not Found Any Data!</div>';
                    break;
            }


            die(json_encode(['data' => $data, 'show_action' => $show_action]));
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => config('custom_errorlist.error.codeException')]);
        }
    }


    public function export(Request $request)
    {

        try {
            $file_name = 'topup-report';

            $delimiter = ","; //dfine delimiter

            if (!file_exists('exportCsv')) //
                mkdir('exportCsv', 0777, true);

            $f = fopen('exportCsv/' . $file_name . '.csv', 'w'); //open file

            $transactionArray = [
                'Transaction ID',
                'Outlet',
                'Amount',
                'Payment Date',
                'Payment Mode',
                'Channel',
                'Status',
                'Datetime'
            ];
            fputcsv($f, $transactionArray, $delimiter); //put heading here

            $query = Topup::query();

            if (!empty($request->outlet_id))
                $query->where('outlet_id', $request->outlet_id);

            if (!empty($request->transaction_id))
                $query->where('payment_id', $request->transaction_id);

            $start_date = '';
            $end_date   = '';
            if (!empty($request->date_range)) {
                $date = explode('-', $request->date_range);
                $start_date = $date[0];
                $end_date   = $date[1];
            }
            if (!empty($start_date) && !empty($end_date)) {
                $start_date = strtotime(trim($start_date) . " 00:00:00");
                $end_date   = strtotime(trim($end_date) . " 23:59:59");
            } else {
                $crrMonth = (date('Y-m-d'));
                $start_date = strtotime(trim(date("d-m-Y", strtotime('-30 days', strtotime($crrMonth)))) . " 00:00:00");
                $end_date   = strtotime(trim(date('Y-m-d')) . " 23:59:59");
            }
            $topups = $query->userAccess()->get();

            if ($topups->isEmpty())
                return back()->with('error', 'There is no any record for export!');

            $transactionArr = [];
            foreach ($topups as $topup) {

                $topup_val[] = $topup->payment_id;
                $topup_val[] = !empty($topup->RetailerName['outlet_name']) ? $topup->RetailerName['outlet_name'] : '';
                $topup_val[] = $topup->amount;
                $topup_val[] = date('Y-m-d H:i:s A', $topup->payment_date);
                $topup_val[] = !empty($topup->payment_mode) ? ucwords(str_replace('_', ' ', $topup->payment_mode)) : '';
                $topup_val[] = !empty($topup->payment_channel) ? ucwords(str_replace('_', ' ', $topup->payment_channel)) : '';
                $topup_val[] = strtoupper($topup->status);
                $topup_val[] = date('Y-m-d H:i:s A', $topup->created);

                $transactionArr = $topup_val;

                fputcsv($f, $transactionArr, $delimiter); //put heading here
                $topup_val = [];
            }
            // Move back to beginning of file
            fseek($f, 0);

            // headers to download file
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $file_name . '.csv"');
            readfile('exportCsv/' . $file_name . '.csv');

            //remove file form server
            $path = 'exportCsv/' . $file_name . '.csv';
            if (file_exists($path))
                unlink($path);
        } catch (Exception $e) {
            return redirect('500');
        }
    }


    public function store(Request $request)
    {
        try {

            $payment_id = uniqCode(6) . rand(1111, 9999);
            $payload = ['payment_id' => $payment_id, 'amount' => ($request->amount * 100), 'phone_no' => Auth::user()->mobile_no];
            $phonePe = new PhonePe();
            $response = $phonePe->payment($payload);

            $paymentStatus = false;
            if (!empty($response) && $response['status'] == 'success') {
                $url = $response['url'];
                $paymentStatus = true;
            }

            $topup = new Topup();
            $topup->retailer_id            = '65115e92d84cab152f40ab83';
            $topup->outlet_id              = '65115e92d84cab152f40ab82';
            $topup->payment_id             =  $response['trans_id'] ?? $payment_id;
            $topup->payment_has_code       = $response['has_code'] ?? '';
            $topup->payment_mode           = $request->payment_mode;
            $topup->payment_reference_id   =  '';
            $topup->amount                 = $request->amount;
            $topup->comment                = $response['message'] ?? '';
            $topup->message                = $response['message'] ?? '';
            $topup->attachment             = $response['url'] ?? '';
            $topup->api_response           = $response['api'] ?? array();
            $topup->payment_status         = $response['payment_status'] ?? 'failed';
            $topup->phone_no               = Auth::user()->mobile_no;
            $topup->status                 = 'pending';
            $topup->payment_date           = time();

            if ($topup->save())
                return response(['status' => true, 'url' => $url, 'paymentStatus' => $paymentStatus, 'msg' => 'Payment Initiated.']);

            return response(['status' => false, 'msg' => 'Transaction not saved!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }



    public function phonePeRedirect(Request $request)
    {
        Log::info('PhonePe Redirect Response', [$request->all()]);

        $payload = [
            'merchantId' => $request->merchantId,
            'transactionId' => $request->transactionId
        ];

        $topup = Topup::where('payment_id', $request->transactionId)->first();
        if (empty($topup)) {
            return redirect()->to('admin/topup-list')->with('error', 'Something went wrong trans id not found.');
        }
        $phonePe = new PhonePe();
        $res = $phonePe->getStatus($payload);
        if (!empty($res) && $res['payment_status'] == 'PAYMENT_SUCCESS') {
            $topup->status     = 'success';
            $topup->admin_comment  = $res['message'] ?? '';
            $topup->payment_channel = 'PhonePe';
            $topup->admin_action = 1;
            $topup->save();

            if ($topup->status == 'success') {
                $amount = $topup->amount ?? 0;
                //add topup amount in retailer wallet
                addTopupAmount($topup->retailer_id, $amount);
                /*start passbook debit functionality*/
                $para = [
                    'retailer_id' => $topup->retailer_id,
                    'amount'      => $topup->amount,
                    'date'        => $topup->payment_date,
                    'fees'        => 0,
                    'type'        => 'credit',
                    'mode'        => $topup->payment_mode,
                    'remark'      => 'Amount Credit by PhonePe Topup',
                ];
                transferHistory($para);
                /*end passbook debit functionality*/
                Log::info("Amount Credited to wallet by PhonePe Topup", [$amount]);
                return redirect()->to('admin/topup-list')->with('success', '"Amount Successfully Credited to wallet by PhonePe Topup.');
            }
        } else {
            Log::warning("Amount not Credited to wallet, Due to not got success response from PhonePe.");
            return redirect()->to('admin/topup-list')->with('error', 'Amount not Credited to wallet, Due to not got success response from PhonePe.');
        }
    }

    public function phonePeCallback(Request $request)
    {
        Log::info('PhonePe Callback Response', [$request->all()]);
    }
}
