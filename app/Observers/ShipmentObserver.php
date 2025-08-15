<?php

namespace App\Observers;

use App\Models\Shipment;
use App\Services\ShopifyFulfillmentService;
use Illuminate\Support\Facades\Log;

class ShipmentObserver
{
    /**
     * Handle the Shipment "created" event.
     */
    public function created(Shipment $shipment): void
    {
        // For new shipments, we don't dispatch fulfillment jobs immediately
        // because they haven't been shipped to couriers yet
        Log::info('New shipment created', [
            'shipment_id' => $shipment->_id,
            'source' => $shipment->source,
            'status' => $shipment->status,
            'awb' => $shipment->awb ?? 'not_assigned'
        ]);
    }

    /**
     * Handle the Shipment "updated" event.
     */
    public function updated(Shipment $shipment): void
    {
        // Check if status changed to a shipped status
        if ($this->statusChangedToShipped($shipment)) {
            Log::info('Shipment status changed to shipped status', [
                'shipment_id' => $shipment->_id,
                'old_status' => $shipment->getOriginal('status'),
                'new_status' => $shipment->status,
                'courier_status' => $shipment->courier_status ?? 'not_set'
            ]);

            // Check if this shipment is eligible for Shopify fulfillment
            if (ShopifyFulfillmentService::isEligibleForFulfillment($shipment)) {
                Log::info('Shipment eligible for Shopify fulfillment, dispatching job', [
                    'shipment_id' => $shipment->_id,
                    'source' => $shipment->source,
                    'awb' => $shipment->awb
                ]);
                
                // Dispatch the fulfillment update job
                ShopifyFulfillmentService::dispatchFulfillmentUpdate($shipment->_id);
            } else {
                Log::info('Shipment not eligible for Shopify fulfillment', [
                    'shipment_id' => $shipment->_id,
                    'source' => $shipment->source,
                    'status' => $shipment->status,
                    'awb' => $shipment->awb ?? 'missing',
                    'source_order_no' => $shipment->source_order_no ?? 'missing'
                ]);
            }
        }

        // Check if AWB was added to an existing shipment (manual AWB assignment)
        if ($this->awbAddedToShipment($shipment)) {
            Log::info('AWB added to shipment', [
                'shipment_id' => $shipment->_id,
                'old_awb' => $shipment->getOriginal('awb'),
                'new_awb' => $shipment->awb,
                'status' => $shipment->status
            ]);

            // If this is a Shopify shipment that's already in shipped status, dispatch fulfillment
            if (ShopifyFulfillmentService::isEligibleForFulfillment($shipment)) {
                Log::info('AWB added to shipped Shopify shipment, dispatching fulfillment job', [
                    'shipment_id' => $shipment->_id,
                    'awb' => $shipment->awb
                ]);
                
                ShopifyFulfillmentService::dispatchFulfillmentUpdate($shipment->_id);
            }
        }

        // Check if source_order_no was added (Shopify order number)
        if ($this->shopifyOrderNumberAdded($shipment)) {
            Log::info('Shopify order number added to shipment', [
                'shipment_id' => $shipment->_id,
                'old_source_order_no' => $shipment->getOriginal('source_order_no'),
                'new_source_order_no' => $shipment->source_order_no,
                'status' => $shipment->status
            ]);

            // If this shipment is now eligible for fulfillment, dispatch the job
            if (ShopifyFulfillmentService::isEligibleForFulfillment($shipment)) {
                Log::info('Shopify order number added to eligible shipment, dispatching fulfillment job', [
                    'shipment_id' => $shipment->_id,
                    'source_order_no' => $shipment->source_order_no
                ]);
                
                ShopifyFulfillmentService::dispatchFulfillmentUpdate($shipment->_id);
            }
        }
    }

    /**
     * Handle the Shipment "deleted" event.
     */
    public function deleted(Shipment $shipment): void
    {
        //
    }

    /**
     * Handle the Shipment "restored" event.
     */
    public function restored(Shipment $shipment): void
    {
        //
    }

    /**
     * Handle the Shipment "force deleted" event.
     */
    public function forceDeleted(Shipment $shipment): void
    {
        //
    }

    /**
     * Check if shipment status changed to a shipped status
     * Based on your global config, these statuses map to 'shipped'
     */
    private function statusChangedToShipped(Shipment $shipment): bool
    {
        $oldStatus = $shipment->getOriginal('status');
        $newStatus = $shipment->status;
        
        // Check if status actually changed
        if ($oldStatus === $newStatus) {
            return false;
        }
        
        // Define what constitutes a "shipped" status based on your global config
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
        
        return in_array($newStatus, $shippedStatuses) && !in_array($oldStatus, $shippedStatuses);
    }

    /**
     * Check if AWB was added to a shipment
     */
    private function awbAddedToShipment(Shipment $shipment): bool
    {
        $oldAWB = $shipment->getOriginal('awb');
        $newAWB = $shipment->awb;
        
        return empty($oldAWB) && !empty($newAWB);
    }

    /**
     * Check if Shopify order number was added to a shipment
     */
    private function shopifyOrderNumberAdded(Shipment $shipment): bool
    {
        $oldOrderNo = $shipment->getOriginal('source_order_no');
        $newOrderNo = $shipment->source_order_no;
        
        return empty($oldOrderNo) && !empty($newOrderNo) && $shipment->source === 'shopify';
    }
}
