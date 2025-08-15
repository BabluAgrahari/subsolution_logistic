<?php

namespace App\Libraries\Couriers;

use App\Models\Shipment;
use App\Models\PickupAddress;
use App\Models\ApiList;
use App\Models\Api\SubExpress as SubExpressModal;
use App\Models\Api\SubExpress;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Outlet;
use Illuminate\Http\Request;

class Warehouse
{
    public function DelhiveryWarehouse($warehouse_id, $api_name)
    {
        $warehouse = PickupAddress::find($warehouse_id);
        if (empty($warehouse))
            return ['status' => false, 'msg' => 'Invaliad Warehouse Id, warehouse not found'];

        $apiList = ApiList::select('_id', 'parent_courier')->where('name', $api_name)->first();
        $api_id = $apiList->_id ?? '';
        $parentCourier = $apiList->parent_courier ?? '';
        if ($warehouse->warehouse_created == 'success' && in_array($api_id, $warehouse->apis ?? array()))
            return ['status' => true, 'type' => 'already', 'msg' => 'warehouse already Created.'];

        $name = rmvSpecialChar($warehouse->warehouse_location);
        if (in_array($parentCourier, config('global.delhiveryDomestic'))) {
            $name = rmvSpecialChar($warehouse->warehouse_location) . 'b';
        } elseif (in_array($parentCourier, config('global.delhivery'))) {
            $name = rmvSpecialChar($warehouse->warehouse_location) . 'del';
        }

        $warehouseData = array(
            'phone'           => $warehouse->phone,
            'city'            => $warehouse->city,
            'name'            => $name, //rmvSpecialChar($warehouse->warehouse_location),
            'pin'             => $warehouse->pincode,
            'address'         => rmvSpecialChar($warehouse->address_1),
            'email'           => $warehouse->email,
            'registered_name' => $warehouse->name,
            'return_address'  => rmvSpecialChar($warehouse->address_1),
            'return_pin'      => $warehouse->pincode,
            'return_city'     => $warehouse->city,
            'return_state'    => $warehouse->state,
            'return_country'  => $warehouse->country,
        );
        $api_name = strtolower($api_name);

        $res = '';
        if (in_array($parentCourier, config('global.delhiveryDomestic'))) {
            $delhiveryB2C = new DelhiveryB2C($api_id);
            $res = $delhiveryB2C->createWarehouse($warehouseData);
        } elseif (in_array($parentCourier, config('global.delhivery'))) {
            $delhiveryB2B = new Delhivery($api_id);
            $res = $delhiveryB2B->createWarehouse($warehouseData);
        }

        if (in_array($parentCourier, config('global.delhiveryDomestic')) || in_array($parentCourier, config('global.delhivery'))) {
            if (empty($res))
                return ['status' => false, 'msg' => 'Something went wrong in token generation.'];

            if ((!empty($res) && $res['status'] == 'failed') && (empty($res['response']->error_code[0]) || $res['response']->error_code[0] != 2000))
                return ['status' => false, 'msg' => $res['message'] ?? ''];
        }

        $apis = $warehouse->apis ?? array();
        $apis[] = $api_id;
        $warehouse->apis = array_unique($apis);

        $response = $warehouse->response;
        $response[$parentCourier] = $res;
        $warehouse->response = $response;
        $warehouse->warehouse_created = 'success';

        if (in_array($parentCourier, config('global.delhiveryDomestic'))) {
            $warehouse->b2c = $name;
        }
        if (in_array($parentCourier, config('global.delhivery'))) {
            $warehouse->b2b = $name;
        }

        if ($warehouse->save()) {
            // die('success');
            return ['status' => true, 'type' => 'created', 'msg' => "Warehouse created for this API $api_name"];
        } else {
            return ['status' => false, 'msg' => "Warehouse not not created."];
        }
        // die('failed');
    }

