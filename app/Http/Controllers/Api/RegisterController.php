<?php

namespace App\Http\Controllers\Api;

use App\Http\Validation\Api\RegisterValidation;
use App\Libraries\Message\Whatsapp;
use App\Mail\OnBoardingMail;
use App\Models\User;
use App\Models\Outlet;
use App\Mail\SignUpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Charges;
use App\Models\ApiList;
use Illuminate\Support\Facades\Log;
use Exception;


// use Tymon\JWTAuth\JWTAuth;

class RegisterController extends Controller
{


    public function validateFirstStep(RegisterValidation $request)
    {
        try {

            $outlet = Outlet::where('aadhar_no', $request->aadhar_no ?? '')->where('pancard', $request->pancard ?? '')->first();

            if (!empty($outlet) && $outlet->account_status) {
                $messages = [
                    ['aadhar_no' => $request->aadhar_no ? 'Already have an account with this Aadhar No.' : ''],
                    ['pancard' => $request->pancard ? 'Already have an account with this Pancard.' : '']
                ];

                return response()->json([
                    'status' => false,
                    'validation' => $messages
                ]);
            }

            if (empty($outlet)) {
                $outlet = new Outlet();
                $outlet->outlet_no            = rand(1111, 9999);
            }

            $outlet->outlet_type          = 'retailer';
            $outlet->retailer_name        = $request->retailer_name;
            $outlet->mobile_no            = $request->mobile_no;
            $outlet->email                = $request->email;
            $outlet->gender               = $request->gender;
            $outlet->date_of_birth        = $request->date_of_birth;
            $outlet->person_state         = $request->state;
            $outlet->person_city          = $request->city;
            $outlet->person_pincode       = $request->pincode;
            $outlet->permanent_address    = $request->permanent_address;
            $outlet->aadhar_no            = $request->aadhar_no;
            // $outlet->id_proff             = 'pan_card';
            $outlet->pancard              = $request->pancard;

            $outlet->aadhar_verified      = (int)$request->aadhar_verified;
            $outlet->pancard_verified     = (int)$request->pancard_verified;
            $outlet->account_status       = 0;
            $outlet->status               = 0;
            $outlet->gst                  = 18;
            $outlet->source               = 'signup';

            if (!empty($request->file('logo')))
                $outlet->profile_image  = singleFile($request->file('logo'), 'attachment');

            if (!$outlet->save())
                return $this->failRes('Data not save Created!');

            return $this->successRes('Personal Details Saved Successfully!', ['outlet_id' => $outlet->_id]);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }


    public function store(Request $request)
    {

        $rules = [
            'outlet_id'             => 'required|string',
            'outlet_name'           => 'required|string|min:2|max:200',
            'outlet_address'        => 'nullable|string|min:2|max:1000',
            'outlet_state'          => 'required|string:min:2|max:100',
            'outlet_city'           => 'required|string|min:2|max:100',
            'outlet_pincode'        => 'required|numeric|digits:6',
            'gst_no'                => 'required_without:outlet_pan|string|nullable',
            'outlet_pan'            => 'required_without:gst_no|string|nullable',
        ];
        if (!empty($request->gst_no))
            $rules['gst_verified']          = 'required|in:1';

        if (!empty($request->business_pan))
            $rules['outlet_pan_verified'] = 'required|in:1';

        $messages = [
            'outlet_name.required'    => 'The name field is required.',
            'outlet_name.min'         => 'The name must be at least 2 characters.',
            'outlet_name.max'         => 'The name may not be greater than 200 characters.',

            'outlet_address.required' => 'The address field is required.',
            'outlet_address.min'      => 'The address must be at least 2 characters.',
            'outlet_address.max'      => 'The address may not be greater than 1000 characters.',

            'outlet_state.required'   => 'The state field is required.',
            'outlet_state.min'       => 'The state must be at least 2 characters.',
            'outlet_state.max'       => 'The state may not be greater than 100 characters.',

            'outlet_city.required'    => 'The city field is required.',
            'outlet_city.min'         => 'The city must be at least 2 characters.',
            'outlet_city.max'         => 'The city may not be greater than 100 characters.',

            'outlet_pincode.required' => 'The pincode field is required.',
            'outlet_pincode.numeric'  => 'The pincode must be a number.',
            'outlet_pincode.digits'   => 'The pincode must be 6 digits.',

            'gst_no.required_without' => 'The GST number field is required when PAN is not provided.',
            'outlet_pan.required_without' => 'The PAN field is required when GST number is not provided.',

            'gst_verified.required'   => 'The GST verification field is required.',
            'gst_verified.in'         => 'The GST verification must be verified.',

            'outlet_pan_verified.required' => 'The PAN verification field is required.',
            'outlet_pan_verified.in'       => 'The PAN verification must be verified.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails())
            return $this->validationRes($validator->errors());

        $outlet = Outlet::find($request->outlet_id);
        if (empty($outlet))
            return $this->failRes('Invaliad Outlet Id.');


        $password = uniqid(10);

        $outlet->outlet_name          = $request->outlet_name;
        $outlet->outlet_address       = $request->outlet_address;
        $outlet->state                = $request->outlet_state;
        $outlet->city                 = $request->outlet_city;
        $outlet->pincode              = $request->outlet_pincode;
        $outlet->outlet_gst_number    = $request->gst_no;
        $outlet->outlet_pan           = $request->outlet_pan;
        $outlet->gst_verified         = (int)$request->gst_verified;
        $outlet->outlet_pan_verified  = (int)$request->outlet_pan_verified;

        if (!$outlet->save())
            return $this->failRes('Something went wrong, Business Details not saved!');

        $this->createUser($outlet->_id, $outlet, $password);

        return $this->successRes('Outlet has been registered successfully! Your user ID and password have been sent to your email. Please check your inbox.');

        // return $this->successRes('Valiation is correct');
    }



    private function createUser($outlet_id, $request, $password)
    {
        $user = new User();
        $user->full_name     = $request->retailer_name;
        $user->email         = $request->email;
        $user->mobile_number = $request->mobile_no;
        $user->password      = Hash::make($password);
        $user->rpass         = $password;
        $user->role          = 'retailer';
        $user->outlet_id     = $outlet_id;
        $user->outlet_name   = $request->outlet_name;
        $user->status        = 0;
        $user->save();

        $this->sendOnBoardingNotification($outlet_id);
    }


    private function sendOnBoardingNotification($outlet_id)
    {
        $user = User::where('outlet_id', $outlet_id)->first();
        if (empty($user))
            return false;

        if (empty($user->wp_on_boading_msg)) {
            $whatsapp = new Whatsapp();
            $data = [
                'event'          => 'on_boarding',
                'customer_phone' => $user->mobile_number ?? '',
                'customer_name'  => $user->full_name ?? '',
                'brand_name'     => 'SubSolution',
                'email'          => 'sales@subsolution.in'
            ];
            $whatsapp = new Whatsapp();
            $res = $whatsapp->sendMsg($data);
            if ($res) {
                $user->wp_on_boading_msg = 1;
            }
        }

        if (empty($user->mail_on_boading_msg)) {
            $payload = [
                'subject'       => 'Welcome to SubSolution – Your Logistics Partner!',
                'company_name'  => 'SubSolution',
                'customer_name' => $user->full_name,
                'to'            => $user->email,
            ];
            $this->sendMail($payload);
            $user->mail_on_boading_msg = 1;
        }

        $user->save();
    }

    private function autoAssignCharges($outlet_id)
    {
        $insurance_charges = config('global.insurance_charges');
        foreach ($insurance_charges as $ins) {
            $save = new Charges();
            $save->outlet_id      = $outlet_id;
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

    private function autoAssignPackage($outlet_id)
    {
        $api_ids = config('global.api_ids');
        $package_ids = config('global.package_ids');
        $outlet = Outlet::find($outlet_id);
        $outlet->package_ids = $package_ids;
        if (!$outlet->save()) {
            Log::warning('Something Went wrong in package assign');
            return response(['status' => false, 'msg' => 'Package not Assign.']);
        }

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

    private function autoAssignAgreementCharge($api_id, $outlet_id)
    {
        $api = ApiList::find($api_id);
        if (empty($api)) {
            Log::warning('In valiad Api Name in autoAssignAgreementCharge Function');
            return false;
        }

        $type = $api->type == 'b2b' ? 'b2b' : 'b2c';

        $save = new Charges();
        $save->api            = strtolower($api->name);
        $save->outlet_id      = $outlet_id;
        $save->type           = 'agreement';
        $save->charge         = $type == 'b2b' ? config('global.agreement.b2b.docket') : config('global.agreement.b2c.docket');
        $save->charge_type    = 'flat';
        $save->status         = 1;
        $save->agreement_type = 'docket';
        if (!$save->save())
            Log::warning('Docket Charge not applied.', [$api->name]);

        $save = new Charges();
        $save->api            = strtolower($api->name);
        $save->outlet_id      = $outlet_id;
        $save->type           = 'agreement';
        $save->charge         = $type == 'b2b' ? config('global.agreement.b2b.fsc') : config('global.agreement.b2c.fsc');
        $save->charge_type    = 'persantage';
        $save->status         = 1;
        $save->agreement_type = 'fsc';
        if ($save->save())
            Log::warning('FSC Charge not applied.', [$api->name]);
    }

    private function sendMail($mailData)
    {
        $res = Mail::to($mailData['to'])->send(new OnBoardingMail($mailData));
        return $res;
    }








    // public function validateFirstStep(Request $request)
    // {

    //     $rules = [
    //         'outlet_name'           => 'required|string|min:2|max:200',
    //         'outlet_address'        => 'nullable|string|min:2|max:1000',
    //         'outlet_state'          => 'required|string:min:2|max:100',
    //         'outlet_city'           => 'required|string|min:2|max:100',
    //         'outlet_pincode'        => 'required|numeric|digits:6',
    //         'gst_no'                => 'required_without:outlet_pan|string|nullable',
    //         'outlet_pan'            => 'required_without:gst_no|string|nullable',
    //     ];
    //     if (!empty($request->gst_no))
    //         $rules['gst_verified']          = 'required|in:1';

    //     if (!empty($request->business_pan))
    //         $rules['outlet_pan_verified'] = 'required|in:1';

    //     $messages = [
    //         'outlet_name.required'    => 'The name field is required.',
    //         'outlet_name.min'         => 'The name must be at least 2 characters.',
    //         'outlet_name.max'         => 'The name may not be greater than 200 characters.',

    //         'outlet_address.required' => 'The address field is required.',
    //         'outlet_address.min'      => 'The address must be at least 2 characters.',
    //         'outlet_address.max'      => 'The address may not be greater than 1000 characters.',

    //         'outlet_state.required'   => 'The state field is required.',
    //         'outlet_state.min'       => 'The state must be at least 2 characters.',
    //         'outlet_state.max'       => 'The state may not be greater than 100 characters.',

    //         'outlet_city.required'    => 'The city field is required.',
    //         'outlet_city.min'         => 'The city must be at least 2 characters.',
    //         'outlet_city.max'         => 'The city may not be greater than 100 characters.',

    //         'outlet_pincode.required' => 'The pincode field is required.',
    //         'outlet_pincode.numeric'  => 'The pincode must be a number.',
    //         'outlet_pincode.digits'   => 'The pincode must be 6 digits.',

    //         'gst_no.required_without' => 'The GST number field is required when PAN is not provided.',
    //         'outlet_pan.required_without' => 'The PAN field is required when GST number is not provided.',

    //         'gst_verified.required'   => 'The GST verification field is required.',
    //         'gst_verified.in'         => 'The GST verification must be verified.',

    //         'outlet_pan_verified.required' => 'The PAN verification field is required.',
    //         'outlet_pan_verified.in'       => 'The PAN verification must be verified.',
    //     ];

    //     $validator = Validator::make($request->all(), $rules, $messages);
    //     if ($validator->fails())
    //         return $this->validationRes($validator->errors());

    //     $outlet = Outlet::where('outlet_gst_number', $request->gst_no ?? 'tes')->orWhere('outlet_pan', $request->outlet_pan ?? 'test')->first();

    //     if (!empty($outlet) && $outlet->account_status) {
    //         $messages = [
    //             ['gst_no' => $request->gst_no ? 'Already have an account with this GST No.' : ''],
    //             ['outlet_pan' => $request->outlet_pan ? 'Already have an account with this Pancard.' : '']
    //         ];

    //         return response()->json([
    //             'status' => false,
    //             // 'outlet' => $outlet,
    //             'validation' => $messages
    //         ]);
    //     }

    //     if (empty($outlet)) {
    //         $outlet = new Outlet();
    //         $outlet->outlet_no            = rand(1111, 9999);
    //     }
    //     $outlet->outlet_type          = 'retailer';
    //     $outlet->outlet_name          = $request->outlet_name;
    //     $outlet->outlet_address       = $request->outlet_address;
    //     $outlet->state                = $request->outlet_state;
    //     $outlet->city                 = $request->outlet_city;
    //     $outlet->pincode              = $request->outlet_pincode;
    //     $outlet->outlet_gst_number    = $request->gst_no;
    //     $outlet->outlet_pan           = $request->outlet_pan;
    //     $outlet->gst_verified         = (int)$request->gst_verified;
    //     $outlet->outlet_pan_verified  = (int)$request->outlet_pan_verified;
    //     $outlet->account_status       = 0;
    //     $outlet->status               = 0;
    //     $outlet->gst                  = 18;
    //     $outlet->source               = 'signup';
    //     if (!$outlet->save())
    //         return $this->failRes('Something went wrong, Business Details not saved!');

    //     return $this->successRes('Business Details Saved Successfully!', ['outlet_id' => $outlet->_id]);
    //     // return $this->successRes('Valiation is correct');
    // }

    // public function store(RegisterValidation $request)
    // {
    //     try {
    //         $outlet_id = $request->outlet_id;
    //         $outlet = Outlet::find($outlet_id);
    //         if (empty($outlet))
    //             return $this->failRes('Invaliad Outlet Id.');

    //         $password = uniqid(10);
    //         $outlet->retailer_name        = $request->retailer_name;
    //         $outlet->mobile_no            = $request->mobile_no;
    //         $outlet->email                = $request->email;
    //         $outlet->gender               = $request->gender;
    //         $outlet->date_of_birth        = $request->date_of_birth;
    //         $outlet->person_state         = $request->state;
    //         $outlet->person_city          = $request->city;
    //         $outlet->person_pincode       = $request->pincode;
    //         $outlet->permanent_address    = $request->permanent_address;
    //         $outlet->aadhar_no            = $request->aadhar_no;
    //         // $outlet->id_proff             = 'pan_card';
    //         $outlet->pancard              = $request->pancard;

    //         $outlet->aadhar_verified      = (int)$request->aadhar_verified;
    //         $outlet->pancard_verified     = (int)$request->pancard_verified;

    //         if (!empty($request->file('logo')))
    //             $outlet->profile_image  = singleFile($request->file('logo'), 'attachment');

    //         if (!$outlet->save())
    //             return $this->failRes('Data not save Created!');

    //         $this->createUser($outlet->_id, $request, $password);
    //         // $this->autoAssignCharges($outlet->_id); //auto assign charges
    //         // $this->autoAssignPackage($outlet->_id); //auto assign package

    //         $data = [
    //             'subject'  => 'Welcome to ShipSubSolution Panel',
    //             'user'     => $outlet->retailer_name,
    //             'to'       => $outlet->email,
    //             'user_id'  => $outlet->email,
    //             'password' => $password,
    //         ];
    //         // $res =  $this->sendMail($data);
    //         // if (!$res)
    //         //     Log::warning('Something went wrong, Mail not send');

    //         return $this->successRes('Outlet has been registered successfully! Your user ID and password have been sent to your email. Please check your inbox.');
    //     } catch (Exception $e) {
    //         return $this->failRes($e->getMessage());
    //     }
    // }

}
