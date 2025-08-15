<?php

namespace App\Libraries\Staff;

use App\Models\Shipment;
use App\Models\Order;
use App\Models\User;
use App\Models\StaffCommission;
use App\Models\B2BPickupRequest;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Commission
{

    public function getStaffCommision($outlet_id = false, $amount = false)
    {
        if (!$amount || !$outlet_id)
            return false;

        $query = User::select('_id', 'commission')->where('role', 'staff');
        $query->where(function ($q) use ($outlet_id) {
            $q->where('outlet_ids', 'all', [$outlet_id]);
        });
        $staff = $query->first();
        if (empty($staff))
            return false;

        $charges = $amount;

        // $commissions = $staff->commission;
        // if (empty($commissions) && !is_array($commissions))
        //     return false;

        // foreach ($commissions as $comm) {
        //     if ($comm['type'] == 'inr') { // here all inr comms

        //         if ($comm['from_amount'] <= $amount && $comm['to_amount'] >= $amount) {
        //             $charges = $comm['charges'];
        //             break;
        //         }
        //     } else if ($comm['type'] == 'persantage') { //calculate persantage here

        //         if ($comm['from_amount'] <= $amount && $comm['to_amount'] >= $amount) {
        //             $charges = ($comm['charges'] / 100) * $amount;
        //             break;
        //         }
        //     }
        // }
        return array('staff_id' => $staff->_id, 'amount' => $charges);
    }


    private  function creditWallet($user_id = false, $amount = false)
    {
        if (!$user_id && !$amount)
            return false;

        $user = User::find($user_id);
        $wallet_amount = ($user->wallet_amount) + ($amount);
        $user->wallet_amount = $wallet_amount;
        if ($user->save())
            return true;

        return false;
    }

    private function debitWallet($user_id, $amount)
    {
        $user = User::find($user_id);
        $wallet_amount = ($user->wallet_amount) - ($amount);

        $user->wallet_amount = $wallet_amount;

        if ($user->save())
            return true;

        return false;
    }


    public function creditCms($request = array())
    {
        if (empty($request))
            return false;

        $request = (object)$request;
        $closing_amount = 0;
        $staff = User::select('wallet_amount', 'outlet_id')->find($request->staff_id);
        if (!empty($staff))
            $closing_amount = $staff->wallet_amount;

        $empCms = new StaffCommission();
        $empCms->staff_id       = $request->staff_id;
        $empCms->amount         = $request->amount;
        $empCms->closing_amount = $closing_amount;
        $empCms->shipment_id    = $request->shipment_id;
        $empCms->outlet_id      = $request->outlet_id;
        $empCms->retailer_id    = $request->retailer_id;
        $empCms->mode           = $request->mode;
        $empCms->type           = 'credit';
        if ($empCms->save()) {

            if (!$this->creditWallet($request->staff_id, $request->amount))
                return false;

            return true;
        }
        return false;
    }

    public function debitCms($request = array())
    {
        if (empty($request))
            return false;

        $request = (object)$request;
        $closing_amount = 0;
        $staff = User::select('wallet_amount', 'outlet_id')->find($request->staff_id);
        if (!empty($staff))
            $closing_amount = $staff->wallet_amount;

        $empCms = new StaffCommission();
        $empCms->staff_id       = $request->staff_id;
        $empCms->amount         = $request->amount;
        $empCms->closing_amount = $closing_amount;
        $empCms->shipment_id    = $request->shipment_id;
        $empCms->outlet_id      = $request->outlet_id;
        $empCms->retailer_id    = $request->retailer_id;
        $empCms->mode           = $request->mode;
        $empCms->type           = 'debit';
        if ($empCms->save()) {
            if (!$this->debitWallet($request->staff_id, $request->amount))
                return false;
            return true;
        }
        return false;
    }
}
