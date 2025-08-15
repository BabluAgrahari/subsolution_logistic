<?php

namespace App\Libraries\Couriers;

use App\Models\Shipment;
use App\Models\Order;
use App\Models\User;
use App\Models\Api\SubExpress;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Outlet;
use Illuminate\Http\Request;

class DelhiveryB2C
{
    public $base_url;
    function __construct()
    {
        $this->base_url = env('Delhivery_URL');
    }

    public function token()
    {
        return ['status' => true, 'token' => '7d2409d1d3bb3d206066c094c8beed166bf5c28e'];
    }

    private function getToken($api_type = false)
    {
        // return ['status' => true, 'token' => '7d2409d1d3bb3d206066c094c8beed166bf5c28e'];
        $apiToken = [
            'delhivery_10kg_surface' => 'd8625a57ebf4d39a4f73d8bc1f301401d55edfbb',
            'delhivery_10kg_express' => 'd8625a57ebf4d39a4f73d8bc1f301401d55edfbb',
            'delhivery_5kg_express'  => 'c4a7c3bd3c3ae1f057e7fac322a6bff9dd503ce7',
            'delhivery_5kg_surface'  => 'c4a7c3bd3c3ae1f057e7fac322a6bff9dd503ce7',
            'delhivery_without_oda'  => 'f975fc3e65046694e81c2c0c404e95703a7f415d'
        ];

        $token = !empty($apiToken[$api_type]) ? $apiToken[$api_type] : '7d2409d1d3bb3d206066c094c8beed166bf5c28e';
        // Log::info('New Token', [$token]);
        return ['status' => true, 'token' => $token];
    }

