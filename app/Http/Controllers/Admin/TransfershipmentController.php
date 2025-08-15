<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Libraries\Couriers\Trackon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ApiList;
use App\Models\B2BOrder;
use App\Models\B2Boutlet;
use App\Models\B2BShipment;
use App\Models\Outlet;
use Exception;
use Yajra\DataTables\DataTables;

class TransfershipmentController extends Controller
{
    public function index(Request $request)
    {

        // echo "dfds";die;
        $query = B2BShipment::with(['b2b', 'outlet']);
        if (!empty($request->retailer_id)) {
            $query->where('outlet_id', $request->retailer_id);
        }
        $perPage = (!empty($request->perPage)) ? $request->perPage : config('constants.perPage');
        $data['show'] = $query->paginate($perPage);

         $data['retailers'] = Outlet::where('outlet_type', 'retailer')->get();
        $request->request->remove('page');
        $request->request->remove('perPage');
        $data['filter'] = $request->all();
        return view('admin.transfershipment.index', $data);
    }
}
