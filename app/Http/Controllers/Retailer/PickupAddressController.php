<?php

namespace App\Http\Controllers\Retailer;

use App\Http\Controllers\Controller;
use App\Libraries\Couriers\DelhiveryB2C;
use App\Libraries\Couriers\InTargos;
use App\Libraries\Couriers\Parcelx;
use App\Models\Address;
use App\Models\ApiList;
use Exception;
use Illuminate\Http\Request;
use App\Models\ZoneArea;
use App\Http\Validation\AddressValidation;
use Illuminate\Support\Facades\Auth;
use App\Models\PickupAddress;
use App\Libraries\Couriers\Delhivery;
use App\Mail\WarehouseRequestMail;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class PickupAddressController extends Controller
{
    public function index()
    {
        $data['lists'] = PickupAddress::where('retailer_id', Auth::user()->_id)->get();
        $data['type'] = '';
        return view('retailer.pickup_address.index', $data);
    }

    public function create(Request $request)
    {
        $data['type'] = $request->type;
        $franchisee = User::where('_id', Auth::user()->franchisee_id??'')->first();
        $name = 'StartUP';
        if(!empty($franchisee)){
            $name = $franchisee->franchisee_name;
            $name = substr($name, 0, 8);
        }
        $data['prefix'] = $name;
        return view('retailer.pickup_address.create', $data);
    }

    public function store(AddressValidation $request)
    {
        try {

            $count = PickupAddress::where('name', trim($request->name))->where('type', $request->type)->count();
            if ($count > 0)
                return response(['validation' => array('name' => "Already warehouse create with same name.")]);

            $count = PickupAddress::where('warehouse_location', trim($request->warehouse_location))->where('type', $request->type)->count();
            if ($count > 0)
                return response(['validation' => array('warehouse_location' => "Already warehouse create with same warehouse location name.")]);

            // $delhiveryB2C = new DelhiveryB2C();
            // $delhiveryB2B = new Delhivery();
            // $warehouseData = array(
            //     'phone'           => $request->phone,
            //     'city'            => $request->city,
            //     'name'            => $request->warehouse_location,
            //     'pin'             => $request->pincode,
            //     'address'         => $request->address_1,
            //     'email'           => $request->email,
            //     'registered_name' => $request->name,
            //     'return_address'  => $request->address_1,
            //     'return_pin'      => $request->pincode,
            //     'return_city'     => $request->city,
            //     'return_state'    => $request->state,
            //     'return_country'  => $request->country,

            // );
            // $res = $delhiveryB2C->createWarehouse($warehouseData);
            // $res1 = $delhiveryB2B->createWarehouse($warehouseData);

            // if (empty($res) || empty($res1))
            //     return response(['status' => 'error', 'msg' => 'Something went wrong in token generation.']);

            // //for b2c
            // if ((!empty($res) && $res['status'] == 'failed') && (empty($res['response']->error_code[0]) || $res['response']->error_code[0] != 2000))
            //     return response(['status' => 'error', 'msg' => 'B2C ' . $res['message'] ?? '']);

            // //for b2b
            // if ((!empty($res1) && $res1['status'] == 'failed') && (empty($res1['response']->error_code[0]) || $res1['response']->error_code[0] != 2000))
            //     return response(['status' => 'error', 'msg' => 'B2B ' . $res1['message'] ?? '']);

            $address = new PickupAddress();
            $address->code = 'PA' . rand(1111, 9999);
            $address->warehouse_location = $this->rmvSpecialChar($request->warehouse_location);
            $address->address_1 = $request->address_1;
            $address->address_2 = $request->address_2;
            $address->city = $request->city;
            $address->state = $request->state;
            $address->country = $request->country;
            $address->pincode = $request->pincode;
            $address->email = $request->email;
            $address->phone = $request->phone;
            $address->name = $request->name;
            $address->gst = $request->gst;
            $address->status = (int) $request->status;
            $address->retailer_id = Auth::user()->_id;
            $address->outlet_id = Auth::user()->outlet_id;
            if (Auth::user()->franchisee_id)
                $address->franchisee_id  = Auth::user()->franchisee_id;
            $address->zone_id = $request->zone_id;
            $address->area_name = $request->area;
            $address->type = $request->type;
            // $address->warehouse_created = $res['status'] ?? '';
            // $address->responseb2c = $res;
            // $address->responseb2b = $res;

            if ($address->save())
                return response(['status' => 'success', 'msg' => 'Address Created Successfully!']);

            return response(['status' => 'error', 'msg' => 'Address not  created!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    private function rmvSpecialChar($string)
    {
        $special_characters = ['&', '\\', '%', '#', ';', '/', ',', '_'];
        // Remove the special characters from the string
        return str_replace($special_characters, '', $string);
    }
    public function edit($id)
    {
        $data['address'] = PickupAddress::find($id);
        return view('retailer.pickup_address.edit', $data);
    }



    public function update(AddressValidation $request, $id)
    {
        try {
            $address = PickupAddress::find($id);

            $count = PickupAddress::where('name', trim($request->name))->where('_id', '!=', $id)->where('type', $address->type)->count();
            if ($count > 0)
                return response(['validation' => array('name' => "Already warehouse create with same name.")]);

            $count = PickupAddress::where('warehouse_location', trim($request->warehouse_location))->where('type', $address->type)->where('_id', '!=', $id)->count();
            if ($count > 0)
                return response(['validation' => array('warehouse_location' => "Already warehouse create with warehouse location name.")]);

            // $delhiveryB2C = new DelhiveryB2C();
            // $delhiveryB2B = new Delhivery();

            // $warehouseData = array(
            //     'phone'           => $request->phone,
            //     'city'            => $request->city,
            //     'name'            => $request->warehouse_location,
            //     'pin'             => $request->pincode,
            //     'address'         => $request->address_1,
            //     'email'           => $request->email,
            //     'registered_name' => $request->name,
            //     'return_address'  => $request->address_1,
            //     'return_pin'      => $request->pincode,
            //     'return_city'     => $request->city,
            //     'return_state'    => $request->state,
            //     'return_country'  => $request->country
            // );
            // $res = $delhiveryB2C->editWarehouse($warehouseData);
            // $res1 = $delhiveryB2B->editWarehouse($warehouseData);

            // if (empty($res) || empty($res1))
            //     return response(['status' => 'error', 'msg' => 'Something went wrong in token generation.']);

            // //for b2c
            // if ((!empty($res) && $res['status'] == 'failed') && (empty($res['response']->error_code[0]) || $res['response']->error_code[0] != 2000)) {
            //     if ($res['message'] == 'warehouse does not exists') {
            //         $res = $delhiveryB2C->createWarehouse($warehouseData);
            //     } else {
            //         return response(['status' => 'error', 'msg' => 'B2C ' . $res['message'] ?? '']);
            //     }
            // }

            // //for b2b
            // if ((!empty($res1) && $res1['status'] == 'failed') && (empty($res1['response']->error_code[0]) || $res1['response']->error_code[0] != 2000)) {
            //     if ($res['message'] == 'warehouse does not exists') {
            //         $res = $delhiveryB2B->createWarehouse($warehouseData);
            //     } else {
            //         return response(['status' => 'error', 'msg' => 'B2B ' . $res1['message'] ?? '']);
            //     }
            // }


            // $address->code = 'PA'.rand(1111,9999);
            $address->warehouse_location = $this->rmvSpecialChar($request->warehouse_location);
            $address->address_1 = $request->address_1;
            $address->address_2 = $request->address_2;
            $address->city = $request->city;
            $address->state = $request->state;
            $address->country = $request->country;
            $address->pincode = $request->pincode;
            $address->email = $request->email;
            $address->phone = $request->phone;
            $address->date = date('Y-m-d');
            $address->time = date('h:m:s');
            if (Auth::user()->franchisee_id)
                $address->franchisee_id  = Auth::user()->franchisee_id;
            $address->name = $request->name;
            $address->gst = $request->gst;
            $address->status = (int) $request->status;
            $address->retailer_id = Auth::user()->_id;
            $address->outlet_id = Auth::user()->outlet_id;
            $address->zone_id = $request->zone_id;
            $address->area_name = $request->area_name;
            // $address->warehouse_created = $res['status'] ?? '';
            // $address->responseB2C = $res;
            // $address->responseB2B = $res1;

            if ($address->save())
                return response(['status' => 'success', 'msg' => 'Address Updated Successfully!']);

            return response(['status' => 'error', 'msg' => 'Address not  Updated!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {

        try {

            $address = Address::find($id)->delete();
        } catch (Exception $e) {
        }

        return redirect('')->with('message', 'Address Delete Succesfully.');
    }



    public function changeStatus($id)
    {
        try {

            $address = Address::find($id);

            if ($address->status == 1) {

                $address->update(['status' => 0]);
            } else {

                $address->update(['status' => 1]);
            }
        } catch (Exception $e) {
        }
        return redirect('')->with('message', 'Address Status Change Succesfully.');
    }

    public function getpincode()
    {
        $record = ZoneArea::all();
        return response(['status' => 'success', 'data' => $record]);
    }

    public function warehouseApis($id)
    {

        $checkbox  = '<table class="table table-sm">';
        $checkbox .= '<tr><th>API</th></th><th>Action</th></tr>';
        $warehouse = PickupAddress::find($id);
        $apis = ApiList::userAccess()->orderBy('sort', 'ASC')->get();

        foreach ($apis as $api) {
            $checked = (in_array($api->_id, $warehouse->apis ?? [])) ? "disabled1 checked" : "";
            $checked = !empty($warehouse->address_id) && in_array($api->name, config('global.intargos')) ? 'disabled1 checked' : $checked;

            $checkbox .= '<tr>';
            $checkbox .= '<td>' . ucwords(str_replace('_', ' ', str_replace('in_targos', 'Int', $api->name))) . '</td>';
            // $checkbox .='<td>'.ucwords($retailer->role).'</td>';
            $checkbox .= '<td><input type="checkbox" class="assignCheckbox" warehouse_id="' . $id . '" api_name="' . strtolower($api->name) . '" value="' . $api->_id . '" name="api[][id]" ' . $checked . '>
            <span id="loader-' . $api->_id . '"></span></td>';
            $checkbox .= '</tr>';
        }
        $checkbox .= '</table>';
        return response(['status' => true, 'html' => $checkbox]);
    }

    public function assignApis(Request $request)
    {
        try {
            $api_id       = $request->api_id;
            $apiName     = $request->name ?? '';
            $warehouse_id = $request->warehouse_id;

            $api = ApiList::find($api_id);
            $courier = $api->name ?? '';
            $api_name = $api->parent_courier;
            $warehouse = PickupAddress::find($warehouse_id);


            $name = $this->rmvSpecialChar($warehouse->warehouse_location);
            if (in_array($api_name, config('global.delhiveryDomestic'))) {
                $name = $this->rmvSpecialChar($warehouse->warehouse_location) . 'b';
            } elseif (in_array($api_name, config('global.delhivery'))) {
                $name = $this->rmvSpecialChar($warehouse->warehouse_location) . 'del';
            } elseif (in_array($apiName, ['parcelx'])) {
                $name = $this->rmvSpecialChar($warehouse->warehouse_location) . 'px';
            }

            $warehouseData = array(
                'phone'           => $warehouse->phone,
                'city'            => $warehouse->city,
                'name'            => $name, //$this->rmvSpecialChar($warehouse->warehouse_location),
                'pin'             => $warehouse->pincode,
                'address'         => $this->rmvSpecialChar($warehouse->address_1),
                'email'           => $warehouse->email,
                'registered_name' => $warehouse->name,
                'return_address'  => $this->rmvSpecialChar($warehouse->address_1),
                'return_pin'      => $warehouse->pincode,
                'return_city'     => $warehouse->city,
                'return_state'    => $warehouse->state,
                'return_country'  => $warehouse->country,
            );
            $api_name = strtolower($api_name);

            $res = '';
            $parent_api = '';
            if (in_array($api_name, config('global.delhiveryDomestic'))) {
                $delhiveryB2C = new DelhiveryB2C($api_id);
                $res = $delhiveryB2C->createWarehouse($warehouseData);
                $parent_api = 'delhivery_small';
            } elseif (in_array($api_name, config('global.delhivery'))) {
                $delhiveryB2B = new Delhivery($api_id);
                $res = $delhiveryB2B->createWarehouse($warehouseData);
                $parent_api = 'delhivery';
            } elseif (in_array($apiName, config('global.intargos'))) {
                $intargos = new InTargos();
                $res = $intargos->createWarehouse($warehouseData, $courier);
                $parent_api = 'in_targos';
            } elseif (in_array($apiName, ['parcelx'])) {
                $parcelx = new Parcelx();
                $res = $parcelx->createWarehouse($warehouseData);
                $parent_api = 'parcelx';
            }

            if (in_array($api_name, config('global.delhiveryDomestic')) || in_array($api_name, config('global.delhivery'))) {
                if (empty($res))
                    return response(['status' => false, 'msg' => 'Something went wrong in token generation.']);

                //for b2c
                if ((!empty($res) && $res['status'] == 'failed') && (empty($res['response']->error_code[0]) || $res['response']->error_code[0] != 2000))
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
            } elseif (in_array($apiName, config('global.intargos')) || in_array($apiName, ['parcelx'])) {

                if (!empty($res) && $res['status'] == 'failed')
                    return response(['status' => false, 'msg' => $res['message'] ?? '']);
            }

            $apis = $warehouse->apis;
            $apis[] = $api_id;
            $warehouse->apis = $apis;

            $existParentApi         = $warehouse->parent_apis;
            $existParentApi[]       = $parent_api;
            $warehouse->parent_apis = $existParentApi;

            $response = $warehouse->response;
            $response[$apiName] = $res;
            $warehouse->response = $response;
            if ($apiName == 'in_targos_bluedart-dartplus') {
                $warehouse->address_id_1 = $res['address_id'] ?? '';
            } elseif (in_array($apiName, config('global.intargos'))) {
                $warehouse->address_id = $res['address_id'] ?? '';
            } elseif (in_array($apiName, ['parcelx'])) {
                $warehouse->parcelx_id = $res['address_id'] ?? '';
                $warehouse->parcelx_name = $name;
            }
            $warehouse->warehouse_created = $res['status'] ?? '';
            if (in_array($api_name, config('global.delhiveryDomestic'))) {
                $warehouse->b2c = $name;
            }
            if (in_array($api_name, config('global.delhivery'))) {
                $warehouse->b2b = $name;
            }

            if (!$warehouse->save())
                return response(['status' => false, 'msg' => "Warehouse not created."]);

            if (in_array($api_name, config('global.intargos'))) {
                $data = [
                    'subject'      => 'Warehouse Request',
                    'address_id_1' => $warehouse->address_id ?? '',
                    'address_id_2' => $warehouse->address_id_1 ?? '',
                    'to'           => 'Pulkit@intargos.com',
                    'cc'           => [
                        'kundan.deo@intargos.com',
                        'Pawan.panchal@intargos.com',
                        'Shivam.agarwal@intargos.com',
                        'agraharibablu99@gmail.com',
                        'surendra9835@gmail.com'
                    ]
                ];
                $this->sendWarehouseRequestMail($data);
            }

            return response(['status' => true, 'msg' => "Warehouse created for this API $api_name"]);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    private function sendWarehouseRequestMail($mailData)
    {
        Mail::to($mailData['to'])->cc($mailData['cc'])->send(new WarehouseRequestMail($mailData));
    }
}
