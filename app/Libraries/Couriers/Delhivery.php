<?php

namespace App\Libraries\Couriers;

use App\Models\Shipment;
use App\Models\Order;
use App\Models\User;
use App\Models\Api\SubExpress as SubExpressModal;
use App\Models\Api\SubExpress;
use App\Models\ApiList;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Outlet;
use Illuminate\Http\Request;

class Delhivery
{
    public $base_url;
    public $courier_id;
    protected $username;
    protected $password;
    function __construct($courier_id = false)
    {
        $this->base_url = env('Delhivery_URL');

        $api = ApiList::whereNotNull('franchisee_id')->find($courier_id);
        if (!empty($courier_id) && !empty($api)) {
            $this->username = $api->credentails['username'] ?? '';
            $this->password = $api->credentails['password'] ?? '';
        } else {
            $this->username = 'STA.API';
            $this->password = 'r4B81zFm$en9N123#@1';
        }
    }

    public function token($type = false)
    {
        $curl = curl_init();
        // if (!empty($type) && $type == 'delhiveryrw') {
        //     $data = json_encode((object)array(
        //         'username' => 'AKASHKARGOB2BC',
        //         'password' => 'Akashkargo@14777'
        //     ));
        // } else {
        //     $data = json_encode((object)array(
        //         'username' => 'STA.API',
        //         'password' => 'r4B81zFm$en9N123#@'
        //     ));
        // }

        $data = json_encode((object)array(
            'username' => $this->username,
            'password' => $this->password
        ));
        // Log::info('delhivery Credentails', [$data]);
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://btob.api.delhivery.com/ums/login/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

        $res = json_decode($response);
        $res = (object)$res;

        // Log::info('Token Generate Response', [$res]);
        if (!empty($res->status)) {
            return ['api' => $response, 'status' => false];
        }

        return ['status' => true, 'token' => $res->jwt ?? false];
    }

    //courier updated
    public function shipOrder($order_id)
    {
        $token = $this->token();
        // Log::info('Delhivery token', [$token]);
        $payload = $this->orderPayload($order_id);
        if (!$payload)
            return false;

        Log::info('Delhivery api Request', [$payload]);
        $payload = json_encode((object)$payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://btob.api.delhivery.com/v3/manifest',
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
                'Authorization: Bearer ' . $token['token']
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $reponse_data = json_decode($response, true);
        Log::info('New Delhivery Api Response', [$reponse_data]);
        if (isset($reponse_data['job_id'])) {
            return [
                'courier' => 'delhivery',
                'courier_status'  => 'processing',
                'message' => 'Shipment pushed to delhivery.',
                'api'     => $reponse_data,
                'job_id'  => $reponse_data['job_id']
            ];
        } else {

            $message = !empty($reponse_data['message']) ? $reponse_data['message'] : 'Something went worng from Delivery Api.';
            return [
                'courier' => 'delhivery',
                'courier_status'  => 'failed',
                'message' =>  $message,
                'api'     =>  $reponse_data,
            ];
            // return $reponse_data;
        }
    }

    //courier updated
    public function getResponseByJobId($job_id, $courier_id = false)
    {

        if (!empty($courier_id)) {
            $api = ApiList::whereNotNull('franchisee_id')->find($courier_id);
            if (!empty($courier_id) && !empty($api)) {
                $this->username = $api->credentails['username'] ?? '';
                $this->password = $api->credentails['password'] ?? '';
            } else {
                $this->username = 'STA.API';
                $this->password = 'r4B81zFm$en9N123#@';
            }
        }

        $token = $this->token();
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
        Log::info('B2B Get By Job ID Response', [$res]);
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
            $mssage = $res['message'] ?? 'Not get any response from delhivery.';
            return [
                'status'  => 'failed',
                'message' => $mssage,
                'response' => $res,
            ];
        }
    }