    public function intargoWarehouse($warehouse_id, $api_name)
    {
        $api_name = strtolower(str_replace(' ', '', $api_name));
        $warehouse = PickupAddress::find($warehouse_id);
        // print_r($warehouse);die;
        if (empty($warehouse))
            return ['status' => false, 'msg' => 'Invaliad Warehouse Id, warehouse not found'];

        $apiList = ApiList::select('_id')->where('name', $api_name)->first();
        $api_id = $apiList->_id ?? '';
        if ($warehouse->warehouse_created == 'success') {
            if ($api_name == 'in_targos_bluedart-dartplus' && empty($warehouse->address_id_1)) {
            } elseif (in_array($api_name, config('global.intargos')) && $api_name != 'in_targos_bluedart-dartplus' && empty($warehouse->address_id)) {
            } else {
                return ['status' => true, 'type' => 'already', 'msg' => 'warehouse already Created.'];
            }
        }

        $warehouseData = array(
            'phone'           => $warehouse->phone,
            'city'            => $warehouse->city,
            'name'            => rmvSpecialChar($warehouse->warehouse_location),
            'pin'             => $warehouse->pincode,
            'address'         => rmvSpecialChar($warehouse->address_1),
            'email'           => $warehouse->email,
            'registered_name' => $warehouse->name,
            'return_address'  => rmvSpecialChar($warehouse->address_1),
            'return_pin'      => $warehouse->pincode,
            'return_city'     => $warehouse->city,
            'return_state'    => $warehouse->state,
            'return_country'  => $warehouse->country,
        );

        if (in_array($api_name, config('global.intargos'))) {
            $intargos = new InTargos();
            $res = $intargos->createWarehouse($warehouseData, $api_name);
        }

        if (!empty($res) && $res['status'] == 'failed')
            return ['status' => false, 'msg' => $res['message'] ?? ''];

        $apis = $warehouse->apis;
        $apis[] = $api_id;
        $warehouse->apis = array_unique($apis);

        $response = $warehouse->response;
        $response[$api_name] = $res;
        $warehouse->response = $response;

        $warehouse->warehouse_created = $res['status'] ?? '';

        if ($api_name == 'in_targos_bluedart-dartplus') {
            $warehouse->address_id_1 = $res['address_id'] ?? '';
        } elseif (in_array($api_name, config('global.intargos'))) {
            $warehouse->address_id = $res['address_id'] ?? '';
        }

        if ($warehouse->save()) {
            return ['status' => true, 'type' => 'created', 'msg' => "Warehouse created for this API $api_name"];
        } else {
            return ['status' => false, 'msg' => "Warehouse not not created."];
        }
    }


    public function parcelx($warehouse_id)
    {
        $warehouse = PickupAddress::find($warehouse_id);
        if (empty($warehouse))
            return ['status' => false, 'msg' => 'Invaliad Warehouse Id, warehouse not found'];

        $apiList = ApiList::select('_id')->where('name', 'parcelx')->first();
        $api_id = $apiList->_id ?? '';
        if ($warehouse->warehouse_created == 'success') {
            if (empty($warehouse->parcelx_id)) {
            } else {
                Log::error('parcelx warehouse created', [$warehouse->parcelx_id]);
                return ['status' => true, 'type' => 'already', 'msg' => 'warehouse already Created.'];
            }
        }

        $name = rmvSpecialChar($warehouse->warehouse_location) . 'px';
        $warehouseData = array(
            'phone'           => $warehouse->phone,
            'city'            => $warehouse->city,
            'name'            => $name,
            'pin'             => $warehouse->pincode,
            'address'         => rmvSpecialChar($warehouse->address_1),
            'email'           => $warehouse->email,
            'registered_name' => $warehouse->name,
            'return_address'  => rmvSpecialChar($warehouse->address_1),
            'return_pin'      => $warehouse->pincode,
            'return_city'     => $warehouse->city,
            'return_state'    => $warehouse->state,
            'return_country'  => $warehouse->country,
        );

        $parcelx = new Parcelx();
        $res = $parcelx->createWarehouse($warehouseData);
        if (!empty($res) && $res['status'] == 'failed')
            return ['status' => false, 'msg' => $res['message'] ?? ''];

        $apis = $warehouse->apis;
        $apis[] = $api_id;
        $warehouse->apis = array_unique($apis);

        $response = $warehouse->response;
        $response['parcelx'] = $res;
        $warehouse->response = $response;
        $warehouse->parcelx_name = $name;

        $warehouse->warehouse_created = $res['status'] ?? '';
        $warehouse->parcelx_id = $res['address_id'] ?? '';

        if ($warehouse->save()) {
            return ['status' => true, 'type' => 'created', 'msg' => "Warehouse created for this API Parcelx"];
        } else {
            return ['status' => false, 'msg' => "Warehouse not not created."];
        }
    }
}
