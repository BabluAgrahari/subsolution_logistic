<?php



namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;
use App\Libraries\Api\Webhook;
use App\Libraries\Charges;
use App\Http\Validation\B2CShipmentValidation;
use App\Libraries\Message\Whatsapp;
use App\Models\B2BCodAmount;
use App\Models\ApiList;
use App\Models\Charges as ChargesModal;
use App\Models\Outlet;
use App\Models\Api\SubExpress as SubExpressModal;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;
use App\Models\ZoneArea;
use App\Libraries\Couriers\Delhivery;
use App\Models\Shipment;
use App\Models\B2BShipment;
use App\Models\PickupAddress;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TrackB2bExportDelhivery;
use App\Libraries\Couriers\DelhiveryB2C;
use Illuminate\Support\Facades\Log;
use App\Libraries\Wallet;

class WebhookController extends Controller
{

    public function b2cWebhook(Request $request, $apiType)
    {
        Log::info('B2C Delhivery webhook Request', [$request->all()]);
        try {
            switch (strtolower($apiType)) {
                case 'delhivery':
                    $res = $this->B2CDelhiveryRes($request->all());
                    break;
                default:
                    $res = [];
                    break;
            }

            if ($res)
                return response()->json(['message' => 'success'], 200);

            Log::warning('B2C Delhivery webhook Status not update');
            return response()->json(['message' => 'error'], 403);
        } catch (Exception $e) {
            Log::warning('B2C Delhivery webhook Status not update', [$e->getMessage()]);
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    private function B2CDelhiveryRes($request)
    {
        $request = (object)$request;
        $statusCode = $request->Shipment['NSLCode'] ?? '';
        if ($statusCode == 'DTUP-210')
            return false;

        $awb = $request->Shipment['AWB'] ?? '';
        $b2c = Shipment::with('outlet')->where('awb', $awb)->first();
        if (empty($b2c)) {
            Log::warning('B2C Shipment Not found for this AWB', [$awb]);
            return false;
        }

        $status = $request->Shipment['Status']['Status'] ?? '';

        /* get data from track shipment pai */
        $delhiveryB2C = new DelhiveryB2C();
        $trackRes = $delhiveryB2C->trackShipment($awb);
        // Log::info('B2C Track shipment api Response', [$trackRes]);
        if (!empty($trackRes['status']))
            $status = $trackRes['status'] ?? '';

        if (!empty($trackRes['exp_del_date']))
            $b2c->exp_del_date = $trackRes['exp_del_date'] ?? '';
        /*end*/

        $msg = $request->Shipment['Status']['Instructions'] ?? '';
        if ($msg == 'Seller cancelled the order') {
            $status = 'cancelled';
        }


        if (!empty($status))
            $b2c->courier_status = strtolower($status);
        if (!empty($msg))
            $b2c->message = $msg;

        $courier_status = strtolower(str_replace(' ', '_', $status));

        if (!empty($msg) && strtolower($status) == 'rto' && strtolower($msg) == 'return accepted')
            $courier_status = 'rto_delivered';

        if (!empty(config('global.b2cStatus')[$courier_status]))
            $b2c->status = config('global.b2cStatus')[$courier_status];

        if ($b2c->save()) {

            if ($b2c->courier_status == 'rto' && empty($b2c->rto_charges)) {

                if (empty($b2c->outlet->rto_charge)) {
                    /*start passbook debit functionality*/
                    $cod_charge = !empty($b2c->all_charges['cod_charge']) ? $b2c->all_charges['cod_charge'] : 0;
                    $amount = $b2c->total_charges - $cod_charge;
                    spentTopupAmount($b2c->retailer_id, $amount);
                    $para = [
                        'retailer_id' => $b2c->retailer_id,
                        'amount'      => $amount,
                        'date'        => $b2c->created,
                        'fees'        => 0,
                        'type'        => 'debit',
                        'mode'        => 'Shipment',
                        'shipment_id' => $b2c->shipment_id,
                        'remark'      => 'Shipment Marked in RTO',
                    ];
                    transferHistory($para);
                    /*end passbook debit functionality*/
                    Log::info('Amount debited form wallet due to B2C Shipment marked in RTO', [$amount]);

                    $paymentPayload = [
                        "amount" => $amount,
                        "currency" => "INR",
                        "reference_id" => $b2c->ref_no,
                        "description" => "Amount Debit by Admin Shipment RTO",
                        "metadata" => "",
                        "remarks" => [
                          "status" => 'Shipment RTO',
                          "admin_comment" => $b2c->message,
                          "payment_date" => time(),
                          "payment_mode" => 'Shipment RTO',
                          "payment_channel" => 'admin_shipment_rto',
                          'channel'=> 'admin_shipment_rto',
                          "shipment_id"=> $b2c->_id,
                          "shipment_ref_no"=> $b2c->ref_no
                        ]
                   ];
                   $wallet = new Wallet();
                   $result = $wallet->debitAmount($paymentPayload,$b2c->retailer_id);
                }

                $update = Shipment::find($b2c->_id);
                $update->rto_charges = 1;
                $update->save();
            }

            //push data to webhook
            if (!empty($b2c->source) && $b2c->source == 'api') {
                $webhook = new Webhook();
                $webhook->trigger($b2c->_id);
            }

            //trigger whatsapp Msg
            if (in_array($b2c->status, ['shipped', 'delivered', 'rto', 'rto_delivered'])) {

                $courier_id = $b2c->courier_id;
                $api = ApiList::find($courier_id);
                $parentCourier = $api->parent_courier ?? '';

                $event = match ($b2c->status) {
                    'shipped' => 'order_shipped',
                    'delivered' => 'order_delivered',
                    'rto_delivered', 'rto' => 'delivery_failed',
                    default => '',
                };
                $data = [
                    'event'           => $event,
                    'shipment_id'     => $b2c->_id,
                    'customer_phone'  => $b2c->delivery['phone'] ?? '',
                    'customer_name'   => $b2c->delivery['name'] ?? '',
                    'business_name'   => $b2c->Outlet->outlet_name ?? '',
                    'courier'         => ucwords($parentCourier ?? ''),
                    'tracking_number' => $b2c->tracking_no ?? ''
                ];
                $whatsapp = new Whatsapp();
                $whatsapp->sendMsg($data);
            }
        }

        return true;
    }





    public function b2bWebhook(Request $request, $apiType)
    {
        Log::info('B2B Delhivery webhook Request', [$request->all()]);
        try {
            switch (strtolower($apiType)) {
                case 'delhivery':
                    $res = $this->B2BdelhiveryRes($request->all());
                    break;
                default:
                    $res = [];
                    break;
            }

            if ($res)
                return response()->json(['message' => 'success'], 200);

            Log::warning('B2B Delhivery webhook Status not update');
            return response()->json(['message' => 'error'], 403);
        } catch (Exception $e) {
            Log::warning('B2B Delhivery webhook Status not update', [$e->getMessage()]);
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    private function B2BdelhiveryRes($request)
    {
        $request = (object)$request;
        $awb = $request->Shipment['AWB'] ?? '';
        $b2b = Shipment::with('outlet')->where('awb', $awb)->first();
        if (empty($b2b)) {
            Log::warning('B2B Shipment Not found for this AWB', [$awb]);
            return false;
        }

        $status = $request->Shipment['Status']['Status'] ?? '';
        $msg = $request->Shipment['Status']['Instructions'] ?? '';
        // Log::warning('ddddd-' . $msg);
        if ($msg == 'Seller cancelled the order') {
            $status = 'cancelled';
        }

        if (!empty($status))
            $b2b->courier_status = $status;
        if (!empty($msg))
            $b2b->message = $msg;

        $courier_status = strtolower(str_replace(' ', '_', $status));

        if (!empty($msg) && strtolower($status) == 'rto' && strtolower($msg) == 'return accepted')
            $courier_status = 'rto_delivered';

        if (!empty(config('global.b2cStatus')[$courier_status]))
            $b2b->status = config('global.b2cStatus')[$courier_status];

        if ($b2b->save()) {

            /*start update subexpress shipment*/
            if (!empty($b2b->sub_express_id)) {
                $subExpress = SubExpressModal::where('shipment_id', $b2b->_id)->where('_id', $b2b->sub_express_id)->first();
                $subExpress->courier_status  = $b2b->courier_status ?? '';
                $subExpress->message         = $b2b->message ?? '';
                $subExpress->status          = $b2b->status;
                $subExpress->save();
            }
            /*end update subexpress shipment*/


            if ($b2b->courier_status == 'rto' && empty($b2b->rto_charges)) {
                /*start passbook debit functionality*/
                if (empty($b2b->outlet->rto_charge)) {
                    $cod_charge = !empty($b2b->all_charges['cod_charge']) ? $b2b->all_charges['cod_charge'] : 0;
                    $amount = $b2b->total_charges - $cod_charge;
                    spentTopupAmount($b2b->retailer_id, $amount);
                    $para = [
                        'retailer_id' => $b2b->retailer_id,
                        'amount'      => $amount,
                        'date'        => $b2b->created,
                        'fees'        => 0,
                        'type'        => 'debit',
                        'mode'        => 'Shipment',
                        'shipment_id' => $b2b->shipment_id,
                        'remark'      => 'Shipment Marked in RTO',
                    ];
                    transferHistory($para);
                    Log::info('Amount debited form wallet due to B2B Shipment marked in RTO', [$amount]);
                    /*end passbook debit functionality*/

                    $paymentPayload = [
                        "amount" => $amount,
                        "currency" => "INR",
                        "reference_id" => $b2b->ref_no,
                        "description" => "Amount Debit by Admin Shipment RTO",
                        "metadata" => "",
                        "remarks" => [
                          "status" => 'Shipment RTO',
                          "admin_comment" => $b2b->message,
                          "payment_date" => time(),
                          "payment_mode" => 'Shipment RTO',
                          "payment_channel" => 'admin_shipment_rto',
                          'channel'=> 'admin_shipment_rto',
                          "shipment_id"=> $b2b->_id,
                          "shipment_ref_no"=> $b2b->ref_no
                        ]
                   ];
                   $wallet = new Wallet();
                   $result = $wallet->debitAmount($paymentPayload,$b2b->retailer_id);
                }
                $update = Shipment::find($b2b->_id);
                $update->rto_charges = 1;
                $update->save();
            }

            //push data to webhook
            if (!empty($b2b->source) && $b2b->source == 'api') {
                $webhook = new Webhook();
                $webhook->trigger($b2b->_id);
            }

            //trigger whatsapp Msg
            if (in_array($b2b->status, ['shipped', 'delivered', 'rto', 'rto_delivered'])) {

                $courier_id = $b2b->courier_id;
                $api = ApiList::find($courier_id);
                $parentCourier = $api->parent_courier ?? '';

                $event = match ($b2b->status) {
                    'shipped' => 'order_shipped',
                    'delivered' => 'order_delivered',
                    'rto_delivered', 'rto' => 'delivery_failed',
                    default => '',
                };
                $data = [
                    'event'           => $event,
                    'shipment_id'     => $b2b->_id,
                    'customer_phone'  => $b2b->delivery['phone'] ?? '',
                    'customer_name'   => $b2b->delivery['name'] ?? '',
                    'business_name'   => $b2b->Outlet->outlet_name ?? '',
                    'courier'         => ucwords($parentCourier ?? ''),
                    'tracking_number' => $b2b->tracking_no ?? ''
                ];
                $whatsapp = new Whatsapp();
                $whatsapp->sendMsg($data);
            }

            return true;
        }
        // $b2b->track_response = $res['api_res'];
    }


    public function samrtrWebhook(Request $request)
    {
        Log::info('Webhook Request - Samrtr', [$request->all()]);
        // $request = (object)$request;
        $awb = $request->awb_number ?? '';
        $shipment = Shipment::with('outlet')->where('awb', $awb)->first();
        if (empty($shipment)) {
            Log::warning('Shipment Not found for this AWB - Samrtr', [$awb]);
            return response([
                "awb" => $request->awb_number,
                "status" => false,
                "reason" => "AWB does not exist",
                "status_update_number" => $request->awb_number
            ]);
        }

        $statusCode = $request->status_code ?? '';
        $status = config("global.smartrStatusCode.$statusCode");
        $msg = $request->remarks ?? '';
        if (!empty($status))
            $shipment->courier_status = $status;

        if (!empty($msg))
            $shipment->message = $msg;

        $courier_status = $status;
        if (strtolower($status) == 'rto')
            $courier_status = 'rto_delivered';

        if (!empty(config('global.b2cStatus')[$courier_status]))
            $shipment->status = config('global.b2cStatus')[$courier_status];

        if ($shipment->save()) {

            /*start update subexpress shipment*/
            if (!empty($shipment->sub_express_id)) {
                $subExpress = SubExpressModal::where('shipment_id', $shipment->_id)->where('_id', $shipment->sub_express_id)->first();
                $subExpress->courier_status  = $shipment->courier_status ?? '';
                $subExpress->message         = $shipment->message ?? '';
                $subExpress->status          = $shipment->status;
                $subExpress->save();
            }
            /*end update subexpress shipment*/


            if ($shipment->courier_status == 'rto' && empty($shipment->rto_charges)) {
                /*start passbook debit functionality*/
                if (empty($shipment->outlet->rto_charge)) {
                    $cod_charge = !empty($shipment->all_charges['cod_charge']) ? $shipment->all_charges['cod_charge'] : 0;
                    $amount = $shipment->total_charges - $cod_charge;
                    spentTopupAmount($shipment->retailer_id, $amount);
                    $para = [
                        'retailer_id' => $shipment->retailer_id,
                        'amount'      => $amount,
                        'date'        => $shipment->created,
                        'fees'        => 0,
                        'type'        => 'debit',
                        'mode'        => 'Shipment',
                        'shipment_id' => $shipment->shipment_id,
                        'remark'      => 'Shipment Marked in RTO',
                    ];
                    transferHistory($para);
                    Log::info('Amount debited form wallet due to Shipment marked in RTO', [$amount]);

                    $paymentPayload = [
                        "amount" => $amount,
                        "currency" => "INR",
                        "reference_id" => $shipment->ref_no,
                        "description" => "Amount Debit by Admin Shipment RTO",
                        "metadata" => "",
                        "remarks" => [
                          "status" => 'Shipment RTO',
                          "admin_comment" => $shipment->message,
                          "payment_date" => time(),
                          "payment_mode" => 'Shipment RTO',
                          "payment_channel" => 'admin_shipment_rto',
                          'channel'=> 'admin_shipment_rto',
                          "shipment_id"=> $shipment->_id,
                          "shipment_ref_no"=> $shipment->ref_no
                        ]
                   ];
                   $wallet = new Wallet();
                   $result = $wallet->debitAmount($paymentPayload,$shipment->retailer_id);
                }
                /*end passbook debit functionality*/
                $update = Shipment::find($shipment->_id);
                $update->rto_charges = 1;
                $update->save();
            }

            //push data to webhook
            if (!empty($shipment->source) && $shipment->source == 'api') {
                $webhook = new Webhook();
                $webhook->trigger($shipment->_id);
            }

            //trigger whatsapp Msg
            if (in_array($shipment->status, ['shipped', 'delivered', 'rto', 'rto_delivered'])) {
                $courier_id = $shipment->courier_id;
                $api = ApiList::find($courier_id);
                $parentCourier = $api->parent_courier ?? '';

                $event = match ($shipment->status) {
                    'shipped' => 'order_shipped',
                    'delivered' => 'order_delivered',
                    'rto_delivered', 'rto' => 'delivery_failed',
                    default => '',
                };
                $data = [
                    'event'           => $event,
                    'shipment_id'     => $shipment->_id,
                    'customer_phone'  => $shipment->delivery['phone'] ?? '',
                    'customer_name'   => $shipment->delivery['name'] ?? '',
                    'business_name'   => $shipment->Outlet->outlet_name ?? '',
                    'courier'         => ucwords($parentCourier ?? ''),
                    'tracking_number' => $shipment->tracking_no ?? ''
                ];
                $whatsapp = new Whatsapp();
                $whatsapp->sendMsg($data);
            }

            return response([
                "awb" => $shipment->awb,
                "status" => true,
                "status_update_number" => $request->status_update_number
            ]);
        } else {
            return response([
                "awb" => $request->awb_number,
                "status" => false,
                "reason" => "AWB does not exist",
                "status_update_number" => $request->awb_number
            ]);
        }
    }


    public function intargosWebhook(Request $request)
    {
        // $request = (object)$request;
        Log::warning('Webhook Api Response - InTargos', [$request->all()]);
        $awb = $request->awbNumber ?? '';
        $shipment = Shipment::with('outlet')->where('awb', $awb)->first();
        if (empty($shipment)) {
            Log::warning('Webook Shipment Not found for this AWB - InTargos', [$awb]);
            return false;
        }

        $statusCode = $request->statusCode ?? '';
        $status = config("global.inTargosStatus.$statusCode");
        $msg = $request->statusDescription ?? '';
        if (!empty($status))
            $shipment->courier_status = $status;

        if (!empty($msg))
            $shipment->message = $msg;

        $courier_status = $status;
        if (strtolower($status) == 'rto')
            $courier_status = 'rto_delivered';

        if (!empty(config('global.b2cStatus')[$courier_status]))
            $shipment->status = config('global.b2cStatus')[$courier_status];

        if ($shipment->save()) {

            /*start update subexpress shipment*/
            if (!empty($shipment->sub_express_id)) {
                $subExpress = SubExpressModal::where('shipment_id', $shipment->_id)->where('_id', $shipment->sub_express_id)->first();
                $subExpress->courier_status  = $shipment->courier_status ?? '';
                $subExpress->message         = $shipment->message ?? '';
                $subExpress->status          = $shipment->status;
                $subExpress->save();
            }
            /*end update subexpress shipment*/


            if ($shipment->courier_status == 'rto' && empty($shipment->rto_charges)) {
                /*start passbook debit functionality*/
                if (empty($ship->outlet->rto_charge)) {
                    $cod_charge = !empty($shipment->all_charges['cod_charge']) ? $shipment->all_charges['cod_charge'] : 0;
                    $amount = $shipment->total_charges - $cod_charge;
                    spentTopupAmount($shipment->retailer_id, $amount);
                    $para = [
                        'retailer_id' => $shipment->retailer_id,
                        'amount'      => $amount,
                        'date'        => $shipment->created,
                        'fees'        => 0,
                        'type'        => 'debit',
                        'mode'        => 'Shipment',
                        'shipment_id' => $shipment->shipment_id,
                        'remark'      => 'Shipment Marked in RTO',
                    ];
                    transferHistory($para);
                    Log::info('Amount debited form wallet due to Shipment marked in RTO', [$amount]);

                    $paymentPayload = [
                        "amount" => $amount,
                        "currency" => "INR",
                        "reference_id" => $shipment->ref_no,
                        "description" => "Amount Debit by Admin Shipment RTO",
                        "metadata" => "",
                        "remarks" => [
                          "status" => 'Shipment RTO',
                          "admin_comment" => $shipment->message,
                          "payment_date" => time(),
                          "payment_mode" => 'Shipment RTO',
                          "payment_channel" => 'admin_shipment_rto',
                          'channel'=> 'admin_shipment_rto',
                          "shipment_id"=> $shipment->_id,
                          "shipment_ref_no"=> $shipment->ref_no
                        ]
                   ];
                   $wallet = new Wallet();
                   $result = $wallet->debitAmount($paymentPayload,$shipment->retailer_id);
                    /*end passbook debit functionality*/
                }
                $update = Shipment::find($shipment->_id);
                $update->rto_charges = 1;
                $update->save();
            }

            //trigger whatsapp Msg
            if (in_array($shipment->status, ['shipped', 'delivered', 'rto', 'rto_delivered'])) {
                
                $courier_id = $shipment->courier_id;
                $api = ApiList::find($courier_id);
                $parentCourier = $api->parent_courier ?? '';
                
                $event = match ($shipment->status) {
                    'shipped' => 'order_shipped',
                    'delivered' => 'order_delivered',
                    'rto_delivered', 'rto' => 'delivery_failed',
                    default => '',
                };
                $data = [
                    'event'           => $event,
                    'shipment_id'     => $shipment->_id,
                    'customer_phone'  => $shipment->delivery['phone'] ?? '',
                    'customer_name'   => $shipment->delivery['name'] ?? '',
                    'business_name'   => $shipment->Outlet->outlet_name ?? '',
                    'courier'         => ucwords($parentCourier ?? ''),
                    'tracking_number' => $shipment->tracking_no ?? ''
                ];
                $whatsapp = new Whatsapp();
                $whatsapp->sendMsg($data);
            }

            return true;
        } else {
            return false;
        }
    }
}
