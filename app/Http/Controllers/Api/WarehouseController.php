<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ZoneArea;
use App\Http\Validation\Api\WarehouseValidation;
use Illuminate\Support\Facades\Auth;
use App\Libraries\Couriers\DelhiveryB2C;
use App\Libraries\Couriers\Delhivery;
use App\Models\PickupAddress;
use Exception;
use App\Models\ApiList;
use Illuminate\Http\Request;
// use Tymon\JWTAuth\JWTAuth;

class WarehouseController extends Controller
{


    public function index()
    {
        try {
            $records = PickupAddress::userAccess()->get()->map(function ($record) {

                $apis = ApiList::whereIn('_id', $record->apis??array())->orderBy('created','desc')->get();
                return [
                    'id'             => $record->_id,
                    'code'           => $record->code,
                    'name'           => $record->name,
                    'email'          => $record->email,
                    'phone'          => $record->phone,
                    'warehouse_name' => $record->warehouse_location,
                    'gst'            => $record->gst ?? '',
                    'address'        => $record->address_1,
                    'city'           => $record->city,
                    'state'          => $record->state,
                    'pincode'        => $record->pincode,
                    'country'        => $record->country,
                    'area'           => $record->area_name,
                    'carriers'       => $apis->map(function ($record) {
                        return [
                            'id'    => $record->id,
                            'name'  => $record->name,
                            'label' => ucwords(str_replace('_', ' ', $record->name))
                        ];
                    }),
                    'address_id'        => $record->address_id,
                    'warehouse_created' => $record->warehouse_created ?? '',
                    'status'            => $record->status,
                    'created'           => $record->created,
                    'updated'           => $record->updated,
                ];
            });

            if ($records->isEmpty())
                return $this->notFoundRes();

            return $this->recordRes($records);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }

    public function store(WarehouseValidation $request)
    {

        $api = ApiList::where('_id', $request->carrier_id)->userAccess()->first();
        if (empty($api))
            return $this->failRes('Invaliad Carrier Id');

        $warehouseData = array(
            'phone'           => $request->phone,
            'city'            => $request->city,
            'name'            => $this->rmvSpecialChar($request->warehouse_name),
            'pin'             => (string)$request->pincode,
            'address'         => $request->address,
            'email'           => $request->email,
            'registered_name' => $request->name,
            'return_address'  => $request->address,
            'return_pin'      => $request->pincode,
            'return_city'     => $request->city,
            'return_state'    => $request->state,
            'return_country'  => $request->country,
        );
        $api_name = strtolower($api->name);

        $res = '';
        if (in_array($api_name, config('global.delhiveryDomestic'))) {
            $delhiveryB2C = new DelhiveryB2C();
            $res = $delhiveryB2C->createWarehouse($warehouseData, $api_name);
        } elseif (in_array($api_name, config('global.delhivery'))) {
            $delhiveryB2B = new Delhivery();
            $res = $delhiveryB2B->createWarehouse($warehouseData);
        }

        if (in_array($api_name, config('global.delhiveryDomestic')) || in_array($api_name, config('global.delhivery'))) {
            if ((!empty($res) && $res['status'] == 'failed') && (empty($res['response']->error_code[0]) || $res['response']->error_code[0] != 2000))
                return $this->failRes($res['message'] ?? '');
        }

        $response[$api_name] = $res;
        $address = new PickupAddress();
        $address->code               = 'PA' . rand(1111, 9999);
        $address->warehouse_location = $this->rmvSpecialChar($request->warehouse_name);
        $address->address_1          = $request->address;
        $address->area_name          = $request->area;
        $address->city               = $request->city;
        $address->state              = $request->state;
        $address->country            = $request->country;
        $address->pincode            = $request->pincode;
        $address->email              = $request->email;
        $address->phone              = $request->phone;
        $address->name               = $request->name;
        $address->gst                = $request->gst;
        $address->source             = 'api';
        $address->status             = 1;
        $address->retailer_id        = Auth::user()->_id;
        $address->outlet_id          = Auth::user()->outlet_id;
        $address->apis               = [$api->_id];
        $address->response           = $response;
        $address->address_id         = $res['address_id'] ?? '';
        $address->warehouse_created  = $res['status'] ?? '';

        if ($address->save())
            return $this->successRes('Warehouse Created Successfully!', ['id' => $address->_id, 'code' => $address->code]);

        return $this->failRes('Warehouse not Created!');
    }


    private function rmvSpecialChar($string)
    {
        $special_characters = ['&', '\\', '%', '#', ';', '/'];
        return str_replace($special_characters, '', $string);
    }

    public function warehouse_update(Request $request, $id)
    {

        $address = PickupAddress::find($id);
        $address->code = 'PA' . rand(1111, 9999);
        $address->warehouse_location = $request->warehouse_location;
        $address->address_1          = $request->address_1;
        $address->address_2          = $request->address_2;
        $address->city               = $request->city;
        $address->state              = $request->state;
        $address->country            = $request->country;
        $address->pincode   = $request->pincode;
        $address->email     = $request->email;
        $address->phone     = $request->phone;
        $address->name      = $request->name;
        $address->gst       = $request->gst;
        $address->status    = (int)$request->status;
        $address->retailer_id        = Auth::user()->_id;
        $address->zone_id        = $request->zone_id;
        $address->area_name        = $request->area;


        if ($address->save())
            return $this->successRes('Warehouse Update Successfully!');

        return $this->failRes('Warehouse not Update!');
    }
}
