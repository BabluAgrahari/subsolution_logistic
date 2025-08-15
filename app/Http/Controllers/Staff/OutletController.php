<?php
namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Api\ECollection;
use App\Models\Api\OfflinePayoutApi;
use App\Models\PaymentMode\BankAccount;
use App\Models\PaymentMode\Upi;
use App\Models\User;
use App\Models\Outlet;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OutletController extends Controller
{

    public function index(Request $request)
    {
        
        $data['retailers'] = User::whereIn('outlet_id', Auth::User()->outlet_ids)->get();
        $query = Outlet::query(); 

        if (!empty($request->outletname))
        $query->where('outlet_name', $request->outletname); 

        if (!empty($request->name))
        $query->where('retailer_name', $request->name);

        if (!empty($request->email))
        $query->where('email', $request->email);

        if (!empty($request->city))
        $query->where('city', $request->city)->
         $query->orwhere('state', $request->city);

        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
        $data['lists'] = $query->WhereIn('_id', Auth::User()->outlet_ids)->paginate($perPage);
        
        return view('staff.outlet.index',$data);

    }

}

