<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\WeightDiscount;
use App\Models\ApiList;
use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class WeightDiscountController extends Controller
{
    public function index(Request $request)
    {
        try {

            if (!Auth::user()->isSupperAdmin())
                return redirect('500')->with(['error' => 'Permission Denied']);

            $query = WeightDiscount::query()->with('Api');
            $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
            $data['lists'] = $query->latest()->paginate($perPage);

            $request->request->remove('page');
            $request->request->remove('perPage');

            $data['apis'] = ApiList::get();
            return view('admin.weight_discount.index', $data);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function edit(Request $request, $id)
    {
        try {
            $record = WeightDiscount::with('Api')->find($id);
            return response(['status' => true, 'record' => $record]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        try {
            $api = ApiList::find($request->api_id);
            $save = new WeightDiscount();
            $save->api_id        = $request->api_id;
            $save->api           = $api->name ?? '';
            $save->from_weight   = (float)$request->from_weight;
            $save->to_weight     = (float)$request->to_weight;
            $save->discount      = (float)$request->discount;
            $save->discount_type = $request->discount_type;
            $save->status        = (int)$request->status;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'Weight Discount not Saved!']);

            return response(['status' => true, 'msg' => 'Weight Discount Saved Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $api = ApiList::find($request->api_id);

            $save = WeightDiscount::find($id);
            $save->api_id        = $request->api_id;
            $save->api           = $api->name ?? '';
            $save->from_weight   = (float)$request->from_weight;
            $save->to_weight     = (float)$request->to_weight;
            $save->discount      = (float)$request->discount;
            $save->discount_type = $request->discount_type;
            $save->status        = (int)$request->status;
            if (!$save->save())
                return response(['status' => false, 'msg' => 'Weight Discount not Update!']);

            return response(['status' => true, 'msg' => 'Weight Discount Updated Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {

        try {
            $res = WeightDiscount::find($id)->forceDelete();

            if (!$res)
                return response(['status' => false, 'msg' => 'Weight Discount not Removed!']);

            return response(['status' => true, 'msg' => 'Weight Discount Removed Successfully!']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
