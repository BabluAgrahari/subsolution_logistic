<?php

namespace App\Jobs;

use App\Libraries\Channel\Shopify;
use App\Models\Shipment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UpdateShopifyFulfillmentStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3; // Maximum number of attempts
    public $timeout = 120; // Job timeout in seconds
    public $backoff = [60, 180, 360]; // Delay between retries in seconds

    protected $shipmentId;

    /**
     * Create a new job instance.
     */
    public function __construct($shipmentId)
    {
        $this->shipmentId = $shipmentId;
        $this->onQueue('shopify-fulfillment'); // Dedicated queue for Shopify operations
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('Starting Shopify fulfillment update job for shipment: ' . $this->shipmentId);
            
            // Find the shipment
            $shipment = Shipment::find($this->shipmentId);
            
            if (!$shipment) {
                Log::error('Shipment not found: ' . $this->shipmentId);
                return;
            }

            // Check if shipment is from Shopify
            if ($shipment->source !== 'shopify') {
                Log::info('Shipment is not from Shopify, skipping: ' . $this->shipmentId);
                return;
            }

            // Check if shipment has required fields
            if (empty($shipment->awb) || empty($shipment->source_order_no)) {
                Log::error('Shipment missing required fields (AWB or order number): ' . $this->shipmentId);
                return;
            }

            // Initialize Shopify library
            $shopify = new Shopify();
            
            // Check if fulfillment already exists
            if (!empty($shipment->fulfillment_id)) {
                // Update existing fulfillment
                Log::info('Updating existing Shopify fulfillment for shipment: ' . $this->shipmentId);
                $result = $shopify->updateFullFillment($this->shipmentId);
            } else {
                // Create new fulfillment
                Log::info('Creating new Shopify fulfillment for shipment: ' . $this->shipmentId);
                $result = $shopify->createFullFillment($this->shipmentId);
            }

            if ($result['status']) {
                Log::info('Shopify fulfillment updated successfully for shipment: ' . $this->shipmentId, $result);
            } else {
                Log::error('Failed to update Shopify fulfillment for shipment: ' . $this->shipmentId, $result);
                throw new \Exception('Shopify fulfillment update failed: ' . $result['message']);
            }

        } catch (\Exception $e) {
            Log::error('Error in Shopify fulfillment update job for shipment: ' . $this->shipmentId, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Re-throw the exception to trigger retry
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Shopify fulfillment update job failed permanently for shipment: ' . $this->shipmentId, [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}
