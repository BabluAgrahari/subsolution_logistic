<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Validation\FranchiseeValidation;
use App\Models\Franchisee;
use App\Models\Outlet;
use App\Models\ApiList;
use App\Models\PgIntegration;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PaymentGatwayIntegrationController extends Controller
{
    public function index(Request $request, $id)
    {
        try {
            $data['records'] = PgIntegration::where('franchisee_id', $id)->paginate(10);
            $data['id'] = $id;

            return view('admin.franchisee.PaymentGatwayIntegration', $data);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    public function store(Request $request)
    {
        try {
            $franchisee = Franchisee::find($request->franchisee_id);
            $franchisee_user_id = $franchisee->user_id ?? 0;

            $name = strtolower(str_replace('_', ' ', $request->payment_gatway));
            $save = new PgIntegration();
            $save->name           = $request->payment_gatway;
            $save->lable          = $name;
            $save->status         = (int)$request->status;

            $credantails = array();
            if ($request->payment_gatway == 'website_duniya') {
                $credantails['client_id']      = $request->client_id;
                $credantails['secret_key']     = $request->secret_key;
                $credantails['encryption_key'] = $request->encryption_key;
            }
            $save->credentails       = $credantails;
            $save->franchisee_id     = $request->franchisee_id;
            $save->franchisee_user_id = $franchisee_user_id;
            $save->user_id           = Auth::user()->_id;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'Payment Gatway Not Added.']);

            return response(['status' => true, 'msg' => 'Payment Gatway Added Successfully.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        try {
            $record = PgIntegration::find($id);

            return response(['status' => true, 'record' => $record]);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            // $franchisee = Franchisee::find($request->franchisee_id);
            // $franchisee_user_id = $franchisee->user_id ?? 0;
            $save = PgIntegration::find($id);
            $save->status         = (int)$request->status;

            $credantails = array();
            if ($request->payment_gatway == 'website_duniya') {
                $credantails['client_id']      = $request->client_id;
                $credantails['secret_key']     = $request->secret_key;
                $credantails['encryption_key'] = $request->encryption_key;
            }
            $save->credentails       = $credantails;
            // $save->franchisee_user_id = $franchisee_user_id;

            if (!$save->save())
                return response(['status' => false, 'msg' => 'Payment Gatway Not Updated.']);

            return response(['status' => true, 'msg' => 'Payment Gatway Updated Successfully.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
