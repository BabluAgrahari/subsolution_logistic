<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourierZone;
use App\Models\ApiList;
use App\Models\State;
use App\Models\City;
use App\Imports\ZoneImport;
use App\Http\Validation\CourierZoneValidation;
use Exception;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class CourierZoneController extends Controller
{
    public function index()
    {
        if (!Auth::user()->isSupperAdmin())
            return redirect('500')->with(['error' => 'Permission Denied']);

        $data['zones'] = CourierZone::with('Api')->get();
        return view('admin.courier_zone.index', $data);
        //dd(Zone::all());
    }
    /**
     * create method of resource
     **/
    public function create()
    {
        if (!Auth::user()->isSupperAdmin())
            return redirect('500')->with(['error' => 'Permission Denied']);

        $data['apis'] = ApiList::get();
        $data['states'] = State::get();
        return view('admin.courier_zone.create', $data);
    }

    public function store(CourierZoneValidation $request)
    {
        try {
            foreach ($request->api_ids as $api_id) {
                $zone = new CourierZone();
                $zone->api_id    = $api_id;
                $zone->name      = $request->zone;
                $zone->state_ids = $request->state_ids;
                $zone->city_ids  = $request->city_ids;
                $zone->status    = (int)$request->status;
                $res = $zone->save();
            }
            if (empty($res))
                return response(['status' => 'error', 'msg' => 'Zone not Created!']);

            return response(['status' => 'success', 'msg' => 'Zone Created Successfully!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    public function getCity(Request $request)
    {
        try {
            $cities = City::whereIn('state_id', $request->ids ?? array())->get();

            $chekboxs = '';
            foreach ($cities as $city) {
                $checked = !empty($request->city_ids) && in_array($city->_id, $request->city_ids) ? 'checked' : '';
                $chekboxs .= '<div><label><input type="checkbox" name="city_ids[]" ' . $checked . ' class="cityCheckbox checkbox" value="' . $city->_id . '">&nbsp;' . $city->city . '</label></div>';
            }
            return response(['status' => true, 'checkbox' => $chekboxs]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        if (!Auth::user()->isSupperAdmin())
            return redirect('500')->with(['error' => 'Permission Denied']);

        $zone = CourierZone::find($id);
        $data['apis'] = ApiList::get();
        $data['states'] = State::get();
        $data['record'] = $zone;
        return view('admin.courier_zone.edit', $data);
    }

    public function update(CourierZoneValidation $request, $id)
    {
        try {
            // CourierZone::find($id)->forceDelete();
            foreach ($request->api_ids as $api_id) {
                // $zone = CourierZone::where('_id', $id)->where('api_id', $api_id)->first();
                // if (empty($zone))
                $zone =  CourierZone::find($id);

                $zone->api_id    = $api_id;
                $zone->name      = $request->zone;
                $zone->state_ids = $request->state_ids;
                $zone->city_ids  = $request->city_ids;
                $zone->status    = (int)$request->status;
                $res = $zone->save();
            }
            if (empty($res))
                return response(['status' => 'error', 'msg' => 'Zone not Updated!']);

            return response(['status' => 'success', 'msg' => 'Zone Updated Successfully!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }



    // public function importZone(Request $request)
    // {

    //     try {
    //         Excel::import(new ZoneImport, $request->file('file'));

    //         $zone = new Zone();
    //         $zone->name                  = $name;
    //         $zone->status              = $status;
    //         if ($zone->save())

    //             return response(['status' => true, 'msg' => 'Zone Imported Successfully!']);
    //     } catch (Exception $e) {
    //         return response(['status' => 'error', 'msg' => $e->getMessage()]);
    //     }
    // }
}
