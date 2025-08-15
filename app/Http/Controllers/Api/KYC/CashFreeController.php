<?php

namespace App\Http\Controllers\Api\KYC;

use App\Http\Controllers\Controller;
use App\Http\Validation\LoginRequest as ValidationLoginRequest;
use App\Libraries\KYC\CashFree;
use App\Models\Api\kyc;
use Exception;
use App\Models\User;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class CashFreeController extends Controller
{

    public function aadharOtpSend(Request $request)
    {
        try {
            $rules = [
                'aadhar_no' => 'required|numeric|digits:12',
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails())
                return $this->validationRes($validator->errors());


            $record = kyc::where('aadhar_no', $request->aadhar_no)->where('type', 'aadhar')->where('verified', true)->first();
            if (!empty($record)) {
                return $this->successRes($record->msg ?? 'Aadhar card Verified Successfully.', [
                    'ref_id'        => $record->ref_id ?? '',
                    'action_status' => $record->action_status ?? '',
                    'data'          => $record->data ?? [],
                    'type'          => 'db_verified'
                ]);
            }

            $cashfree = new CashFree();
            $res = $cashfree->aadharOtpSend($request->aadhar_no);

            if (!$res['status'])
                return $this->failRes($res['msg'] ?? '');

            return $this->successRes($res['msg'], ['ref_id' => $res['ref_id'] ?? '']);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }

    public function verifyAadharOtp(Request $request)
    {
        try {
            $rules = [
                'otp' => 'required|numeric|digits:6',
                'ref_no' => 'required',
                'aadhar_no' => 'required',
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails())
                return $this->validationRes($validator->errors());

            // return $data = array(
            //     "status" => true,
            //     "code" => 200,
            //     "action_status" => "VALID",
            //     "msg" => "Aadhaar Card Exists",
            //     "record" => array(
            //         "ref_id" => "33688537",
            //         "action_status" => "VALID",
            //         "data" => array(
            //             "ref_id" => "33688537",
            //             "care_of" => "S/O: Prahlad Agrahari",
            //             "address" => "Dadiya Nankar, Daldala, Bansi, Siddharthnagar, Sisahania, Uttar Pradesh, India, 272152",
            //             "dob" => "06-01-1999",
            //             "email" => "",
            //             "gender" => "M",
            //             "name" => "Bablu Agrahari",
            //             "split_address" => array(
            //                 "country" => "India",
            //                 "dist" => "Siddharthnagar",
            //                 "house" => "Dadiya Nankar",
            //                 "landmark" => "",
            //                 "pincode" => "272152",
            //                 "po" => "Daldala",
            //                 "state" => "Uttar Pradesh",
            //                 "street" => "",
            //                 "subdist" => "Bansi",
            //                 "vtc" => "Sisahania",
            //                 "locality" => ""
            //             ),
            //             "year_of_birth" => "1999",
            //             "photo_link" => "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",
            //             "share_code" => "2345"
            //         )
            //     )
            // );

            $cashfree = new CashFree();
            $res = $cashfree->aadharOtpVerify($request->all());

            if (!$res['status'])
                return $this->failRes($res['msg'] ?? '');

            $this->kycTable(
                [
                    'type' => 'aadhar',
                    'aadhar_no' => $request->aadhar_no ?? '',
                    'source' => 'cashfree',
                    'status' => true,
                    'action_status' => $res['action_status'] ?? '',
                    'ref_id' => $res['ref_id'] ?? '',
                    'data' => $res['data'] ?? [],
                    'msg' => $res['msg'] ?? '',
                ]
            );

            return $this->successRes(
                $res['msg'] ?? '',
                [
                    'ref_id'        => $res['ref_id'] ?? '',
                    'action_status' => $res['action_status'],
                    'data'          => $res['data'] ?? []
                ]
            );
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }

    public function panVerify(Request $request)
    {
        try {
            $rules = [
                'business_name' => 'nullable|string',
                'pan' => 'required'
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails())
                return $this->validationRes($validator->errors());

            // return $data = [
            //     "status" => true,
            //     "code" => 200,
            //     "action_status" => "VALID",
            //     "msg" => "Aadhaar Card Exists",
            //     "record" => [
            //         "ref_id" => "33688537",
            //         "action_status" => "VALID",
            //         'data' => [
            //             "reference_id" => 96169042,
            //             "verification_id" => "1567d9981ca1f73",
            //             "status" => "VALID",
            //             "message" => "PAN verified successfully",
            //             "name_provided" => "Website Duniya",
            //             "pan" => "BFDPK2550N",
            //             "registered_name" => "SURENDRA KUMAR",
            //             "name_pan_card" => "SURENDRA KUMAR",
            //             "first_name" => "SURENDRA",
            //             "last_name" => "KUMAR",
            //             "type" => "Individual or Person",
            //             "gender" => "MALE",
            //             "date_of_birth" => "05-02-1986",
            //             "masked_aadhaar_number" => "XXXXXXXX7753",
            //             "email" => "su********35@gmail.com",
            //             "mobile_number" => "98XXXXXX57",
            //             "aadhaar_linked" => true,
            //             "address" => [
            //                 "full_address" => "1/10900, f-1, left side, street no 5 subhash park, rohtash nagar, east delhi, delhi, india, 110032",
            //                 "street" => "Rohtash Nagar",
            //                 "city" => "EAST DELHI",
            //                 "state" => "DELHI",
            //                 "pincode" => 110032,
            //                 "country" => "India"
            //             ]
            //         ]
            //     ]
            // ];

            $record = kyc::where('pan', $request->pan)->where('type', 'pan')->where('verified', true)->first();
            if (!empty($record)) {
                return $this->successRes($record->msg ?? 'Pancard Verified Successfully.', [
                    'ref_id'        => $record->ref_id ?? '',
                    'action_status' => $record->action_status ?? '',
                    'data'          => $record->data ?? []
                ]);
            }

            $cashfree = new CashFree();
            $res = $cashfree->verifyPan($request->all());

            if (!$res['status'])
                return $this->failRes($res['msg'] ?? '');

            $this->kycTable(
                [
                    'status' => true,
                    'type' => 'pan',
                    'pan' => $request->pan ?? '',
                    'source' => 'cashfree',
                    'action_status' => $res['action_status'] ?? '',
                    'ref_id' => $res['ref_id'] ?? '',
                    'data' => $res['data'] ?? [],
                    'msg' => $res['msg'] ?? '',
                ]
            );

            return $this->successRes($res['msg'], [
                'ref_id'        => $res['ref_id'] ?? '',
                'action_status' => $res['action_status'],
                'data'          => $res['data'] ?? []
            ]);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }


    public function GSTINVerify(Request $request)
    {
        try {
            $rules = [
                'gstin' => 'required|string',
                'business_name' => 'nullable|string|max:200'
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails())
                return $this->validationRes($validator->errors());

            // return $data = [
            //     "status" => true,
            //     "code" => 200,
            //     "action_status" => "VALID",
            //     "msg" => "Aadhaar Card Exists",
            //     "record" => ['data' => array(
            //         "reference_id" => 1213856,
            //         "GSTIN" => "07CCHPK2578J2Z7",
            //         "legal_name_of_business" => "PARWEEN KUMAR SAURABH",
            //         "trade_name_of_business" => "Bablu Outlet",
            //         "center_jurisdiction" => "RANGE - 17",
            //         "state_jurisdiction" => "Ward 48",
            //         "date_of_registration" => "2017-07-21",
            //         "constitution_of_business" => "Sole Proprietorship",
            //         "taxpayer_type" => "Regular",
            //         "gst_in_status" => "Active",
            //         "last_update_date" => "2022-01-09",
            //         "nature_of_business_activities" => [
            //             "Supplier of Services",
            //             "Works Contract"
            //         ],
            //         "principal_place_address" => "HOUSE NO 8514, IST FLOOR, NEW DELHI, ROSHANARA ROAD, Delhi, 110007",
            //         "principal_place_split_address" => [
            //             "building_name" => "",
            //             "street" => "ROSHANARA ROAD",
            //             "location" => "NEW DELHI",
            //             "building_number" => "HOUSE NO 8514, IST FLOOR",
            //             "district" => "",
            //             "state" => "Delhi",
            //             "city" => "",
            //             "flat_number" => "",
            //             "latitude" => "",
            //             "longitude" => "",
            //             "pincode" => "110007"
            //         ],
            //         "valid" => true,
            //         "message" => "GSTIN Exists"
            //     )]
            // ];

            $record = kyc::where('gstin', $request->gstin)->where('type', 'gstin')->where('verified', true)->first();
            if (!empty($record)) {
                return $this->successRes($record->msg ?? 'GST No Verified Successfully.', [
                    'ref_id'        => $record->ref_id ?? '',
                    'action_status' => $record->action_status ?? '',
                    'data'          => $record->data ?? []
                ]);
            }

            $cashfree = new CashFree();
            $res = $cashfree->verifyGST($request->all());

            if (!$res['status'])
                return $this->failRes($res['msg'] ?? '');

            $this->kycTable(
                [
                    'status' => true,
                    'type' => 'gstin',
                    'gstin' => $request->gstin ?? '',
                    'source' => 'cashfree',
                    'action_status' => $res['action_status'] ?? '',
                    'ref_id' => $res['ref_id'] ?? '',
                    'data' => $res['data'] ?? [],
                    'msg' => $res['msg'] ?? '',
                ]
            );

            return $this->successRes($res['msg'], [
                'ref_id'        => $res['ref_id'] ?? '',
                'action_status' => $res['action_status'],
                'data'          => $res['data'] ?? []
            ]);
        } catch (Exception $e) {
            return $this->failRes($e->getMessage());
        }
    }


    private function kycTable($request)
    {

        $request = (object)$request;

        $save = new kyc();
        $save->verified      = $request->status;
        $save->type          = $request->type;
        $save->gstin         = $request->gstin ?? '';
        $save->pan           = $request->pan ?? '';
        $save->aadhar_no     = $request->aadhar_no ?? '';
        $save->source        = $request->source;
        $save->action_status = $request->action_status;
        $save->ref_id        = $request->ref_id;
        $save->data          = $request->data;
        $save->save();
    }
}
