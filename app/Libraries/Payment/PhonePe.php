<?php

namespace App\Libraries\Payment;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class PhonePe
{

    public function payment($payload = array())
    {

        if (empty($payload)) {
            return [
                'status' => 'failed',
                'message' => 'Payload not found.',
            ];
        }
        $data = array(
            'merchantId' => 'M2206ABK8DEW1',
            'merchantTransactionId' => $payload['payment_id'] ?? '',
            'merchantUserId' => 'M2206ABK8DEW1',
            'amount' => $payload['amount'] ?? 0,
            'redirectUrl' => url('api/phonepe-redirect'),
            'redirectMode' => 'POST',
            'callbackUrl' => url('api/phonepe-callback'),
            'mobileNumber' => $payload['phone_no'] ?? '',
            'paymentInstrument' => array(
                'type' => 'PAY_PAGE',
            ),
        );

        // Encode the data array to JSON and then base64 encode it
        $encode = base64_encode(json_encode($data));
        // $saltKey = '099eb0cd-02cf-4e2a-8aca-3e6c6aff0399';
        $saltKey = '367c4c6d-ce3f-45ab-aded-0828946403fb';
        $saltIndex = 1;
        $string = $encode . '/pg/v1/pay' . $saltKey;
        $sha256 = hash('sha256', $string);
        $finalXHeader = $sha256 . '###' . $saltIndex;
        // $url = "https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/pay";
        $url = "https://api.phonepe.com/apis/hermes/pg/v1/pay";

        // Initialize cURL
        $curl = curl_init();
        // Set cURL options
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode(['request' => $encode]),
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "X-VERIFY: " . $finalXHeader
            ),
        ));
        $response = curl_exec($curl);
        // Close cURL session
        curl_close($curl);
        $rData = json_decode($response);

        Log::info('PhonePe Payment Response', [$rData]);
        if (isset($rData->data->instrumentResponse->redirectInfo->url) || $rData->success) {
            return [
                'status' => 'success',
                'payment_status' => $rData->code ?? '',
                'message' => $rData->message ?? '',
                'trans_id' => $rData->data->merchantTransactionId ?? '',
                'url' => $rData->data->instrumentResponse->redirectInfo->url ?? '',
                'has_code' => $finalXHeader,
                'api' => $rData,
            ];
        } else {
            return [
                'status' => 'failed',
                'message' => 'Error occurred in PhonePe API.',
                'api' => $rData,
            ];
        }
    }

    public function getStatus($input = array())
    {

        if (empty($input)) {
            return [
                'status' => 'failed',
                'message' => 'Payload not found.',
            ];
        }
        Log::info('PhonePe Payment Get status request', [$input]);
        $saltKey = '367c4c6d-ce3f-45ab-aded-0828946403fb';
        $saltIndex = 1;

        $finalXHeader = hash('sha256', '/pg/v1/status/' . $input['merchantId'] . '/' . $input['transactionId'] . $saltKey) . '###' . $saltIndex;
        // echo $finalXHeader;
        // echo "//";
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.phonepe.com/apis/hermes/pg/v1/status/' . $input['merchantId'] . '/' . $input['transactionId'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "accept: application/json",
                "X-VERIFY: " . $finalXHeader,
                "X-MERCHANT-ID: " . $input['transactionId']
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $res = json_decode($response);
        pr($res);
        Log::info('PhonePe Payment Get status Response', [$res]);
        if (!empty($res) && $res->success) {
            return [
                'status' => 'success',
                'payment_status' => $res->code ?? '',
                'message' => $res->message ?? '',
                'api' => $res,
            ];
        } else {
            return [
                'status' => 'failed',
                'message' => 'Error occurred in PhonePe API Get Status.',
                'api' => $res,
            ];
        }
    }
}
