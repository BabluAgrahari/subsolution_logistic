<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Validation\FranchiseeValidation;
use App\Models\Franchisee;
use App\Models\Outlet;
use App\Models\ApiList;
use App\Models\User;
use App\Models\ShipmentChannel;
use App\Libraries\Channel\Shopify;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class FranchiseeController extends Controller
{
    public function index(Request $request)
    {
        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
        $data['records'] = Franchisee::orderBy('created_at', 'DESC')->paginate($perPage);
        return view('admin.franchisee.index', $data);
    }

    public function create()
    {

        return view('admin.franchisee.create');
    }

    public function store(FranchiseeValidation $request)
    {
        try {
            $save = new Franchisee();
            $save->name             = $request->name;
            $save->email            = $request->email;
            $save->mobile_no        = $request->mobile_no;
            $save->gender           = $request->gender;
            $save->pan_no           = $request->pan_no;
            $save->franchisee_name  = $request->franchisee_name;
            $save->franchisee_email = $request->franchisee_email;
            $save->city             = $request->city;
            $save->state            = $request->state;
            $save->pincode          = (int)$request->pincode;
            $save->address          = $request->address;
            $save->gst_no           = $request->gst_no;
            $save->domain           = $request->domain;
            $save->status           = (int)$request->status;
            $save->password         = $request->password;
            $save->acc_holder_name  = $request->holder_name;
            $save->bank_name        = $request->bank_name;
            $save->account_no       = $request->account_no;
            $save->ifsc_code        = $request->ifsc_code;
            $save->created_by       = Auth::user()->_id;

            if (!empty($request->file('profile')))
                $save->profile  = singleFile($request->file('profile'), 'franchisee');

            if (!empty($request->file('logo')))
                $save->logo  = singleFile($request->file('logo'), 'franchisee');

            if (!empty($request->file('fav_icon')))
                $save->fav_icon  = singleFile($request->file('fav_icon'), 'franchisee');

            if (!$save->save())
                return response(['status' => 'error', 'msg' => 'Franchisee not Created!']);

            $data = [
                'franchisee_name' => $request->franchisee_name,
                'name' => $request->name,
                'email' => $request->email,
                'mobile_no' => $request->mobile_no,
                'password' => $request->password,
                'status' => $request->status,
                'profile' => $save->profile,
                'logo' => $save->logo,
                'franchisee_id' => $save->_id
            ];
            $this->userCreate($data);

            return response(['status' => 'success', 'msg' => 'Franchisee Created Successfully!']);
        } catch (Exception $e) {

            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    private function userCreate($request, $id = null)
    {
        $request = (object)$request;

        $save = User::find($id);
        if (empty($save))
            $save = new User();

        $save->franchisee_name  = $request->franchisee_name;
        $save->role             = 'franchisee';
        $save->full_name        = $request->name;
        $save->email            = $request->email;
        $save->mobile_number    = $request->mobile_no;
        if (!empty($request->password))
            $save->password     = Hash::make($request->password);
        $save->account_status   = (int)$request->status;
        $save->franchisee_id    = $request->franchisee_id;
        $save->user_id          = Auth::user()->_id;
        $save->profile          = $request->profile;
        $save->logo             = $request->logo;
        if ($save->save()) {
            $franchisee = Franchisee::find($request->franchisee_id);
            $franchisee->user_id = $save->_id;
            $franchisee->save();
            return true;
        }
        return false;
    }

    public function edit($id)
    {
        $data['record']  = Franchisee::find($id);
        return view('admin.franchisee.edit', $data);
    }

    public function update(FranchiseeValidation $request, $id)
    {
        try {
            $count = Franchisee::where('_id', '!=', $id)->where('franchisee_email', $request->franchisee_email)->count();
            if ($count > 0)
                return response(['status' => false, 'validation' => ['franchisee_email' => 'Email id is already taken by Other.']]);

            $count = Franchisee::where('_id', '!=', $id)->where('domain', $request->domain)->count();
            if ($count > 0)
                return response(['status' => false, 'validation' => ['domain' => 'Domain is already taken by Other.']]);

            $save = Franchisee::find($id);

            $count = User::where('_id', '!=', $save->user_id)->where('email', $request->email)->count();
            if ($count > 0)
                return response(['status' => false, 'validation' => ['email' => 'Email ID already taken by Other.']]);

            $save->name             = $request->name;
            $save->email            = $request->email;
            $save->mobile_no        = $request->mobile_no;
            $save->gender           = $request->gender;
            $save->pan_no           = $request->pan_no;
            $save->franchisee_name  = $request->franchisee_name;
            $save->franchisee_email = $request->franchisee_email;
            $save->city             = $request->city;
            $save->state            = $request->state;
            $save->pincode          = (int)$request->pincode;
            $save->address          = $request->address;
            $save->gst_no           = $request->gst_no;
            $save->domain           = $request->domain;
            $save->status           = (int)$request->status;
            $save->acc_holder_name  = $request->holder_name;
            $save->bank_name        = $request->bank_name;
            $save->account_no       = $request->account_no;
            $save->ifsc_code        = $request->ifsc_code;

            if (!empty($request->file('profile')))
                $save->profile  = singleFile($request->file('profile'), 'franchisee');

            if (!empty($request->file('logo')))
                $save->logo  = singleFile($request->file('logo'), 'franchisee');

            if (!empty($request->file('fav_icon')))
                $save->fav_icon  = singleFile($request->file('fav_icon'), 'franchisee');

            if (!$save->save())
                return response(['status' => 'error', 'msg' => 'Franchisee not updated!']);

            $data = [
                'franchisee_name' => $request->franchisee_name,
                'name' => $request->name,
                'email' => $request->email,
                'mobile_no' => $request->mobile_no,
                'password' => '',
                'status' => $request->status,
                'profile' => $save->profile,
                'logo' => $save->logo,
                'franchisee_id' => $save->_id
            ];
            $this->userCreate($data, $save->user_id);

            return response(['status' => 'success', 'msg' => 'Franchisee Updated Successfully!']);
        } catch (Exception $e) {

            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function destroy($id)
    {
        $res = Franchisee::find($id)->delete();

        if (!$res)
            return response(['status' => 'error', 'msg' => 'Franchisee not Removed!']);

        return response(['status' => 'success', 'msg' => 'Franchisee Removed Successfully!']);
    }


    public function courierList(Request $request, $id)
    {
        try {
            $data['records'] = ApiList::where('franchisee_id', $id)->paginate(10);
            $data['id'] = $id;

            return view('admin.franchisee.courier', $data);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    public function courierSave(Request $request)
    {
        try {
            $name = strtolower(str_replace('_', ' ', $request->label));
            $save = new ApiList();
            $save->lable          = $request->label;
            $save->name           = $name;
            $save->api            = $name;
            $save->parent_courier = $request->courier;
            $save->status         = (int)$request->status;

            $sub_api = [];
            $credantails = array();
            if ($request->courier == 'delhivery') {
                $credantails['username'] = $request->username;
                $credantails['password'] = $request->password;
            } elseif ($request->courier == 'delhivery_small') {
                $credantails['token']    = $request->token;
                $credantails['shipment_mode'] = $request->shipment_mode;
            } elseif ($request->courier == 'bluedart') {
                $credantails['type']          = $request->type;
                $credantails['client_id']     = $request->client_id;
                $credantails['client_secret'] = $request->client_secret;
                $credantails['customer_code'] = $request->customer_code;
                $credantails['login_id']      = $request->login_id;
                $credantails['licence_key']   = $request->licence_key;
                $credantails['api_type']      = $request->api_type;
                $credantails['origin_area']   = $request->origin_area;
                $credantails['shipment_mode'] = $request->shipment_mode;
                $credantails['tracking_licence_key'] = $request->tracking_licence_key;
                $credantails['product_code'] = $request->product_code;
                $credantails['pack_type'] = $request->pack_type;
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
            }
            $save->credentails       = $credantails;
            $save->franchisee_id     = $request->franchisee_id;
            $save->user_id           = Auth::user()->_id;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'Courier Not Added.']);

            return response(['status' => true, 'msg' => 'Courier Added Successfully.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function courierShow($id)
    {
        try {
            $record = ApiList::find($id);

            return response(['status' => true, 'record' => $record]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function courierUpdate(Request $request, $id)
    {
        try {
            $save = ApiList::find($id);
            $save->lable          = $request->label;
            $save->parent_courier = $request->courier;
            $save->status         = (int)$request->status;

            $credantails = array();
            if ($request->courier == 'delhivery') {
                $credantails['username'] = $request->username;
                $credantails['password'] = $request->password;
            } elseif ($request->courier == 'delhivery_small') {
                $credantails['token']    = $request->token;
            } elseif ($request->courier == 'bluedart') {
                $credantails['type']          = $request->type;
                $credantails['client_id']     = $request->client_id;
                $credantails['client_secret'] = $request->client_secret;
                $credantails['customer_code'] = $request->customer_code;
                $credantails['login_id']      = $request->login_id;
                $credantails['licence_key']   = $request->licence_key;
                $credantails['api_type']      = $request->api_type;
                $credantails['origin_area']   = $request->origin_area;
                $credantails['shipment_mode'] = $request->shipment_mode;
                $credantails['tracking_licence_key'] = $request->tracking_licence_key;
                $credantails['product_code'] = $request->product_code;
                $credantails['pack_type'] = $request->pack_type;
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
            }
            $save->credentails       = $credantails;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'Courier Not Updated.']);

            return response(['status' => true, 'msg' => 'Courier Updated Successfully.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function assignCourier($id)
    {
        try {
            $apis = ApiList::whereNull('franchisee_id')->whereIn('status', [1, '1'])->get();
            $record = Franchisee::find($id);

            $checkbox  = '<table class="table table-sm">';
            $checkbox .= '<tr><th>Courier</th><th>Action</th></tr>';
            foreach ($apis as $api) {
                $checked = (!empty($record->courier_ids) && is_array($record->courier_ids) && in_array($api->_id, $record->courier_ids)) ? "checked" : "";

                $apiName = !empty($api->lable) ? ucwords($api->lable) : ucwords(str_replace('_', ' ', $api->name));
                $checkbox .= '<tr>';
                $checkbox .= '<td>' . $apiName . '</td>';
                $checkbox .= '<td><input type="checkbox" value="' . $api->_id . '" name="courier_ids[]" ' . $checked . '></td>';
                $checkbox .= '</tr>';
            }
            $checkbox .= '</table>';

            return response(['status' => true, 'html' => $checkbox]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function saveAssignCourier(Request $request)
    {
        try {
            $franchisee_id = $request->franchisee_id;
            $save = Franchisee::find($franchisee_id);
            $save->courier_ids = $request->courier_ids;
            if (!$save->save())
                return response(['status' => false, 'msg' => 'Courier Not Assigned!']);

            //for update courier id in franchise List;
            foreach ($request->courier_ids ?? array() as $id) {
                $api = ApiList::find($id);
                $exist_franchisee    = $api->franchisee_ids ?? array();
                $exist_franchisee[]  = $franchisee_id;
                $api->franchisee_ids = $exist_franchisee;
                $api->save();
            }


            //remove unassigned courier form couriers
            $apis = ApiList::whereNull('franchisee_id')->whereNotIn('_id', $request->courier_ids ?? array())->get();
            foreach ($apis as $api) {

                $api = ApiList::find($api->_id);
                $exist_franchisee    = $api->franchisee_ids ?? array();

                $filteredArray = array_filter($exist_franchisee, function ($value) use ($franchisee_id) {
                    return $value !== $franchisee_id;
                });
                $franchiseeArray = array_values($filteredArray);
                $api->franchisee_ids = $franchiseeArray;
                $api->save();
            }

            return response(['status' => true, 'msg' => 'Courier Assigned Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }



    public function channelList($id)
    {
        $franchisee = Franchisee::find($id);
        $fran_id = $franchisee->user_id;
        $data['outlets'] = Outlet::where('franchisee_id', $fran_id)->get();
        $data['record'] = ShipmentChannel::with('outlet')->where('franchisee_id',$id)->paginate(10);
        $data['id'] = $id;
        return view('admin.franchisee.channel', $data);
    }

    public function channelSave(Request $request){

        $outlet = Outlet::find($request->outlet_id);
        if(empty($outlet)){
            return response(['status' => false, 'msg' => 'Outlet not found!']);
        }

        $save = new ShipmentChannel();
        $save->franchisee_id = $request->franchisee_id;
        $save->outlet_id = $outlet->_id;
        $save->retailer_id = $outlet->user_id;
        $save->outlet_no = $outlet->outlet_no;
        $save->name = $request->name;
        $save->credentails = [  
            'access_token' => $request->access_token,
            'domain' => $request->domain,
        ];
        $save->status = $request->status;
        if($save->save()){
            return response(['status' => true, 'msg' => 'Channel Added Successfully!']);
        }

        return response(['status' => false, 'msg' => 'Channel not Added!']);
    }

    public function channelEdit($id){
        $data['record'] = ShipmentChannel::find($id);
        return response(['status' => true, 'record' => $data['record']]);
    }

    public function channelUpdate(Request $request, $id){

        $outlet = Outlet::find($request->outlet_id);
        if(empty($outlet)){
            return response(['status' => false, 'msg' => 'Outlet not found!']);
        }

        $save = ShipmentChannel::find($id);
        $save->name = $request->name;
        $save->outlet_no = $outlet->outlet_no;
        $save->outlet_id = $outlet->_id;
        $save->retailer_id = $outlet->user_id;
        $save->credentails = [
            'access_token' => $request->access_token,
            'domain' => $request->domain,
        ];
        $save->status = $request->status;
        if($save->save()){
            return response(['status' => true, 'msg' => 'Channel Updated Successfully!']);
        }

        return response(['status' => false, 'msg' => 'Channel not Updated!']);
    }

    public function channelDelete($id){
        $save = ShipmentChannel::find($id);
        if($save->delete()){
            return response(['status' => true, 'msg' => 'Channel Deleted Successfully!']);
        }

        return response(['status' => false, 'msg' => 'Channel not Deleted!']);
    }

    public function setWebhook($id){
        $shopify = new Shopify();
        $res = $shopify->generateWebhook($id);

        if(empty($res['status'])){
            return response(['status' => false, 'msg' => $res['msg']??'Webhook not Set!']);
        }

        $channel = ShipmentChannel::find($id);
        $channel->webhook_id = $res['id']??'';
        $channel->webhook_address = $res['address']??'';
        $channel->webhook_response = $res['response']??'';
        if($channel->save()){
            return response(['status' => true, 'msg' => 'Webhook Set Successfully!']);
        }

        return response(['status' => false, 'msg' => 'Webhook not Set!']);
    }
}
