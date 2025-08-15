<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Api\ECollection;
use App\Models\Api\OfflinePayoutApi;
use App\Models\PaymentMode\BankAccount;
use App\Models\PaymentMode\Upi;
use App\Models\ShipmentBill;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class B2bbillhistoryController extends Controller
{

    public function index(Request $request)
    {
        $data['retailers'] = User::whereIn('outlet_id', Auth::User()->outlet_ids)->get();
        $query = ShipmentBill::with('Outlet');

        if (!empty($request->retailer_id))
        $query->where('retailer_id', $request->retailer_id); 

        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
        $query->whereIn('outlet_id', Auth::User()->outlet_ids);

        $data['lists'] = $query->dateRange($request->date_range)->orderBy('created', 'DESC')->paginate($perPage);
        // pr($data['lists']->toArray());die;
        $data['filter'] = $request->all();
        return view('staff.b2bbillhistory.index', $data);
    }
}
