<?php

namespace App\Http\Controllers\Admin\Action;

use App\Http\Controllers\Controller;
use App\Models\CreditDebit;
use App\Models\PaymentChannel;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Libraries\Wallet\Wallet;

class CreditController extends Controller
{

    public function index(Request $request)
    {
        try {
            // if (!Auth::user()->isSupperAdmin())
            //     return redirect('500')->with(['error' => 'Permission Denied']);

            $data['outlets'] = User::select('_id', 'outlet_name')->whereIn('role', ['retailer', 'distributor'])->get();

            $query = CreditDebit::with(['ActionBy'])->where('type', 'credit');
            if (!empty($request->outlet_id))
                $query->where('retailer_id', $request->outlet_id);

            if (!empty($request->payment_channel))
                $query->where('channel', $request->payment_channel);

            if (!empty($request->date_range)) {
                list($start_date, $end_date) = explode('-', $request->date_range);
                $start_date = strtotime(trim($start_date) . " 00:00:00");
                $end_date   = strtotime(trim($end_date) . " 23:59:59");
            } else {
                $start_date = strtotime(trim(date('d-m-Y') . " 00:00:00"));
                $end_date = strtotime(trim(date('Y-m-d') . " 23:59:59"));
            }

            $query->whereBetween('created', [$start_date, $end_date]);

            $perPage = (!empty($request->perPage)) ? $request->perPage : config('constants.perPage');
            $data['credits'] = $query->paginate($perPage);
            // pr($data['credits']);
            $data['payment_channel'] = PaymentChannel::select('_id', 'name')->get();
            $request->request->remove('page');
            $request->request->remove('perPage');
            $data['filter']  = $request->all();
            return view('admin.action.credit', $data);
        } catch (Exception $e) {
            return redirect('500')->with(['error' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {

        // if (!Auth::user()->isSupperAdmin())
        //     return response(['status' => false, 'msg' => 'Permission Denied']);

        try {
            $retailer_id  = $request->retailer_id;
            $amount       = $request->amount;
            $status       = 'success';
            $payment_mode = 'by_admin';
            $remark       = $request->remark;
            $payment_date = time();

            $creditDebit = new CreditDebit();
            $creditDebit->retailer_id = $retailer_id;
            $creditDebit->user_id     = Auth::user()->_id;
            $creditDebit->action_by   = Auth::user()->_id;
            $creditDebit->transaction_id = uniqCode(3) . rand(111111, 999999);
            $creditDebit->amount      = $amount;
            $creditDebit->payment_date = $payment_date;
            $creditDebit->status      = $status;
            $creditDebit->payment_mode = $payment_mode;
            $creditDebit->remark      = $remark;
            $creditDebit->channel     = $request->payment_channel;
            $creditDebit->paid_status = 'due';
            $creditDebit->type        = 'credit';
            if ($creditDebit->save()) {

                //add topup amount in retailer wallet
                addTopupAmount($retailer_id, $amount);

                /*start passbook debit functionality*/
                $para = [
                    'retailer_id' => $retailer_id,
                    'amount'      => $amount,
                    'date'        => $payment_date,
                    'fees'        => 0,
                    'type'        => 'credit',
                    'mode'        => $payment_mode,
                    'remark'      => $remark,
                ];
                transferHistory($para);
                /*end passbook debit functionality*/

                
                $paymentPayload = [
                    "amount" => $amount,
                    "currency" => "INR",
                    "reference_id" => $creditDebit->transaction_id,
                    "description" => "Amount Credit by Admin Manual Credit",
                    "metadata" => "",
                    "remarks" => [
                      "status" => $status,
                      "admin_comment" => $remark,
                      "payment_date" => $payment_date,
                      "payment_mode" => $payment_mode,
                      "payment_channel" => $request->payment_channel,
                      "payment_id" => $creditDebit->transaction_id,
                      'channel'=> 'admin_manual',
                      "credit_id"=> $creditDebit->_id
                    ]
            ];
            $wallet = new Wallet();
            $result = $wallet->creditAmount($paymentPayload,$retailer_id);

            if(!$result['status']){
                return response(['status' => 'error', 'msg' => $result['message']]);
            }

            if(!empty($result['txn_id'])){
                $creditDebit = CreditDebit::find($creditDebit->_id);
                $creditDebit->wallet_txn_id = $result['txn_id']??'';
                $creditDebit->save();
            }

                return response(['status' => 'success', 'msg' => mSign($amount) . ' Credited Successfully', 'status_msg' => ucwords($status)]);
            } else {

                return response(['status' => 'error', 'msg' => 'Something went Wrong!']);
            }
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function edit($id)
    {

        try {
            // if (!Auth::user()->isSupperAdmin())
            //     return response(['status' => false, 'msg' => 'Permission Denied']);

            $credit = CreditDebit::find($id);
            die(json_encode(['status' => 'success', 'data' => $credit]));
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function update(Request $request, $id)
    {
        // if (!Auth::user()->isSupperAdmin())
        //     return response(['status' => false, 'msg' => 'Permission Denied']);

        try {
            $remark       = $request->remark;
            $creditDebit = CreditDebit::find($id);
            $creditDebit->remark      = $remark;
            $creditDebit->channel     = $request->payment_channel;

            if ($creditDebit->save()) {
                return response(['status' => 'success', 'msg' => 'Updated Successfully']);
            } else {

                return response(['status' => 'error', 'msg' => 'Something went Wrong!']);
            }
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function creditPaidStatus(Request $request)
    {
        $creditDebit = CreditDebit::find($request->id);
        $creditDebit->paid_status = $request->status;

        if ($creditDebit->save())
            return response(['status' => 'success', 'msg' => 'Paid Status Updated Successfully']);

        return response(['status' => 'error', 'msg' => 'Paid Status not updated']);
    }

    public function showBlance($id)
    {
        // if (!Auth::user()->isSupperAdmin())
        //     return response(['status' => false, 'msg' => 'Permission Denied']);

        $amount = User::select('available_amount')->where('_id', $id)->first();
        $available_amount = 0;
        if (!empty($amount))
            $available_amount = $amount->available_amount;

        die(json_encode(['amount' => mSign($available_amount)]));
    }



    public function export(Request $request)
    {
        try {
            // if (!Auth::user()->isSupperAdmin())
            //     return response(['status' => false, 'msg' => 'Permission Denied']);

            $file_name = 'manual-credit';

            $delimiter = ","; //dfine delimiter

            if (!file_exists('exportCsv')) //
                mkdir('exportCsv', 0777, true);

            $f = fopen('exportCsv/' . $file_name . '.csv', 'w'); //open file

            $passbookArray = ['Outlet Name', 'Transaction Id', 'Channel', 'Amount', 'Paid Status', 'Datetime'];
            fputcsv($f, $passbookArray, $delimiter); //put heading here

            $query = CreditDebit::where('type', 'credit');
            if (!empty($request->outlet_id))
                $query->where('retailer_id', $request->outlet_id);

            if (!empty($request->payment_channel))
                $query->where('channel', $request->payment_channel);

            $start_date = $request->start_date;
            $end_date   = $request->end_date;
            if (!empty($start_date) && !empty($end_date)) {
                $start_date = strtotime(trim($start_date) . " 00:00:00");
                $end_date   = strtotime(trim($end_date) . " 23:59:59");
            } else {
                $start_date = strtotime(trim(date('d-m-Y') . " 00:00:00"));
                $end_date = strtotime(trim(date('Y-m-d') . " 23:59:59"));
            }

            $query->whereBetween('created', [$start_date, $end_date]);

            $perPage = (!empty($request->perPage)) ? $request->perPage : config('constants.perPage');
            $credits = $query->paginate($perPage);

            if ($credits->isEmpty())
                return back()->with('error', 'There is no any record for export!');

            $passbookArr = [];
            foreach ($credits as $credit) {

                $passbook_val[] = (!empty($credit->RetailerName['outlet_name'])) ? ucwords($credit->RetailerName['outlet_name']) : '';
                $passbook_val[] = $credit->transaction_id;
                $passbook_val[] = $credit->channel;
                $passbook_val[] = $credit->amount;
                $passbook_val[] = ucwords($credit->paid_status);
                $passbook_val[] = date('Y-m-d H:i', $credit->created);

                $passbookArr = $passbook_val;

                fputcsv($f, $passbookArr, $delimiter); //put heading here
                $passbook_val = [];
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
}
