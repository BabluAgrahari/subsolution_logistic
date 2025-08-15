<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Libraries\Couriers\Trackon;
use App\Libraries\Couriers\BlueDart;
use App\Libraries\Couriers\Trackon2;
use App\Http\Validation\StaffValidation;
use App\Http\Validation\BankChargesValidation;
use App\Models\Address;
use App\Models\ApiList;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\User;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;
use App\Models\OrderShipment;
use App\Libraries\Courier\Xpressbees;
use App\Libraries\Couriers\ShipRocket;
use App\Libraries\Couriers\SubExpress;
use App\Models\B2BShipment;
use App\Models\PickupAddress;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;
use App\Imports\B2B\B2BShipmentImport;
use Maatwebsite\Excel\Facades\Excel;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        // $perPage = !empty($request->perPage) ? $request->perPage : config('global.perPage');
        $data['lists'] = User::whereIn('role', ['admin', 'staff'])->orderBy('created_at', 'DESC')->get();
        return view('admin.staff.index', $data);
    }

    public function create()
    {

        return view('admin.staff.create');
    }

    public function store(StaffValidation $request)
    {
        try {

            $save = new User();
            $save->role             = $request->role;
            $save->name             = $request->name;
            $save->email            = $request->email;
            $save->phone            = $request->phone;
            $save->address          = $request->address;
            $save->city             = $request->city;
            $save->pincode          = $request->pincode;
            $save->state            = $request->state;
            $save->country          = $request->country;
            $save->password         = Hash::make($request->password);
            $save->status           = $request->status;
            $save->user_id          = Auth::user()->_id;

            if (!$save->save())
                return response(['status' => 'error', 'msg' => 'Staff not Created!']);

            return response(['status' => 'success', 'msg' => 'Staff Created Successfully!']);
        } catch (Exception $e) {

            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }
    public function edit($id)
    {

        $data['res']  = User::find($id);
        return view('admin.staff.edit', $data);
    }

    public function update(StaffValidation $request, $id)
    {
        try {

            $save = User::find($id);
            $save->role             = $request->role;
            $save->name             = $request->name;
            $save->email            = $request->email;
            $save->phone            = $request->phone;
            $save->address          = $request->address;
            $save->city             = $request->city;
            $save->pincode          = $request->pincode;
            $save->state            = $request->state;
            $save->country          = $request->country;
            $save->status           = $request->status;

            if (!$save->save())
                return response(['status' => 'error', 'msg' => 'Staff not updated!']);

            return response(['status' => 'success', 'msg' => 'Staff Updated Successfully!']);
        } catch (Exception $e) {

            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function destroy($id)
    {
        $res = User::find($id)->forceDelete();

        if (!$res)
            return response(['status' => 'error', 'msg' => 'User not Removed!']);

        return response(['status' => 'success', 'msg' => 'User Removed Successfully!']);
    }

    public function showoutlet(Request $request)
    {
        try {
            $bank_id = $request->id;
            $user_id = User::find($bank_id);

            $outlets = Outlet::get();

            $checkbox  = '<table class="table table-sm">';
            $checkbox .= '<tr><th>Outlet Name</th></th><th>Action</th></tr>';
            foreach ($outlets as $outlet) {
                $checked = (!empty($user_id->outlet_ids) && is_array($user_id->outlet_ids) && in_array($outlet->id, $user_id->outlet_ids)) ? "checked" : "";

                $checkbox .= '<tr>';
                $checkbox .= '<td>' . ucwords($outlet->outlet_name) . '</td>';
                // $checkbox .='<td>'.ucwords($retailer->role).'</td>';
                $checkbox .= '<td><input type="checkbox" value="' . $outlet->_id . '" name="outlet_ids[]" ' . $checked . '></td>';
                $checkbox .= '</tr>';
            }
            $checkbox .= '</table>';

            die(json_encode($checkbox));
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => 'Something went wrong!!']);
        }
    }

    public function updateOutlet(Request $request)
    {
        try {
            $save = User::find($request->id);

            $save->outlet_ids = $request->outlet_ids;

            if (!$save->save())
                return response(['status' => 'error', 'msg' => 'Outlet not Assign!']);

            return response(['status' => 'success', 'msg' => 'Outlet Assign Successfully!']);
        } catch (Exception $e) {

            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function commission($id)
    {
        try {
            $user = User::find($id);

            if (!empty($user)) {
                $data['commission'] = $user->commission;
                $data['id'] = $user->_id;
                return view('admin.staff.commission', $data);
            }
            return redirect('500');
        } catch (Exception $e) {
            return redirect('500')->with(['error' => $e->getMessage()]);;
        }
    }

    public function staffAddCommission(Request $request)
    {
        try {

            $employee_id = $request->id;
            $user = User::find($employee_id);

            $bank_changes = $user->bank_charges;
            if (!empty($bank_charges)) {
                foreach ($bank_changes as $charge) {
                    if ($charge['from_amount'] == $request->from_amount && $charge['to_amount'] == $request->to_amount)
                        return response(['status' => 'error', 'msg' => 'This Amount Slab is already Added.']);
                }
            }

            $commission = array();
            if (!empty($user->commission) && is_array($user->commission))
                $commission = $user->commission;

            $commission[] = [
                'from_amount' => $request->from_amount,
                'to_amount'   => $request->to_amount,
                'type'        => $request->type,
                'charges'     => $request->charges,
                'status'      => 1
            ];

            $user->commission = $commission;
            if ($user->save())
                return response(['status' => 'success', 'msg' => 'Commission Added Successfully!']);

            return response(['status' => 'error', 'msg' => 'Commission not Added Successfully!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    public function staffEditCommission(Request $request, $id)
    {
        try {
            $user = User::select('commission')->find($id);
            $key = $request->key;
            $commission = $user->commission[$key];
            return response(['status' => 'success', 'data' => $commission]);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function staffUpdateCommission(Request $request)
    {
        try {
            $key = $request->key;

            $id = $request->id;
            $user = User::find($id);

            $commission = $user->commission;

            foreach ($commission as $nkey => $charge) {
                if ($charge['from_amount'] == $request->from_amount && $charge['to_amount'] == $request->to_amount && $key != $nkey)
                    return response(['status' => 'error', 'msg' => 'This Amount Slab is already Exist.']);
            }

            $commission = array();
            if (!empty($user->commission) && is_array($user->commission))
                $commission = $user->commission;

            //check name and value is not empry
            $commission[$key]['from_amount'] = $request->from_amount;
            $commission[$key]['to_amount']  = $request->to_amount;
            $commission[$key]['type']       = $request->type;
            $commission[$key]['charges']    = $request->charges;

            $user->commission  = $commission;

            if ($user->save())
                return response(['status' => 'success', 'msg' => 'Commission Updated successfully!']);


            return response(['status' => 'error', 'msg' => 'Commission not Updated!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function staffCommissionStatus($id, $key, $status)
    {
        try {
            $user = User::find($id);

            $commission = array();
            if (!empty($user->commisons) && is_array($user->commisons))
                $commission = $user->commisons;

            $commission[$key]['status']   = (int)$status;

            $user->commisons = $commission;

            $user->save();

            if ($commission[$key]['status'] == 1)
                return response(['status' => 'success', 'msg' => 'Commision is Active!', 'val' => $commission[$key]['status']]);

            return response(['status' => 'success', 'msg' => 'Commision is Inactive!', 'val' => $commission[$key]['status']]);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => 'Something went wrong!!']);
        }
    }
}
