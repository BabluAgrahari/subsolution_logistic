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

    public function shipOrder($order_id,$type)
    {
        $payload = $this->orderPayload($order_id ,$type);
    //    pr($order_id);die;
        if (!$payload)
            return false;

        Log::info('Trackon api Request', [$payload]);
        $payload = json_encode($payload);
        //    echo $payload;die;

        $curl = curl_init();

        curl_setopt_array($curl, array(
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
        //  pr($response);die;
        curl_close($curl);
        $error_msg = curl_error($curl);
        $response = json_decode($response);
    //   pr($response);
        Log::info('Trackon Api Response', [$response]);
        if (!empty($response->result) && $response->result) {
            
            $awb = $response->PickupWithAWBNoOutputLst ?? '';
           
            foreach($awb as $awbno){
                $awpn=$awbno->AwbNo;
            }
            return [
                'courier' => 'trackon-'.$type,
                'awb'     => $awpn,
                'status'  => 'success',
                'message' => $response->errMsg,
                'api'     => $response
            ];
        } else if (empty($response->result) || !$response->result) {
            return [
                'courier' => 'Trackon-'.$type,
                'status' => 'failed',
                'message' => $response->errMsg,
                'api' => $response
            ];
        } else {
            return [
                'courier' => 'Trackon-'.$type,
                'status' => 'fail',
                'message' => 'Something went wrong in Api.',
                'api' => $response
            ];
        }
    }

    private function orderPayload($order_id ,$type)
    {
        $order = B2BShipment::find($order_id);
        //  pr($order->toArray());die;
        if (empty($order))
            return false;

        $box_weight=0;
        $box =0;
        if (!empty($order->dimensions)) {
            foreach ($order->dimensions as $piece => $dimension) {
                $dimension = (object)$dimension;
                $box += $dimension->box ?? 0;
            }
        }


        //  pr($order->api??2);die;
        $payload = [

            "Appkey" => "3wdpo90mjrttdMST1hzcz",
            "userId" => "D20833",
            "password" => "dMST1hmmk4433ll",
            "ActionType" => "Book",
            "ServiceType" => $type,
            "DocType" => "D",
            "TypeOfService" => "Surface",
            "PickupDate" => date('d/m/Y'),
            "PickupTime" => date('h:i'),
            "CustomerCode" => "D20834",
            "AwbNo" => "",
            "RefNo" => rand(1111,9999),
            "PickupLocCode" => "",
            "PickupCustName" => !empty($order->delivery['name']) ? $order->delivery['name'] : '',
            "PickupAddress" => !empty($order->delivery['address']) ? $order->delivery['address'] : '',
            "PickupPin" => !empty($order->delivery['pincode']) ? $order->delivery['pincode'] : '',
            "PickupCustPhone" => !empty($order->delivery['phone']) ? $order->delivery['phone'] : '',
            "DeliveryLocCode" => "",
            "DeliveryCustName" => !empty($order->delivery['name']) ? $order->delivery['name'] : '',
            "DeliveryAddress" => !empty($order->delivery['address']) ? $order->delivery['address'] : '',
            "DeliveryPin" => !empty($order->delivery['pincode']) ? $order->delivery['pincode'] : '',
            "DeliveryCustPhone" => !empty($order->delivery['phone']) ? $order->delivery['phone'] : '',
            "ItemName" => "Book",
            "PaperWorkAttached" => "Eway Bill Copy",
            "InvoiceValue" => !empty($order->total_charges? $order->total_charges : ''),
            "NoOfPieces" => $box,
            "Weight" => $order->total_weight,
            "Remark" => $order->box_remarks,
            "IsSelfDrop" => false

        ];

        //    pr($payload);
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
        Log::info('Trackon Api Response ' . $api, [$response]);
        $response = json_decode($response);

        return $response;
    }
}
