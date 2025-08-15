<?php

namespace App\Services;

use App\Jobs\UpdateShopifyFulfillmentStatus;
use App\Models\Shipment;
use Illuminate\Support\Facades\Log;

class ShopifyFulfillmentService
{
    /**
     * Dispatch job to update Shopify fulfillment status
     *
     * @param string $shipmentId
     * @param int $delay Delay in seconds before job execution
     * @return bool
     */
    public static function dispatchFulfillmentUpdate($shipmentId, $delay = 0)
    {
        try {
            // Validate shipment exists and is from Shopify
            $shipment = Shipment::find($shipmentId);
            
            if (!$shipment) {
                Log::error('Cannot dispatch Shopify fulfillment job: Shipment not found', ['shipment_id' => $shipmentId]);
                return false;
            }

            if ($shipment->source !== 'shopify') {
                Log::info('Cannot dispatch Shopify fulfillment job: Shipment is not from Shopify', [
                    'shipment_id' => $shipmentId,
                    'source' => $shipment->source
                ]);
                return false;
            }

            // Check if shipment is in a shipped status
            if (!self::isShippedStatus($shipment->status)) {
                Log::info('Cannot dispatch Shopify fulfillment job: Shipment not in shipped status', [
                    'shipment_id' => $shipmentId,
                    'status' => $shipment->status,
                    'courier_status' => $shipment->courier_status ?? 'not_set'
                ]);
                return false;
            }

            // Check if shipment has AWB number
            if (empty($shipment->awb)) {
                Log::warning('Cannot dispatch Shopify fulfillment job: Shipment missing AWB number', [
                    'shipment_id' => $shipmentId,
                    'status' => $shipment->status
                ]);
                return false;
            }

            // Check if shipment has Shopify order number
            if (empty($shipment->source_order_no)) {
                Log::warning('Cannot dispatch Shopify fulfillment job: Shipment missing Shopify order number', [
                    'shipment_id' => $shipmentId,
                    'awb' => $shipment->awb
                ]);
                return false;
            }

            // Dispatch the job
            if ($delay > 0) {
                UpdateShopifyFulfillmentStatus::dispatch($shipmentId)->delay(now()->addSeconds($delay));
                Log::info('Shopify fulfillment update job dispatched with delay', [
                    'shipment_id' => $shipmentId,
                    'delay_seconds' => $delay,
                    'status' => $shipment->status,
                    'awb' => $shipment->awb
                ]);
            } else {
                UpdateShopifyFulfillmentStatus::dispatch($shipmentId);
                Log::info('Shopify fulfillment update job dispatched immediately', [
                    'shipment_id' => $shipmentId,
                    'status' => $shipment->status,
                    'awb' => $shipment->awb
                ]);
            }

            return true;

        } catch (\Exception $e) {
            Log::error('Error dispatching Shopify fulfillment job', [
                'shipment_id' => $shipmentId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Dispatch job for multiple shipments
     *
     * @param array $shipmentIds
     * @param int $delay Delay in seconds before job execution
     * @return array
     */
    public static function dispatchBulkFulfillmentUpdate($shipmentIds, $delay = 0)
    {
        $results = [
            'success' => [],
            'failed' => []
        ];

        foreach ($shipmentIds as $shipmentId) {
            if (self::dispatchFulfillmentUpdate($shipmentId, $delay)) {
                $results['success'][] = $shipmentId;
            } else {
                $results['failed'][] = $shipmentId;
            }
        }

        Log::info('Bulk Shopify fulfillment job dispatch completed', [
            'total' => count($shipmentIds),
            'success' => count($results['success']),
            'failed' => count($results['failed'])
        ]);

        return $results;
    }

    /**
     * Check if shipment is eligible for Shopify fulfillment update
     *
     * @param Shipment $shipment
     * @return bool
     */
    public static function isEligibleForFulfillment($shipment)
    {
        return $shipment->source === 'shopify' 
            && self::isShippedStatus($shipment->status)
            && !empty($shipment->awb)
            && !empty($shipment->source_order_no);
    }

    /**
     * Check if a status represents a shipped shipment
     * Based on your global config mapping
     *
     * @param string $status
     * @return bool
     */
    private static function isShippedStatus($status)
    {
        $shippedStatuses = [
            'shipped',           // Direct shipped status
            'in_transit',        // In transit status
            'manifest',          // Maps to shipped in b2cStatus
            'manifested',        // Maps to shipped in b2cStatus
            'scheduled',         // Maps to shipped in b2cStatus
            'in_scan_at_facility', // Maps to shipped in b2cStatus
            'arrived',           // Maps to shipped in b2cStatus
            'booked'             // Maps to shipped in b2cStatus
        ];

        return in_array($status, $shippedStatuses);
    }

    /**
     * Get detailed eligibility information for debugging
     *
     * @param Shipment $shipment
     * @return array
     */
    public static function getEligibilityDetails($shipment)
    {
        return [
            'is_shopify_source' => $shipment->source === 'shopify',
            'is_shipped_status' => self::isShippedStatus($shipment->status),
            'has_awb' => !empty($shipment->awb),
            'has_order_number' => !empty($shipment->source_order_no),
            'current_status' => $shipment->status,
            'courier_status' => $shipment->courier_status ?? 'not_set',
            'source' => $shipment->source,
            'awb' => $shipment->awb ?? 'missing',
            'source_order_no' => $shipment->source_order_no ?? 'missing'
        ];
    }
}
