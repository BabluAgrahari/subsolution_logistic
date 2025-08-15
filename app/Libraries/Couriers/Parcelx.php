<?php



namespace App\Libraries\Couriers;



use App\Models\Shipment;

use App\Models\Order;

use App\Models\User;

use App\Models\Api\SubExpress as SubExpressModal;

use App\Models\Api\SubExpress;

use App\Services\Notifaction;

use Illuminate\Console\View\Components\Alert;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\Log;

use App\Models\Outlet;

use App\Models\PickupAddress;

use Illuminate\Http\Request;



class Parcelx
{



    protected $url;

    protected $access_token;

    public function __construct()
    {

        // $this->url = 'https://staging.intargos.com';

        // $this->signature = 'VNL3N8FGEWK67O4HPL5IUXBSRM2VPU';

        $this->url = 'https://app.parcelx.in/api/v1/';

        // $this->access_token = 'NDAzNTJkMGQxYjU3N2JkYTkyYzczODc3MDFiMGUwZjFlM2Q4ZTdjMmFmOTg3MmU0YjNhNTpiNmY4ZGVkMmZjZDU3ZTI0MDMwMjA2MzI1MzBlNDNlYjViYjA3Yzk0NDJkODNmYTc4YWNhNTA1MTI0N2UzNTk5YTRlZDI4ZDhjMzgzMjIwMWVhNThiMzgwOTliYWMwYjI4NzhhZDhhM2Q4YzhiOA==';

        $this->access_token = 'MjI4MGVlYTBkMGRiZDE4NjZjODBiMjFmNGRhMjhjNGIzMWI2MjEyNTU4NmY2NTUxNDg6ZWRhYjAyYzVmYjE3OTA1MjI4Y2E3NzJmZjMyMjMzMTI2NWFiMDY3NGFlYTFlYzA0OTRmNzNiNzFkMjdkNDI=';

    }



    public function carrer()
    {

        return [

            'in_targos_delhivery_surface_0.5kg' => 0,

            'in_targos_bluedart-dartplus' => 27,

            'in_targos_dtdc_surface_0.5kg' => 0,

            'in_targos_dtdc_air_0.5kg' => 0,

            'in_targos_ecomexpress_1kg' => 43,

            'in_targos_ecomexpress_0.5kg' => 48,



            'in_targos_dtdc_priority_0.5x' => 49,

            'in_targos_dtdc_premium_0.5v' => 49,

            'in_targos_dtdc_priority_5x' => 49,

            'in_targos_dtdc_premium_5v' => 49,

            'in_targos_dtdc_ground_xpress_3d' => 42,

            'in_targos_dtdc_surface_10kg' => 42,

        ];

    }

    public function shipOrder($shipment_id, $courier_code, $express_type)
    {

        $payload = $this->payload($shipment_id, $courier_code, $express_type);



        Log::info('Parcelx Ship api Request-' . $payload['client_order_id'] ?? '', [$payload]);

        $payloadRes = json_encode($payload);



        $curl = curl_init();

        curl_setopt_array($curl, array(

            CURLOPT_URL => 'https://app.parcelx.in/api/v3/order/create_order',

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => $payloadRes,

            CURLOPT_HTTPHEADER => array(

                'access-token: ' . $this->access_token,

                'Content-Type: application/json',

                'Cookie: px_session=4o6s8m0tke9o0j45kdtbqd2ld1u1951q'

            ),

        ));



        $response = curl_exec($curl);

        curl_close($curl);



        $res = (object) json_decode($response, true);



        Log::info('Parcelx Ship api Response-' . $payload['client_order_id'] ?? '', [$res]);



        if (!empty($res->status) && !empty($res->data)) {

            $data = (object) $res->data;

            return [

                'courier' => 'parcelx',

                'ship_courier' => 'parcelx_' . ($data->courier_name ?? ''),

                'courier_status' => 'success',

                'message' => $res->responsemsg ?? '',

                'api' => $res,

                'job_id' => $data->job_id ?? '',

                'lrn_no' => $data->lrnum ?? '',

                'pickup_req_id' => $data->pickup_id ?? '',

                'waybill' => $data->awb_number ?? ''

            ];

        } elseif (empty($res->status)) {

            return [

                'courier' => 'parcelx',

                'courier_status' => 'failed',

                'message' => ($res->responsemsg ?? '') . ' ' . ($res->errors ?? ''),

                'api' => $res,

            ];

        } else {

            return [

                'courier' => 'parcelx',

                'courier_status' => 'failed',

                'message' => 'Something went worng from parcelx Api',

                'api' => '',

            ];

            // return $reponse_data;

        }

    }



