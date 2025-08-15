<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
// use App\Models\B2BOrder;
use App\Models\Api\SubExpress;
use Exception;
use Illuminate\Http\Request;
// use Tymon\JWTAuth\JWTAuth;

class SubExpressController extends Controller
{

    public function index()
    {
    }

    public function show($ref_no = false)
    {
        $data = SubExpress::where('ref_no', (int)$ref_no)->first();
        if (!empty($data)) {
            return $this->recordRes($data);
        }
        return $this->failRes("Not find any Shipment data refernce no " . $ref_no);
    }

    public function store(Request $request)
    {
        try {
            $subExpress = new SubExpress();
            $subExpress->ref_no         = $request->ref_no;
            $subExpress->delivery       = $request->delivery;
            $subExpress->pickup_address = $request->pickup_address;
            $subExpress->dimessions     = $request->dimession;
            $subExpress->parcel_value   = $request->parcel_value;
            $subExpress->parcel_weight  = $request->parcel_weight;
            $subExpress->box_remarks    = $request->product_description;
            $subExpress->status         = $request->status;
            $subExpress->pickup_address_id = $request->pickup_address_id;
            $subExpress->courier        = $request->courier;
            $subExpress->retailer_id    = $request->retailer_id;
            $subExpress->outlet_id      = $request->outlet_id;
            $subExpress->shipment_id    = $request->b2b_shipment_id;
            $subExpress->payment_mode   = $request->payment_mode;
            $subExpress->cod_amount     = $request->cod_amount;
            $subExpress->invoices       = $request->invoice;
            $subExpress->type = 'b2b';

            if ($subExpress->save()) {

                return response()->json(['status' => 'success', '_id' => $subExpress->_id, 'msg' => 'Shipment Created Successfully!'], 200);
            }
            return response()->json(['status' => 'failed', 'msg' => 'Something went wrong shipment not created!'], 403);
        } catch (Exception $e) {
            return response()->json(['status' => 'failed', 'msg' => $e->getMessage()], 403);
        }
    }
}
