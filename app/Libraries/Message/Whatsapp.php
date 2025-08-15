<?php

namespace App\Libraries\Message;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Outlet;
use App\Models\Shipment;
use App\Models\CodPayment;
use App\Models\WhatsappMessage;
use App\Libraries\Payment\PayWebsiteDuniya;
use App\Models\PgIntegration;
use Illuminate\Support\Facades\Auth;

class Whatsapp
{

    protected $baseUrl = '';
    public function __construct()
    {
        $this->baseUrl = '';
    }


    public function sendMsg($request = null)
    {
        return false;
        if (empty($request))
            return false;

        $request = (object)$request;

        $customerPhone = $request->customer_phone ?? null;
        if ($customerPhone) {
            $customerPhone = preg_replace('/[^0-9]/', '', $customerPhone);
            if (substr($customerPhone, 0, 2) !== '91') {
                $customerPhone = '91' . $customerPhone;
            }
        }

        $payload = [
            "event"            => $request->event ?? null,
            "order_id"         => $request->order_id ?? null,
            "customer_phone"   => $customerPhone ?? null,
            "customer_name"    => $request->customer_name ?? null,
            "business_name"    => $request->business_name ?? null,
            "courier_company"  => $request->courier ?? null,
            "tracking_number"  => $request->tracking_number ?? null,
            "tracking_link"    => $request->tracking_link ?? null,
            "ndr_reason"       => $request->ndr_reason ?? null,
            "brand_name"       => $request->brand_name ?? null,
            'complany_name'    => $request->company_name ?? null, //'SubSolution',
            "powered_by"       => "SubSolution",
            "email"            => $request->email ?? null, //'sales@subsolution.in',
            "username"         => $request->username ?? null,
            "password"         => $request->password ?? null,
            "website"          => $request->website ?? null,
            'supportmail'      => $request->supportmail ?? null
        ];
        Log::channel('whatsapp')->info('Whatsapp Msg Send Request', [$payload]);
        $payload = json_encode($payload);


        //check wahtsapp msg alreday 
        if (!empty($request->shipment_id)) {
            $check = WhatsappMessage::where('shipment_id', $request->shipment_id)->where('event', $request->event)->count();
            if ($check > 0) {
                Log::channel('whatsapp')->info('Whatsapp Msg Already Send for This event', [$request->event]);
                return false;
            }
        }

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://nurenaiautomatic-b7hmdnb4fzbpbtbh.canadacentral-01.azurewebsites.net/webhook/subsolution',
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
        $res = (object)json_decode($response);

        Log::channel('whatsapp')->info('Whatsapp Msg Send Response', [$res]);
        if (!empty($res) && !empty($res->success)) {
            if (!empty($request->shipment_id)) {
                $this->saveMsg($request);
            }
            return true;
        } else {
            return false;
        }
    }

    private function saveMsg($request)
    {
        $request = (object)$request;

        $save = new WhatsappMessage();
        $save->shipment_id = $request->shipment_id;
        $save->event = $request->event;
        $save->msg_template = $this->msgTemplate($request);
        if ($save->save())
            return true;
    }


    public function webhook(Request $request)
    {

        Log::channel('whatsapp')->info('Whatsapp Msg Webhook Response', [$request->all()]);

        return response()->json(['status' => true, 'msg' => 'Captured Successfully']);
    }


    public function generatePaymentLink($ref_id)
    {
        $ship = Shipment::with(['Outlet'])->where('ref_no', $ref_id)->first();
        $websiteDuniya = new PayWebsiteDuniya();
        $response = $websiteDuniya->payment($ship->cod_amount, $ship->_id, 'paymentLink');

        if (!empty($response) && $response['status'] == 'success') {
            $url = $response['url'] ?? '';
        } else {
            Log::channel('whatsapp')->warning('PayWebDuniya Payment Link Response -' . $ship->ref_no, [$response['message'] ?? '']);
            return false;
        }

        // echo $url;
        // die;
        Log::channel('whatsapp')->info('PayWebDyniya Payment Link Generated -' . $ship->ref_no);
        $data = [
            'event'          => 'order_created',
            'shipment_id'    => $ship->_id,
            'customer_phone' => $ship->delhivery['phone'] ?? '',
            'customer_name'  => $ship->delhivery['name'] ?? '',
            'business_name'  => $ship->Outlet->outlet_name ?? '',
            'url' => $url
        ];
        $res = $this->sendMsg($data);
        if ($res) {
            return true;
        } else {
            return false;
        }
        // }
    }


