<?php

namespace App\Libraries\Couriers;

use App\Models\B2BShipment;
use App\Models\Order;
use App\Models\User;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Trackon
{
    public $base_url;
    function __construct()
    {
        $this->base_url = env('Trackon_URL');
    }

    public function shipOrder($order_id)
    {
        $payload = $this->orderPayload($order_id);
        if (!$payload)
            return false;

        Log::info('Trackon api Request', [$payload]);
        $payload = json_encode($payload);
        // echo $payload;

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://trackon.in:5455/CrmApi/Crm/UploadPickupRequestWithoutDockNo',
        //    CURLOPT_URL => 'http://trackoncourier.com:5455/CrmApi/Crm/PickupRequest',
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
// echo "<pre>";
// print_r($response);
        Log::info('Trackon Api Response', [$response]);
        if (!empty($response->Status)) {
            $docket = explode(':', $response->Message);
            return [
                'courier' => 'Trackon',
                // 'shipment_id' => $response->shipment_id ?? '',
                // 'order_id' => $response->order_id ?? '',
                'docketo_no' => !empty($docket[1]) ? $docket[1] : '',
                'awb' => !empty($docket[1]) ? $docket[1] : '',
                'status' => 'success',
                'message' => $response->Message,
                'api' => $response
            ];
        } else if (!empty($response->Status) && $response->Status == 422) {
            $msg = '';
            foreach ($response->errors as $error) {
                foreach ($error as $err) {
                    $msg .= $err . ', ';
                }
            }
            return [
                'courier' => 'Trackon',
                'status' => 'failed',
                'message' => $msg,
                'api' => $response
            ];
        } else {
            return [
                'courier' => 'Trackon',
                'status' => 'failed',
                'message' => 'Something went wrong in Api.',
                'api' => $response
            ];
        }
    }

    private function orderPayload($order_id)
    {
        $order = B2BShipment::find($order_id);
        //pr($order->toArray());die;
        if (empty($order))
            return false;

        $amounts = 0;
        $piece = 0;
        if (!empty($order->invoices)) {
            foreach ($order->invoices as $piece => $invoice) {
                $invoice = (object)$invoice;
                $amounts += $invoice->invoice_amount ?? 0;
            }
        }

        $payload = [
            "AppKey" => "05FFAR6C1X8OO25ZAB6DA72ZFAD30DAA",
            "UserID" => "D21544",
            "password" => "Q89SS3sdCtpopVd",
            "SerialNo" => date('ymis') . rand(111, 999),
            "RefNo" => time(),
            "ActionType" => "pickup",
            "CustomerCode" => "D21544",
            "ClientName" => !empty($order->delivery['name']) ? $order->delivery['name'] : '',
            "AddressLine1" => !empty($order->delivery['address']) ? $order->delivery['address'] : '',
            "AddressLine2" => "",
            "City" => !empty($order->delivery['distic']) ? $order->delivery['distic'] : '',
            "PinCode" => !empty($order->delivery['pincode']) ? $order->delivery['pincode'] : '',
            "MobileNo" => !empty($order->delivery['phone']) ? $order->delivery['phone'] : '',
            "Email" => "",
            "DocType" => "D",
            "TypeOfService" => $order->shipment_mode ?? '',
            "Weight" => $order->total_weight ?? 0,
            "InvoiceValue" => $amounts ?? 0,
            "NoOfPieces" => $piece + 1,
            "ItemName" => $order->box_remarks,
            "Remark" => "",
            "PickupCustCode" => "645",
            "PickupCustName" => "websiteduniya",
            "PickupAddr" => "New Delhi",
            "PickupCity" => "Delhi",
            "PickupState" => "delhi",
            "PickupPincode" => "110096",
            "PickupPhone" => "912345678908"
        ];

        return  $payload;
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
        Log::info('Trackon Api Response '.$api, [$response]);
        $response = json_decode($response);

        return $response;
    }
}
