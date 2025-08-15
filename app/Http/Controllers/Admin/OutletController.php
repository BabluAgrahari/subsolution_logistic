<?php

namespace App\Http\Controllers\Admin;

use App\Libraries\Message\Whatsapp;
use App\Mail\SignUpMail;
use Illuminate\Support\Facades\Mail;
use Exception;
use App\Models\User;
use App\Models\Outlet;
use App\Support\Email;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;
use App\Models\ApiList;
use App\Models\Zone;
use App\Models\CourierZone;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Validation\CreateOutletValidation;
use App\Http\Validation\UpdateOutletValidation;
use App\Models\Charges;
use App\Models\Franchisee;
use App\Models\Package;

class OutletController extends Controller
{

    public function index()
    {
        try {
            // $outlet = Outlet::get();
            // pr($outlet->toArray());
            return view('admin.outlet.list');
        } catch (Exception $e) {
            return redirect('500');
        }
    }

    public function create()
    {
        try {
            // if (!Auth::user()->isAdmin())
            // return redirect()->to('admin/outlets');

            return view('admin.outlet.create');
        } catch (Exception $e) {
            return redirect('500');
        }
    }

    public function store(CreateOutletValidation $request)
    {

        // if (!Auth::user()->isAdmin())
        // return response(['status' => 'error', 'msg' => 'Permission Denied!']);
        $outlet = Outlet::where('outlet_gst_number', $request->gst_no ?? 'tes')->orWhere('outlet_pan', $request->outlet_pan ?? 'test')->first();

        if (!empty($outlet) && $outlet->account_status) {
            $messages = [
                ['gst_no' => $request->gst_no ? 'Already have an account with this GST No.' : ''],
                ['outlet_pan' => $request->outlet_pan ? 'Already have an account with this Pancard.' : '']
            ];

            return response()->json([
                'status' => false,
                'validation' => $messages
            ]);
        }

        $outlet = new Outlet();
        $outlet->user_id              = Auth::user()->_id;
        if (Auth::user()->isFranchisee())
            $outlet->franchisee_id    = Auth::user()->id;

        $outlet->outlet_no            = rand(1111, 9999);
        $outlet->outlet_type          = 'retailer';
        $outlet->outlet_name          = $request->outlet_name;
        $outlet->outlet_address       = $request->outlet_address;
        $outlet->state                = $request->outlet_state;
        $outlet->city                 = $request->outlet_city;
        $outlet->outlet_pan           = $request->outlet_pan;
        $outlet->outlet_gst_number    = $request->gst_no;
        $outlet->status               = $request->status;
        $outlet->account_status       = (int)$request->account_status;

        $outlet->aadhar_no            = $request->aadhar_no;
        $outlet->pancard              = $request->pancard;
        $outlet->retailer_name        = $request->retailer_name;
        $outlet->mobile_no            = $request->mobile_no;
        $outlet->alternate_number     = $request->alternate_number;
        $outlet->email                = $request->email;
        $outlet->gender               = $request->gender;
        $outlet->permanent_address    = $request->permanent_address;
        $outlet->date_of_birth        = $request->date_of_birth;
        $outlet->person_state         = $request->state;
        $outlet->person_city          = $request->city;
        $outlet->parson_pincode       = $request->pincode;

        $outlet->aadhar_verified      = (int)$request->aadhar_verified;
        $outlet->pancard_verified     = (int)$request->pancard_verified;
        $outlet->gst_verified         = (int)$request->gst_verified;
        $outlet->outlet_pan_verified  = (int)$request->outlet_pan_verified;

        $outlet->shipment_option      = $request->shipment_option;
        $outlet->poc_1                = $request->poc_1;
        $outlet->poc_2                = $request->poc_2;
        $outlet->refer_earn           = (int)$request->refer_earn;
        $outlet->gst                  = $request->gst;
        if (!Auth::user()->isFranchisee()) {
            $outlet->account_type         = $request->account_type;
            $outlet->limit_amount         = $request->limit_amount;
        }

        //for office photo
        if (!empty($request->file('office_photo')))
            $outlet->office_photo  = singleFile($request->file('office_photo'), 'attachment');

        //for office address proff
        if (!empty($request->file('office_address_proff')))
            $outlet->office_address_proff  = singleFile($request->file('office_address_proff'), 'attachment');

        //for user photo
        if (!empty($request->file('profile_image')))
            $outlet->profile_image  = singleFile($request->file('profile_image'), 'attachment');

        //for upload id
        if (!empty($request->file('upload_id')))
            $outlet->upload_id  = singleFile($request->file('upload_id'), 'attachment');

        //for upload address
        if (!empty($request->file('upload_address')))
            $outlet->upload_address  = singleFile($request->file('upload_address'), 'attachment');

        if ($outlet->save()) {
            $this->createUser($outlet->_id, $request);
            $this->autoAssignCharges($outlet->_id); //auto assign charges
            $this->autoAssignPackage($outlet->_id); //auto assign package

            if (Auth::user()->isStaff()) {
                $this->assignOutletToStaff($outlet->_id);
            }

            return response(['status' => 'success', 'msg' => 'Outlet Created Successfully!']);
        }

        return response(['status' => 'error', 'msg' => 'Outlet Not Created!']);
    }

    private function createUser($outlet_id, $request)
    {
        $user = new User();
        $user->full_name     = $request->retailer_name;
        $user->email         = $request->email;
        $user->mobile_number = $request->mobile_no;
        $user->password      = Hash::make($request->password);
        $user->rpass         = $request->password;
        $user->role          = 'retailer';
        $user->outlet_id     = $outlet_id;
        $user->status        = (int)$request->account_status;
        $user->outlet_name   = $request->outlet_name;
        if (Auth::user()->isFranchisee())
            $user->franchisee_id    = Auth::user()->id;
        $user->save();

        if ($user->outlet_type == 'distributor') {
            $distrubutor = User::find($user->_id);
            $retailers[] = $user->_id;
            $distrubutor->retailers = $retailers;
            $distrubutor->save();
        }

        $this->SendNotification($user->outlet_id); //send onboarding msg on whatsapp
    }


