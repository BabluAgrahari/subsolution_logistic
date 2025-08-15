<?php

namespace App\Libraries\Payment;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Outlet;
use App\Models\Shipment;
use App\Models\PgIntegration;
use Illuminate\Support\Facades\Auth;

class PayWebsiteDuniya
{
    protected $client_id = '';
    protected $secret_key = '';
    protected $encryption_key = '';

    public function __construct()
    {
        if (!empty(Auth::user()->franchisee_id)) {
            $pg = PgIntegration::where('franchisee_user_id', Auth::user()->franchisee_id)->where('name', 'website_duniya')->first();
            if (!empty($pg->credentails)) {
                $this->client_id      = $pg->credentails['client_id'];
                $this->secret_key     = $pg->credentails['secret_key'];
                $this->encryption_key = $pg->credentails['encryption_key'];
            } else {
                $this->client_id      = 'C0E0A50E786707a5ce53c9ad5b4c333da3';
                $this->secret_key     = 'B9AACD08677E15A4D9A6D1E6C070A16B2C1EBE146707a5ce53c9ad5b4c333da3';
                $this->encryption_key = '2567138450e755e6707a5ce53c9ad5b4c333da3';
            }
        } else {
            $this->client_id      = 'C0E0A50E786707a5ce53c9ad5b4c333da3';
            $this->secret_key     = 'B9AACD08677E15A4D9A6D1E6C070A16B2C1EBE146707a5ce53c9ad5b4c333da3';
            $this->encryption_key = '2567138450e755e6707a5ce53c9ad5b4c333da3';
        }
    }

    public function payment($amount, $outlet_id, $type = null)
    {
        if ($type == 'paymentLink') {
            $payload = $this->payloadPaymentLink($amount, $outlet_id);
            $apiLink = 'https://pay.websiteduniya.com/PG/public/api/payment-link-generate';
        } else {
            $payload = $this->payload($amount, $outlet_id);
            // $apiLink = 'https://pay.websiteduniya.com/PG/public/api/payment';
            $apiLink = 'https://pg.websiteduniya.com/api/payment';
        }
        $requestData = ['payload' => $payload];
        $payload = json_encode($requestData);
        // Log::info('PayWebsiteDuniya Request Payload',[$payload]);
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $apiLink,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'clientId: ' . $this->client_id,
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $rData = json_decode($response);

        Log::info('PayWebsiteDuniya Payment Response', [$rData]);
        if (!empty($rData->status) && !empty($rData->record->payment_url)) {
            return [
                'status' => 'success',
                'payment_status' => $rData->record->status ?? '',
                'message' => $rData->msg ?? '',
                'trans_id' => $rData->record->txn_id ?? '',
                'url' => $rData->record->payment_url ?? '',
                'has_code' => $rData->record->id ?? '',
                'api' => $rData,
            ];
        } else {
            return [
                'status' => 'failed',
                'message' => 'Error occurred in PayWebsiteDuniya API.',
                'api' => $rData,
            ];
        }
    }

    private function payload($amount, $outlet_id)
    {
        $outlet = Outlet::find($outlet_id);
        // pr($outlet->toArray());
        $save = [
            'secret_key' => $this->secret_key,
            'order_id' => rand(111111111111, 999999999999),
            'amount' => $amount,
            'currency' => "INR",
            'redirect_url' => url('api/paywebsiteduniya-redirect'),
            'cancel_url' => url('api/paywebsiteduniya-redirect'),
            'billing' => [
                'billing_name' => $outlet->retailer_name,
                'billing_address' => $outlet->permanent_address,
                'billing_city' => $outlet->city,
                'billing_state' => $outlet->state,
                'billing_zip' => $outlet->pincode,
                'billing_country' => 'India',
                'billing_phone' => $outlet->mobile_no,
                'billing_email' => $outlet->email
            ],
            'shipping' => [
                'shipping_name' => $outlet->retailer_name,
                'shipping_address' =>  $outlet->permanent_address,
                'shipping_city' => $outlet->city,
                'shipping_state' =>  $outlet->state,
                'shipping_zip' => $outlet->pincode,
                'shipping_country' => 'India',
                'shipping_phone' =>  $outlet->mobile_no,
                'shipping_email' => $outlet->email
            ],
            'remarks' => 'Wallet Topup'
        ];
        // pr($save);
        $payload = json_encode($save);
        $data =  $this->encrypt($payload, $this->encryption_key);
        return $data;
    }


    private function payloadPaymentLink($amount, $shipment_id)
    {
        $shipment = Shipment::find($shipment_id);
        // pr($outlet->toArray());
        $save = [
            'secret_key' => $this->secret_key,
            'order_id' => rand(111111111111, 999999999999),
            'amount' => $amount,
            'currency' => "INR",
            'redirect_url' => url('api/cod-to-prepaid-response/paywebsiteduniya'),
            'cancel_url' => url('api/cod-to-prepaid-response/paywebsiteduniya'),
            'source_type' => 'payment_link',
            'source_id' => $shipment->_id,
            'billing' => [
                'billing_name' => $shipment->delivery['name'] ?? '',
                'billing_address' => $shipment->delivery['address'] ?? '',
                'billing_city' => $shipment->delivery['city'] ?? '',
                'billing_state' => $shipment->delivery['state'] ?? '',
                'billing_zip' => $shipment->delivery['pincode'] ?? '',
                'billing_country' => 'India',
                'billing_phone' => $shipment->delivery['phone'] ?? '',
                'billing_email' => $shipment->delivery['email'] ?? 'ship.subsolution@gmail.com'
            ],
            'shipping' => [
                'shipping_name' => $shipment->delivery['name'] ?? '',
                'shipping_address' => $shipment->delivery['address'] ?? '',
                'shipping_city' => $shipment->delivery['city'] ?? '',
                'shipping_state' => $shipment->delivery['state'] ?? '',
                'shipping_zip' => $shipment->delivery['pincode'] ?? '',
                'shipping_country' => 'India',
                'shipping_phone' => $shipment->delivery['phone'] ?? '',
                'shipping_email' => $shipment->delivery['email'] ?? 'ship.subsolution@gmail.com'
            ],
            'remarks' => 'Shipment Cod Payment'
        ];
        // pr($save);
        // Log::info('PayWebsiteDuniya Request Payload',[$save]);
        $payload = json_encode($save);
        $data =  $this->encrypt($payload, $this->encryption_key);
        return $data;
    }


    public function redirectResponse($text)
    {
        $response = $this->decrypt($text, $this->encryption_key);
        if (!empty($response))
            return json_decode($response);

        return false;
    }


    public function webhookResponse($text)
    {
        $response = $this->decrypt($text, $this->encryption_key);
        if (!empty($response))
            return json_decode($response);

        return false;
    }

    private function encrypt($plainText, $key)
    {
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
        $encryptedText = openssl_encrypt($plainText, 'aes-256-cbc', $key, 0, $iv);
        return rawurlencode(base64_encode($encryptedText . '::' . $iv));
    }

    // Function to decrypt the data
    private function decrypt($encryptedText, $key)
    {
        $encryptedText = rawurldecode($encryptedText);
        list($encryptedData, $iv) = explode('::', base64_decode($encryptedText), 2);
        return openssl_decrypt($encryptedData, 'aes-256-cbc', $key, 0, $iv);
    }
}
