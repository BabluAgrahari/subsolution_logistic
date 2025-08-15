<?php



namespace App\Http\Controllers\Admin;



use App\Http\Controllers\Controller;

use App\Models\B2BPickupRequest;

use App\Models\PickupAddress;

use App\Libraries\Couriers\BlueDart;

use App\Libraries\Couriers\Delhivery;

use App\Models\User;

use App\Models\ApiList;

use Exception;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use App\Models\Outlet;



class B2BPickupRequestController extends Controller

{



    public function index(Request $request)

    {

        try {

            $from = strtotime(date("d-m-Y 00:00:00"));

            $to = strtotime(date("d-m-Y 23:59:00"));

            $filter = array('outlet_id' => '', 'start_date' => '', 'end_date' => '');

            $data['pickuplocation'] = PickupAddress::get();

            $data['api'] = ApiList::userAccess()->get();

            $query = B2BPickupRequest::query()->userAccess();

            $perPage = (!empty($request->perPage)) ? $request->perPage : config('constants.perPage');



            if (!empty($request->outlet_id)) {

                $userdata = User::where('outlet_id', $request->outlet_id)->first();

                //echo $request->user_id;

                //pr($request->all());

                //pr(User::find($request->user_id)->toArray());

                $query->where('retailer_id', $userdata->_id);

                $filter['outlet_id'] = $request->outlet_id;

            }

            if (!empty($request->courier)) {

                $query->where('courier', $request->courier);

                $filter['courier'] = $request->courier;

            }



            $data['lists'] = $query->with('Warehouse')->dateRange($request->date_range)->orderBy('created', 'DESC')->paginate($perPage);

            // pr($data['lists']->toArray());



            $request->request->remove('page');

            $request->request->remove('perPage');

            $data['filter'] = $request->all();

            $data['outlets'] = Outlet::userAccess()->get();

            // pr($data['outlets']->toArray());

            return view('admin.pickup_request.index', $data);

        } catch (Exception $e) {

            return redirect('500')->with(['error' => $e->getMessage()]);;

        }

    }



    public function store(Request $request)

    {

        try {

            $pickup = PickupAddress::find($request->pickup_location);



            $api = ApiList::find($request->courier);

            $parentCourier = $api->parent_courier ?? '';

            $courier = $api->name ?? '';



            // if (in_array($courier, ['bluedart_surface', 'bluedart_apex', 'bluedart_docx'])) {

            if (in_array($parentCourier, ['bluedart'])) {

                $request->merge(['pickup_location' => $pickup->warehouse_location]);

            } else {

                $warehouse = !empty($pickup->b2b) ? $pickup->b2b : $pickup->warehouse_location;

                $request->merge(['pickup_location' => $warehouse]);

            }



            $current_time  = strtotime('+2 hour');

            $request_time = strtotime($request->pickup_date . $request->pickup_time);

            if ($request_time < $current_time)

                return ['status' => 'error', 'msg' => 'Please choose next slot or future date.'];



            // if (in_array($courier, ['bluedart_surface', 'bluedart_apex', 'bluedart_docx'])) {

            if (in_array($parentCourier, ['bluedart'])) {

                $blueDart = new BlueDart($request->courier);

                $res = $blueDart->pickupRequest($request->all());

            } else {

                $delhivery = new Delhivery($request->courier);

                $res = $delhivery->B2b_pickup_request($request);

                // pr($res);die;

            }



            if (!empty($res['status']) && $res['status'] != 'success')

                return ['status' => 'error', 'd' => 'd', 'msg' => $res['message']];



            $userdata = User::where('outlet_id', $request->outlet_id)->first();



            $save = new B2BPickupRequest();

            $save->courier            = $courier;

            $save->warehouse_id = $pickup->_id;
            $save->courier_id         = $request->courier;

            $save->pickup_location    = $request->pickup_location;

            $save->expected_packages  = $request->expected_packages;

            $save->pickup_date        = $request->pickup_date;

            $save->pickup_time        = $request->pickup_time;

            $save->retailer_id        = $userdata->_id;

            $save->outlet_id          = $request->outlet_id;

            if (!empty(Auth::user()->isFranchisee()))

                $save->franchisee_id      = Auth::user()->_id;



            $save->weight             = $request->weight;

            if (in_array($courier, ['bluedart_surface', 'bluedart_apex', 'bluedart_docx'])) {

                $save->pickup_id          = $res['pickup_id'] ?? '';

            } else {

                $save->client_name        = !empty($res['api']['client_name']) ? $res['api']['client_name'] : '';

                $save->pickup_id          = !empty($res['api']['pickup_id']) ? $res['api']['pickup_id'] : '';

                $save->incoming_center_name = !empty($res['api']['incoming_center_name']) ? $res['api']['incoming_center_name'] : '';

            }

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

        //  pr($res);

        $update = B2BPickupRequest::find($id);

        // $update->pickup_location    = $res['pickup_location_name']??'';

        // $update->expected_packages  = $res['expected_package_count']??'';

        // $update->pickup_date        = $res['pickup_date']??'';

        // $update->pickup_time        = $res['pickup_time']??'';

        $update->client_name        = $res['api']['client_name'] ?? '';

        $update->pickup_id        = $res['api']['pickup_id'] ?? '';

        $update->incoming_center_name        = $res['api']['incoming_center_name'] ?? '';

        $update->statu       = $res['status'] ?? '';

        $update->message        = $res['message'] ?? '';

        // pr($update);die;

        $update->save();

    }

    public function get_outlet_pickup_location(Request $request)

    {

        $outlet_id = $request->outlet_id;

        $userdata = User::where('outlet_id', $outlet_id)->first();

        $pickupAddress =   PickupAddress::where('retailer_id', $userdata->id)->where('status', 1)->get()->toArray();

        //pr($pickupAddress);

        return response(['status' => true, 'data' => $pickupAddress]);

    }

}

