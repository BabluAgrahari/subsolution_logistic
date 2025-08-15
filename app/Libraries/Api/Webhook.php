<?php

namespace App\Libraries\Api;

use App\Models\Shipment;
use App\Models\Webhook as WebhookModal;
use App\Models\Order;
use App\Models\User;
use App\Models\PickupAddress;
use App\Models\B2BPickupRequest;
use App\Services\Notifaction;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Webhook
{
    public function trigger($shipment_id)
    {
        $shipment = Shipment::find($shipment_id);
        if (empty($shipment->source) || $shipment->source != 'api')
            return false;

        $retailer_id = $shipment->retailer_id ?? '';

        $webhook = WebhookModal::where('retailer_id', $retailer_id)->first();

        $webhook_url = $webhook->webhook_url ?? "";
        if (empty($webhook_url)) {
            Log::warning('Api - webhook url not found -' . $shipment->ref_no);
            return false;
        }

        $payload = $this->response($shipment_id);
       
        Log::info('Api - Webhook Api Request-' .  $shipment->ref_no, [$payload]);
        $payload = json_encode($payload);
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $webhook_url ?? '',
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
                'Cookie: shiisubsloution_session=eyJpdiI6IjZrYk15ckd6NS9pOVdDM1g2WVZyOVE9PSIsInZhbHVlIjoibG9rQk9DMVB6U2tvR2pYVGJMcDhXV0FVYWlkUkh4eHl1ZUs4MEo3ckZMTjNsdWJRRkR5T2hjcXc3aDF2MXc1R2JoRHpRc3J3ZEJlQXpNVTNBOFQ0TTNQejdLdmNHNGlOQWJWb2RKZ2d2YUZqNzVVVW1DS1FiUTNEUFRTTU8yU0siLCJtYWMiOiIzZTdjMmE2MTVlOWJmN2NlYjVkZGQyNTY5OGI1ZWFlYTBjOWNlYWI5NmVmYWM1NjcxNjRjY2IyZmMwN2QzZTg3IiwidGFnIjoiIn0%3D'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $res = json_decode($response);
        if (!empty($res) && $res['status'] == 'success') {
            Log::info('Api - Shipment webhook data updated-' . $shipment->ref_no);
        } elseif (!empty($res) && $res['status'] == 'failed') {
            Log::warning('Api - Shipment data not updated-' . $shipment->ref_no);
        } else {
            Log::warning('Api - Not found any Response form webhook-' . $shipment->ref_no);
        }
    }

    private function response($shipment_id)
    {

        $shipment = Shipment::with('Api')->find($shipment_id);

        return [
            'shipment_id'    => $shipment->_id,
            'ref_no'         => $shipment->ref_no,
            'job_id'         => $shipment->job_id,
            'awb'            => $shipment->awb,
            'lrn'            => $shipment->lrn,
            'status'         => $shipment->status,
            'courier_status' => $shipment->courier_status,
            'message'        => $shipment->message,
            'carrier'        => ['carrier_id' => $shipment->Api->_id ?? '', 'name' => $shipment->Api->name ?? '']
        ];
    }
}
