<?php

namespace App\Http\Controllers\staff;

use App\Http\Controllers\Controller;
use App\Models\B2BPickupRequest;
use App\Models\PickupAddress;
use App\Libraries\Couriers\Delhivery;
use App\Models\User;
use App\Models\ApiList;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Outlet;

class PickuprequestController extends Controller
{

    public function index(Request $request)
    {
        try {
            $data['pickuplocation'] = PickupAddress::whereIn('outlet_id', Auth::User()->outlet_ids)->get();
            $data['api'] = ApiList::get();
            $query = B2BPickupRequest::query();
            
            $perPage = (!empty($request->perPage)) ? $request->perPage : config('constants.perPage');
           
            if (!empty($request->outlet_id)) {
                $userdata = User::where('outlet_id', $request->outlet_id)->first();
                
                $query->where('retailer_id', $userdata->_id);
            }
            $data['lists'] = $query->whereIn('outlet_id', Auth::User()->outlet_ids)->orderBy('created', 'DESC')->paginate($perPage);
            $data['filter']  = $request->all();
            $data['outlets'] = Outlet::WhereIn('_id', Auth::User()->outlet_ids)->get();
            return view('staff.pickupRequest.index', $data);
        } catch (Exception $e) {
            return redirect('500')->with(['error' => $e->getMessage()]);;
        }
    }

    public function store(Request $request)
    {

        try {
            $current_time  = strtotime('+2 hour');
            if (strtotime($request->pickup_time) < $current_time)
                return ['status' => 'error', 'msg' => 'Please choose next slot or future date.'];

            $delhivery = new Delhivery();
            $res = $delhivery->B2b_pickup_request($request);

            if (!empty($res['status']) && $res['status'] != 'success')
                return ['status' => 'error', 'msg' => $res['message']];

            $userdata = User::where('outlet_id', $request->outlet_id)->first();
            $save = new B2BPickupRequest();
            $save->courier            = $request->courier;
            $save->pickup_location    = $request->pickup_location;
            $save->expected_packages  = $request->expected_packages;
            $save->pickup_date        = $request->pickup_date;
            $save->pickup_time        = $request->pickup_time;
            $save->retailer_id = $userdata->_id;
            $save->client_name        = $res['api']['client_name'] ?? '';
            $save->pickup_id          = $res['api']['pickup_id'] ?? '';
            $save->incoming_center_name = $res['api']['incoming_center_name'] ?? '';
            $save->status             = $res['status'] ?? '';
            $save->message            = $res['message'] ?? '';
            $save->api_response       = $res;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'Pickup Request not Save']);

            return response(['status' => 'success', 'msg' => 'Pickup Request Save Successfully!']);
        } catch (Exception $e) {
            return redirect('500')->with(['error' => $e->getMessage()]);;
        }
    }

    private function updateapi($id, $request)
    {
        $delhivery = new Delhivery();
        $res = $delhivery->B2b_pickup_request($request);
        $update = B2BPickupRequest::find($id);
        $update->client_name        = $res['api']['client_name'] ?? '';
        $update->pickup_id        = $res['api']['pickup_id'] ?? '';
        $update->incoming_center_name        = $res['api']['incoming_center_name'] ?? '';
        $update->statu       = $res['status'] ?? '';
        $update->message        = $res['message'] ?? '';
        $update->save();
    }
   

    public function showBlance($id)
    {
        $amount = User::select('available_amount')->where('_id', $id)->first();
        $available_amount = 0;
        if (!empty($amount))
            $available_amount = $amount->available_amount;

        die(json_encode(['amount' => mSign($available_amount)]));
    }

    public function get_outlet_pickup_location(Request $request)
    {
        $outlet_id = $request->outlet_id;
        $userdata = User::where('outlet_id', $outlet_id)->first();
        $pickupAddress =   PickupAddress::whereIn('outlet_id', Auth::user()->outlet_ids)->where('status', 1)->get()->toArray();
        return response(['status' => true, 'data' => $pickupAddress]);
    }
}
