<?php



namespace App\Http\Controllers\Retailer;



use App\Http\Controllers\Controller;

use App\Libraries\Couriers\BlueDart;

use App\Models\B2BPickupRequest;

use App\Models\PickupAddress;

use App\Libraries\Couriers\Delhivery;

use App\Models\ApiList;

use Exception;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;



class B2BPickupRequestController extends Controller

{



    public function index(Request $request)

    {

        try {



            $data['pickuplocation'] = PickupAddress::where('retailer_id', Auth::user()->_id)->where('status', 1)->orderBy('created', 'DESC')->get();

            $data['api']            = ApiList::where('retailer_ids', 'all', [Auth::user()->_id])->where('status', 1)->orderBy('sort', 'ASC')->get();



            $query         = B2BPickupRequest::query()->where('retailer_id', Auth::user()->_id);

            $perPage       = (!empty($request->perPage)) ? $request->perPage : config('constants.perPage');

            $data['lists'] = $query->orderBy('created', 'DESC')->with('Warehouse')->paginate($perPage);



            $request->request->remove('page');

            $request->request->remove('perPage');

            return view('retailer.b2b_pickup_request.index', $data);

        } catch (Exception $e) {

            return redirect('500')->with(['error' => $e->getMessage()]);;

        }

    }



    public function store(Request $request)

    {



        try {

            $pickup = PickupAddress::find($request->pickup_location);



            $api = ApiList::find($request->courier);

            $courier = $api->name ?? '';

            $parentCourier = $api->parent_courier ?? '';



            //if (in_array($parentCourier, ['bluedart_surface', 'bluedart_apex', 'bluedart_docx'])) {

            if (in_array($parentCourier, ['bluedart'])) {

                $request->merge(['pickup_location' => $pickup->warehouse_location]);

            } else {

                $warehouse = !empty($pickup->b2b) ? $pickup->b2b : $pickup->warehouse_location;

                $request->merge(['pickup_location' => $warehouse]);

            }



            $current_time  = strtotime('+2 hour');

            $request_time = strtotime($request->pickup_date . $request->pickup_time);

            if ($request_time < $current_time)

                return ['status' => 'error', 'msg' => 'Please choose next Slot or Future date.'];



            // if (in_array($parentCourier, ['bluedart_surface', 'bluedart_apex', 'bluedart_docx'])) {

            if (in_array($parentCourier, ['bluedart'])) {

                $blueDart = new BlueDart($request->courier);

                $res = $blueDart->pickupRequest($request->all());

            } else {

                $delhivery = new Delhivery($request->courier);

                $res = $delhivery->B2b_pickup_request($request);

                // pr($res);die;

            }





            if (!empty($res['status']) && $res['status'] != 'success')

                return ['status' => 'error', 'msg' => $res['message']];



            // $pickup = PickupAddress::find($request->pickup_location);

            $save = new B2BPickupRequest();

            $save->courier            = $courier;

            $save->courier_id         = $request->courier;

            $save->pickup_location    = $request->pickup_location;
            $save->warehouse_id = $pickup->_id;

            $save->expected_packages  = $request->expected_packages;

            $save->pickup_date        = $request->pickup_date;

            $save->retailer_id        = Auth::user()->_id;

            $save->outlet_id          = Auth::user()->outlet_id;

            $save->pickup_time        = $request->pickup_time;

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

                return response(['status' => 'error', 'msg' => 'Pickup Request not Save']);



            return response(['status' => 'success', 'msg' => 'Pickup Request Save Successfully!']);

        } catch (Exception $e) {

            return redirect('500')->with(['error' => $e->getMessage()]);;

        }

    }



    private function updateapi($id, $request)

    {

        $delhivery = new Delhivery();

        $res = $delhivery->B2b_pickup_request($request);

        // pr($res);die;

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

        //  pr($update);die;W

        $update->save();

        //pr($res);

    }

}

