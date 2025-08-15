<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiList;
use App\Models\Outlet;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ApiListController extends Controller
{

    public function index()
    {
        try {

            // $api = ApiList::find('66a1da907bf38a10e96178b2')->forceDelete();
            // $api->api = 'bluedart';
            // $api->name = 'bluedart_docx';
            // $api->lable = 'BlueDart Docx';
            // $api->sub_api=[
            //     'normal'=>['name'=>'normal','label'=>'Normal','weight'=>0.50,'charge'=>180],
            //     'tdd'=>['name'=>'tdd','label'=>'TDD','weight'=>0.50,'charge'=>180],
            //     'critical'=>['name'=>'critical','label'=>'Critical','weight'=>0.50,'charge'=>180]];
            // $api->sort = "1";
            // $api->status = 1;
            // $api->save();

            //  $api = new ApiList();
            //  $api->api = 'parcelx';
            //  $api->name = 'parcelx';
            //  $api->lable = 'ParcelX';
            //  $api->sort = "1";
            //  $api->status = 1;
            //  $api->save();

            //  $api = new ApiList();
            //  $api->api = 'in_targos_dtdc_premium_0.5v';
            //  $api->name = 'in_targos_dtdc_premium_0.5v';
            //  $api->lable = 'In Targos DTDC Premium 0.5V';
            //  $api->sort = "1";
            //  $api->status = 1;
            //  $api->save();

            //  $api = new ApiList();
            //  $api->api = 'in_targos_dtdc_priority_5x';
            //  $api->name = 'in_targos_dtdc_priority_5x';
            //  $api->lable = 'In Targos DTDC Priority 5X';
            //  $api->sort = "1";
            //  $api->status = 1;
            //  $api->save();

            //  $api = new ApiList();
            //  $api->api = 'in_targos_dtdc_premium_5v';
            //  $api->name = 'in_targos_dtdc_premium_5v';
            //  $api->lable = 'In Targos DTDC Premium 5V';
            //  $api->sort = "1";
            //  $api->status = 1;
            //  $api->save();

            //  $api = new ApiList();
            //  $api->api = 'in_targos_dtdc_ground_xpress_3d';
            //  $api->name = 'in_targos_dtdc_ground_xpress_3d';
            //  $api->lable = 'In Targos DTDC Ground Xpress 3D';
            //  $api->sort = "1";
            //  $api->status = 1;
            //  $api->save();

            //  $api = new ApiList();
            //  $api->api = 'bluedart_air_eshipz';
            //  $api->name = 'bluedart_air_eshipz';
            //  $api->lable = 'Bluedart Air';
            //  $api->parent_courier = 'eshipz_bluedart';
            //  $api->sort = "1";
            //  $api->status = 1;
            //  $api->save();

            //  $api = new ApiList();
            //  $api->api = 'bluedart_surface_eshipz';
            //  $api->name = 'bluedart_surface_eshipz';
            //  $api->lable = 'Bluedart Surface Small';
            //  $api->parent_courier = 'eshipz_bluedart';
            //  $api->sort = "1";
            //  $api->status = 1;
            //  $api->save();




            $data['apis'] = ApiList::userAccess()->orderBy('api', 'ASC')->get();

            $outlets = Outlet::select('_id', 'outlet_name')->userAccess()->get();
            $ids = [];
            foreach($outlets as $outlet){
                $ids[]= $outlet->_id;
            }
            $query = User::select('_id', 'full_name')->whereIn('role', ['retailer', 'distributor']);
            if(!empty($ids) && Auth::user()->isFranchisee()){
                $query->whereIn('outlet_id', $ids);
            }
            
            $data['retailers'] = $query->get();
            return view('admin.api_list.list', $data);
        } catch (Exception $e) {
            return redirect('500')->with(['error' => $e->getMessage()]);;
        }
    }


    public function updateStatus() {}

    public function editApi(Request $request)
    {
        try {

            // $apiList = ApiList::where('sort', $request->sort)->where('_id', '!=', $request->id)->get();

            // if (!$apiList->isEmpty())
            //     return response(['status' => 'error', 'msg' => 'This priority Already Exist!']);
            $emails = explode(',', $request->email);
            $api = ApiList::find($request->id);

            $api->email = $emails;
            $status = 0;
            if ($request->status == 'on')
                $status = 1;
            $api->status        = $status;
            // $api->retailer_ids  = $request->retailer_ids;
            if ($api->save())
                return response(['status' => 'success', 'msg' => 'Changes Successfully Updated!']);

            return response(['status' => 'error', 'msg' => 'Changes not Updated Successfully!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => 'Something Went Wrong!']);
        }
    }


    public function update(Request $request, ApiList $ApiList, $id)
    {

        $api = ApiList::find($id);
        $api->email = $request->email;
        if ($api->save())
            return response(['status' => 'success', 'msg' => 'Api Email Updated Successfully!']);

        return response(['status' => 'error', 'msg' => 'Api Email not Updated!']);
    }


    public function allocateRetailer(Request $request)
    {
        try {
            $bank_id = $request->id;
            $apiList = ApiList::select('retailer_ids','api')->find($bank_id);


            $outlets = Outlet::select('_id', 'outlet_name')->userAccess()->get();
            $ids = [];
            foreach($outlets as $outlet){
                $ids[]= $outlet->_id;
            }
            $query = User::select('_id', 'outlet_name', 'role', 'parcelx_commission')->whereIn('role', ['retailer', 'distributor']);
            if(!empty($ids) && Auth::user()->isFranchisee()){
                $query->whereIn('outlet_id', $ids);
            }
            $retailers = $query->get();

            // $retailers = User::select('_id', 'outlet_name', 'role', 'parcelx_commission')->whereIn('role', ['retailer', 'distributor'])->get();

            $checkbox  = '<table class="table table-sm">';

            if($apiList->api == 'parcelx'){
            $checkbox .= '<tr><th>Outlet Name</th><th>Outlet Type</th><th>Action</th><th>Commission(%)</th></tr>';
            foreach ($retailers as $retailer) {
                $checked = (!empty($apiList->retailer_ids) && is_array($apiList->retailer_ids) && in_array($retailer->id, $apiList->retailer_ids)) ? "checked" : "";

                $checkbox .= '<tr>';
                $checkbox .= '<td>' . ucwords($retailer->outlet_name) . '</td>';
                $checkbox .= '<td>' . ucwords($retailer->role) . '</td>';
                $checkbox .= '<td><input type="checkbox" value="' . $retailer->_id . '" name="retailers[]" ' . $checked . '></td>';
                $checkbox .= '<td><input type="text" value="'.$retailer->parcelx_commission.'" name="commission['.$retailer->_id.']"></td>';
                $checkbox .= '</tr>';
            }
        }else{
            $checkbox .= '<tr><th>Outlet Name</th><th>Outlet Type</th></th><th>Action</th></tr>';
            foreach ($retailers as $retailer) {
                $checked = (!empty($apiList->retailer_ids) && is_array($apiList->retailer_ids) && in_array($retailer->id, $apiList->retailer_ids)) ? "checked" : "";

                $checkbox .= '<tr>';
                $checkbox .= '<td>' . ucwords($retailer->outlet_name) . '</td>';
                $checkbox .= '<td>' . ucwords($retailer->role) . '</td>';
                $checkbox .= '<td><input type="checkbox" value="' . $retailer->_id . '" name="retailers[]" ' . $checked . '></td>';
                $checkbox .= '</tr>';
            }
        }

            $checkbox .= '</table>';

            die(json_encode($checkbox));
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => 'Something went wrong!!']);
        }
    }


    public function saveAllocateRetailer(Request $request)
    {
        try {

            $apiList = ApiList::find($request->id);
            $apiList->retailer_ids = $request->retailers;
            if ($apiList->save()){

                if($apiList->api == 'parcelx'){
                    foreach($request->commission as $retailer_id => $commission){
                        $retailer = User::find($retailer_id);
                        $retailer->parcelx_commission = $commission;
                        $retailer->save();
                    }
                }
                return response(['status' => 'success', 'msg' => 'Api Allocated Successfully!']);
            }
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => 'Something went wrong!!']);
        }
    }



    public function edit($id)
    {
        try {
            $record = ApiList::find($id);
            return response(['status' => true, 'record' => $record]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function updateApi(Request $request)
    {
        try {
           
            $id = $request->id;
            $save = ApiList::find($id);
            $save->type = $request->type;
            $save->parent_courier = $request->parent_courier;

            $sub_api = [];
            $credantails = array();
            if ($request->parent_courier == 'delhivery') {
                $credantails['username'] = $request->username;
                $credantails['password'] = $request->password;
            } elseif ($request->parent_courier == 'delhivery_small') {
                $credantails['token']    = $request->token;
                $credantails['shipment_mode'] = $request->shipment_mode;
            } elseif ($request->parent_courier == 'eshipz') {
                $credantails['token'] = $request->token;
                $credantails['vendor_id'] = $request->vendor_id;
                $credantails['shipment_mode'] = $request->shipment_mode;
            } elseif ($request->parent_courier == 'bluedart') {
                $credantails['client_id']     = $request->client_id;
                $credantails['client_secret'] = $request->client_secret;
                $credantails['customer_code'] = $request->customer_code;
                $credantails['login_id']      = $request->login_id;
                $credantails['licence_key']   = $request->licence_key;
                $credantails['api_type']      = $request->api_type;
                $credantails['origin_area']   = $request->origin_area;
                $credantails['shipment_mode'] = $request->shipment_mode;

                if (!empty($request->sub_api1)) {
                    $sub_api[$request->sub_api1] = [
                        'name' => $request->sub_api1,
                        'label' => strtoupper($request->sub_api1),
                        'weight' => 0.5,
                        'charge' => 0
                    ];
                }

                if (!empty($request->sub_api2)) {
                    $sub_api[$request->sub_api2] = [
                        'name' => $request->sub_api2,
                        'label' => strtoupper($request->sub_api2),
                        'weight' => 0.5,
                        'charge' => 180
                    ];
                }

                if (!empty($request->sub_api3)) {
                    $sub_api[$request->sub_api3] = [
                        'name' => $request->sub_api3,
                        'label' => strtoupper($request->sub_api3),
                        'weight' => 0.5,
                        'charge' => 180
                    ];
                }
                if (!empty($sub_api))
                    $save->sub_api = $sub_api;
            } else if ($request->parent_courier == 'parcelx') {
                $save->commission = $request->commission;
            }
            $save->credentails = $credantails;
            if ($save->save())
                return response(['status' => true, 'msg' => 'Api Updated Successfully']);

            return response(['status' => false, 'msg' => 'Api Not Updated Successfully']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
