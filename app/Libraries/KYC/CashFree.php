<?php

namespace App\Libraries\KYC;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Outlet;
use App\Models\Shipment;
use App\Models\CodPayment;
use App\Models\WhatsappMessage;
use App\Libraries\Payment\PayWebsiteDuniya;
use App\Models\PgIntegration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CashFree
{

    protected $baseUrl = '';
    protected $clientId = '';
    protected $clientSecret = '';
    public function __construct()
    {
        $this->baseUrl = 'https://api.cashfree.com';
        $this->clientId = 'CF909877CVAHH3DDS1OS739APF90';
        $this->clientSecret = 'cfsk_ma_prod_043fdb2e9f975070efb8612296c9582a_9a6f4bb7';
    }
    public function aadharOtpSend($aadhar_no)
    {
        $payload = ["aadhaar_number" => $aadhar_no];
        Log::channel('kyc')->info('Aadhar Otp Send Request -[CashFree]', [$payload]);
        $payload = json_encode($payload);

        // return [
        //     'status' => true,
        //     'ref_id' => '784382329',
        //     'action_status' => 'success',
        //     'msg' => 'OTP Send successfully!'
        // ];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->baseUrl . '/verification/offline-aadhaar/otp',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'x-client-id: ' . $this->clientId,
                'x-client-secret: ' . $this->clientSecret
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $res = (object)json_decode($response);
        Log::channel('kyc')->info('Aadhar Otp Send Response -[CashFree]', [$res]);
        if (!empty($res->status) && $res->status == 'SUCCESS') {
            return [
                'status' => true,
                'ref_id' => $res->ref_id ?? '',
                'action_status' => $res->status ?? '',
                'msg' => $res->message ?? ''
            ];
        } elseif (!empty($res->status) && $res->status == 'INVALID') {
            return [
                'status' => false,
                'ref_id' => $res->ref_id ?? '',
                'action_status' => $res->status ?? '',
                'msg' => $res->message ?? ''
            ];
        } elseif (!empty($res) && !empty($res->type)) {
            return [
                'status' => false,
                'action_status' => $res->type ?? '',
                'msg' => $res->message ?? ''
            ];
        } else {
            return [
                'status' => false,
                'action_status' => 'code Error',
                'msg' => 'Something went wrong in Aadhar Otp Send, Please try again later.'
            ];
        }
    }


    public function aadharOtpVerify($request)
    {
        $request = (object)$request;
        $payload = ["ref_id" => $request->ref_no, 'otp' => $request->otp];
        Log::channel('kyc')->info('Aadhar Otp Verify Request -[CashFree]', [$payload]);
        $payload = json_encode($payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->baseUrl . '/verification/offline-aadhaar/verify',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'x-client-id: ' . $this->clientId,
                'x-client-secret: ' . $this->clientSecret
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $res = (object)json_decode($response);
        Log::channel('kyc')->info('Aadhar Otp Verify Response -[CashFree]', [$res]);
        if (!empty($res->status) && $res->status == 'VALID') {
            return [
                'status' => true,
                'ref_id' => $res->ref_id ?? '',
                'action_status' => $res->status ?? '',
                'msg' => $res->message ?? '',
                'data' => [
                    'ref_id' => $res->ref_id ?? '',
                    'care_of' => $res->care_of ?? '',
                    'address' => $res->address ?? '',
                    'dob' => $res->dob ?? '',
                    'email' => $res->email ?? '',
                    'gender' => $res->gender ?? '',
                    'name' => $res->name ?? '',
                    'split_address' => [
                        'country' => $res->split_address->country ?? '',
                        'dist' => $res->split_address->dist ?? '',
                        'house' => $res->split_address->house ?? '',
                        'landmark' => $res->split_address->landmark ?? '',
                        'pincode' => $res->split_address->pincode ?? '',
                        'po' => $res->split_address->po ?? '',
                        'state' => $res->split_address->state ?? '',
                        'street' => $res->split_address->street ?? '',
                        'subdist' => $res->split_address->subdist ?? '',
                        'vtc' => $res->split_address->vtc ?? '',
                        'locality' => $res->split_address->locality ?? '',
                    ],
                    'year_of_birth' => $res->year_of_birth ?? '',
                    'mobile_hash' => $res->mobile_hash ?? '',
                    'photo_link' => $res->photo_link ?? '',
                    'share_code' => $res->share_code ?? '',
                ]
            ];
        } elseif (!empty($res->status) && $res->status == 'INVALID') {
            return [
                'status' => false,
                'ref_id' => $res->ref_id ?? '',
                'action_status' => $res->status ?? '',
                'msg' => $res->message ?? ''
            ];
        } elseif (!empty($res) && !empty($res->type)) {
            return [
                'status' => false,
                'action_status' => $res->type ?? '',
                'msg' => $res->message ?? ''
            ];
        } else {
            return [
                'status' => false,
                'action_status' => 'code Error',
                'msg' => 'Something went wrong in Aadhar Otp Verify, Please try again later.'
            ];
        }
    }



    public function verifyPan($request)
    {
        $request = (object)$request;
        $payload = ["pan" => $request->pan, 'verification_id' => uniqid(15), 'name' => $request->business_name??''];
        Log::channel('kyc')->info('Pan Verify Request -[CashFree]', [$payload]);
        $payload = json_encode($payload);
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->baseUrl . '/verification/pan/advance',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'x-client-id: ' . $this->clientId,
                'x-client-secret: ' . $this->clientSecret
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $res = (object)json_decode($response);
        Log::channel('kyc')->info('Pan Verify Response -[CashFree]', [$res]);
        if (!empty($res->status) && $res->status == 'VALID') {
            return [
                'status' => true,
                'ref_id' => $res->verification_id ?? '',
                'action_status' => $res->pan_status ?? '',
                'msg' => $res->message ?? '',
                'data' => [
                    'pan' => $res->pan ?? '',
                    'type' => $res->type ?? '',
                    'verification_id' => $res->verification_id ?? '',
                    'name_provided' => $res->name_provided ?? '',
                    'registered_name' => $res->registered_name ?? '',
                    'valid' => $res->valid ?? '',
                    'name_match_score' => $res->name_match_score ?? '',
                    'name_match_result' => $res->name_match_result ?? '',
                    'aadhaar_linked' => $res->aadhaar_linked ?? '',
                    'last_updated_at' => $res->last_updated_at ?? '',
                    'name_pan_card' => $res->name_pan_card ?? '',
                    'pan_status' => $res->pan_status ?? '',
                    'first_name' => $res->first_name ?? '',
                    'last_name' => $res->last_name ?? '',
                    'email' => $res->email ?? '',
                    'mobile_number' => $res->mobile_number ?? '',
                    'address' => $res->address ?? [],
                ]
            ];
        } elseif (!empty($res) && !empty($res->type)) {
            return [
                'status' => false,
                'action_status' => $res->type ?? '',
                'msg' => $res->message ?? ''
            ];
        } elseif (empty($res->status)) {
            return [
                'status' => false,
                'ref_id' => $res->reference_id ?? '',
                'action_status' => $res->pan_status ?? '',
                'msg' => $res->message ?? ''
            ];
        } else {
            return [
                'status' => false,
                'action_status' => 'code Error',
                'msg' => 'Something went wrong in Pan Verify, Please try again later.'
            ];
        }
    }



    public function verifyGST($request)
    {
        $request = (object)$request;
        $payload = ["GSTIN" => $request->gstin, 'business_name' => $request->business_name];
        Log::channel('kyc')->info('GSTIN Verify Request -[CashFree]', [$payload]);
        $payload = json_encode($payload);
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->baseUrl . '/verification/gstin',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'x-client-id: ' . $this->clientId,
                'x-client-secret: ' . $this->clientSecret
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $res = (object)json_decode($response);
        Log::channel('kyc')->info('GSTIN Verify Response -[CashFree]', [$res]);
        if (!empty($res->valid) && $res->valid) {
            return [
                'status' => true,
                'ref_id' => $res->reference_id ?? '',
                'action_status' => $res->gst_in_status ?? '',
                'msg' => $res->message ?? '',
                'data' => [
                    'valid' => $res->valid ?? '',
                    'reference_id' => $res->reference_id ?? '',
                    'GSTIN' => $res->GSTIN ?? '',
                    'legal_name_of_business' => $res->legal_name_of_business ?? '',
                    'trade_name_of_business' => $res->trade_name_of_business ?? '',
                    'center_jurisdiction' => $res->center_jurisdiction ?? '',
                    'state_jurisdiction' => $res->state_jurisdiction ?? '',
                    'date_of_registration' => $res->date_of_registration ?? '',
                    'constitution_of_business' => $res->constitution_of_business ?? '',
                    'taxpayer_type' => $res->taxpayer_type ?? '',
                    'gst_in_status' => $res->gst_in_status ?? '',
                    'last_update_date' => $res->last_update_date ?? '',
                    'nature_of_business_activities' => $res->nature_of_business_activities ?? '',
                    'principal_place_address' => $res->principal_place_address ?? '',
                    'principal_place_split_address' => $res->principal_place_split_address ?? [],
                    'additional_address_array' => $res->additional_address_array ?? []
                ]
            ];
        } elseif (!empty($res) && !empty($res->type)) {
            return [
                'status' => false,
                'action_status' => $res->type ?? '',
                'msg' => $res->message ?? ''
            ];
        } elseif (empty($res->valid)) {
            return [
                'status' => false,
                'ref_id' => $res->reference_id ?? '',
                'action_status' => $res->gst_in_status ?? '',
                'msg' => $res->message ?? ''
            ];
        } else {
            return [
                'status' => false,
                'action_status' => 'code Error',
                'msg' => 'Something went wrong in Pan Verify, Please try again later.'
            ];
        }
    }
}