    private function payload($id, $courier_code, $express_type)
    {
        $shipment = Shipment::with(['Pickup', 'Rto'])->find($id);

        $lengthVal = 0;
        $heightVal = 0;
        $widthVal = 0;
        $boxs = 0;
        foreach ($shipment->dimensions as $piece => $dimension) {
            $type = $shipment->dimensions[0]['type'];
            // $length[] = $type == 'inch' ? ((int) $dimension['length'] * 2.5) : (int) $dimension['length'];
            // $height[] = $type == 'inch' ? ((int) $dimension['height'] * 2.5) : (int) $dimension['height'];
            // $width[] = $type == 'inch' ? ((int) $dimension['width'] * 2.5) : (int) $dimension['width'];
            $lengthVal += $type == 'inch' ? ((int) $dimension['length'] * 2.5) : (int) $dimension['length'];
            $heightVal += $type == 'inch' ? ((int) $dimension['height'] * 2.5) : (int) $dimension['height'];
            $widthVal += $type == 'inch' ? ((int) $dimension['width'] * 2.5) : (int) $dimension['width'];

            $boxs += (int) ($dimension['box'] ?? 1);
        }


        $length[] = $lengthVal;
        $height[] = $heightVal;
        $width[] = $widthVal;

        $payload = [
            "client_order_id" => $shipment->ref_no,
            "consignee_emailid" => $shipment->delivery['email'] ?? '',
            "consignee_pincode" => $shipment->delivery['pincode'] ?? '',
            "consignee_mobile" => $shipment->delivery['phone'] ?? '',
            "consignee_phone" => $shipment->delivery['alternate_phone'] ?? '',
            "consignee_address1" => $shipment->delivery['address'] ?? '',
            "consignee_address2" => $shipment->delivery['area'] ?? '',
            "consignee_name" => $shipment->delivery['name'] ?? '',
            "invoice_number" => $shipment->invoices[0]['invoice_no'] ?? '0',
            "express_type" => $express_type,
            "pick_address_id" => $shipment->Pickup->parcelx_id ?? '',
            "return_address_id" => !empty($shipment->Rto->parcelx_id) ? $shipment->Rto->parcelx_id : ($shipment->Pickup->parcelx_id ?? ''),
            "cod_amount" => (int) $shipment->cod_amount ?? 0,
            "tax_amount" => "0",
            "mps" => "1",
            "courier_type" => 1,
            "courier_code" => $courier_code,
            "products" => [
                [
                    "product_sku" => "",
                    "product_name" => $shipment->product_description ?? '',
                    "product_value" => $shipment->invoices[0]['invoice_amount'] ?? '',
                    "product_hsnsac" => "",
                    "product_taxper" => 0,
                    "product_category" => "",
                    "product_quantity" => $boxs,
                    "product_description" => $shipment->product_description ?? ''
                ]
            ],
            "address_type" => "Home",
            "payment_mode" => strtolower($shipment->payment_mode) == 'prepaid' ? 'Prepaid' : 'Cod',
            "order_amount" => $shipment->invoices[0]['invoice_amount'] ?? '',
            "extra_charges" => "0",
            "shipment_width" => $width,
            "shipment_height" => $height,
            "shipment_length" => $length,
            "shipment_weight" => [$shipment->parcel_weight]
        ];
        return $payload;

    }

    public function createWarehouse($data, $courier = '')
    {



        $access_token = $this->access_token;



        $data = (object) $data;

        $payload = [

            'address_title' => $data->name,

            'sender_name' => $this->rmvSpecialChar($data->registered_name),

            'full_address' => $data->city . ' ' . $data->pin . ' ' . $this->rmvSpecialChar($data->address),

            'phone' => $data->phone ?? '',

            'pincode' => $data->pin

        ];

        Log::info('Parcelx api Create Request-Warehouse-', [$payload]);

        $payload = json_encode($payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(

            CURLOPT_URL => $this->url . '/create_warehouse',

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => $payload,

            CURLOPT_HTTPHEADER => array(

                'access-token: ' . $access_token,

                'Content-Type: application/json',

                'Cookie: ci_session=e4680c0cb500085fb1340bc1633ec867cace5c5b'

            ),

        ));



        $response = curl_exec($curl);



        curl_close($curl);

        $res = json_decode($response);

        Log::info('Parcelx api Create Response-Warehouse', [$res]);



        if (!empty($res) && $res->status) {

            return ['status' => 'success', 'message' => 'Warehouse created Successfully', 'address_id' => $res->data->pick_address_id, 'response' => $res];

        } elseif (!empty($res) && empty($res->status)) {

            return ['status' => 'failed', 'message' => $response ?? '', 'response' => $res];

        } else {

            return ['status' => 'failed', 'message' => 'Warehouse not created!', 'response' => array()];

        }

    }



    private function rmvSpecialChar($string)
    {

        $special_characters = ['&', '\\', '%', '#', ';', '/'];

        // Remove the special characters from the string

        return str_replace($special_characters, '', $string);

    }



