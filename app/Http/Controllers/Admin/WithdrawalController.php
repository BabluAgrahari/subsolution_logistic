<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Withdrawal;
use App\Libraries\Staff\Commission;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawalController extends Controller
{

    public function index(Request $request)
    {
        try {

            $data['staff'] = User::where('role', 'staff')->get();

            $query =  Withdrawal::query();

            if (!empty($request->staff_id))
                $query->where('staff_id', $request->staff_id);

            if (!empty($request->shipment_id))
                $query->where('shipment_id', $request->shipment_id);

            if (!empty($request->utr_no))
                $query->where('utr_no', $request->utr_no);

            if (!empty($request->status))
                $query->where('status', $request->status);

            $start_date = $request->start_date;
            $end_date   = $request->end_date;

            if (!empty($start_date) && !empty($end_date)) {
                $start_date = strtotime(trim($start_date) . " 00:00:00");
                $end_date   = strtotime(trim($end_date) . " 23:59:59");
                $query->whereBetween('created', [$start_date, $end_date]);
            }
            $perPage = (!empty($request->perPage)) ? $request->perPage : config('constants.perPage');
            $data['withdrawals'] = $query->with(['Staff'])->paginate($perPage);

            $request->request->remove('page');
            $request->request->remove('perPage');
            $data['filter']  = $request->all();

            return view('admin.staff_commission.withdrawal', $data);
        } catch (Exception $e) {
            return redirect('500')->with(['error' => $e->getMessage()]);
        }
    }


    public function store(Request $request)
    {
        try {

            if ($request->amount > Auth::user()->wallet_amount)
                return response(['status' => 'error', 'msg' => 'You have not sufficient Amount in wallet!']);

            $withdrawal = new Withdrawal();
            $withdrawal->staff_id       = Auth::user()->_id;
            $withdrawal->transaction_id = uniqCode(3) . rand(111111, 999999);
            $withdrawal->amount         = $request->amount;
            $withdrawal->account_holder = $request->account_holder;
            $withdrawal->account_number = $request->account_number;
            $withdrawal->ifsc_code      = $request->ifsc_code;
            $withdrawal->comment        = $request->comment;
            $withdrawal->status         = 'pending';

            if ($withdrawal->save()) {

                /*start staff commission functionality*/
                $staffCms = new Commission();
                $array = [
                    'staff_id'    => Auth::user()->_id ?? '',
                    'amount'      => $request->amount ?? '',
                    'shipment_id' => '',
                    'outlet_id'   => '',
                    'retailer_id' => '',
                    'mode' => 'withdrawal_request'
                ];
                $staffCms->debitCms($array);
                /*end staff commission functionality*/
                return response(['status' => 'success', 'msg' => 'Withdrawal Request Submitted Successfully!']);
            }

            return response(['status' => 'error', 'msg' => 'Something went wrong!']);
        } catch (Exception $e) {
        }
    }

    public function approvePayment(Request $request)
    {
        try {

            $id = $request->id;

            $withdrawal = Withdrawal::find($id);
            $withdrawal->status = $request->status;

            if ($request->status == 'approved')
                $withdrawal->utr_no = $request->utr_no;

            $withdrawal->action_by = Auth::user()->_id;
            $withdrawal->action_date = time();
            $withdrawal->admin_comment = $request->comment;
            if ($withdrawal->save()) {

                // debitEmpWallet(Auth::user()->_id, $withdrawal->amount);
                if ($withdrawal->status == 'approved') {
                } else {
                    /*start staff commission functionality*/
                    $staffCms = new Commission();
                    $array = [
                        'staff_id'    => $withdrawal->staff_id ?? '',
                        'amount'      => $withdrawal->amount ?? '',
                        'shipment_id' => '',
                        'outlet_id'   => '',
                        'retailer_id' => '',
                        'mode' => 'withdrawal_request_rejected'
                    ];
                    $staffCms->creditCms($array);
                    /*end staff commission functionality*/
                }

                return response(['status' => 'success', 'msg' => 'Withdrawal Amount ' . ucfirst($request->status) . ' Successfully!']);
            }

            return response(['status' => 'error', 'msg' => 'Something went wrong!']);
        } catch (Exception $e) {
        }
    }
}
