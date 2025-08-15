<?php

namespace App\Http\Controllers\Retailer;

use App\Http\Controllers\Controller;
use App\Libraries\Couriers\Trackon;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ApiList;
use App\Models\B2Boutlet;
use Exception;
use Yajra\DataTables\DataTables;

class TransfershipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = B2Boutlet::with(['outlet']);
       
        $perPage = (!empty($request->perPage)) ? $request->perPage : config('constants.perPage');
        $data['show'] = $query->paginate($perPage);

        $request->request->remove('page');
        $request->request->remove('perPage');
        return view('retailer.transfershipment.index',$data);
    }


}