    public function shipOrder($order_id, $type)
    {
        // $token = $this->token();
        $token = $this->getToken($type);
        $payload = $this->orderPayload($order_id, $type);
        if (!$payload)
            return false;
        Log::info('Delhivery B2C api Request', [$payload]);
        $payload = json_encode((object)$payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://track.delhivery.com/api/cmu/create.json',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'format=json&data=' . $payload,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Token ' . $token['token'],
                'Content-Type: application/json',
                'Cookie: sessionid=ze4ncds5tobeyynmbb1u0l6ccbpsmggx; sessionid=ze4ncds5tobeyynmbb1u0l6ccbpsmggx; sessionid=3fj1t61e791052nqy84apjct7yacs0wl'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $reponse_data = json_decode($response, true);

        Log::info('Delhivery B2C Api Response', [$reponse_data]);
        if (!empty($reponse_data['success'])) {
            return [
                'courier' => $type,
                'courier_status'  => !empty($reponse_data['packages'][0]['waybill']) ? "success" : "processing",
                'message' => 'Shipment pushed to Delhivery ' . ucFirst($type),
                'api'     => $reponse_data,
                'waybill'  => $reponse_data['packages'][0]['waybill'] ?? '',
            ];
        } else {
            $message = !empty($reponse_data['rmk']) ? $reponse_data['rmk'] : 'Something went worng from Delivery Api.';
            return [
                'courier' => $type,
                'courier_status'  => 'failed',
                'message' =>  $message,
                'api'     =>  $reponse_data,
            ];
            // return $reponse_data;
        }
    }

    private function orderPayload($order_id, $shipmentType)
    {
        $b2c = Shipment::with(['Pickup', 'Rto'])->find($order_id);
        if (empty($b2c))
            return false;

        $payment_mode = $b2c->shipment_type == 'reverse' ? 'pickup' : $b2c->payment_mode;

        $shipment = [];
        if (!empty($b2c->dimensions)) {
            foreach ($b2c->dimensions as $box) {

                $type = $box['type'] ?? '';
                $length = $type == 'inch' ? ((int)$box['length'] * 2.5) : (int)$box['length'];
                $height = $type == 'inch' ? ((int)$box['height'] * 2.5) : (int) $box['height'];
                $width = $type == 'inch' ? ((int)$box['width'] * 2.5) : (int)$box['width'];

                $actual_weight = ($b2c->parcel_weight * 1000);
                $weight = $actual_weight;
                if ($actual_weight > 250) {
                    $minus_weight = 250;
                    $weight = $actual_weight - $minus_weight;
                }

                $s_type = '';
                if (in_array($shipmentType, config('global.express'))) {
                    $s_type = 'express';
                } elseif (in_array($shipmentType, config('global.surface'))) {
                    $s_type = 'surface';
                }

                // $invoice_no = $b2c->invoices[0]['invoice_no'] ?? 0;
                $shipment[] = [
                    "country" => "India",
                    "city" => $this->rmvSpecialChar($b2c->delivery['city'] ?? ''),
                    "seller_add" => "",
                    "cod_amount" => $b2c->cod_amount ?? 0,
                    "seller_inv_date" => "",
                    "seller_name" => $this->rmvSpecialChar($b2c->Pickup->warehouse_location ?? ''),
                    "pin" =>  $b2c->delivery['pincode'] ?? '',
                    "seller_inv" => "",
                    "state" => $this->rmvSpecialChar($b2c->delivery['state'] ?? ''),
                    "order" => $b2c->ref_no ?? '',
                    "add" => $this->rmvSpecialChar($b2c->delivery['address'] ?? ''),
                    "phone" => $b2c->delivery['phone'] ?? '',
                    "name" => $this->rmvSpecialChar($b2c->delivery['name'] ?? ''),
                    "total_amount" => $b2c->invoices[0]['invoice_amount'] ?? 0,
                    "payment_mode" => $payment_mode,
                    "seller_cst" => "",
                    "seller_tin" => "",
                    "return_add" => !empty($b2c->Rto->address_1) ? $this->rmvSpecialChar($b2c->Rto->address_1) : $this->rmvSpecialChar($b2c->Pickup->address_1),
                    "return_name" => !empty($b2c->Rto->name) ? $this->rmvSpecialChar($b2c->Rto->name) : $this->rmvSpecialChar($b2c->Pickup->name),
                    "return_phone" => !empty($b2c->Rto->phone) ? $b2c->Rto->phone : $b2c->Pickup->phone,
                    "return_country" => "India",
                    "return_city" => !empty($b2c->Rto->city) ? $this->rmvSpecialChar($b2c->Rto->city) : $this->rmvSpecialChar($b2c->Pickup->city),
                    "return_state" => !empty($b2c->Rto->state) ? $this->rmvSpecialChar($b2c->Rto->state) : $this->rmvSpecialChar($b2c->Pickup->state),
                    "return_pin" => !empty($b2c->Rto->pincode) ? $b2c->Rto->pincode : $b2c->Pickup->pincode,
                    "shipping_mode" => $s_type,
                    "weight" => (int)$weight,
                    "products_desc" => $this->rmvSpecialChar($b2c->product_description),
                    "shipment_length" => $length,
                    "shipment_width" => $height,
                    "shipment_height" => $width,
                    "quantity" => $box['box'] ?? 1
                ];
            }
        }
        $paylaod = [
            "shipments" => $shipment,
            "pickup_location" => [
                "name" => !empty($b2c->Pickup->b2c) ? $b2c->Pickup->b2c : $this->rmvSpecialChar($b2c->Pickup->warehouse_location),
                "city" => $this->rmvSpecialChar($b2c->Pickup->city),
                "pin" => $b2c->Pickup->pincode,
                "country" => "india",
                "phone" => $b2c->Pickup->phone,
                "add" => $this->rmvSpecialChar($b2c->Pickup->address_1)
            ]
        ];
        return $paylaod;
    }

    private function rmvSpecialChar($string)
    {
        $special_characters = ['&', '\\', '%', '#', ';'];
        // Remove the special characters from the string
        return str_replace($special_characters, '', $string);
    }

    public function getResponseByJobId($job_id, $api_type = false)
    {
        // $token = $this->token();
        $token = $this->getToken($api_type);
        $curl = curl_init();
        $url = 'https://btob.api.delhivery.com/v3/manifest?job_id=' . $job_id;
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token['token']
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $res = json_decode($response, true);

        if (!empty($res['status']['success']) && $res['status']['success'] == 1) {
            return [
                'status' => 'success',
                'courier_status' => ($res['status']['type'] == 'Complete') ? 'success' : 'processing',
                'awb'            => $res['status']['value']['doc_waybill'] ?? '',
                'lrn'            => $res['status']['value']['lrnum'] ?? '',
                'awbm'           => $res['status']['value']['waybills'] ?? '',
                'message' => '',
                'master_waybill' => $res['status']['value']['master_waybill'] ?? '',
                'response'       => $res,
            ];
        } else {
            return [
                'status' => 'failed',
                'message'    => 'Not get any response from delhivery.',
                'response'       => $res,
            ];
        }
    }


    public function createWarehouse($data, $api_type = false)
    {
        // $token = $this->token();
        $token = $this->getToken($api_type);

        if ($token['token'] == false) {
            return false;
        }
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://track.delhivery.com/api/backend/clientwarehouse/create/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode((object)$data),
            CURLOPT_HTTPHEADER => array(
                'Authorization: Token ' . $token['token'],
                'Accept: application/json',
                'Content-Type: application/json',
                'Cookie: sessionid=l7lw4gkik6essfl9734gkt8ltxcgy05a'
            ),
        ));
        $response = curl_exec($curl);
        $res = (object)json_decode($response, true);

