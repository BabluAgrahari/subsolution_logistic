<?php

namespace App\Libraries\Channel;

use App\Models\Api\SubExpress;
use App\Models\Api\SubExpress as SubExpressModal;
use App\Models\ApiList;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\PickupAddress;
use App\Models\Shipment;
use App\Models\ShipmentChannel;
use App\Models\User;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Shopify
{
    public $outlet_code;
    public $access_token;
    public $domain;

    private function credentials($id)
    {
        $channel = ShipmentChannel::find($id);
        $this->outlet_code = $channel->outlet_no;
        $this->access_token = $channel->credentails['access_token'];
        $this->domain = $channel->credentails['domain'];
    }

    public function order(Request $request, $code)
    {
        $outlet = Outlet::where('outlet_no', (int) $code)->whereIn('account_status', [1, '1'])->first();
        if (empty($outlet)) {
            Log::info('Outlet not found for this Outlet Code1 -' . $code);
            return false;
        }

        Log::info('Shopify Request Code -' . $code, [$request->all()]);
        $user = User::where('outlet_id', $outlet->_id)->first();
        $pickup = PickupAddress::where('retailer_id', $user->_id)->first();

        $risk_type = $outlet->risk_type ?? 'owner_risk';

        $invoices[] = [
            'eway_bill_no' => '',
            'invoice_no' => $request->order_number ?? '',
            'invoice_amount' => $request->current_total_price ?? 0,
            'invoice_date' => !empty($request->updated_at) ? date('Y-m-d', strtotime($request->updated_at)) : '',
            'invoice_attachment' => ''
        ];

        $productName = '';
        $items = $request->line_items;
        foreach ($items as $item) {
            $productName .= ($item['name'] ?? '') . ',';
        }
        $dimensions[] = [
            'type' => 'cm',
            'box' => 1,
            'length' => 10,
            'height' => 9,
            'width' => 10
        ];

        $delivery = [
            'phone' => ltrim(str_replace('+91', '', $request->shipping_address['phone'] ?? ''), 0),
            'alternate_phone' => '',
            'email' => $request->email ?? '',
            'name' => $request->shipping_address['name'] ?? '',
            'address' => $request->shipping_address['address1'] ?? '',
            'landmark' => $request->shipping_address['address2'] ?? '',
            'pincode' => $request->shipping_address['zip'] ?? '',
            'area' => $request->shipping_address['city'] ?? '',
            'city' => $request->shipping_address['city'] ?? '',
            'state' => $request->shipping_address['province'] ?? '',
        ];

        $payment_mode = $request->financial_status == 'paid' ? 'prepaid' : 'cod';
        $shipment = new Shipment();
        $shipment->pickup_address_id = $pickup->_id;
        $shipment->rto_address_id = $pickup->_id;
        $shipment->same_rto_address = 1;
        $shipment->source_order_no = $request->order_number ?? '';
        $shipment->ref_no = date('ymdhis', strtotime('now')) . rand(1111, 9999);
        $shipment->invoices = $invoices;
        $shipment->product_description = $productName;
        $shipment->dimensions = $dimensions;
        $shipment->delivery = $delivery;
        $shipment->total_weight = !empty($request->total_weight) ? round($request->total_weight / 1000, 2) : 0.5;
        $shipment->eway_bill = '';
        $shipment->parcel_value = $request->current_total_price ?? 0;
        $shipment->retailer_id = $user->_id;
        $shipment->outlet_id = $outlet->_id;
        $shipment->franchisee_id = $outlet->franchisee_id;
        $shipment->cod = $payment_mode;
        $shipment->payment_mode = $payment_mode;
        if ($payment_mode == 'cod')
            $shipment->cod_amount = (float) $request->current_total_price ?? 0;
        $shipment->status = 'accepted';
        $shipment->risk_type = $risk_type;
        $shipment->parcel_weight = !empty($request->total_weight) ? round($request->total_weight / 1000, 2) : 0.5;
        $shipment->source = 'shopify';
        $shipment->shopify_response = [
            'order_number' => $request->order_number,
            'id' => $request->id,
        ];
        if (!$shipment->save()) {
            Log::info('Shopify Shipment Created Code -' . $code);
            return true;
        }
        return false;
    }

    public function createFullFillment($shipment_id)
    {
        $shipment = Shipment::where('_id', $shipment_id)->first();
        if (empty($shipment->source) || $shipment->source != 'shopify' || empty($shipment->source_order_no)) {
            return false;
        }
        if (!empty($shipment->fulfillment_id)) {
            return false;
        }

        $outlet_id = $shipment->outlet_id;
        $channel = ShipmentChannel::where('outlet_id', $outlet_id)->first();
        if (empty($channel)) {
            Log::info('Shopify Fulfillment Create Channel not found');
            return false;
        }
       $access_token = $channel->credentails['access_token'];
       $domain = $channel->credentails['domain'];

        Log::info('Shopify Fullfillment  Create Request', ['shipment_id' => $shipment_id, 'ref_no' => $shipment->ref_no, 'awb' => $shipment->awb]);

        $order_id = $shipment->source_order_no;

        $fulfillmentOrders = Http::withHeaders([
            'X-Shopify-Access-Token' => $access_token,
        ])
            ->get('https://' . $domain . "/admin/api/2025-01/orders/{$order_id}/fulfillment_orders.json")
            ->json();

        if (empty($fulfillmentOrders['fulfillment_orders'])) {
            return ['status' => false, 'message' => 'No fulfillment orders found'];
        }

        $fulfillmentOrderId = $fulfillmentOrders['fulfillment_orders'][0]['id'];

        // Step 2: Create fulfillment with tracking
        $awb = $shipment->awb;
        $trackingUrl = $shipment->tracking_url ?? '';

        $fulfillmentResponse = Http::withHeaders([
            'X-Shopify-Access-Token' => $access_token,
            'Content-Type' => 'application/json',
        ])->post('https://' . $domain . '/admin/api/2025-01/fulfillments.json', [
            'fulfillment' => [
                'message' => $shipment->message,
                'notify_customer' => true,
                'tracking_info' => [
                    'number' => $awb,
                    'url' => $trackingUrl,
                    'company' => $shipment->courier
                ],
                'line_items_by_fulfillment_order' => [
                    [
                        'fulfillment_order_id' => $fulfillmentOrderId
                    ]
                ]
            ]
        ])->json();

        Log::info('Shopify Fulfillment Create Response', [$fulfillmentResponse]);
        if ($fulfillmentResponse['fulfillment']['status'] == 'success' && !empty($fulfillmentResponse['fulfillment']['id'])) {
            $shipment->fulfillment_id = $fulfillmentResponse['fulfillment']['id'];
            if ($shipment->save())
                return ['status' => true, 'message' => 'Fulfillment created successfully'];
            else
                return ['status' => false, 'message' => 'Fulfillment not created'];
        }
        return ['status' => false, 'message' => 'Fulfillment not created'];
    }

    public function updateFullFillment($shipment_id)
    {
        $shipment = Shipment::where('_id', $shipment_id)->first();
        Log::info('Shopify Fulfillment Update Request', ['shipment_id' => $shipment_id, 'ref_no' => $shipment->ref_no, 'awb' => $shipment->awb]);

        $outlet_id = $shipment->outlet_id;
        $channel = ShipmentChannel::where('outlet_id', $outlet_id)->first();
        if (empty($channel)) {
            Log::info('Shopify Fulfillment Update Channel not found');
            return false;
        }
       $access_token = $channel->credentails['access_token']??'';
       $domain = $channel->credentails['domain']??'';

        $update_fulfillment = Http::withHeaders([
            'X-Shopify-Access-Token' => $access_token,
            'Content-Type' => 'application/json',
        ])->post('https://' . $domain . "/admin/api/2025-01/fulfillments/{$shipment->fulfillment_id}/update_tracking.json", [
            'fulfillment' => [
                'tracking_info' => [
                    'number' => $shipment->awb,
                    'url' => $shipment->tracking_url,
                    'company' => $shipment->courier
                ],
                'notify_customer' => true
            ]
        ])->json();

        Log::info('Shopify Fulfillment Update Response', [$update_fulfillment]);
        if ($update_fulfillment['fulfillment']['status'] == 'success' && !empty($update_fulfillment['fulfillment']['id'])) {
            return ['status' => true, 'message' => 'Fulfillment updated successfully'];
        }

        return ['status' => false, 'message' => 'Fulfillment not updated'];
    }

    public function generateWebhook($id)
    {
        // return ['status' => true,
        // 'id'=>'1289626484854',
        // 'address'=>'https://ship.subsolution.in/api/shopify-order-create/8494',
        // 'response'=>[],
        // 'message' => 'Webhook Set Successfully!'];
       
        $channel = ShipmentChannel::where('_id', $id)->first();
        if (empty($channel)) {
            return ['status' => false, 'message' => 'Channel not found'];
        }
        $access_token = $channel->credentails['access_token']??'';
        $domain = $channel->credentails['domain']??'';

        $code = $this->outlet_code;
        if (empty($code)) {
            return ['status' => false, 'message' => 'Code is required'];
        }
        $this->domain = $domain; 
        $address = url('api/shopify-order-create/' . $code);
        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $access_token,
            'Content-Type' => 'application/json',
        ])->post('https://' . $domain . '/admin/api/2025-01/webhooks.json', [
            'webhook' => [
                'topic' => 'orders/create',
                'address' => $address,
                'format' => 'json'
            ]
        ]);
        Log::info('Shopify Webhook Generated', [$response->status(), $response->json()]);

        if ($response->status() == 201) {
            return ['status' => true,
                'id' => $response->json()['webhook']['id'],
                'address' => $response->json()['webhook']['address'],
                'response' => $response->json(),
                'msg' => 'Webhook Set Successfully!'];
        } else {
            return ['status' => false, 'msg' => $response->json()['errors']];
        }
    }
}
