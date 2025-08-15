<?php

namespace App\Libraries\Couriers;

use App\Models\Shipment;
use App\Models\User;
use App\Models\Api\SubExpress as SubExpressModal;
use App\Models\Api\SubExpress;
use App\Services\Notifaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class Smartr
{
    public $base_url;
    function __construct()
    {
        $this->base_url = 'https://api.smartr.in/api/v1/';
    }

    private function token()
    {
        $curl = curl_init();
        $payload = json_encode((object)array(
            'username' => 'DELSTARTUP',
            'password' => 'Afy7ilXqgUqcKW9D'
        ));
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->base_url . 'get-token/',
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

        $res = json_decode($response);
        $res = (object)$res;
        if ($res->success) {
            $token = $res->data->access_token;
            return $token;
        }
        return false;
    }

    public function shipOrder($shipment_id, $type)
    {
        $token = $this->token();

        $payload = $this->orderPayload($shipment_id, $type);
        if (!$payload)
            return false;

        Log::info("Smartr-$type api Request", [$payload]);
        $payload = json_encode($payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.smartr.in/api/v1/add-order/',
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
        $response_data = json_decode($response, true);

        Log::info("Smartr-$type Response", [$response_data]);
        if (!empty($response_data['success']) && !empty($response_data['total_success'])) {
            return [
                'courier' => "smartr_$type",
                'courier_status'  => 'success',
                'message' => "Shipment pushed to Smartr $type.",
                'api'     => $response_data,
                'waybill' => $response_data['total_success'][0]['awbNumber'] ?? "",
                'label_url' => $response_data['total_success'][0]['labelURL'] ?? "",
                'sticker_url' => $response_data['total_success'][0]['packageStickerURL'] ?? "",
            ];
        } elseif (!empty($response_data['total_failure'])) {
            $message = $response_data['total_failure'][0]['error'] ?? '';
            return [
                'courier' => "smartr_$type",
                'courier_status'  => 'failed',
                'message' => $message,
                'api'     => $response_data
            ];
        } else {
            $message = !empty($response_data['detail']) ? $response_data['detail'] : 'Something went worng from Smartr Api.';
            return [
                'courier' => "smartr_$type",
                'courier_status'  => 'failed',
                'message' =>  $message,
                'api'     =>  $response_data,
            ];
            // return $reponse_data;
        }
    }


    private function orderPayload($shipment_id, $type)
    {
        $shipment = Shipment::with(['Pickup','Rto'])->find($shipment_id);
        if (empty($shipment))
            return false;

        $_length = 0;
        $_width = 0;
        $_height = 0;
        $_count = 0;
        if (!empty($shipment->dimensions)) {
            foreach ($shipment->dimensions as $piece => $dimension) {
                $typeD = $shipment->dimensions[0]['type'];
                $length = $typeD == 'inch' ? ((int)$dimension['length'] * 2.5) : (int)$dimension['length'];
                $height = $typeD == 'inch' ? ((int)$dimension['height'] * 2.5) : (int) $dimension['height'];
                $width = $typeD == 'inch' ? ((int)$dimension['width'] * 2.5) : (int)$dimension['width'];
                $counts =  (int)$dimension['box'];

                $_length += $length;
                $_width += $width;
                $_height += $height;
                $_count += $counts;
            }
        }
        $invoice_no = $shipment->invoices[0]['invoice_no'];

        if ($type == 'surface') {
            $productType = 'WKO';
            $isSurface = "true";
        } else {
            if (!empty($shipment->cod_amount) && $shipment->payment_mode == 'cod') {
                $productType = 'ACC ';
            } else {
                $productType = 'ACP';
            }
            $isSurface = "false";
        }
        $payload = [[
            'packageDetails' => [
                "awbNumber" => "",
                "orderNumber" => $shipment->ref_no,
                "productType" => $productType,
                "collectableValue" => $shipment->cod_amount ?? 0,
                "declaredValue" => "22",
                "itemDesc" => $shipment->product_description,
                "dimensions" => "$_length~$_width~$_height~$_count~$shipment->parcel_weight~0/",
                "pieces" => $_count,
                "weight" => $shipment->parcel_weight,
                "invoiceNumber" => $invoice_no
            ],
            'deliveryDetails' => [
                "toName" => $shipment->delivery['name'] ?? '',
                "toAdd" => $shipment->delivery['address'] ?? '',
                "toCity" => $shipment->delivery['city'] ?? '',
                "toState" => $shipment->delivery['state'] ?? '',
                "toPin" => $shipment->delivery['pincode'] ?? '',
                "toMobile" => $shipment->delivery['phone'] ?? '',
                "toAddType" => "Home",
                "toLat" => "",
                "toLng" => "",
                "toEmail" => $shipment->delivery['email'] ?? ''
            ],
            "pickupDetails" => [
                "fromName" =>  $shipment->Pickup->name ?? '',
                "fromAdd" => $shipment->Pickup->address_1 ?? '',
                "fromCity" =>  $shipment->Pickup->city ?? '',
                "fromState" =>  $shipment->Pickup->state ?? '',
                "fromPin" => $shipment->Pickup->pincode ?? '',
                "fromMobile" => $shipment->Pickup->phone ?? '',
                "fromAddType" => "Seller",
                "fromLat" => "",
                "fromLng" => "",
                "fromEmail" => $shipment->Pickup->email ?? '',
            ],
            "returnDetails" => [
                "rtoName" => $shipment->Rto->name ?? '',
                "rtoAdd" => $shipment->Rto->address_1 ?? '',
                "rtoCity" => $shipment->Rto->city ?? '',
                "rtoState" => $shipment->Rto->state ?? '',
                "rtoPin" => $shipment->Rto->pincode ?? '',
                "rtoMobile" => $shipment->Rto->phone ?? '',
                "rtoAddType" => "Seller",
                "rtoLat" => "",
                "rtoLng" => "",
                "rtoEmail" =>  $shipment->Rto->email ?? ''
            ],
            "additionalInformation" => [
                "customerCode" => "DELSTARTUP",
                "essentialFlag" => "",
                "otpFlag" => "",
                "dgFlag" => "",
                "isSurface" => "$isSurface",
                "isReverse" => "false",
                "sellerGSTIN" => $shipment->Pickup->gst ?? '',
                "sellerERN" => ""
            ]
        ]];

        return $payload;
    }


    public function track($awb = false, $courier = 'smartr_surface')
    {
         $token = $this->token();
        if (!$awb)
            return false;

        $curl = curl_init();

        if ($courier == 'smartr_surface') {
            $url = $this->base_url . "tracking/surface/?awbs=$awb";
        } else {
            $url = $this->base_url . "tracking/?awbs=$awb";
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
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);

        $res = json_decode($response, true);
   
        Log::info($courier . ' Tracking Response', [$res]);
        if (!empty($res['success']) && !empty($res['data'][0])) {
            $res = $res['data']['0'] ?? array();
            $status_code = $res['waybillTrackDetailList'][0]['currentStatus'] ?? '';
            $courier_status = config("global.smartrStatusCode.$status_code");
            return [
                'status' => $courier_status,
                'est_delivery_date' => $res['waybillTrackDetailList'][0]['deliveryDate'] ?? '',
                'message' => $res['waybillTrackDetailList'][0]['remarks'] ?? 'Not get any response.',
                'weight' => $res['waybillTrackDetailList'][0]['chargedWeight'] ?? 0,
                'api_res' => '',
            ];
        }
        return ['status' => false, 'message' => 'Not found any track response.'];
    }


    public function trackingHistory($awb, $courier)
    {

        $token = $this->token();
        if (!$awb)
            return false;

        $curl = curl_init();

        if ($courier == 'smartr_surface') {
            $url = $this->base_url . "tracking/surface/?awbs=$awb";
        } else {
            $url = $this->base_url . "tracking/?awbs=$awb";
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
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);

        $res = json_decode($response, true);
        // Log::info($courier . ' Tracking History Response', [$res]);
        if (!empty($res['success']) && !empty($res['data'][0])) {
            $res = $res['data']['0'] ?? array();

            $trackingData = $res['waybillTrackDetailList'][0]['waybillTrackingDetail'] ?? array();
            $trackingRecord = [];
            foreach ($trackingData as $data) {
                $trackingRecord[] = [
                    'datetime' => $data['date'] ?? '',
                    'status' => $data['statusDescription'] ?? '',
                    'location' => $data['eventLocation'] ?? '',
                    'details' => $data['remarks'] ?? '',
                ];
            }
            return [
                'status' => true,
                'tracking' => $trackingRecord,
            ];
        }
        return ['status' => false, 'message' => 'Not found any tracking response.'];
    }
}