    private function updateUser($outlet_id, $request)
    {
        $user = User::where('outlet_id', $outlet_id)->first();
        $user->full_name     = $request->retailer_name;
        $user->mobile_number = $request->mobile_no;
        $user->outlet_name   = $request->outlet_name;
        $user->outlet_id     = $outlet_id;
        $user->status        = (int)$request->status;
        $user->save();

        $this->SendNotification($user->outlet_id); //send onboarding msg on whatsapp
    }


    private function assignOutletToStaff($outlet_id)
    {
        $staff_id = Auth::user()->_id;
        $user = User::find($staff_id);
        $exist_outlet = $user->outlet_ids ?? [];

        $exist_outlet[] = $outlet_id;
        $user->outlet_ids = $exist_outlet;
        $user->save();
    }

    public function edit(outlet $outlet)
    {
        try {
            // if (!Auth::user()->isAdmin())
            // return redirect()->to('admin/outlets');

            return view('admin.outlet.edit', compact('outlet'));
        } catch (Exception $e) {
            return redirect('500');
        }
    }

    public function update(UpdateOutletValidation $request, $id)
    {
        // if (!Auth::user()->isAdmin())
        // return response(['status' => 'error', 'msg' => 'Permission Denied!']);

        $outlet1 = Outlet::where('outlet_gst_number', $request->gst_no ?? 'tes')->where('_id', '!=', $id)->count();
        if (!empty($outlet1) && $outlet1 > 0) {
            return response()->json([
                'status' => false,
                'validation' => ['gst_no' => $request->gst_no ? 'Already have an account with this GST No.' : '']
            ]);
        }

        $outlet2 = Outlet::where('outlet_pan', $request->outlet_pan ?? 'test')->where('_id', '!=', $id)->count();
        if (!empty($outlet2) && $outlet2 > 0) {
            return response()->json([
                'status' => false,
                'validation' => ['outlet_pan' => $request->outlet_pan ? 'Already have an account with this Pancard.' : '']
            ]);
        }

        $outlet = Outlet::find($id);
        $tempEmail = $outlet->email;

        $count = $outlet->where('mobile_no', $request->mobile_no)->where('_id', '!=', $id)->count();
        if ($count > 0)
            return response(json_encode(array('validation' => ['mobile_no' => 'This Mobile Number used by Other.'])));

        $count = $outlet->where('email', $request->email)->where('_id', '!=', $id)->count();
        if ($count > 0)
            return response(json_encode(array('validation' => ['email' => 'This Email used by Other.'])));

        $outlet->outlet_name          = $request->outlet_name;
        $outlet->outlet_address       = $request->outlet_address;
        $outlet->state                = $request->outlet_state;
        $outlet->city                 = $request->outlet_city;
        $outlet->pincode              = $request->outlet_pincode;
        $outlet->outlet_pan           = $request->outlet_pan;
        $outlet->outlet_gst_number    = $request->gst_no;
        $outlet->account_status       = (int)$request->account_status;

        $outlet->aadhar_no            = $request->aadhar_no;
        $outlet->pancard              = $request->pancard;
        $outlet->retailer_name        = $request->retailer_name;
        $outlet->mobile_no            = $request->mobile_no;
        $outlet->alternate_number     = $request->alternate_number;
        $outlet->email                = $request->email;
        $outlet->gender               = $request->gender;
        $outlet->permanent_address    = $request->permanent_address;
        $outlet->person_state         = $request->state;
        $outlet->person_city          = $request->city;
        $outlet->person_pincode       = $request->pincode;
        $outlet->date_of_birth        = $request->date_of_birth;

        // $outlet->incorporation_date   = $request->incorporation_date;
        // $outlet->company_pancard      = $request->company_pancard;

        // $outlet->id_proff             = $request->id_proff;
        // $outlet->address_proff        = $request->address_proff;

        // $outlet->outlet_gst_number    = $request->outlet_gst_number;
        $outlet->shipment_option      = $request->shipment_option;

        $outlet->poc_1                = $request->poc_1;
        $outlet->poc_2                = $request->poc_2;
        $outlet->refer_earn           = (int)$request->refer_earn;

        $outlet->aadhar_verified      = (int)$request->aadhar_verified;
        $outlet->pancard_verified     = (int)$request->pancard_verified;
        $outlet->gst_verified         = (int)$request->gst_verified;
        $outlet->outlet_pan_verified  = (int)$request->outlet_pan_verified;

        // $outlet->fsc_charge           = $request->fsc_charge;
        // $outlet->docket_charge        = $request->docket_charge;
        // $outlet->fov_charge           = $request->fov_charge;
        // $outlet->fov_type             = $request->fov_type;
        // $outlet->cod_charge           = $request->cod_charge;
        // $outlet->min_fov_charge       = $request->min_fov_charge;
        // $outlet->fov_charge_per       = $request->fov_charge_per;
        // $outlet->min_cod_charge       = $request->min_cod_charge;
        // $outlet->cod_charge_per       = $request->cod_charge_per;
        // $outlet->cft                  = $request->cft;
        $outlet->risk_type            = $request->risk_type;
        if (!Auth::user()->isFranchisee()) {
            $outlet->account_type         = $request->account_type;
            $outlet->gst                  = $request->gst;
            $outlet->limit_amount         = $request->limit_amount;
            $outlet->b2c_charge_type      = $request->b2c_charge_type;
        }
        $outlet->risk_type            = $request->risk_type;
        $outlet->shipment_mode        = $request->shipment_mode;
        $outlet->api_charge_per       = (int)$request->api_charge_per ?? 0;
        $outlet->rto_charge           = empty($request->rto_charge) ? (int)1 : (int)0;
        $outlet->hide_charges_breakup = empty($request->hide_charges_breakup) ? (int)0 : (int)1;
        //for office photo
        if (!empty($request->file('office_photo')))
            $outlet->office_photo  = singleFile($request->file('office_photo'), 'attachment');

        //for office address proff
        if (!empty($request->file('office_address_proff')))
            $outlet->office_address_proff  = singleFile($request->file('office_address_proff'), 'attachment');

        //for user photo
        if (!empty($request->file('profile_image')))
            $outlet->profile_image  = singleFile($request->file('profile_image'), 'attachment');

        //for upload id
        if (!empty($request->file('upload_id')))
            $outlet->upload_id  = singleFile($request->file('upload_id'), 'attachment');

        //for upload address
        if (!empty($request->file('upload_address')))
            $outlet->upload_address  = singleFile($request->file('upload_address'), 'attachment');

        if ($outlet->save()) {

            $this->updateUser($outlet->_id, $request);

            return response(['status' => 'success', 'msg' => 'Outlet Updated Successfully!']);
        }
        return response(['status' => 'error', 'msg' => 'Outlet not Updated!']);
    }




