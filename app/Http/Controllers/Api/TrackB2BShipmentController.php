<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Libraries\Couriers\Delhivery;
use App\Models\B2BShipment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use Tymon\JWTAuth\JWTAuth;

class TrackB2BShipmentController extends Controller
{
    public function index(Request $request ,$id)
    {
        $delhivery = new Delhivery();
        if (!empty($request->awb)) {
            $res = $delhivery->track_api($request->awb);
        //    pr($res);
                if (!$res)
                    return response(['status' => 'error', 'msg' => 'Track not Updated!']);
                return response(['status' => 'success', 'msg' => $res['message'], 'data' => $res['request_id']]);

        }
    }
}
