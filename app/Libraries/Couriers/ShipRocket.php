<?php

namespace App\Libraries\Couriers;

use App\Models\B2COrder;
use App\Models\Order;
use App\Models\User;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShipRocket
{
    public $base_url;
    function __construct()
    {
        $this->base_url = env('SHIPROCKET_URL');
    }

    private function getToken()
    {

        $email = 'sales@subsolution.in'; // env('SHIPROCKET_EMAIL');
        $password = 'Trick@2023'; //env('SHIPROCKET_PASSWORD');
        $payload = ['email' => $email, 'password' => $password];
        // Log::info('Shiprocket Login Api Request ', [$payload]);
        $payload = json_encode($payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://apiv2.shiprocket.in/v1/external/auth/login',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        $res = json_decode($response);

        $response = (object) $res;
        Log::info('Shiprocket Login Api Response ', [$response]);
        if (!empty($response->token)) {
            return $response->token;
        }
        return false;
    }

    public function shipOrder($order_id)
    {
        $token = $this->getToken();
        $payload = $this->orderPayload($order_id);
        if (!$payload)
            return false;

        Log::info('ShipRocket api Request', [$payload]);
        $payload = json_encode($payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://apiv2.shiprocket.in/v1/external/orders/create/adhoc',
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
                'Authorization: Bearer ' . $token
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $curl_errno = curl_errno($curl);

        $response = json_decode($response);
        Log::info('Shiprocket Api Response', [$response]);
        if (!empty($response->status_code) && $response->status_code == 1) {
            return [
                'courier' => 'ShipRocket',
                'shipment_id' => $response->shipment_id ?? '',
                'order_id' => $response->order_id ?? '',
                'awb' => $response->awb_code ?? '',
                'status' => strtolower($response->status),
                'message' => 'Order Push to courier panel.',
                'api' => $response
            ];
        } else if (!empty($response->status_code) && $response->status_code == 422) {
            $msg = '';
            foreach ($response->errors as $error) {
                foreach ($error as $err) {
                    $msg .= $err . ', ';
                }
            }
            return [
                'courier' => 'ShipRocket',
                'status' => 'fail',
                'message' => $msg,
                'api' => $response
            ];
        } else {
            return [
                'courier' => 'ShipRocket',
                'status' => 'fail',
                'message' => 'Something went wrong in Api.',
                'api' => $response
            ];
        }
    }

    private function orderPayload($order_id)
    {
        $order = B2COrder::where('courier', 'ShipRocket')->find($order_id);
        if (empty($order))
            return false;

        foreach ($order->products as $key => $product) {
            $product = (object) $product;
            $order_items[] = [
                "name" => $product->name ?? "",
                "sku" => $product->sku ?? "o1$key",
                "units" => "1",
                "selling_price" => $product->mrp ?? 0,
                "discount" => 0,
                "tax" => $product->tax ?? 0,
                "hsn" => ""
            ];
        }

        $payload = [
            "order_id" => $order->order_id,
            //$order->order_number,
            "order_date" => date('Y-m-d', $order->created),
            //"12/11/2023",
            "pickup_location" => "subsolol",
            "channel_id" => "fabpiks",
            "comment" => "this is test order",
            "reseller_name" => "fabpiks",
            "company_name" => "fabpiks",

            "billing_customer_name" => $order->buyer_name ?? '',
            "billing_last_name" => '',
            "billing_address" => $order->billing_address['address_1'] ?? '',
            "billing_address_2" => $order->billing_address['address_2'] ?? '',
            "billing_isd_code" => "",
            "billing_city" => $order->billing_address['city'] ?? '',
            "billing_pincode" => $order->billing_address['pincode'] ?? '',
            "billing_state" => $order->billing_address['state'] ?? '',
            "billing_country" => "India",
            "billing_email" => "",
            "billing_phone" => $order->phone ?? '',
            "billing_alternate_phone" => $order->phone_alt ?? '',

            "shipping_is_billing" => true,
            "shipping_customer_name" => $order->buyer_name ?? '',
            "shipping_last_name" => '',
            "shipping_address" => $order->shipping_address['address_1'] ?? '',
            "shipping_address_2" => $order->shipping_address['address_2'] ?? '',
            "shipping_city" => $order->shipping_address['city'] ?? '',
            "shipping_pincode" => $order->shipping_address['pincode'] ?? '',
            "shipping_country" => "India",
            "shipping_state" => $order->shipping_address['state'] ?? '',
            "shipping_email" => "",
            "shipping_phone" => $order->phone ?? '',
            "order_items" => $order_items,
            "payment_method" => strtolower($order->payment_type) == 'cod' ? 'COD' : 'Prepaid',
            "shipping_charges" => 0,
            "giftwrap_charges" => 0,
            "transaction_charges" => 0,
            "total_discount" => 0,
            "sub_total" => $order->total_amount ?? 0,
            "length" => "10",
            "breadth" => "10",
            "height" => "10",
            "weight" => $order->total_weight,
            "ewaybill_no" => "",
            "customer_gstin" => "",
            "invoice_number" => $order->order_id,
            "order_type" => "NON ESSENTIALS", //$order_type
        ];

        return $payload;
    }

    public function cancel($order_id = false)
    {
        if (!$order_id)
            return false;

        $token = $this->getToken();
        $payload = [
            "ids" => array($order_id)
        ];
        Log::info('Shiprocket Api order Cancellation Request', [$payload]);
        $payload = json_encode($payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->base_url . 'orders/cancel',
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
                'Authorization: Bearer ' . $token
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $response = json_decode($response);
        Log::info('Shiprocket Api order Cancellation Response', [$response]);

        if ($response->status_code == 200) {
            return [
                'status' => 'cancelled',
                'message' => 'Order Cancelled successfully.',
            ];
        } else {
            return [
                'status' => 'fail',
                'message' => 'Something went wrong in Api.',
            ];
        }
    }

    public function webhook($request = array())
    {
        if (empty($request))
            return false;
        $request = (object)$request;

        Log::info('ShipRocket, Webhook response', [$request]);
        $order_id = $request->order_id;
        $s_order_id = $request->sr_order_id;
        $status = $this->status(strtolower($request->current_status));

        $order = Order::where('order_id', (int)$order_id)->where('response.order_id', (int)$s_order_id)->first();
        if (empty($order)) {
            Log::info('ShipRocket, Order not found', [$order_id]);
            return false;
        }
        $order->courier_status = $status;
        $order->status = $status;
        $order->awb = $request->awb;
        if ($status == 'delivered')
            $order->order_status = $status;

        $order->webhook = $request;
        if ($order->save()) {
            Log::info('Status updated successfully.');
            // Log::info('ShipRocket webhook response', [$request]);
            return true;
        }
        Log::info('Status not updated.');
        Log::info('ShipRocket webhook response', [$request]);
        return false;
    }


    private function status($status_val)
    {

        switch ($status_val) {
            case 'new':
                $status = 'new';
                break;
            case 'ready to ship':
                $status = 'ready to ship';
                break;
            case 'pickups':
                $status = 'pickups';
                break;
            case 'in transit':
                $status = 'in transit';
                break;
            case 'delivered':
                $status = 'delivered';
                break;
            case 'rto':
                $status = 'rto';
                break;
            default:
                $status = $status_val;
                break;
        }

        return $status;
    }
}
