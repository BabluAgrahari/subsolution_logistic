<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Zone;
use App\Models\State;
use App\Models\City;
use App\Models\PackageCharges;
use App\Models\CourierZone;
use App\Imports\ZoneImport;
use Exception;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ApiList;
use App\Models\Package;

class PackageChargesController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::user()->isSupperAdmin())
            return redirect('500')->with(['error' => 'Permission Denied']);

        $data['apis'] = ApiList::get();
        $data['zones'] = Zone::get();
        $data['packages'] = Package::with('Api')->get();
        $query = PackageCharges::with(['FromZone', 'ToZone', 'Api', 'Package']);

        if ($request->api_id)
            $query->where('api_id', $request->api_id);

        if ($request->package_id)
            $query->where('package_id', $request->package_id);

        $data['records'] =  $query->get();
        $data['filter'] = $request->all();
        return view('admin.PackageCharges.index', $data);
    }


    public function getZone(Request $request, $id)
    {
        $package = Package::find($id);
        $api_id = $package->api_id;
        $zones = CourierZone::where('api_id', $api_id)->get();

        $option1 = '';
        foreach ($zones as $zone) {
            $selected = $request->from_zone_id == $zone->_id ? 'selected' : '';
            $option1 .= '<option value="' . $zone->_id . '" ' . $selected . '>' . ucwords($zone->name) . '</option>';
        }

        $option2 = '';
        foreach ($zones as $zone) {
            $slected = $request->to_zone_id == $zone->_id ? 'selected' : '';
            $option2 .= '<option value="' . $zone->_id . '" ' . $slected . '>' . ucwords($zone->name) . '</option>';
        }

        return response(['status' => true,  'form_zone' => $option1, 'to_zone' => $option2]);
    }


    public function store(Request $request)
    {
        try {
            $package = Package::find($request->package_id);
            $api = ApiList::select('name')->find($package->api_id);
            foreach ($request->to_zone_ids as $zone_id) {
                $save = new PackageCharges();
                $save->api_id         = $package->api_id ?? '';
                $save->api            = $api->name ?? '';
                $save->package_id     = $request->package_id;
                $save->cft            = (int)$request->cft;
                $save->from_zone_id   = $request->from_zone_id;
                $save->to_zone_id     = $zone_id;
                $save->minimum_weight = (float)$request->minimum_weight;
                $save->addon_weight   = (float)$request->addon_weight;
                $save->weight_charge  = (float)$request->weight_charge;
                $save->addon_charge   = (float)$request->addon_charge;
                $save->status         = (int)$request->status;
                $res = $save->save();
            }
            if ($res)
                return response(['status' => true, 'msg' => 'Charges Added Successfully!']);

            return response(['status' => false, 'msg' => 'Charges not Added Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function edit(Request $request, $id)
    {
        if (!Auth::user()->isSupperAdmin())
            return redirect('500')->with(['error' => 'Permission Denied']);

        $record = PackageCharges::with(['FromZone', 'ToZone', 'Api', 'Package'])->find($id);

        return response(['status' => true, 'record'  =>  $record]);
    }


    public function update(Request $request, $id)
    {
        $package = Package::find($request->package_id);
        $api = ApiList::select('name')->find($package->api_id);
        $res = false;
        foreach ($request->to_zone_ids as $zone_id) {
            // $save = PackageCharges::where('_id', $id)->where('to_zone_id', $zone_id)->first();
            // if (empty($save))
            $save = PackageCharges::find($id);

            $save->api_id         = $package->api_id ?? '';
            $save->api            = $api->name ?? '';
            $save->package_id     = $request->package_id;
            $save->cft            = (int)$request->cft;
            $save->from_zone_id   = $request->from_zone_id;
            $save->to_zone_id     = $zone_id;
            $save->minimum_weight = (float)$request->minimum_weight;
            $save->addon_weight   = (float)$request->addon_weight;
            $save->weight_charge  = (float)$request->weight_charge;
            $save->addon_charge   = (float)$request->addon_charge;
            $save->status         = (int)$request->status;
            $res = $save->save();
        }
        if ($res)
            return response(['status' => true, 'msg' => 'Charges updated Successfully']);
        return response(['status' => false, 'msg' => 'Failed! try again']);
    }



    public function destroy($id)
    {

        try {
            $res = PackageCharges::find($id)->forceDelete();

            if (!$res)
                return response(['status' => false, 'msg' => 'Charges not Removed!']);

            return response(['status' => true, 'msg' => 'Charges Removed Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