    private function orderPayload($order_id)
    {
        $order = Shipment::with(['Pickup', 'Rto'])->find($order_id);
        if (empty($order))
            return false;

        $box_weight = 0;
        $box = 0;
        $dimensions  = array();
        $suborders = array();
        $total_weights = 0;
        $identtt = date('Ymd', strtotime('now')) . rand(111111, 999999);
        $rov_insurance = $order->risk_type == 'carrier_risk' ? true : false;
        // $rov_insurance = true;
        if (!empty($order->dimensions)) {
            foreach ($order->dimensions as $piece => $dimension) {
                $type = $order->dimensions[0]['type'];

                $length = $type == 'inch' ? ((int)$dimension['length'] * 2.5) : (int)$dimension['length'];
                $height = $type == 'inch' ? ((int)$dimension['height'] * 2.5) : (int) $dimension['height'];
                $width = $type == 'inch' ? ((int)$dimension['width'] * 2.5) : (int)$dimension['width'];
                $counts =  (int)$dimension['box'];
                //$dimension = (object)$dimension;
                //$box += $dimension->box ?? 0;
                array_push($dimensions, array(
                    'length'  => $length,
                    'width' => $width,
                    'height' => $height,
                    'count' => $counts

                ));
                array_push(
                    $suborders,
                    array(
                        // 'ident' => $identtt,
                        'ident' =>  $order->invoices[0]['invoice_no'] ?? '',
                        'count' => $counts,
                        'description' =>  $this->rmvSpecialChar($order->box_remarks)
                    )
                );
                //  $total_weights = $total_weights + ($counts * $dimension['box_weight']) * 1000;
            }
        }

        $total_weights = (int)$order->parcel_weight;
        $invoices = array();
        if (!empty($order->invoices)) {
            foreach ($order->invoices as $invoice) {
                array_push(
                    $invoices,
                    array(
                        // 'ident' => $identtt,
                        'ident' =>  $invoice['invoice_no'] ?? '',
                        'n_value' => (int)$invoice['invoice_amount'],
                        'ewaybill' => $invoice['eway_bill_no'] ?? '' //eway_bill_no
                    )
                );
            }
        }

        $mode_amount = $order->cod == 'prepaid' || $order->payment_mode == 'prepaid' ? 0.0 : (int)$order->cod_amount;
        $order->cod =  $order->cod == 'prepaid' || $order->payment_mode == 'prepaid' ? 'Prepaid' : 'CoD';
        $user_id = $order->Pickup->retailer_id ?? Auth::user()->_id;

        $payload = [

            "ident" => '',
            "pickup_location"  => !empty($order->Pickup->b2b) ? $order->Pickup->b2b : $this->rmvSpecialChar($order->Pickup->warehouse_location),
            "seller_name" =>  $this->rmvSpecialChar($order->Pickup->warehouse_location ?? ''),
            "dropoff_location" =>  [
                "consignee" =>  $this->rmvSpecialChar($order->delivery['name']),
                "address" =>  $this->rmvSpecialChar($order->delivery['address']), //phone
                "city" =>   $this->rmvSpecialChar($order->delivery['city'] ?? ""),
                "region" =>   $this->rmvSpecialChar($order->delivery['area']),
                "zip" => $order->delivery['pincode'],
                "phone" => $order->delivery['phone']
            ],
            "return_address" =>  [
                "address" =>  !empty($order->Rto->address_1) ? $this->rmvSpecialChar($order->Rto->address_1) : $this->rmvSpecialChar($order->Pickup->address_1),
                "zip" => !empty($order->Rto->pincode) ? $order->Rto->pincode : $order->Pickup->pincode,
                "name" =>  !empty($order->Rto->name) ? $this->rmvSpecialChar($order->Rto->name) : $this->rmvSpecialChar($order->Pickup->name),
                "city" =>  !empty($order->Rto->city) ? $this->rmvSpecialChar($order->Rto->city) : $this->rmvSpecialChar($order->Pickup->city), // "gurgaon",
                "region" => !empty($order->Rto->area_name) ? $this->rmvSpecialChar($order->Rto->area_name) : $this->rmvSpecialChar($order->Pickup->area_name), //"haryana",
                "phone" =>  !empty($order->Rto->phone) ? (string)$order->Rto->phone : (string)$order->Pickup->phone //"8383838383"
            ],
            "d_mode" =>  $order->cod, //"Prepaid",
            "amount" =>  $mode_amount, //0.0,
            "rov_insurance" => $rov_insurance,
            "invoices" => $invoices,
            "weight" =>  $total_weights,
            "suborders" => $suborders,
            "dimensions" => $dimensions,
            "consignee_gst_tin" => "",
            "seller_gst_tin" => "",
            "cb" =>  [
                //"uri" => "https://webhook.site/a3eaefb8-c29f-42ab-b9d0-8d7981fd2cbf",
                "uri" => "https://ship.subsolution.in/api/webhook-one-delivery",
                "method" =>  "POST"
            ]
        ];

        //    pr($payload);
        return  $payload;
    }

