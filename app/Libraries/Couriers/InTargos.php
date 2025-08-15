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

class InTargos
{

    protected $url;
    protected $signature;
    public function __construct()
    {
        // $this->url = 'https://staging.intargos.com';
        // $this->signature = 'VNL3N8FGEWK67O4HPL5IUXBSRM2VPU';
        $this->url = 'https://app.intargos.com';
        $this->signature = 'TEHMKUEXVI3R4P1GXVCAZUBTOGA90I';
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
    public function shipOrder($shipment_id, $courier)
    {
        $token = $this->signature;
        if ($courier == 'in_targos_bluedart-dartplus')
            $token = 'UKA9NWFGT2ONRTBXVJFQ6GC7UBYKDM';

        $shipment = Shipment::find($shipment_id);
        $refNo    = $shipment->ref_no ?? '';

        $payload  = $this->payload($shipment_id, $courier);
        Log::info('InTargo Ship api Request-' . $refNo, [$payload]);
        $payload = json_encode($payload);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->url . '/api/CreateOrder',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'signature: ' . $token,
                'Content-Type: application/json',
                'Cookie: ci_session=82c93156a1abb272e7080d6da3333de2e21fc6df'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $res = json_decode($response);
        Log::info('InTargo Ship api Response-' . $refNo, [$res]);

        if (!empty($res->status) && empty($res->error)) {
            return [
                'courier'        => $courier,
                'courier_status' => 'success',
                'message'        => $res->response ?? '',
                'api'            => $res,
                'job_id'         => $res->intargos_orderid ?? '',
                'waybill'        => $res->waybill ?? ''
            ];
        } elseif (empty($res->status) && !empty($res->error)) {
            return [
                'courier'        => $courier,
                'courier_status' => 'failed',
                'message'        => $res->response ?? '',
                'api'            => $res,
            ];
        } else {
            return [
                'courier'         => $courier,
                'courier_status'  => 'failed',
                'message'         => 'Something went worng from InTargos Api',
                'api'             => '',
            ];
            // return $reponse_data;
        }
    }

    private function payload($id, $courier)
    {

        $shipment = Shipment::with('Pickup')->find($id);
        if (empty($shipment))
            return false;

        $lengthCount = 0;
        $heightCount = 0;
        $widthCount = 0;
        foreach ($shipment->dimensions as $piece => $dimension) {
            $type = $shipment->dimensions[0]['type'];

            $length = $type == 'inch' ? ((int)$dimension['length'] * 2.5) : (int)$dimension['length'];
            $height = $type == 'inch' ? ((int)$dimension['height'] * 2.5) : (int) $dimension['height'];
            $width = $type == 'inch' ? ((int)$dimension['width'] * 2.5) : (int)$dimension['width'];
            // $counts =  (int)$dimension['box'];

            $lengthCount += $length;
            $heightCount += $height;
            $widthCount += $width;
        }

        $address_id = $shipment->Pickup->address_id ?? '';
        $return_address_id = !empty($shipment->Rto->address_id)?$shipment->Rto->address_id:$address_id;

        $carrer = $this->carrer();
        $carrer_id = $carrer[$courier] ?? 0;

        $express_type = 'surface';
        if (in_array($courier, ['in_targos_dtdc_air_0.5kg', 'in_targos_dtdc_priority_5x', 'in_targos_dtdc_priority_0.5x']))
            $express_type = 'air';

        if ($courier == 'in_targos_bluedart-dartplus'){
            $address_id = $shipment->Pickup->address_id_1 ?? '';
            $return_address_id = !empty($shipment->Rto->address_id_1)?$shipment->Rto->address_id_1:$address_id;
        }

        return [
            "consignee_name"     => $shipment->delivery['name'] ?? '',
            "consignee_mobile"   => $shipment->delivery['phone'] ?? '',
            "consignee_phone"    => $shipment->delivery['alternate_phone'] ?? '',
            "consignee_emailid"  => $shipment->delivery['email'] ?? '',
            "consignee_address1" => $shipment->delivery['address'] ?? '',
            "consignee_address2" => $shipment->delivery['area'] ?? '',
            "address_type"       => "",
            "consignee_pincode"  => $shipment->delivery['pincode'] ?? '',
            "consignee_city"     => $shipment->delivery['city'] ?? '',
            "consignee_state"    => $shipment->delivery['state'] ?? '',
            "consignee_country"  => "India",
            "invoice_number"     => $shipment->invoices[0]['invoice_no'] ?? '0',
            "payment_mode"       => strtolower($shipment->payment_mode) == 'prepaid' ? 'PPD' : 'COD',
            "express_type"       => $express_type,
            "is_ndd"             => "0",
            "order_amount"       => $shipment->invoices[0]['invoice_amount'] ?? '',
            "cod_amount"         => (int)$shipment->cod_amount ??0,
            "shipment_weight"    => $shipment->parcel_weight,
            "shipment_length"    => $lengthCount,
            "shipment_width"     => $widthCount,
            "shipment_height"    => $heightCount,
            "pick_address_id"    => $address_id,
            "return_address_id"  => $return_address_id,
            "seller_id"          => "",
            "ewaybill_number"    => "",
            "carrier_id"          => $carrer_id,
            "products" => [
                [
                    "product_name"        => $shipment->product_description ?? '',
                    "product_quantity"    => "1",
                    "product_value"       => $shipment->invoices[0]['invoice_amount'] ?? '0',
                    "product_category"    => "",
                    "product_description" => "",
                    "product_sku"         => "",
                    "product_hsnsac"      => "",
                    "product_taxper"      => ""
                ]
            ]
        ];
    }
    public function createWarehouse($data, $courier = '')
    {

        $token = $this->signature;
        if ($courier == 'in_targos_bluedart-dartplus')
            $token = 'UKA9NWFGT2ONRTBXVJFQ6GC7UBYKDM';

        $data = (object)$data;

        $payload = [
            'address_title' => ($courier == 'in_targos_bluedart-dartplus') ? $data->name . rand(11, 99) : $data->name . rand(11, 99),
            'addressee'     => $this->rmvSpecialChar($data->address),
            'full_address'  => $data->city . ' ' . $data->pin . ' ' . $this->rmvSpecialChar($data->address),
            'phone'         => $data->phone ?? '',
            'pincode'       => $data->pin
        ];
        Log::info('InTargos api Create Request-Warehouse-', [$payload]);
        $payload = json_encode($payload);
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->url . '/api/AddWarehouse',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => array(
                'signature: ' . $token,
                'Content-Type: application/json',
                'Cookie: ci_session=e4680c0cb500085fb1340bc1633ec867cace5c5b'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $res = json_decode($response);
        Log::info('InTargos api Create Response-Warehouse', [$res]);

        if (!empty($res) && $res->status) {
            return ['status' => 'success', 'message' => 'Warehouse created Successfully', 'address_id' => $res->address_id, 'response' => $res];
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
        $courier = $shipment->courier ?? '';
        $token = $this->signature;
        if ($courier == 'in_targos_bluedart-dartplus')
            $token = 'UKA9NWFGT2ONRTBXVJFQ6GC7UBYKDM';

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->url . '/api/ShippingLabel',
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
                'signature: ' . $token
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $res = json_decode($response);
    //  pr($res);
        if (!empty($res) && !empty($res->LabelPDFURL)) {
            return ['status' => 'success', 'url' => $res->LabelPDFURL ?? '', 'message' => ''];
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
                'status'   => 'success',
                'message'  => $res->response ?? '',
                'response' => $res
            ];
        } elseif (!empty($res) && !$res->status) {
            return [
                'status'   => 'failed',
                'message'  => $res->response ?? '',
                'response' => $res
            ];
        } else {
            return [
                'status'   => 'failed',
                'message'  => 'Something went wrong not get any response for In Targo Api',
                'response' => $res
            ];
        }
    }

    public function track($awb)
    {
        $shipment = Shipment::where('awb', $awb)->first();
        $courier = $shipment->courier ?? '';
        $token = $this->signature;
        if ($courier == 'in_targos_bluedart-dartplus')
            $token = 'UKA9NWFGT2ONRTBXVJFQ6GC7UBYKDM';

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->url . '/api/ShipmentSummary',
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
        Log::info('InTargos Tracking Response-' . $awb, [$res]);

        if (!empty($res->status)) {

            $status = config('global.inTargosStatus')[$res->summary->statuscode ?? ''] ?? '';
            return [
                'status'       => $status ?? '',
                'exp_del_date' => $res->summary->orderedon ?? '',
                'message'      => $res->summary->remark ?? 'Not get any Track response.',
                'weight'       => 0,
                'api_res'      => $res,
            ];
        } else {
            return ['status' => false, 'message' => $res->response ?? 'Not found any track response.'];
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
}
