<?php

namespace App\Libraries\Couriers;

use App\Models\Shipment;
use App\Models\Order;
use App\Models\User;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SubExpress
{
    public $base_url;
    function __construct()
    {
        $this->base_url = env('SubExpress_URL');
    }

    public function shipOrder($order_id)
    {
        $payload = $this->orderPayload($order_id);
        if (!$payload)
            return false;

        Log::info('SubExpress api Request', [$payload]);
        $payload = json_encode($payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://ship.subsolution.in/api/self-shipment',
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
        curl_close($curl);

        $error_msg = curl_error($curl);
        $response = json_decode($response);
        Log::info('SubExpress API Response', [$response]);
        if ($response->status == 'success') {
            return [
                'courier' => 'sub_express',
                '_id'     => $response->_id,
                'courier_status' => 'pending',
                'message' => $response->msg,
                'api' => $response
            ];
        } elseif ($response->status == 'failed') {
            return [
                'courier' => 'sub_express',
                'courier_status' => 'failed',
                'message' => $response->msg,
                'api' => $response
            ];
        } else {
            return [
                'courier' => 'sub_express',
                'courier_status' => 'failed',
                'message' => 'Something went wrong in SubExpress Api',
                'api' => $response
            ];
        }
    }

    private function orderPayload($order_id)
    {
        $order =Shipment::with(['Pickup'])->find($order_id);
        if (empty($order))
            return false;


        $dimensions_arr = [];
        if (!empty($order->dimensions)) {
            foreach ($order->dimensions as $dimension) {
                $type = $order->dimensions[0]['type'];

                $length = $type == 'inch' ? ((int)$dimension['length'] * 2.5) : (int)$dimension['length'];
                $height = $type == 'inch' ? ((int)$dimension['height'] * 2.5) : (int) $dimension['height'];
                $width = $type == 'inch' ? ((int)$dimension['width'] * 2.5) : (int)$dimension['width'];
                $counts =  (int)$dimension['box'];
                array_push(
                    $dimensions_arr,
                    array(
                        "box" => $counts, //$dimension['box'],
                        //"weight" => $dimension['weight'],
                        "height" => $height, // $length;//$dimension['length'],
                        "width" => $width, //$dimension['width']
                        "length" => $length, //$dimension['width']
                    )
                );
            }
        }

        $payload = (object) [
            "b2b_shipment_id" => $order->_id,
            "ref_no" => $order->ref_no,
            // 'courier'=>'sb_express'
            "mod" => "Air",
            "pickup_address_id" => $order->pickup_address_id,
            "retailer_id" => $order->retailer_id,
            "outlet_id" => $order->outlet_id,
            "delivery" => [
                "name" => $order->delivery['name'],
                "phone_no" => $order->delivery['phone'],
                "address" => $order->delivery['address'],
                "state" => $order->delivery['state'],
                "pincode" => $order->delivery['pincode'],
                "district" => $order->delivery['city'],
                "area" => $order->delivery['area'],
                "zone_id" => $order->delivery['zone_id'],
            ],
            "pickup_address" => [
                "name" => $order->pickup->name,
                "email" => $order->pickup->email,
                "phone_no" => $order->pickup->phone,
                "address_1" => $order->pickup->address_1,
                "address_2" => $order->pickup->address_2,
                "state" => $order->pickup->state,
                "pincode" => $order->pickup->pincode,
                "country" => $order->pickup->country,
                "area" => $order->pickup->area,
                "zone_id" => $order->pickup->zone_id,
            ],
            "dimession" => $dimensions_arr, /*[
                [
                    "box_no" => $dimension->box,
                    "weight" => $dimension->box_weight,
                    "height" => $dimension->length,
                    "width" => $dimension->width
                ]
            ]*/
            "parcel_value" => $order->parcel_value,
            "parcel_weight" => $order->parcel_weight,
            "product_description" => $order->box_remarks,
            "status" => $order->status,
            "invoice" => $order->invoices,
            "risk_type" => $order->risk_type,
            "payment_mode" =>     $order->cod,
            "cod_amount" => $order->cod_amount
        ];
        return  $payload;
    }
}