        if (!empty($res->success) && $res->success == 'success') {
            return ['status' => 'success', 'message' => 'Warehouse created Successfully', 'response' => $res];
        } elseif (!empty($res) && empty($res->success)) {
            $messageVal = $res->message ?? '';

            $resVal = (object)$res;
            if (empty($res->message) && !empty($resVal->error[0])) {
                $messageVal = $res->error[0];
            }
            return ['status' => 'failed', 'message' => $messageVal ?? '', 'response' => $res];
        } else {
            return ['status' => 'failed', 'message' => 'Warehouse not created!', 'response' => array()];
        }
        // return (json_decode($response, true));
    }
    public function editWarehouse($data, $api_type = false)
    {
        // $token = $this->token();
        $token = $this->getToken($api_type);
        if ($token['token'] == false)
            return false;

        $curl = curl_init();

        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => 'https://track.delhivery.com/api/backend/clientwarehouse/edit/',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode((object) $data),
                CURLOPT_HTTPHEADER => array(
                    'Authorization: Token ' . $token['token'],
                    'Accept: application/json',
                    'Content-Type: application/json',
                    'Cookie: sessionid=l7lw4gkik6essfl9734gkt8ltxcgy05a'
                ),
            )
        );

        $response = curl_exec($curl);

        curl_close($curl);
        $response = curl_exec($curl);
        $res = (object)json_decode($response, true);
        if (!empty($res) && $res->success == 'success') {
            return ['status' => 'success', 'message' => 'Warehouse updated Successfully', 'response' => $res];
        } elseif (!empty($res) && empty($res->success)) {
            return ['status' => 'failed', 'message' => $res->message ?? '', 'response' => $res];
        } else {
            return ['status' => 'failed', 'message' => 'Warehouse not Updated!', 'response' => array()];
        }
    }

    public function getCharges($request, $api_type = false)
    {
        // $token = $this->token();
        $token = $this->getToken($api_type);

        if ($token['token'] == false) {
            return false;
        }
        $token = $token['token'] ?? false;

        $md = $request['api_type'] == 'delhivery_express' ? 'E' : 'S';
        $ss = $request['mode'] == 'reverse' ? 'RTO' : 'DTO';
        $d_pin = $request['d_pin'] ?? '';
        $o_pin = $request['o_pin'] ?? '';
        $cgm = !empty($request['weight']) ? $request['weight'] * 1000 : 0;

        $persantage = $request['persantage'] ?? 0;
        $curl = curl_init();
        // echo "https://track.delhivery.com/api/kinko/v1/invoice/charges/.json?md=$md&ss=$ss&d_pin=$d_pin&o_pin=$o_pin&cgm=$cgm";
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://track.delhivery.com/api/kinko/v1/invoice/charges/.json?md=$md&ss=$ss&d_pin=$d_pin&o_pin=$o_pin&cgm=$cgm",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Token ' . $token
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $res = (array)json_decode($response);
        // echo "<pre>";
        // print_r($res);
        if (!empty($res[0]->total_amount)) {
            $amount = $res[0]->total_amount;
            $per_amount = getPerValue($persantage, $amount);
            return $amount + $per_amount;
        }
        return 0;
    }

    public function trackShipment($awb, $api_type = false)
    {
        // $token = $this->token();
        $token = $this->getToken($api_type);

        if ($token['token'] == false) {
            return false;
        }
        $token = $token['token'] ?? false;
        $curl = curl_init();
        Log::info('trackurl', ["https://track.delhivery.com/api/v1/packages/json?waybill=$awb&token=$token"]);
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://track.delhivery.com/api/v1/packages/json?waybill=$awb&token=$token",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $res = json_decode($response, true);

        if (!empty($res['ShipmentData'][0]['Shipment']['Status'])) {

            $statusCode = $res['ShipmentData'][0]['Shipment']['Status']['StatusCode'] ?? '';

            $status =  $res['ShipmentData'][0]['Shipment']['Status']['Status'] ?? false;
            if (in_array($statusCode, config('global.b2cNdrStatus')))
                $status = 'ndr';
            return [
                'status' => $status,
                'exp_del_date' => !empty($res['ShipmentData'][0]['Shipment']['DeliveryDate']) ? $res['ShipmentData'][0]['Shipment']['DeliveryDate'] : (!empty($res['ShipmentData'][0]['Shipment']['ExpectedDeliveryDate']) ? $res['ShipmentData'][0]['Shipment']['ExpectedDeliveryDate'] : ''),
                'message' => $res['ShipmentData'][0]['Shipment']['Status']['Instructions'] ?? 'Not get any response.',
                'api_res' => $res,
            ];
        }
        return ['status' => false, 'message' => 'Not found any track response.'];
    }

    // public function trackHistory($awb,$api_type=false)
    // {
    //     // $token = $this->token();
    //     $token = $this->getToken($api_type);

    //     $curl = curl_init();

    //     curl_setopt_array($curl, array(
    //         CURLOPT_URL => 'https://track.delhivery.com/api/v1/packages/json/?waybill='  . $awb,
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_ENCODING => '',
    //         CURLOPT_MAXREDIRS => 10,
    //         CURLOPT_TIMEOUT => 0,
    //         CURLOPT_FOLLOWLOCATION => true,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => 'GET',
    //         CURLOPT_HTTPHEADER => array(
    //             'Authorization: Bearer ' . $token['token'],
    //             'Accept: application/json',
    //         ),
    //     ));

    //     $response = curl_exec($curl);

    //     curl_close($curl);
    //     return $response;
    // }

    public function cancelShipment($awb, $api_type = false)
    {
        // $token = $this->token();
        $token = $this->getToken($api_type);

        $curl = curl_init();

        $payload = [
            "waybill" => trim($awb),
            "cancellation" => "true"
        ];
        Log::info('B2C Shipment cancelled api Request', [$payload]);
        $payload = json_encode($payload);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://track.delhivery.com/api/p/edit',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Token ' . $token['token'],
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $xml  = simplexml_load_string($response);
        $json = json_encode($xml);
        $res  = json_decode($json);
        // pr($res);]
        Log::info('B2C Shipment cancelled api Response', [$res]);
        if (!empty($res) && ($res->status == 'Failure' || $res->status == 'False')) {
            return [
                'status'   => 'failed',
                'message'  => $res->error,
                'response' => $res
            ];
        } elseif (!empty($res) && $res->status) {
            return [
                'status'   => 'success',
                'order_id' => $res->order_id ?? '',
                'message'  => $res->remark ?? 'Shipment Cancelled Successfully.',
                'response' => $res
            ];
        } else {
            return [
                'status'   => 'failed',
                'message'  => 'Shipment not cancelled, Someissue occured in delivery cancelled api.',
                'response' => []
            ];
        }
    }


    public function getEWaybill($api_type = false)
    {
        // $token = $this->token();
        $token = $this->getToken($api_type);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://track.delhivery.com/waybill/api/bulk/json/?cl=client_name&count=1',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token['token'],
                'Accept: application/json',
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;
        pr($this->trackHistory('25095210032966'));
    }


    public function NDRAction($request, $api_type = false)
    {
        // $token = $this->token();
        $token = $this->getToken($api_type);

        $request = (object)$request;

        $payload = ['data' => [[
            'waybill' => $request->awb,
            'act' => $request->action,
        ]]];
        $ndrRequest = [];
        if ($request->action == 'DEFER_DLV') {
            $actionMsg = 'Delivery Date Updated';
            $payload['action'] = ['deferred_date' => $request->deferred_date];
            $ndrRequest = ['action' => $actionMsg, 'date' => $request->deferred_date];
        } elseif ($request->action == 'EDIT_DETAILS') {
            $actionMsg = 'Details Updated';
            $payload['action'] = [
                'name' => $request->name,
                'phone' => $request->phone,
                'add' => $request->address
            ];
            $ndrRequest = [
                'action' => $actionMsg,
                'name' => $request->name,
                'phone' => $request->phone,
                'add' => $request->address
            ];
        } elseif ($request->action == 'RE-ATTEMPT') {
            $actionMsg = 'RE-ATTEMPT';
            $ndrRequest = [
                'action' => $actionMsg
            ];
        }

        $payload = json_encode($payload);
        $curl = curl_init();

        // return [
        //     'status' => 'success',
        //     'ndr_request' =>['action'=>''],// $ndrRequest,
        //     'request_id' => '',//'UPL2740789411462255086',
        //     'message' => 'Request submitted successfully!'
        // ];

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://track.delhivery.com/api/p/update',
            // CURLOPT_URL => 'https://staging-express.delhivery.com/api/p/update',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'Authorization: Token ' . $token['token'],
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $res = json_decode($response);

        if (!empty($res) && !empty($res->request_id)) {
            return [
                'status' => 'success',
                'ndr_request' => $ndrRequest,
                'request_id' => $res->request_id ?? '',
                'message' => $res->message ?? ''
            ];
        } elseif (!empty($res) && empty($res->request_id)) {
            return [
                'status' => 'failed',
                'message' => $res->message ?? ''
            ];
        } else {
            return [
                'status' => 'failed',
                'message' => 'Something went wrong in Delhivery Side.'
            ];
        }
    }

    function getDistance($from, $to, $unit = 'km')
    {
        // echo $from;
        // echo '/';
        // echo $to;
        Log::info('Distance Api Request', ['from' => $from, 'to' => $to, 'unit' => $unit]);
        $curl = curl_init();
        $apiKey = 'AIzaSyBS7N6bugP8MssTKboANjmwS0XiRbPBxXo';
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://maps.googleapis.com/maps/api/distancematrix/json?units=" . $unit . "&origins=" . $from . "&destinations=" . $to . "&key=" . $apiKey . "",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "cache-control: no-cache",
                "postman-token: fb4c7470-70d5-372b-9561-771d1f8bd73f"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $res = json_decode($response);
        Log::info('Distance Api Response', [$res]);
        // pr($res);
        if (!empty($res)) {
            $distance = !empty($res->rows[0]->elements[0]->distance->text) ? str_replace('km', '', $res->rows[0]->elements[0]->distance->text) : 0;
            $distance = str_replace(',', '', $distance);
            return [
                'status' => 'success',
                'distance' => $distance
            ];
        } else {
            return [
                'status' => 'failed',
                'message' => 'Error in getting Distance' . $err
            ];
        }
    }
}
