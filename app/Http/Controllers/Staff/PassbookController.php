<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Api\ECollection;
use App\Models\Api\OfflinePayoutApi;
use App\Models\PaymentMode\BankAccount;
use App\Models\PaymentMode\Upi;
use App\Models\Outlet;
use App\Models\TransferHistory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PassbookController extends Controller
{

    public function index(Request $request)
    {
        $outlets = Outlet::select('_id', 'outlet_name')->whereIn('_id', Auth::User()->outlet_ids)->orderBy('created', 'DESC')->get();

        $query = TransferHistory::with('Shipment');
        if (!empty($request->outlet_id))
            $query->where('outlet_id', $request->outlet_id);

        if (!empty($request->type))
            $query->where('type', $request->type);

       

        $perPage = (!empty($request->perPage)) ? $request->perPage : config('constants.perPage');
        $data['passbook'] = $query->whereIn('outlet_id', Auth::User()->outlet_ids)->dateRange($request->date_range)->orderBy('created', 'DESC')->paginate($perPage);

        $request->request->remove('page');
        $request->request->remove('perPage');
        $data['filter']  = $request->all();

        $data['outlets'] = $outlets;
        return view('staff.passbook.index',$data);

    }

}