    public function outletStatus(Request $request)
    {
        try {
            // if (!Auth::user()->isAdmin())
            // return response(['status' => 'error', 'msg' => 'Permission Denied!']);

            $outlet = Outlet::find($request->id);
            $outlet->account_status = (int)$request->status;
            $outlet->save();
            if ($outlet->account_status == 1) {
                $user = User::where('outlet_id', $outlet->_id)->first();
                $user->status = (int)$request->status;
                $user->save();
                $this->SendNotification($outlet->_id); //use for send whatsapp notification
                return response(['status' => 'success', 'msg' => 'This Account is Active!', 'val' => $outlet->account_status]);
            }
            return response(['status' => 'success', 'msg' => 'This Account is Inactive!', 'val' => $outlet->account_status]);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => 'Something went wrong!!']);
        }
    }


    //function use for send whatsapp notification
    private function SendNotification($outlet_id)
    {
        $user = User::where('outlet_id', $outlet_id)->where('status', 1)->first();
        if (empty($user))
            return false;

        $company_name = 'SubSolution';
        $email        = 'sales@subsolution.in';
        $website = 'https://subsolution.in/';
        if (Auth::user()->isFranchisee()) { //for getting franchisee details here
            $franchisee_id = Auth::user()->id;
            $franchisee    = Franchisee::find($franchisee_id);
            $company_name  = $franchisee->franchisee_name ?? '';
            $email         = $franchisee->email ?? '';
            $website       = $franchisee->doman??'';
        }

        if (empty($user->wp_login_details_msg)) {
            $franchisee =
                $data = [
                    'event'          => 'login_details',
                    'customer_phone' => $user->mobile_no ?? '',
                    'customer_name'  => $user->full_name ?? '',
                    'username'       => $user->email ?? '',
                    'password'       => $user->rpass ?? '',
                    'brand_name'     => $company_name??'',
                    'website'        => $website??'',
                    'supportmail'    => $email
                ];
            $whatsapp = new Whatsapp();
            $res = $whatsapp->sendMsg($data);
            if ($res) {
                $user->wp_login_details_msg = 1;
            }
        }

        if (empty($user->mail_login_details_msg)) {
            $payload = [
                'subject'       => "Your $company_name Account Login Details",
                'company_name'  => $company_name,
                'customer_name' => $user->full_name,
                'to'            => $user->email,
                'username'      => $user->email,
                'password'      => $user->rpass,
                'email'         => $email
            ];
            $this->sendMail($payload);
            $user->mail_login_details_msg = 1;
        }
        $user->save();
    }

    private function sendMail($mailData)
    {
        Mail::to($mailData['to'])->send(new SignUpMail($mailData));
    }

    public function outletCharges($id, $type)
    {
        try {
            $data['lists'] = Charges::with(['FronZone', 'ToZone'])->where('type', $type)->where('outlet_id', $id)->get();
            // pr($data['lists']->toArray());die;
             $data['apis'] = ApiList::userAccess()->get();
            $data['zones'] = Zone::get();
            // $data['zone_ids'] = array_column(Zone::get(), '_id');
            $data['id'] = $id;
            $data['type'] = $type;
            // echo "<pre>";
            // print_r($data);
            // die;
            return view('admin.outlet.bank_charges', $data);
        } catch (Exception $e) {
            return redirect('500')->with($e->getMessage());
        }
    }

    public function getZone(Request $request, $id)
    {
        // if (!Auth::user()->isSupperAdmin())
        //     return response(['status' => 'error', 'msg' => 'Permission Denied!']);

        $api = ApiList::whereIn('name', [$id, ucwords($id), strtolower($id)])->first();
        $api_id = $api->_id;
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



    public function outletAddCharges(Request $request)
    {
        // if (!Auth::user()->isSupperAdmin())
        //     return response(['status' => 'error', 'msg' => 'Permission Denied!']);

        try {
            if ($request->type == 'weight') {
                foreach ($request->to_zone_id as $zone_id) {
                    $save = new Charges();
                    $save->outlet_id      = $request->outlet_id;
                    $save->user_id        = Auth::user()->_id;
                    $save->api            = $request->api;
                    $save->cft            = (int)$request->cft;
                    $save->from_zone_id   = $request->from_zone_id;
                    $save->to_zone_id     = $zone_id;
                    $save->minimum_weight = (float)$request->minimum_weight;
                    $save->addon_weight   = (float)$request->addon_weight;
                    $save->weight_charge  = (float)$request->weight_charge;
                    $save->addon_charge   = (float)$request->addon_charge;
                    $save->type           = $request->type;
                    $save->status         = (int)$request->status;
                    $res = $save->save();
                }
                // $save->charges        = $request->charges;
            } else if ($request->type == 'insurance') {
                $save = new Charges();
                $save->outlet_id      = $request->outlet_id;
                $save->user_id        = Auth::user()->_id;
                $save->to_amount      = (float)$request->to_amount;
                $save->from_amount    = (float)$request->from_amount;
                $save->charge         = (float)$request->charge;
                $save->charge_type    = $request->charge_type;
                $save->type           = $request->type;
                $save->inc_type       = $request->inc_type; //1=>Owner Risk,0=>Carrier Risk
                $save->status         = (int)$request->status;
                $res = $save->save();
            } else if ($request->type == 'other-charges') {
                $save = new Charges();
                $save->outlet_id      = $request->outlet_id;
                $save->user_id        = Auth::user()->_id;
                $save->min_kg         = (float)$request->min_kg;
                $save->max_kg         = (float)$request->max_kg;
                $save->charge         = (float)$request->charge;
                $save->charge_type    = $request->charge_type;
                $save->type           = $request->type;
                $save->status         = (int)$request->status;
                $save->other_type     = $request->other_type;
                $res = $save->save();
            } else if ($request->type == 'agreement') {
                $count = Charges::where('agreement_type', $request->agreement_type)->where('outlet_id', $request->outlet_id)->where('api', strtolower($request->api))->count();
                if ($count > 0)
                    return response(['status' => 'error', 'msg' => "Already Added Charge for this API - $request->api and $request->agreement_type !"]);

                $save = new Charges();
                $save->api            = strtolower($request->api);
                $save->outlet_id      = $request->outlet_id;
                $save->user_id        = Auth::user()->_id;
                $save->type           = $request->type;
                $save->charge         = (float)$request->charge;
                $save->charge_type    = $request->charge_type;
                $save->min_cod_charge = (float)$request->min_cod_charge;
                $save->cod_charge_per = (float)$request->cod_charge_per;
                $save->status         = (int)$request->status;
                $save->agreement_type = $request->agreement_type;
                $res = $save->save();
            } else if ($request->type == 'b2c_charge') {
                $save = new Charges();
                $save->outlet_id      = $request->outlet_id;
                $save->user_id        = Auth::user()->_id;
                $save->api            = $request->api;
                $save->cft            = (int)$request->cft;
                $save->from_km        = (int)$request->from_km;
                $save->to_km          = (int)$request->to_km;
                $save->minimum_weight = (float)$request->minimum_weight;
                $save->addon_weight   = (float)$request->addon_weight;
                $save->weight_charge  = (float)$request->weight_charge;
                $save->addon_charge   = (float)$request->addon_charge;
                $save->type           = $request->type;
                $save->status         = (int)$request->status;
                $res = $save->save();
            }
            if ($res)
                return response(['status' => 'success', 'msg' => 'Charges Added Successfully!']);

            return response(['status' => 'error', 'msg' => 'Charges not Added Successfully!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function outletEditCharges(Request $request, $id)
    {
        try {
            // if (!Auth::user()->isSupperAdmin())
            //     return response(['status' => 'error', 'msg' => 'Permission Denied!']);

            $charges = Charges::find($id);
            return response(['status' => 'success', 'data' => $charges]);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    public function outletUpdateCharges(Request $request, $id)
    {
        try {
            // if (!Auth::user()->isSupperAdmin())
            //     return response(['status' => 'error', 'msg' => 'Permission Denied!']);

            if ($request->type == 'weight') {
                foreach ($request->to_zone_id as $zone_id) {
                    $save = Charges::where('_id', $id)->where('to_zone_id', $zone_id)->first();
                    if (empty($id)) {
                        $save1 = new Charges();
                        $save1->api            = $request->api;
                        $save1->cft            = (int)$request->cft;
                        $save1->from_zone_id   = $request->from_zone_id;
                        $save1->to_zone_id     = $zone_id;
                        $save1->minimum_weight = (float)$request->minimum_weight;
                        $save1->addon_weight   = (float)$request->addon_weight;
                        $save1->weight_charge  = (float)$request->weight_charge;
                        $save1->addon_charge   = (float)$request->addon_charge;
                        $save1->type           = $request->type;
                        $save1->status         = (int)$request->status;

                        $res = $save1->save();
                    } else {
                        $save = Charges::find($id);
                        $save->api            = $request->api;
                        $save->cft            = (int)$request->cft;
                        $save->from_zone_id   = $request->from_zone_id;
                        $save->to_zone_id     = $zone_id;
                        $save->minimum_weight = (float)$request->minimum_weight;
                        $save->addon_weight   = (float)$request->addon_weight;
                        $save->weight_charge  = (float)$request->weight_charge;
                        $save->addon_charge   = (float)$request->addon_charge;
                        $save->type           = $request->type;
                        $save->status         = (int)$request->status;
                        $res = $save->save();
                    }
                }
            } else if ($request->type == 'insurance') {
                $save = Charges::find($id);
                $save->to_amount      = (float)$request->to_amount;
                $save->from_amount    = (float)$request->from_amount;
                $save->charge         = (float)$request->charge;
                $save->charge_type    = $request->charge_type;
                $save->type           = $request->type;
                $save->inc_type       = $request->inc_type;
                $save->status         = (int)$request->status;
                $res = $save->save();
            } else if ($request->type == 'other-charges') {
                $save = Charges::find($id);
                $save->outlet_id      = $request->outlet_id;
                $save->user_id        = Auth::user()->_id;
                $save->min_kg         = (float)$request->min_kg;
                $save->max_kg         = (float)$request->max_kg;
                $save->charge         = (float)$request->charge;
                $save->charge_type    = $request->charge_type;
                $save->type           = $request->type;
                $save->status         = (int)$request->status;
                $save->other_type     = $request->other_type;
                $res = $save->save();
            } else if ($request->type == 'agreement') {
                $count = Charges::where('_id', '!=', $id)->where('agreement_type', $request->agreement_type)->where('outlet_id', $request->outlet_id)->where('api', strtolower($request->api))->count();
                if ($count > 0)
                    return response(['status' => 'error', 'msg' => "Already Added Charge for this API - $request->api and $request->agreement_type !"]);

                $save = Charges::find($id);
                $save->api            = strtolower($request->api);
                $save->outlet_id      = $request->outlet_id;
                $save->user_id        = Auth::user()->_id;
                $save->charge         = (float)$request->charge;
                $save->min_cod_charge = (float)$request->min_cod_charge;
                $save->cod_charge_per = (float)$request->cod_charge_per;
                $save->charge_type    = $request->charge_type;
                $save->status         = (int)$request->status;
                $save->agreement_type = $request->agreement_type;
                $res = $save->save();
            } else if ($request->type == 'b2c_charge') {

                $save = Charges::find($id);
                $save->api            = $request->api;
                $save->cft            = (int)$request->cft;
                $save->from_km        = (int)$request->from_km;
                $save->to_km          = (int)$request->to_km;
                $save->minimum_weight = (float)$request->minimum_weight;
                $save->addon_weight   = (float)$request->addon_weight;
                $save->weight_charge  = (float)$request->weight_charge;
                $save->addon_charge   = (float)$request->addon_charge;
                $save->type           = $request->type;
                $save->status         = (int)$request->status;
                $res = $save->save();
            }
            if ($res)
                return response(['status' => 'success', 'msg' => 'Charges Updated successfully!']);

            return response(['status' => 'error', 'msg' => 'Charges not Updated!']);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }


    public function bankChargesStatus($id, $key, $status)
    {
        try {
            // if (!Auth::user()->isSupperAdmin())
            //     return response(['status' => 'error', 'msg' => 'Permission Denied!']);

            $outlet = Outlet::find($id);

            $bank_charge = array();
            if (!empty($outlet->bank_charges) && is_array($outlet->bank_charges))
                $bank_charge = $outlet->bank_charges;

            $bank_charge[$key]['status']   = (int)$status;

            $outlet->bank_charges          = $bank_charge;

            $outlet->save();

            if ($bank_charge[$key]['status'] == 1)
                return response(['status' => 'success', 'msg' => 'Bank Charges is Active!', 'val' => $bank_charge[$key]['status']]);

            return response(['status' => 'success', 'msg' => 'Bank Charges is Inactive!', 'val' => $bank_charge[$key]['status']]);
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => 'Something went wrong!!']);
        }
    }



    public function ajaxList(Request $request)
    {

        $draw = $request->draw;
        $start = $request->start;
        $length = $request->length;
        $search_arr = $request->search;
        $searchValue = $search_arr['value'];


        // count all data
        $totalRecords = Outlet::userAccess()->AllCount();

        //$selectColoum = "p.id as id,p.unit,p.thumbnail as thumbnail,p.name as name,p.description as description,p.status as status,p.discount_price as discount_price,c.name as category";

        if (!empty($searchValue)) {
            // count all data
            $totalRecordswithFilter = Outlet::userAccess()->LikeColumn($searchValue);
            $data = Outlet::userAccess()->GetResult($searchValue);
        } else {
            // get per page data
            $totalRecordswithFilter = $totalRecords;
            $data = Outlet::userAccess()->offset($start)->limit($length)->orderBy('created', 'DESC')->get();
        }
        $dataArr = [];
        $i = 1;

        foreach ($data as $val) {
            $package_id = $val->package_id ?? '';
            $action = '';
            if (Auth::user()->isSupperAdmin()) {
                $action = '<a href="javascript:void(0);" class="text-orange staffCommission" commission_type="' . $val->commission_type . '" commission_amount="' . $val->commission_amount . '"  data-toggle="tooltip" data-placement="bottom" title="Staff Commission" outlet_id="' . $val->_id . '"><i class="fa-solid fa-hand-holding-dollar"></i></a>&nbsp;&nbsp;';
                $action .= '<a href="javascript:void(0);" class="text-info franchiseeComm" type="' . $val->fran_comm_type . '" amount="' . $val->fran_comm_amount . '"  data-toggle="tooltip" data-placement="bottom" title="Franchisee Commission" outlet_id="' . $val->_id . '"><i class="fa-solid fa-hand-holding-dollar"></i></a>&nbsp;&nbsp;';
            }
            $action .= '<a href="' . url('admin/outlet-charges/' . $val->_id) . '/weight" class="text-orange"  data-toggle="tooltip" data-placement="bottom" title="Charges"><i class="fas fa-piggy-bank"></i></a>&nbsp;&nbsp;';
            $action .= '<a href="javascript:void(0);" class="text-success package-form" data-id="' . $val->_id . '" data-package="' . $package_id . '"><i class="fa fa-gift" aria-hidden="true"></i></a> &nbsp;&nbsp;';
            // $action .= '<a href="' . url('shipment-calculator/' . $val->_id) . '" target="_blank" data-toggle="tooltip" data-placement="bottom" title="Public Calculator Link" class="text-danger"><i class="fas fa-calculator"></i></a>&nbsp;&nbsp;';

            $action .= '<a href="' . url('admin/outlets/' . $val->_id . '/edit') . '" class="text-info" data-toggle="tooltip" data-placement="bottom" title="Edit"><i class="far fa-edit"></i></a>&nbsp;&nbsp;';

            if (Auth::user()->isAdmin() || Auth::user()->isSupperAdmin() || Auth::user()->isFranchisee()) {
                $action .= '<a href="' . url('admin/pdf-downlode/' . $val->_id) . '"class="text-success" target="_blank  text-secondary" data-toggle="tooltip" data-placement="bottom" title="Generate Certificate "><i class="far fa-file-pdf"></i></a> &nbsp;&nbsp;';
                $action .= '<a href="' . url('admin/retailer-login/' . $val->_id) . '"  data-toggle="tooltip" data-placement="bottom" title="Retailer Login" class="text-success"><i class="fa-solid fa-right-to-bracket"></i></a>';
            }
            if ($val->account_status == 1) {
                $status = ' <a href="javascript:void(0);"><span class="badge badge-success activeVer" id="active_' . $val->_id . '" _id="' . $val->_id . '" val="0">Active</span></a>';
            } else {
                $status = ' <a href="javascript:void(0)"><span class="badge badge-danger activeVer" id="active_' . $val->_id . '" _id="' . $val->_id . '" val="1">Inactive</span></a>';
            }

            $amount = User::select('available_amount')->where('outlet_id', $val->_id)->first();

            $available_amount = 0;
            if (!empty($amount))
                $available_amount = $amount->available_amount;

            $gstVerified = $val->gst_verified ? '<span class="text-success">Verified</span>' : '<span class="text-danger">Not Verified</span>';
            $outletPanVerified = $val->outlet_pan_verified ? '<span class="text-success">Verified</span>' : '<span class="text-danger">Not Verified</span>';
            $pancardVerified = $val->pancard_verified ? '<span class="text-success">Verified</span>' : '<span class="text-danger">Not Verified</span>';
            $aadharVerified = $val->aadhar_verified ? '<span class="text-success">Verified</span>' : '<span class="text-danger">Not Verified</span>';

            $signup = $val->source == 'signup' ? '<br><small class="text-success">Signup Page</small>' : '';
            $data = [
                'sl_no'             => $i,
                'outlet_name'         => '<div>' . $val->outlet_no . '<br>' . ucwords($val->outlet_name) . '</div>',
                'name'              => '<div>' . $val->retailer_name . '<br><small>' . $val->email . '</small><br><small>' . $val->mobile_no . '</small></div>',
                'state'             => $val->state,
                'available_blance'  => (!empty($available_amount)) ? mSign($available_amount) : mSign(0),
                'created_date'      => date('Y-m-d', $val->created) . $signup,
                'kyc'               => '<div><small><span>GST - <b>' . $gstVerified . '</b></span><br>
                                         <span>Business Pancard - <b>' . $outletPanVerified . '</b></span></br>
                                         <span>Aadhar No - <b>' . $aadharVerified . '</b></span><br>
                                         <span>Pancard - <b>' . $pancardVerified . '</b></span></small></div>',
                'status'            => $status,
                'action'            => $action,
            ];
            $dataArr[] = $data;
            $i++;
        }

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" =>  $totalRecordswithFilter,
            "iTotalDisplayRecords" => $totalRecords,
            "aaData" => $dataArr
        );
        echo json_encode($response);
        exit;
    }



    //for export sample import csv file
    public function sampleCsv()
    {
        try {
            //file name here
            $file_name = 'sample_order_csv';

            $fields = ['Group Name', 'Agent Code', 'Status(Active/Inactive)'];

            $delimiter = ",";
            if (!file_exists('sampleCsv'))
                mkdir('sampleCsv', 0777, true);

            $f = fopen('sampleCsv/' . $file_name . '.csv', 'w');
            fputcsv($f, $fields, $delimiter);

            // Move back to beginning of file
            fseek($f, 0);

            // headers to download file
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $file_name . '.csv";');
            readfile('sampleCsv/' . $file_name . '.csv');
        } catch (Exception $e) {
            return response(['status' => 'error', 'msg' => $e->getMessage()]);
        }
    }

    public function pdfDownlode($id)
    {
        $outlet = Outlet::where('_id', $id)->first();

        // $charges = Charges::with(['FronZone', 'ToZone'])->where('outlet_id', $id)->whereIn('type', ['agreement', 'weight'])->whereIn('status', [1, '1'])->get();
        $record = [];
        $agreement = [];
        $toZones = [];
        // foreach ($charges as $charge) {
        //     if ($charge->type == 'weight') {
        //         $toZones[strtolower($charge->api) ?? ''][] = $charge->ToZone['name'] ?? '';
        //         $record[strtolower($charge->api) ?? ''][$charge->FronZone['name'] ?? ''][$charge->ToZone['name']] = $charge->addon_charge . '/' . $charge->addon_weight . 'kg';
        //     }
        //     if ($charge->type == "agreement") {
        //         if ($charge->agreement_type == 'cod') {
        //             $agreement[strtolower($charge->api) ?? ''][$charge->agreement_type] = ['min_cod_charge' => $charge->charge ?? 0, 'min_cod_per' => $charge->min_cod_charge];
        //         } else {
        //             $agreement[strtolower($charge->api) ?? ''][$charge->agreement_type] = $charge->charge ?? 0;
        //         }
        //     }
        // }

        $data['outlet'] = $outlet;
        // $data['insurance'] = Charges::where('outlet_id', $id)->where('type', 'insurance')->whereIn('status', [1, '1'])->get();
        // $data['otherCharges'] = Charges::where('outlet_id', $id)->where('type', 'other-charges')->whereIn('status', [1, '1'])->get();
        $data['agreement'] = $agreement;
        $data['toZones'] = $toZones;
        $data['records'] = $record;

        if (!empty($outlet->franchisee_id)) {
            $data['franchisee'] = Franchisee::where('user_id', $outlet->franchisee_id)->first();
        }
        // return view('admin.outlet.certificate', $data);
        $dompdf = new Dompdf();
        // $dompdf->loadHtml(View::make('admin.outlet.outlet_certificate', $data)->render());
        $dompdf->loadHtml(View::make('admin.outlet.certificate', $data));
        $dompdf->setPaper('A4');
        $dompdf->render();

        $dompdf->stream($data['outlet']->outlet_name . '_certificate.pdf', ['Attachment' => false]);
        return $dompdf->stream();
    }

    public function packages($id)
    {
        // config('global.agreement.b2b.docket');die;
        $user = User::where('outlet_id', $id)->first();
        $retailer_id = $user->_id ?? 0;
        $apis = ApiList::with('Packages')->userAccess()->whereIn('status', ['1', 1])->get();

        $outlet = Outlet::find($id);

        $html = '<div class="row">';
        foreach ($apis as $key1 => $api) {
            $apiChecked = in_array($retailer_id, $api->retailer_ids ?? array()) ? 'checked' : "";
            if ($api->Packages->isNotEmpty()) {
                $html .= '<div class="col-md-6">';
                $html .= '<div class="card p-2">
                <h6><input type="checkbox" _checkboxFlag="' . $api->_id . '" class="assignCheckbox" ' . $apiChecked . ' value="' . $api->_id . '" name="api_ids[]"/>&nbsp;' . ucwords(str_replace('_', ' ', $api->name)) . '</h6></h6>
                <hr class="m-0 mb-2">';
                foreach ($api->Packages as $key => $package) {
                    $checked = in_array($package->_id, $outlet->package_ids ?? array()) ? 'checked' : '';
                    $html .= '<div class="custom-control custom-radio">';
                    $html .= '<input type="radio" _checkboxFlag="' . $api->_id . '" class="custom-control-input assignCheckbox" ' . $checked . ' value="' . $package->_id . '" name="package_ids[' . $api->_id . '][]" id="customRadio' . $key1 . $key . '"/><label for="customRadio' . $key1 . $key . '" class="custom-control-label">&nbsp;' . ucwords($package->name);
                    $html .= '</label></div>';
                }

                $charges = Charges::where('type', 'agreement')
                    ->where('outlet_id', $id)
                    ->whereIn('api', [$api->name, strtolower(string: strtolower($api->name))])
                    ->whereIn('agreement_type', ['fsc', 'docket'])
                    ->get();

                $type = $api->type == 'b2b' ? 'b2b' : 'b2c';

                $docket_id = '';
                $fsc_id = '';
                $docket = ($type == 'b2b') ? config('global.agreement.b2b.docket') : config('global.agreement.b2c.docket');
                $fsc =  ($type == 'b2b') ? config('global.agreement.b2b.fsc') : config('global.agreement.b2c.fsc');

                foreach ($charges as $charge) {
                    if (($charge->agreement_type == 'docket')) {
                        $docket_id = $charge->_id;
                        $docket = $charge->charge;
                    }
                    if (($charge->agreement_type == 'fsc')) {
                        $fsc_id = $charge->_id;
                        $fsc = $charge->charge;
                    }
                }
                // print_r($charges->toArray());
                $checked = !empty($docket_id) ? 'checked' : '';
                $html .= '<hr class="">
                
                <div class="row">
                <input type="checkbox" class="d-none" ' . $checked . '  name="charge[' . $api->name . '][api_id]" value="' . $api->_id . '" id="' . $api->_id . '">
                            <div class="col-md-6">
                            <label>Docket Charge<small>(Flat)</small></label>
                            <input type="hidden" value="' . $docket_id . '" name="charge[' . $api->name . '][docket_id]">
                            <input type="text" class="form-control form-control-sm" value="' . $docket . '" name="charge[' . $api->name . '][docket]" placeholder="Docket">
                            </div>
                            <div class="col-md-6">
                            <label>FSC Charge<small>(%)</small></label>
                             <input type="hidden" value="' . $fsc_id . '" name="charge[' . $api->name . '][fsc_id]">
                            <input type="text" class="form-control form-control-sm" value="' . $fsc . '" name="charge[' . $api->name . '][fsc]" placeholder="FSC">
                            </div>
                           
                            </div>';
                $html .= '</div></div>';
            }
        }
        $html .= '</div>';
        return response(['status' => true, 'data' => $html]);
    }

    public function assignPackage(Request $request)
    {
        try {
            $package_ids = [];
            foreach ($request->package_ids as $package) {
                foreach ($package as $id) {
                    $package_ids[] = $id;
                }
            }
            $outlet = Outlet::find($request->outlet_id);
            $outlet->package_ids = $package_ids;
            if (!$outlet->save())
                return response(['status' => false, 'msg' => 'Package not Assign.']);

            $user = User::where('outlet_id', $request->outlet_id)->first();
            $retailer_id = $user->_id;

            foreach ($request->api_ids as $api_id) {
                $api = ApiList::find($api_id);
                $existRetailer     = $api->retailer_ids;
                $existRetailer[]   = $retailer_id;
                $api->retailer_ids = $existRetailer;
                $api->save();
            }

            $this->docket($request->charge, $request->outlet_id);

            return response(['status' => true, 'msg' => 'Package Assign Successfully.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    private function docket($request, $outlet_id)
    {
        $requests = (object)$request;
        // pr($request);

        foreach ($requests as $key => $request) {

            if (empty($request['api_id']))
                continue;

            if (!empty($request['docket'])) {

                $id = $request['docket_id'] ?? '';
                $save = Charges::find($id);
                if (empty($save))
                    $save = new Charges();

                $save->api            = strtolower($key);
                $save->outlet_id      = $outlet_id;
                $save->user_id        = Auth::user()->_id;
                $save->type           = 'agreement';
                $save->charge         = (float)$request['docket'];
                $save->charge_type    = 'flat';
                $save->status         = 1;
                $save->agreement_type = 'docket';
                $res = $save->save();
            }
            if (!empty($request['fsc'])) {

                $id = $request['fsc_id'] ?? '';
                $save = Charges::find($id);
                if (empty($save))
                    $save = new Charges();

                $save->api            = strtolower($key);
                $save->outlet_id      = $outlet_id;
                $save->user_id        = Auth::user()->_id;
                $save->type           = 'agreement';
                $save->charge         = (float)$request['fsc'];
                $save->charge_type    = 'persantage';
                $save->status         = 1;
                $save->agreement_type = 'fsc';
                $res = $save->save();
            }
        }
    }

    private function autoAssignCharges($outlet_id)
    {
        $insurance_charges = config('global.insurance_charges');
        foreach ($insurance_charges as $ins) {
            $save = new Charges();
            $save->outlet_id      = $outlet_id;
            $save->user_id        = Auth::user()->_id;
            $save->to_amount      = (float)$ins['to_amount'];
            $save->from_amount    = (float)$ins['from_amount'];
            $save->charge         = (float)$ins['charge'];
            $save->charge_type    = $ins['charge_type'];
            $save->type           = $ins['type'];
            $save->inc_type       = $ins['inc_type'];
            $save->status         = (int)$ins['status'];
            $res = $save->save();
        }

        $other_charges = config('global.other_charges');
        foreach ($other_charges as $ins) {
            $save = new Charges();
            $save->outlet_id      = $outlet_id;
            $save->user_id        = Auth::user()->_id;
            $save->min_kg         = (float)$ins['min_kg'];
            $save->max_kg         = (float)$ins['max_kg'];
            $save->charge         = (float)$ins['charge'];
            $save->charge_type    = $ins['charge_type'];
            $save->type           = $ins['type'];
            $save->status         = (int)$ins['status'];
            $save->other_type     = $ins['other_type'];
            $res = $save->save();
        }
    }

    private function autoAssignAgreementCharge($api_id, $outlet_id)
    {
        $api = ApiList::find($api_id);
        if (empty($api))
            return false;

        $type = $api->type == 'b2b' ? 'b2b' : 'b2c';

        $save = new Charges();
        $save->api            = strtolower($api->name);
        $save->outlet_id      = $outlet_id;
        $save->user_id        = Auth::user()->_id;
        $save->type           = 'agreement';
        $save->charge         = $type == 'b2b' ? config('global.agreement.b2b.docket') : config('global.agreement.b2c.docket');
        $save->charge_type    = 'flat';
        $save->status         = 1;
        $save->agreement_type = 'docket';
        $save->save();

        $save = new Charges();
        $save->api            = strtolower($api->name);
        $save->outlet_id      = $outlet_id;
        $save->user_id        = Auth::user()->_id;
        $save->type           = 'agreement';
        $save->charge         = $type == 'b2b' ? config('global.agreement.b2b.fsc') : config('global.agreement.b2c.fsc');
        $save->charge_type    = 'persantage';
        $save->status         = 1;
        $save->agreement_type = 'fsc';
        $save->save();
    }

    private function autoAssignPackage($outlet_id)
    {
        $api_ids = config('global.api_ids');
        $package_ids = config('global.package_ids');
        $outlet = Outlet::find($outlet_id);
        $outlet->package_ids = $package_ids;
        if (!$outlet->save())
            return response(['status' => false, 'msg' => 'Package not Assign.']);

        $user = User::where('outlet_id', $outlet_id)->first();
        $retailer_id = $user->_id;

        foreach ($api_ids as $api_id) {
            $api = ApiList::find($api_id);
            if (empty($api))
                return false;

            $existRetailer     = $api->retailer_ids ?? array();
            $existRetailer[]   = $retailer_id;
            $api->retailer_ids = $existRetailer ?? array();
            $api->save();

            $this->autoAssignAgreementCharge($api_id, $outlet_id);
        }
    }


    public function staffCommission(Request $request)
    {
        // pr($request->all());
        try {
            $outlet = Outlet::find($request->outlet_id);
            $outlet->commission_amount = (float)$request->commission_amount;
            $outlet->commission_type  = $request->commission_type;
            if ($outlet->save())
                return response(['status' => true, 'msg' => 'Commission Updated Successfully.']);

            return response(['status' => false, 'msg' => 'Commission not Updated.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }

    public function franchiseeCommission(Request $request)
    {
        try {
            $outlet = Outlet::find($request->outlet_id);
            $outlet->fran_comm_amount = (float)$request->amount;
            $outlet->fran_comm_type   = $request->type;
            if ($outlet->save())
                return response(['status' => true, 'msg' => 'Commission Updated Successfully.']);

            return response(['status' => false, 'msg' => 'Commission not Updated.']);
        } catch (Exception $e) {
            return response(['status' => false, 'msg' => $e->getMessage()]);
        }
    }


    public function retailerLogin($outlet_id)
    {
        Auth::logout();
        $user = User::where('outlet_id', $outlet_id)->first();
        Auth::login($user);
        if (Auth::user()->role == 'retailer') {
            return redirect()->to('retailer/dashboard')
                ->with('message', 'Signed in as Retailer');
        } else {
            return redirect()->back()->with('message', 'Invalid role.');
        }
    }
}