    public function shippingLabel($awb)
    {

        $shipment = Shipment::where('awb', $awb)->first();



        $curl = curl_init();

        curl_setopt_array($curl, array(

            CURLOPT_URL => "https://app.parcelx.in/api/v1/label?awb=$awb&label_type=label",

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'GET',

            CURLOPT_HTTPHEADER => array(

                'access-token: ' . $this->access_token,

                'Cookie: px_session=8m9b6etga166p232ldf5ulceo6q1clds'

            ),

        ));



        $response = curl_exec($curl);



        curl_close($curl);

        $res = json_decode($response);

        if (!empty($res) && !empty($res->label_url)) {

            return ['status' => 'success', 'url' => $res->label_url ?? '', 'message' => ''];

        } else {

            return ['status' => 'failed', 'message' => $res->response ?? 'Invaliad Awb number'];

        }

    }





    public function cancelShipment($awb)
    {

        $shipment = Shipment::where('awb', $awb)->first();

        $courier = $shipment->courier ?? '';

        $token = $this->signature;

        if ($courier == 'in_targos_bluedart-dartplus')

            $token = 'UKA9NWFGT2ONRTBXVJFQ6GC7UBYKDM';



        $curl = curl_init();

        curl_setopt_array($curl, array(

            CURLOPT_URL => $this->url . '/api/CancelOrder',

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => '{

                    "waybill": "' . $awb . '",

                    "reason": "Order Cancelled by user"

                }',

            CURLOPT_HTTPHEADER => array(

                'signature: ' . $token,

                'Content-Type: application/json'

            ),

        ));



        $response = curl_exec($curl);

        curl_close($curl);

        $res = json_decode($response);

        Log::info('InTargos Cancel Api Response-' . $awb, [$res]);

        if (!empty($res) && $res->status) {

            return [

                'status' => 'success',

                'message' => $res->response ?? '',

                'response' => $res

            ];

        } elseif (!empty($res) && !$res->status) {

            return [

                'status' => 'failed',

                'message' => $res->response ?? '',

                'response' => $res

            ];

        } else {

            return [

                'status' => 'failed',

                'message' => 'Something went wrong not get any response for In Targo Api',

                'response' => $res

            ];

        }

    }



    public function track($awb)
    {

        $token = $this->access_token;

        $curl = curl_init();



        curl_setopt_array($curl, array(

            CURLOPT_URL => 'https://app.parcelx.in/api/v1/track_order?awb=' . $awb,

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'GET',

            CURLOPT_HTTPHEADER => array(

                'access-token: ' . $token

            ),

        ));



        $response = curl_exec($curl);

        $res = json_decode($response);

        curl_close($curl);



        if (!empty($res->status)) {

            return [

                'status' => strtolower($res->current_status->status_title ?? ''),

                'exp_del_date' => $res->current_status->exp_del_date ?? '',

                'message' => $res->current_status->status_description ?? 'Not get any Track response.',

                'weight' => $res->current_status->weight ?? 0,

                'api_res' => $res,

            ];

        } else {

            return ['status' => false, 'message' => $res->message ?? 'Not found any track response.'];

        }

    }





    public function trackHistory($awb)
    {



        $shipment = Shipment::where('awb', $awb)->first();

        $courier = $shipment->courier ?? '';

        $token = $this->signature;

        if ($courier == 'in_targos_bluedart-dartplus')

            $token = 'UKA9NWFGT2ONRTBXVJFQ6GC7UBYKDM';



        $curl = curl_init();



        curl_setopt_array($curl, array(

            CURLOPT_URL => $this->url . '/api/ShipmentTracking',

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => '{

                "waybill": "' . $awb . '"

            }',

            CURLOPT_HTTPHEADER => array(

                'signature: ' . $token,

                'Content-Type: application/json'

            ),

        ));



        $response = curl_exec($curl);

        curl_close($curl);

        $res = json_decode($response);



        if ($res->status && !empty($res->trackingdata)) {

            return ['status' => 'success', 'tracking' => $res->trackingdata];

        } else {

            return ['status' => 'failed', 'tracking' => '', 'message' => $res->response];

        }

    }





    public function calculator($payloadReq)
    {
        Log::info('Parcelx calculator Api Request', [$payloadReq]);
        $payload = json_encode(value: $payloadReq);
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://app.parcelx.in/api/v2/rate_calculator',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'access-token: ' . $this->access_token,
                'Content-Type: application/json',
                'Cookie: px_session=si99s044a7hcbveqsdaqrlvnbfak2cu9; px_session=3q0b3ttrkjqi7o210pfiktf0ei3fqiai'
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $res = json_decode($response, true);
        $res = (object) $res;
        Log::info('Parcelx Ship calculator', [$res]);
        if ($res->status) {
            return ['status' => true, 'records' => $res->data];
        } else {
            return ['status' => false, 'msg' => 'Not Found Record'];
        }
    }

}

