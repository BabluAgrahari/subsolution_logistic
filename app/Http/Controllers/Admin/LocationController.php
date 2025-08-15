<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\City;
use App\Models\Pincode;
use App\Imports\CityImport;
use App\Imports\PincodeImport;
use App\Http\Validation\StateValidation;
use App\Http\Validation\CityValidation;
use App\Http\Validation\PincodeValidation;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LocationController extends Controller
{
    public function state(Request $request)
    {
        try {

            // $indiaStates = array(
            //     "Andhra Pradesh",
            //     "Arunachal Pradesh",
            //     "Assam",
            //     "Bihar",
            //     "Chhattisgarh",
            //     "Goa",
            //     "Gujarat",
            //     "Haryana",
            //     "Himachal Pradesh",
            //     "Jharkhand",
            //     "Karnataka",
            //     "Kerala",
            //     "Madhya Pradesh",
            //     "Maharashtra",
            //     "Manipur",
            //     "Meghalaya",
            //     "Mizoram",
            //     "Nagaland",
            //     "Odisha",
            //     "Punjab",
            //     "Rajasthan",
            //     "Sikkim",
            //     "Tamil Nadu",
            //     "Telangana",
            //     "Tripura",
            //     "Uttar Pradesh",
            //     "Uttarakhand",
            //     "West Bengal"
            // );
            // foreach ($indiaStates as $state) {
            //     $save = new State();
            //     $save->state           = $state;
            //     $save->save();
            // }
            $query = State::query();

            $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
            $data['lists'] = $query->latest()->paginate($perPage);

            $request->request->remove('page');
            $request->request->remove('perPage');
            return view('admin.location.state', $data);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function edit_state(Request $request, $id)
    {
        try {
            $record = State::find($id);
            return response(['status' => true, 'record' => $record]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function store_state(StateValidation $request)
    {
        try {

            $save = new State();
            $save->state           = $request->state;
            // $save->status            = (int)$request->status;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'State not Saved!']);

            return response(['status' => true, 'msg' => 'State Saved Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function update_state(StateValidation $request, $id)
    {
        try {

            $save = State::find($id);
            $save->state           = $request->state;
            // $save->status            = (int)$request->status;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'State not Update!']);

            return response(['status' => true, 'msg' => 'State Updated Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function delete_state($id)
    {
        try {
            $res = State::find($id)->forceDelete();

            if (!$res)
                return response(['status' => false, 'msg' => 'State not Removed!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function city(Request $request)
    {
        try {
            $data['states'] = State::get();
            $query = City::with(['state']);

            if (!empty($request->state_id))
                $query->where('state_id', $request->state_id);

            if (!empty($request->city))
                $query->where('city', 'LIKE', "%$request->city%");

            $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
            $data['lists'] = $query->latest()->paginate($perPage);
            $request->request->remove('page');
            $request->request->remove('perPage');
            $data['filter'] = $request->all();
            return view('admin.location.city', $data);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function edit_city(Request $request, $id)
    {
        try {
            $record = City::find($id);
            return response(['status' => true, 'record' => $record]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
    public function store_city(CityValidation $request)
    {
        try {
            $save = new City();
            $save->city         = $request->city;
            $save->state_id         = $request->state_id;
            // $save->status            = (int)$request->status;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'City not Saved!']);

            return response(['status' => true, 'msg' => 'City Saved Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function update_city(CityValidation $request, $id)
    {
        try {
            $save = City::find($id);
            $save->city         = $request->city;
            $save->state_id         = $request->state_id;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'City not Update!']);

            return response(['status' => true, 'msg' => 'City Updated Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function delete_city($id)
    {
        try {
            $res = City::find($id)->forceDelete();

            if (!$res)
                return response(['status' => false, 'msg' => 'City not Removed!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function pincode(Request $request)
    {
        $data['states'] = State::get();
        $data['cities'] = City::get();

        $query = Pincode::with(['city', 'city.state']);

        if (!empty($request->state_id))
            $query->where('state_id', $request->state_id);

        if (!empty($request->city_id))
            $query->where('city_id', $request->city_id);

        if (!empty($request->pincode))
            $query->where('pincode', (int)$request->pincode);

        $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
        $data['lists'] = $query->latest()->paginate($perPage);

        $request->request->remove('page');
        $request->request->remove('perPage');
        $data['filter'] = $request->all();
        return view('admin.location.pincode', $data);
    }

    public function edit_pincode(Request $request, $id)
    {
        try {
            $record = Pincode::find($id);
            return response(['status' => true, 'record' => $record]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
    public function store_pincode(PincodeValidation $request)
    {
        try {
            $save = new Pincode();
            $save->pincode        = (int)$request->pincode;
            $save->is_oda         = $request->is_oda;
            $save->is_hill        = $request->hill_status;
            $save->hill_status    = $request->hill_status;
            $save->city_id        = $request->city_id;
            $save->state_id       = $request->state_id;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'Pincode not Saved!']);

            return response(['status' => true, 'msg' => 'Pincode Saved Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function update_pincode(PincodeValidation $request, $id)
    {
        try {
            $save = Pincode::find($id);
            $save->pincode        = (int)$request->pincode;
            $save->is_oda         = $request->is_oda;
            $save->hill_status    = $request->hill_status;
            $save->hill_status    = $request->hill_status;
            $save->city_id        = $request->city_id;
            $save->state_id       = $request->state_id;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'Pincode not Update!']);

            return response(['status' => true, 'msg' => 'Pincode Updated Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function delete_pincode($id)
    {
        try {
            $res = Pincode::find($id)->forceDelete();

            if (!$res)
                return response(['status' => false, 'msg' => 'Pincode not Removed!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function import_city(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'state' => 'required',
            ]);

            if ($validator->fails()) {
                return response(json_encode(array('validation' => $validator->errors())));
            }
            $import = new CityImport();
            Excel::import($import, request()->file('file'));
            // pr($import->data);die;
            foreach ($import->data as $req) {

                $req = (object)$req;
                $save = new City();
                $save->state_id  = $request->state;
                $save->city  = $req->city;
                $save->save();
            };
            if ($save)
                return response(['status' => 'success', 'msg' => 'City Imported Successfully!']);
            return response(['status' => 'error', 'msg' => 'City Not Imported Successfully!']);
        } catch (Exception $e) {

            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function import_pincode(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'city_id' => 'required',
                'state_id' => 'required'
            ]);

            if ($validator->fails()) {
                return response(json_encode(array('validation' => $validator->errors())));
            }

            $import = new PincodeImport();
            Excel::import($import, request()->file('file'));
            foreach ($import->data as $req) {

                $req = (object)$req;
                $save = new Pincode();
                $save->state_id     = $request->state_id;
                $save->city_id      = $request->city_id;
                $save->pincode      = $req->pincode;
                $save->hill_status  = $req->hillstatus;
                $save->is_hill      = $req->hillstatus;
                $save->is_oda       = $req->oda;
                $save->save();
            }
            if ($save)
                return response(['status' => 'success', 'msg' => 'Pincode Imported Successfully!']);
            return response(['status' => 'error', 'msg' => 'Pincode Not Imported Successfully!']);
        } catch (Exception $e) {

            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function getCity(Request $request, $id)
    {
        try {
            $records = City::where('state_id', $id)->get();

            $city_id = $request->city_id;
            $option = '<option value="">Select City</option>';
            foreach ($records as $record) {
                $selected = $city_id == $record->_id ? "selected" : '';
                $option .= '<option value="' . $record->_id . '" ' . $selected . '>' . ucwords($record->city) . '</option>';
            }

            return response(['status' => true, 'option' => $option]);
        } catch (Exception $e) {

            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
