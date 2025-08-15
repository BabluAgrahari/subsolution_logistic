<?php

namespace Tests\Feature;

use App\Jobs\UpdateShopifyFulfillmentStatus;
use App\Models\Shipment;
use App\Services\ShopifyFulfillmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ShopifyFulfillmentJobTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mock the Shopify library to avoid actual API calls
        $this->mockShopifyLibrary();
    }

    public function test_job_can_be_dispatched()
    {
        Queue::fake();

        $shipmentId = 'test_shipment_id';

        UpdateShopifyFulfillmentStatus::dispatch($shipmentId);

        Queue::assertPushed(UpdateShopifyFulfillmentStatus::class, function ($job) use ($shipmentId) {
            return $job->shipmentId === $shipmentId;
        });
    }

    public function test_service_can_dispatch_job()
    {
        Queue::fake();

        $shipmentId = 'test_shipment_id';

        $result = ShopifyFulfillmentService::dispatchFulfillmentUpdate($shipmentId);

        $this->assertFalse($result); // Should fail because shipment doesn't exist
        Queue::assertNotPushed(UpdateShopifyFulfillmentStatus::class);
    }

    public function test_eligibility_check()
    {
        // Create a mock shipment
        $shipment = new Shipment();
        $shipment->source = 'shopify';
        $shipment->status = 'shipped';
        $shipment->awb = 'AWB123456';
        $shipment->source_order_no = 'ORDER123';

        $isEligible = ShopifyFulfillmentService::isEligibleForFulfillment($shipment);

        $this->assertTrue($isEligible);
    }

    public function test_eligibility_check_fails_for_non_shopify()
    {
        $shipment = new Shipment();
        $shipment->source = 'api';
        $shipment->status = 'shipped';
        $shipment->awb = 'AWB123456';
        $shipment->source_order_no = 'ORDER123';

        $isEligible = ShopifyFulfillmentService::isEligibleForFulfillment($shipment);

        $this->assertFalse($isEligible);
    }

    public function test_eligibility_check_fails_for_wrong_status()
    {
        $shipment = new Shipment();
        $shipment->source = 'shopify';
        $shipment->status = 'pending';
        $shipment->awb = 'AWB123456';
        $shipment->source_order_no = 'ORDER123';

        $isEligible = ShopifyFulfillmentService::isEligibleForFulfillment($shipment);

        $this->assertFalse($isEligible);
    }

    public function test_eligibility_check_fails_without_awb()
    {
        $shipment = new Shipment();
        $shipment->source = 'shopify';
        $shipment->status = 'shipped';
        $shipment->awb = null;
        $shipment->source_order_no = 'ORDER123';

        $isEligible = ShopifyFulfillmentService::isEligibleForFulfillment($shipment);

        $this->assertFalse($isEligible);
    }

    public function test_eligibility_check_fails_without_order_number()
    {
        $shipment = new Shipment();
        $shipment->source = 'shopify';
        $shipment->status = 'shipped';
        $shipment->awb = 'AWB123456';
        $shipment->source_order_no = null;

        $isEligible = ShopifyFulfillmentService::isEligibleForFulfillment($shipment);

        $this->assertFalse($isEligible);
    }

    private function mockShopifyLibrary()
    {
        // This would be implemented based on your testing strategy
        // You might want to use Mockery or create a test double
    }
}