    private function rmvSpecialChar($string)
    {
        $special_characters = ['&', '\\', '%', '#', ';'];
        // Remove the special characters from the string
        return str_replace($special_characters, '', $string);
    }

    public function track($awb, $api = 'api_1')
    {
        $curl = curl_init();

        // $awb = 500285803364;
        if ($api == 'api_1') {
            $url =  'http://trackoncourier.com:5455/CrmApi/t1/AWBTracking?AWBNo=' . $awb . '&AppKey=05FFAR6C1X8OO25ZAB6DA72ZFAD30DAA&userID=D21544&Password=Q89SS3sdCtpopVd';
        } else if ($api == 'api_2') {
            $url =  'http://trackoncourier.com:5455/CrmApi/t1/AWBTracking?AWBNo=' . $awb . '&AppKey=07FFDR6S1X8SO2HZABIDA72XFAD30DAA&userID=D21623&Password=QW9SSXsdAtpoWVX';
        }
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        Log::info('Trackon Api Response ' . $api, [$response]);
        $response = json_decode($response);

        return $response;
    }

    //courier updated
    public function createWarehouse($data)
    {
        Log::info('Delhivery api Create Request-Warehouse', [$data]);
        $token = $this->token();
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
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Bearer ' . $token['token']
            ),
        ));
        $response = curl_exec($curl);
        $res = (object)json_decode($response, true);
        Log::info('Delhivery api Create Response-Warehouse', [$res]);
        if (!empty($res) && $res->success == 'success') {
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

    //courier updated
    public function editWarehouse($data)
    {
        Log::info('Delhivery api Edit Request-Warehouse', [$data]);
        $token = $this->token();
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
                    'Authorization: Bearer ' . $token['token'],
                    'Accept: application/json',
                    'Content-Type: application/json'
                ),
            )
        );

        $response = curl_exec($curl);

        curl_close($curl);
        $response = curl_exec($curl);
        $res = (object)json_decode($response, true);
        Log::info('Delhivery api Edit Response-Warehouse', [$res]);
        if (!empty($res) && $res->success == 'success') {
            return ['status' => 'success', 'message' => 'Warehouse updated Successfully', 'response' => $res];
        } elseif (!empty($res) && empty($res->success)) {
            return ['status' => 'failed', 'message' => $res->message ?? '', 'response' => $res];
        } else {
            return ['status' => 'failed', 'message' => 'Warehouse not Updated!', 'response' => array()];
        }
    }

    //courier updated
    public function getWebhook(Request $request)
    {
        Log::info('Delhivery B2B Shipment Webhook Response', [$request->all()]);

        $request = (array)$request->all();
        if (empty($request['job_id'])) {
            Log::info('Job Id not Found');
            return response()->json(['success' => false]);
        }
        $job_id = $request['job_id'];
        $reason = $request['reason'] ?? '';
        $b2b = Shipment::where('job_id', $job_id)->first();
        $courier_id = $shipment->courier_id ?? '';
        if (empty($b2b)) {
            Log::info('Shipment not Found');
            return response()->json(['success' => false]);
        }

        $shipmentRes = $this->getResponseByJobId($job_id, $courier_id);
        $newResponse = [];
        if ($shipmentRes['status'] == 'success' && !empty($shipmentRes['response'])) {
            $newResponse = $shipmentRes['response'];
        } else {
            Log::info('Delhivery B2B shipment status by job Id', [$shipmentRes['message']]);
            $b2b->message = $reason;
            $b2b->save();
            return response()->json(['success' => false]);
        }

        $b2b->courier_status = $shipmentRes['courier_status'] ?? 'processing';
        $b2b->awb            = $shipmentRes['awb'] ?? '';
        $b2b->master_waybill = $shipmentRes['master_waybill'] ?? ''; //for getting master waybill
        $b2b->lrn            = $shipmentRes['lrn'] ?? '';
        $b2b->awbm           = $shipmentRes['awbm'] ?? '';
        $b2b->response       = $newResponse;
        $b2b->save();


        /*start update subexpress shipment*/
        if (!empty($b2b->sub_express_id)) {
            $subExpress = SubExpressModal::where('shipment_id', $b2b->_id)->where('_id', $b2b->sub_express_id)->first();
            $subExpress->courier_status = $shipmentRes['courier_status'] ?? 'processing';
            $subExpress->awb            = $shipmentRes['awb'] ?? '';
            $subExpress->master_waybill = $shipmentRes['master_waybill'] ?? ''; //for getting master waybill
            $subExpress->lrn            = $shipmentRes['lrn'] ?? '';
            $subExpress->awbm           = $shipmentRes['awbm'] ?? '';
            $subExpress->response       = $newResponse;
            $subExpress->save();
        }
        /*end update subexpress shipment*/


        return  response()->json(['success' => true]);
    }



    public function cancelShipment($awb)
    {
        $token = $this->token();
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://track.delhivery.com/api/p/edit',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
                    "waybill":' . trim($awb) . ',
                    "cancellation": "true"
                }',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token['token'],
                'Accept: application/json',
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        print_r($response);
        die;
        $xml  = simplexml_load_string($response);
        $json = json_encode($xml);
        $res  = json_decode($json);
        print_r($res);
        die;
        if (!empty($res) && $res->status == 'Failure') {
            return [
                'status'   => 'failed',
                'message'  => 'Shipment not Cancelled.',
                'response' => $res
            ];
        } elseif (!empty($res) && $res->status) {
            return [
                'status'   => 'success',
                'message'  => 'Shipment Cancelled Successfully.',
                'response' => $res
            ];
        }
    }


    //courier updated
    public function downloadPOD($lrn_no)
    {

        $token = $this->token();
        if (empty($token['token'])) {
            Log::info('Delhivery Api Response Token missing -POD');
            return false;
        }

        // echo $token['token'];
        // echo '/';
        // echo 'https://btob-api-dev.delhivery.com/v3/document/' . $lrn_no . '?doc_type=LM_POD';
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://btob.api.delhivery.com/v3/document/' . $lrn_no . '?doc_type=LM_POD',
            // CURLOPT_URL => 'https://track.delhivery.com/api/p/consignment/download/json/?waybill=' . $lrn_no,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token['token'] ?? ''
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $res = json_decode($response);

        if (!empty($res) && !empty($res->data)) {
            return [
                'status' => 'success',
                'message' => $res->message ?? "",
                'url' => $res->data[0] ?? '',
            ];
        } else {
            return [
                'status' => 'failed',
                'message' => $res->message ?? 'Not found POD',
            ];
        }
    }


    //courier updated
    public function B2b_pickup_request($request)
    {
        $token = $this->token();
        if ($token['token'] == false) {
            return [
                'courier' => 'delhivery',
                'status'  => 'failed',
                'message' =>  'Token Not Found',
                'api'     => array(),
            ];
        }

        $payload = $this->pickup_Payload($request);
        // echo time() . " ". date('(Y-m-d h:m:s',time());
        // pr($payload);

        if (!$payload)
            return false;


        Log::info('B2B Pickup api Request', [$payload]);
        $payload = json_encode((object)$payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://track.delhivery.com/fm/request/new/',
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
                'Authorization: Bearer ' . $token['token']
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $reponse_data = json_decode($response, true);
        Log::info('B2B Pickup api Response', [$reponse_data]);
        if (isset($reponse_data['pickup_location_name'])) {
            return [
                'courier' => 'delhivery',
                'status'  => 'success',
                'message' => '',
                'api'     => $reponse_data,
            ];
        } else if (!empty($reponse_data['status']) && $reponse_data['status'] == 'failed') {
            return [
                'courier' => 'delhivery',
                'status'  => 'failed',
                'message' => !empty($reponse_data['error']['message']) ? $reponse_data['error']['message'] : 'Someting went wrong from API Side',
                'api'     => $reponse_data,
            ];
        } else {
            $msg1 = !empty($reponse_data['message']['error']['message']) ? $reponse_data['message']['error']['message'] : '';
            $msg2 = !empty($reponse_data['pickup_location']) ? $reponse_data['pickup_location'] : '';
            return [
                'courier' => 'delhivery',
                'status'  => 'failed',
                'message' =>  $msg1 . ' ' . $msg2,
                'api'     => $reponse_data,
            ];
        }
    }


    private function pickup_Payload($request)
    {
        // $pick_up_time_arr = explode('-', $request->pickup_time);
        $payload = [
            "pickup_time"            => $request->pickup_time, //$pick_up_time_arr[0],
            "pickup_date"            => $request->pickup_date,
            "pickup_location"        => $request->pickup_location,
            "expected_package_count" => $request->expected_packages

        ];

        return  $payload;
    }


    //courier updated
    public function track_api($awb)
    {
        $token = $this->token();
        if ($token['token'] == false) {
            return false;
        }

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://btob.api.delhivery.com/v3/track/' . $awb,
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
        Log::info('Delhivery B2B1 Tracking Response', [$res]);
        if (!empty($res['request_id'])) {
            return [
                'status' => $res['data']['status'] ?? '',
                'exp_del_date' => $res['data']['wbns'][0]['delivered_date'] ?? '',
                'message' => $res['data']['wbns'][0]['scan_remark'] ?? 'Not get any response.',
                'weight' => $res['data']['wbns'][0]['charged_weight'] ?? 0,
                'api_res' => $res,
            ];
        }
        return ['status' => false, 'message' => 'Not found any track response.'];
    }

    //courier updated
    public function cancel($awb)
    {
        // return [
        //     'status'   => 'success',
        //     'message'  => '',
        //     'order_id' => '',
        //     'api'      => '',
        // ];
        $token = $this->token();
        if ($token['token'] == false) {
            return false;
        }

        $payload = $this->cancel_paylode($awb);

        if (!$payload)
            return false;


        Log::info('B2B Cancel api Request', [$payload]);
        $payload = json_encode((object)$payload);
        // pr($payload);die;
        $curl = curl_init();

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
                'Authorization: Bearer ' . $token['token'],
                'Content-Type: application/json',
                'Accept: application/json'

            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $reponse_data = json_decode($response, true);
        Log::info('B2B Shipment cancelled Successfully', [$reponse_data]);
        
        if (!empty($reponse_data['status']) && $reponse_data['status'] == 'true') {

            return [
                'status'   => 'success',
                'message'  => $reponse_data['remark'] ?? '',
                'order_id' => $reponse_data['order_id'] ?? '',
                'api'      => $reponse_data,
            ];
        } else if ($reponse_data['status'] == 'failed' || $reponse_data['status'] == 'Failure') {
            return [
                'status'  => 'failed',
                'message' =>  $reponse_data['error']['message'] ?? $reponse_data['error'],
                'order_id' => '',
                'api'     => $reponse_data,
            ];
        } else {
            return [
                'status'  => 'failed',
                'order_id' => '',
                'message' =>  $reponse_data['message']['error']['message'] ?? 'Not Found any response for Courier Side.',
                'api'     => $reponse_data,
            ];
        }
    }


    private function cancel_paylode($awb)
    {

        $payload = [

            "waybill" => $awb,
            "cancellation" => true

        ];

        return  $payload;
    }
    public function serviceability($pincode)
    {

        $token = $this->token();
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://ltl-clients-api.delhivery.com/pincode-service/' . $pincode,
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

        $res = json_decode($response);
        if (!empty($res->data->pincode_serviceability_data)) {
            $data = $res->data->pincode_serviceability_data ?? array();
            return [
                'status'       => true,
                'city'         => $data[0]->city ?? '',
                'state'        => $data[0]->state ?? '',
                'center'       => $data[0]->center ?? '',
                'pincode'      => $data[0]->pincode ?? '',
                'payment_type' => $data[0]->payment_type ?? '',
                'msg'          => 'Pincode is Serviceable'
            ];
        } else {
            return [
                'status' => false,
                'mag' => $res->error->message ?? 'Something went wrong not get any data',
            ];
        }
    }

    //courier updated
    public function trackHistory($awb)
    {
        $token = $this->token();
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://track.delhivery.com/api/v1/packages/json/?waybill='  . $awb,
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
        return $response;
    }

    public function getEWaybill()
    {
        $token = $this->token();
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
}
