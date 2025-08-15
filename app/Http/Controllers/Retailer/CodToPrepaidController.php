<?php

namespace App\Http\Controllers\Retailer;

use App\Http\Controllers\Controller;
use App\Http\Validation\PasswordValidation;
use App\Http\Validation\PinValidation;
use App\Http\Validation\ProfileValidation;
use App\Libraries\Message\Whatsapp;
use App\Libraries\Payment\PayWebsiteDuniya;
use App\Libraries\Payment\PhonePe;
use App\Models\CodPayment;
use Illuminate\Support\Facades\Log;
use App\Models\Shipment;
use App\Models\Topup;
use App\Models\User;
use App\Support\Email;
use Dompdf\Dompdf;
use Exception;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class CodToPrepaidController extends Controller
{

    public function codToPrepaidResponse(Request $request, $payment)
    {

        Log::info('PayWebsiteDuniya Redirect Api Response - PaymentLink', $request->all());
        $payWebduniya = new PayWebsiteDuniya();
        $res = $payWebduniya->redirectResponse($request->encRes);
        if (!empty($res)) {

            $codPayment = CodPayment::where('shipment_id', $res->response->source_id ?? '')->first();
            if (empty($codPayment))
                $codPayment = new CodPayment();

            if (!empty($codPayment->captured)) {
                Log::info("Payment Already Captured By Wehook Response, PayWebsiteDuniya - PaymentLink", [$res->response->txn_id]);
                return redirect()->to('/payment-link-success')->with('success', 'Payment is Successfully completed.');
            }

            if (!empty($res->status)) {
                $codPayment->status        = 'success';
            } else {
                $codPayment->status        = 'rejected';
            }
            $codPayment->shipment_id       = $res->response->source_id;
            $codPayment->amount            = $res->response->amount ?? '';
            $codPayment->message           = $res->response->msg ?? '';
            $codPayment->payment_channel   = 'PayWebsiteDuniya';
            $codPayment->txn_id            = $res->response->txn_id ?? "";
            $codPayment->payment_has_code  = $res->response->id ?? '';
            $codPayment->payment_id        = $res->response->trans_id ?? '';
            $codPayment->payment_status    = $res->response->payment_status ?? '';
            $codPayment->api_response      = $res->response ?? array();
            $codPayment->time              = time();
            $codPayment->save();

            if ($codPayment->status == 'success' && empty($codPayment->captured)) {
                $amount = $codPayment->amount ?? 0;

                //mark shipment as cod to prepaid
                $shipment = Shipment::find($codPayment->shipment_id);
                $shipment->cod                 = 'prepaid';
                $shipment->payment_mode        = 'prepaid';
                $shipment->cod_amount          = (float)0;
                $shipment->cod_to_prepaid      = 1;
                $shipment->cod_prepaid_amount  = $codPayment->amount;
                $shipment->save();

                $cod = CodPayment::find($codPayment->_id);
                $cod->captured = 1;
                $cod->save();

                Log::info("Cod Amount Successfully Captured by PayWebsiteDuniya Cod to Prepaid", [$amount]);

                $this->sendWpNotification($shipment->_id);

                return redirect()->to('/payment-link-success')->with('success', 'Payment is Successfully completed.');
            } else {
                Log::warning("Cod Amount not Captured, Due to not got success response from PayWebsiteDuniya.");
                return redirect()->to('/payment-link-failed')->with('error', 'Something went wrong trans id not found.');
            }
        }
    }


    public function callback(Request $request, $payment)
    {

        Log::info('PayWebsiteDuniya Webhook Api Response - PaymentLink', [$request->all()]);
        if (empty($request->all())) {
            return response(['status' => false, 'msg' => 'Not get Any Webhook Respone.', [$request->all()]]);
        }

        $payWebduniya = new PayWebsiteDuniya();
        $res = $payWebduniya->webhookResponse($request->encRes);
        if (!empty($res)) {

            $codPayment = CodPayment::where('shipment_id', $res->response->source_id ?? '')->first();
            if (empty($codPayment))
                $codPayment = new CodPayment();

            if (!empty($codPayment->captured)) {
                Log::info("Payment Already Captured By Api Response Webhook, PayWebsiteDuniya PaymentLink", [$res->response->txn_id]);
                return false;
            }

            if (!empty($res->status)) {
                $codPayment->status        = 'success';
            } else {
                $codPayment->status        = 'rejected';
            }
            $codPayment->shipment_id       = $res->response->source_id;
            $codPayment->amount            = $res->response->amount ?? '';
            $codPayment->message           = $res->response->msg ?? '';
            $codPayment->payment_channel   = 'PayWebsiteDuniya';
            $codPayment->txn_id            = $res->response->txn_id ?? "";
            $codPayment->payment_has_code  = $res->response->id ?? '';
            $codPayment->payment_id        = $res->response->trans_id ?? '';
            $codPayment->payment_status    = $res->response->payment_status ?? '';
            $codPayment->api_response      = $res->response ?? array();
            $codPayment->save();

            if ($codPayment->status == 'success' && empty($codPayment->captured)) {
                $amount = $topup->amount ?? 0;

                //mark shipment as cod to prepaid
                $shipment = Shipment::find($codPayment->shipment_id);
                $shipment->cod                 = 'prepaid';
                $shipment->payment_mode        = 'prepaid';
                $shipment->cod_amount          = (float)0;
                $shipment->cod_to_prepaid      = 1;
                $shipment->cod_prepaid_amount  = $codPayment->amount;
                $shipment->save();

                $cod = CodPayment::find($codPayment->_id);
                $cod->captured = 1;
                $cod->save();

                Log::info("Cod Amount Successfully Captured by PayWebsiteDuniya PaymentLink Webhook.", [$amount]);
                $this->sendWpNotification($shipment->_id);
                // return redirect()->to('retailer/passbook')->with('success', 'Payment is Successfully completed.');
            } else {
                Log::warning("Cod Amount not Captured, Due to some issue on PaymentLink Webhook Response.");
                // return redirect()->to('retailer/topup-history')->with('error', 'Something went wrong trans id not found.');
            }
            return response(['status' => true, 'msg' => 'PaymentLink Webhook Response Captured Successfully.']);
        } else {
            return response(['status' => false, 'msg' => 'PaymentLink Webhook Respone Not Captured Successfully.']);
        }
    }


    //for send whatsapp notification
    public function sendWpNotification($_id)
    {
        $ship = Shipment::with(['Outlet'])->find($_id);
        $data = [
            'event'          => 'payment_confirm',
            'shipment_id'    => $ship->_id,
            'order_id'       => $ship->ref_no ?? '',
            'tracking_link'  => $ship->tracking_link ?? '',
            'customer_phone' => $ship->delivery['phone'] ?? '',
            'customer_name'  => $ship->delivery['name'] ?? '',
            'brand_name'     => $ship->Outlet->outlet_name ?? '',
        ];
        // Log::channel('whatsapp')->info('REquest', [$data]);
        $whatsapp = new Whatsapp();
        $whatsapp->sendMsg($data);
    }


    // public function codToPrepaidResponse(Request $request, $payment)
    // {

    //     Log::info('PayWebsiteDuniya Redirect Api Response - PaymentLink', $request->all());
    //     $payWebduniya = new PayWebsiteDuniya();
    //     $res = $payWebduniya->redirectResponse($request->encRes);
    //     if (!empty($res)) {

    //         $codPayment = CodPayment::where('payment_id', $res->response->txn_id ?? '')->where('payment_has_code', $res->response->id ?? '')->first();

    //         if (empty($codPayment)) {
    //             Log::info("Something went wrong Invaliad Txn Id/Payment Has Code, PayWebsiteDuniya - PaymentLink", [$res->response->txn_id]);
    //             return redirect()->to('/payment-link-failed')->with('success', 'Payment is Successfully completed.');
    //         }

    //         if (!empty($codPayment->captured)) {
    //             Log::info("Payment Already Captured By Wehook Response, PayWebsiteDuniya - PaymentLink", [$res->response->txn_id]);
    //             return redirect()->to('/payment-link-success')->with('success', 'Payment is Successfully completed.');
    //         }

    //         if (!empty($res->status)) {
    //             $codPayment->status        = 'success';
    //         } else {
    //             $codPayment->status        = 'rejected';
    //         }
    //         $codPayment->message           = $res->response->msg ?? '';
    //         $codPayment->payment_channel   = 'PayWebsiteDuniya';
    //         $codPayment->txn_id            = $res->response->txn_id ?? "";
    //         $codPayment->payment_has_code  = $res->response->id ?? '';
    //         $codPayment->payment_status    = $res->response->payment_status ?? '';
    //         $codPayment->api_response      = $res->response ?? array();
    //         $codPayment->save();

    //         if ($codPayment->status == 'success' && empty($codPayment->captured)) {
    //             $amount = $codPayment->amount ?? 0;

    //             //mark shipment as cod to prepaid
    //             $shipment = Shipment::find($codPayment->shipment_id);
    //             $shipment->cod                 = 'prepaid';
    //             $shipment->payment_mode        = 'prepaid';
    //             $shipment->cod_amount          = (float)0;
    //             $shipment->cod_to_prepaid      = 1;
    //             $shipment->cod_prepaid_amount  = $codPayment->amount;
    //             $shipment->save();

    //             $cod = CodPayment::find($codPayment->_id);
    //             $cod->captured = 1;
    //             $cod->save();
    //             Log::info("Cod Amount Successfully Captured by PayWebsiteDuniya Cod to Prepaid", [$amount]);
    //             return redirect()->to('/payment-link-success')->with('success', 'Payment is Successfully completed.');
    //         } else {
    //             Log::warning("Cod Amount not Captured, Due to not got success response from PayWebsiteDuniya.");
    //             return redirect()->to('/payment-link-failed')->with('error', 'Something went wrong trans id not found.');
    //         }
    //     }
    // }


    // public function callback(Request $request, $payment)
    // {

    //     Log::info('PayWebsiteDuniya Webhook Api Response - PaymentLink', [$request->all()]);
    //     if (empty($request->all())) {
    //         return response(['status' => false, 'msg' => 'Not get Any Webhook Respone.', [$request->all()]]);
    //     }

    //     $payWebduniya = new PayWebsiteDuniya();
    //     $res = $payWebduniya->webhookResponse($request->encRes);
    //     if (!empty($res)) {

    //         $codPayment = CodPayment::where('payment_id', $res->response->txn_id ?? '')->where('payment_has_code', $res->response->id ?? '')->first();

    //         if (empty($codPayment)) {
    //             Log::info("Something went wrong Invaliad Txn Id/Payment Has Code  Webhook Response, PayWebsiteDuniya - PaymentLink", [$res->response->txn_id]);
    //             return false;
    //         }

    //         if (!empty($codPayment->captured)) {
    //             Log::info("Payment Already Captured By Api Response Webhook, PayWebsiteDuniya PaymentLink", [$res->response->txn_id]);
    //             return false;
    //         }

    //         if (!empty($res->status)) {
    //             $codPayment->status        = 'success';
    //         } else {
    //             $codPayment->status        = 'rejected';
    //         }
    //         $codPayment->message           = $res->response->msg ?? '';
    //         $codPayment->payment_channel   = 'PayWebsiteDuniya';
    //         $codPayment->txn_id            = $res->response->txn_id ?? "";
    //         $codPayment->payment_has_code  = $res->response->id ?? '';
    //         $codPayment->payment_status    = $res->response->payment_status ?? '';
    //         $codPayment->api_response      = $res->response ?? array();
    //         $codPayment->save();

    //         if ($codPayment->status == 'success' && empty($codPayment->captured)) {
    //             $amount = $topup->amount ?? 0;

    //             //mark shipment as cod to prepaid
    //             $shipment = Shipment::find($codPayment->shipment_id);
    //             $shipment->cod                 = 'prepaid';
    //             $shipment->payment_mode        = 'prepaid';
    //             $shipment->cod_amount          = (float)0;
    //             $shipment->cod_to_prepaid      = 1;
    //             $shipment->cod_prepaid_amount  = $codPayment->amount;
    //             $shipment->save();

    //             $cod = CodPayment::find($codPayment->_id);
    //             $cod->captured = 1;
    //             $cod->save();

    //             Log::info("Cod Amount Successfully Captured by PayWebsiteDuniya PaymentLink Webhook.", [$amount]);
    //             // return redirect()->to('retailer/passbook')->with('success', 'Payment is Successfully completed.');
    //         } else {
    //             Log::warning("Cod Amount not Captured, Due to some issue on PaymentLink Webhook Response.");
    //             // return redirect()->to('retailer/topup-history')->with('error', 'Something went wrong trans id not found.');
    //         }

    //         return response(['status' => true, 'msg' => 'PaymentLink Webhook Response Captured Successfully.']);
    //     } else {
    //         return response(['status' => false, 'msg' => 'PaymentLink Webhook Respone Not Captured Successfully.']);
    //     }
    // }


    public function successPage()
    {

        return view('retailer.PaymentLinkSuccess');
    }

    public function failedPage()
    {
        return view('retailer.PaymentLinkFailed');
    }
}