    private function msgTemplate($request)
    {
        $request = (object)$request;
        $url = url('/');
        switch ($request->event) {
            case 'order_shipped':
                $msg = "Hi $request->customer_name, your order from $request->business_name has been Dispatch via $request->courier_company with Tracking #$request->tracking_number.
                    Powered By: $request->powered_by";
                break;
            case 'arriving_today':
                $msg = "Hi $request->customer_name, your order from $request->business_name will be delivered by $request->courier_company's agent today. Please be available to receive the order.
                      Powered By: $request->powered_by";
                break;
            case 'delivery_failed':
                $msg = "Dear $request->customer_name, We regret to inform you that your order from $request->business_name with Tracking #$request->tracking_number was not delivered due to $request->ndr_reason.
                       Powered By: $request->powered_by";
                break;
            case 'order_delivered':
                $msg = "Dear $request->customer_name, your order from $request->business_name is delivered successfully by $request->courier_company. Hope it brought you a smile :)
                       Powered By: $request->powered_by";
                break;
            case 'order_confirmation':
                $msg = "Hi $request->customer_name, your order $request->order_id has been shipped via Cash on Delivery (COD). 

                        Please confirm if this is your order:
                        Yes, I am expecting this order.
                        No, I did not place this order.

                        ⚠️ If you did not place this order, please reply NO immediately to avoid delivery.

                        Track your order here: $request->tracking_link

                        Thank you for shopping with $request->business_name!";
                break;
            case 'shipment_discount':
                $msg = "Order Update: Your order $request->ref_no has been shipped!
                        Payment Mode: Cash on Delivery (COD)
                        Track your order: $request->tracking_link

                        Exclusive Offer! Prepay now and get $request->discount_amount OFF on your order. 
                        Would you like to prepay online and enjoy a smoother delivery experience? Click below to pay securely:
                        $request->payment_link

                        Hurry! This offer is valid until your order is out for delivery.";
                break;
            case 'payment_confirm':
                $msg = "Payment Confirmation & Thank You

                        Payment Received! 

                        Hi $request->customer_name, we’ve successfully received your payment for Order $request->ref_no. Your order is now confirmed as Prepaid.

                        Your package is on its way! Track your order here: $request->tracking_link

                        Thank you for choosing $request->business_name!  We appreciate your trust and look forward to serving you again.";
                break;

            case 'on_boarding':

                $msg = "
                        Hi $request->customer_name! 👋

                        Welcome to $request->complany_name! 🚚✨ We’re glad to have you on board.

                        Your login details will be shared with you within the next 24 hours. Stay tuned!

                        🔹 Website: $url
                        🔹 Powered by: $request->powered_by

                        For any questions or assistance, feel free to email us at $request->email. We're here to help!

                        Best,
                        The $request->complany_name Team";
                break;
            case 'login_details':
                $msg = "
                Hi $request->customer_name! 👋

                    Welcome to $request->complany_name! 🚚✨ Your account is now active. Here are your login details:

                    🔹 Website: $url
                    🔹 Username: $request->username
                    🔹 Password: $request->password (Please update your password after logging in for security)

                    For any assistance, feel free to email us at $request->email. We’re here to help!

                    Thank you for choosing $request->complany_name. 🚀

                    Best,
                    The $request->complany_name Team";
                break;
            default:
                $msg = "";
                break;
        }

        return $msg;
    }
}
