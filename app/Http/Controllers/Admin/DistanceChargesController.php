<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Validation\CreateOutletValidation;
use App\Http\Validation\UpdateOutletValidation;
use App\Mail\SignUpMail;
use App\Models\ApiList;
use App\Models\Charges;
use App\Models\CourierZone;
use App\Models\DistanceCharges;
use App\Models\Outlet;
use App\Models\Package;
use App\Models\PackageCharges;
use App\Models\User;
use App\Models\WeightDiscount;
use App\Models\Zone;
use App\Support\Email;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Exception;

class DistanceChargesController extends Controller
{
    public function index(Request $request)
    {
        // if (!Auth::user()->isSupperAdmin())
            // return redirect('500')->with(['error' => 'Permission Denied']);

        $data['apis'] = ApiList::userAccess()->get();
        $ids = [];
        foreach ($data['apis'] as $api) {
            $ids[] = $api->_id;
        }
        // $data['records'] = DistanceCharges::whereIn('api_id', $ids)->paginate($perPage);

        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
        $query = DistanceCharges::query();
        if (!empty($ids) && Auth::user()->isFranchisee()) {
            $query->whereIn('api_id', $ids);
        }
        $data['records'] = $query->paginate($perPage);

        return view('admin.distance_charges.index', $data);
    }

    public function store(Request $request)
    {
        $api = ApiList::whereIn('name', [$request->api, ucfirst($request->api), strtolower($request->api)])->first();

        $save = new DistanceCharges();
        $save->user_id = Auth::user()->_id;
        $save->api = $request->api;
        $save->api_id = $api->_id ?? '';
        $save->cft = (int) $request->cft;
        $save->from_km = (int) $request->from_km;
        $save->to_km = (int) $request->to_km;
        $save->minimum_weight = (float) $request->minimum_weight;
        $save->addon_weight = (float) $request->addon_weight;
        $save->weight_charge = (float) $request->weight_charge;
        $save->addon_charge = (float) $request->addon_charge;
        $save->status = (int) $request->status;

        if ($save->save())
            return response(['status' => true, 'msg' => 'Distance Charges Added Successfully!']);

        return response(['status' => false, 'msg' => 'Distance Charges not Added!']);
    }

    public function edit(Request $request, $id)
    {
        try {
            // if (!Auth::user()->isSupperAdmin())
                // return redirect('500')->with(['error' => 'Permission Denied']);

            $charges = DistanceCharges::find($id);
            return response(['status' => true, 'data' => $charges]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        $api = ApiList::whereIn('name', [$request->api, ucfirst($request->api), strtolower($request->api)])->first();

        $save = DistanceCharges::find($id);
        $save->api = $request->api;
        $save->api_id = $api->_id ?? '';
        $save->cft = (int) $request->cft;
        $save->from_km = (int) $request->from_km;
        $save->to_km = (int) $request->to_km;
        $save->minimum_weight = (float) $request->minimum_weight;
        $save->addon_weight = (float) $request->addon_weight;
        $save->weight_charge = (float) $request->weight_charge;
        $save->addon_charge = (float) $request->addon_charge;
        $save->status = (int) $request->status;
        $res = $save->save();
        if ($res)
            return response(['status' => true, 'msg' => 'Distance Charges Updated Successfully!']);

        return response(['status' => false, 'msg' => 'Distance Charges not Updated!']);
    }

    public function destroy($id)
    {
        try {
            $res = DistanceCharges::find($id)->forceDelete();

            if (!$res)
                return response(['status' => false, 'msg' => 'Distance Charges not Removed!']);

            return response(['status' => true, 'msg' => 'Distance Charges Removed!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
