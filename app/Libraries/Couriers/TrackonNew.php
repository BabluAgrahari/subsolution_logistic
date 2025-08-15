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

class Trackon2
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
           // CURLOPT_URL => 'http://trackon.in:5455/CrmApi/Crm/UploadPickupRequestWithoutDockNo',
       CURLOPT_URL => 'http://trackoncourier.com:5455/CrmApi/Crm/PickupRequest',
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
                'status' => 'fail',
                'message' => 'Something went wrong in Api.',
                'api' => $response
            ];
        }
    }

    private function orderPayload($order_id)
    {
        $order = B2BShipment::find($order_id);
        pr($order->toArray());die;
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

                "Appkey"=> "3wdpo90mjrttdMST1hzcz",
                "userId"=> "D20833",
                "password"=> "dMST1hmmk4433ll",
                "ActionType"=> "Book",
                "ServiceType"=> "Parcel",
                 "DocType"=> "D",
                "TypeOfService"=> $order->shipment_mode ?? '',
                "PickupDate"=> date('ymis'),
                "PickupTime"=> time(),
                "CustomerCode"=> "D20834",
                "AwbNo"=> "620128025031",
                "RefNo"=> time(),
                "PickupLocCode"=>"",
                "PickupCustName"=> !empty($order->delivery['name']) ? $order->delivery['name'] : '',
                "PickupAddress"=> !empty($order->delivery['address']) ? $order->delivery['address'] : '',
                "PickupPin"=> !empty($order->delivery['pincode']) ? $order->delivery['pincode'] : '',
                "PickupCustPhone"=> !empty($order->delivery['phone']) ? $order->delivery['phone'] : '',
                "DeliveryLocCode"=>"",
                "DeliveryCustName"=> "Wilco publishing",
                "DeliveryAddress"=> "Colaba",
                "DeliveryPin"=> 400002,
                "DeliveryCustPhone"=> "9890444443",
                "ItemName"=> "Book",
                "PaperWorkAttached"=> "Eway Bill Copy",
                "InvoiceValue"=> 1044,
                "NoOfPieces"=> 4,
                "Weight"=> 1.2,
                "Remark"=> "Good Product",
                "IsSelfDrop"=> false
               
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
