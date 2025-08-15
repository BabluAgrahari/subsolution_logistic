<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\ApiList;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (!Auth::user()->isSupperAdmin())
                return redirect('500')->with(['error' => 'Permission Denied']);

            $query = Package::query()->with('Api');
            $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
            $data['lists'] = $query->latest()->paginate($perPage);

            $request->request->remove('page');
            $request->request->remove('perPage');

            $data['apis'] = ApiList::get();
            return view('admin.Package.index', $data);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function edit(Request $request, $id)
    {
        try {
            
            $record = Package::with('Api')->find($id);
            return response(['status' => true, 'record' => $record]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        try {

            $save = new Package();
            $save->api_id = $request->api_id;
            $save->name   = $request->name;
            $save->status = 1;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'Package not Saved!']);

            return response(['status' => true, 'msg' => 'Package Saved Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $save = Package::find($id);
            $save->api_id = $request->api_id;
            $save->name   = $request->name;
            if (!$save->save())
                return response(['status' => false, 'msg' => 'Package not Update!']);

            return response(['status' => true, 'msg' => 'Package Updated Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {

        try {
            $res = Package::find($id)->forceDelete();

            if (!$res)
                return response(['status' => false, 'msg' => 'Package not Removed!']);

            return response(['status' => true, 'msg' => 'Package Removed Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function packageByApi(Request $request, $id)
    {
        try {

            $packages = Package::where('api_id', $id)->get();

            if ($packages->isEmpty()) {

                $option = '<option value="">Not Fond Any Package</option>';
                return response(['status' => true, 'option' => $option]);
            }

            $option = '<option value="">All</option>';
            foreach ($packages as $package) {
                $selected = $request->package_id == $package->_id ? 'selected' : '';
                $option .= '<option value="' . $package->_id . '" ' . $selected . '>' . ucwords(str_replace('_', ' ', $package->name)) . '</option>';
            }

            return response(['status' => true, 'option' => $option]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
