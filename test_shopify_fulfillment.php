<?php

/**
 * Test Script for Shopify Fulfillment System
 * 
 * This script helps you test the Shopify fulfillment job queue system
 * without actually dispatching jobs to Shopify.
 * 
 * Usage: php test_shopify_fulfillment.php
 */

require_once 'vendor/autoload.php';

use App\Services\ShopifyFulfillmentService;
use App\Models\Shipment;

echo "=== Shopify Fulfillment System Test ===\n\n";

// Test 1: Check if service class exists
echo "1. Testing Service Class...\n";
if (class_exists('App\Services\ShopifyFulfillmentService')) {
    echo "   ✓ ShopifyFulfillmentService class found\n";
} else {
    echo "   ✗ ShopifyFulfillmentService class not found\n";
    exit(1);
}

// Test 2: Check if Shipment model exists
echo "\n2. Testing Shipment Model...\n";
if (class_exists('App\Models\Shipment')) {
    echo "   ✓ Shipment model found\n";
} else {
    echo "   ✗ Shipment model not found\n";
    exit(1);
}

// Test 3: Test eligibility checking with mock data
echo "\n3. Testing Eligibility Logic...\n";

// Create a mock shipment object for testing
$mockShipment = new stdClass();
$mockShipment->source = 'shopify';
$mockShipment->status = 'manifest';
$mockShipment->awb = 'AWB123456';
$mockShipment->source_order_no = 'ORDER123';

// Test eligibility check
$isEligible = ShopifyFulfillmentService::isEligibleForFulfillment($mockShipment);
echo "   Mock shipment eligibility: " . ($isEligible ? '✓ Eligible' : '✗ Not Eligible') . "\n";

// Test with different statuses
$testStatuses = ['manifest', 'manifested', 'scheduled', 'shipped', 'in_transit', 'pending', 'accepted'];
echo "   Testing different statuses:\n";

foreach ($testStatuses as $status) {
    $mockShipment->status = $status;
    $eligible = ShopifyFulfillmentService::isEligibleForFulfillment($mockShipment);
    $statusText = $eligible ? '✓' : '✗';
    echo "     {$statusText} {$status}\n";
}

// Test 4: Check configuration
echo "\n4. Testing Configuration...\n";

// Check if jobs table migration exists
$migrationPath = 'database/migrations/2024_01_15_000000_create_jobs_table.php';
if (file_exists($migrationPath)) {
    echo "   ✓ Jobs table migration found\n";
} else {
    echo "   ✗ Jobs table migration not found\n";
}

// Check if Shopify config exists
$configPath = 'config/shopify.php';
if (file_exists($configPath)) {
    echo "   ✓ Shopify configuration found\n";
} else {
    echo "   ✗ Shopify configuration not found\n";
}

// Test 5: Test observer registration
echo "\n5. Testing Observer Registration...\n";

// Check if AppServiceProvider has observer registration
$providerPath = 'app/Providers/AppServiceProvider.php';
if (file_exists($providerPath)) {
    $content = file_get_contents($providerPath);
    if (strpos($content, 'ShipmentObserver') !== false) {
        echo "   ✓ ShipmentObserver registered in AppServiceProvider\n";
    } else {
        echo "   ✗ ShipmentObserver not registered in AppServiceProvider\n";
    }
} else {
    echo "   ✗ AppServiceProvider not found\n";
}

// Test 6: Check command availability
echo "\n6. Testing Artisan Commands...\n";

$commandPath = 'app/Console/Commands/DispatchShopifyFulfillmentJobs.php';
if (file_exists($commandPath)) {
    echo "   ✓ Shopify fulfillment command found\n";
} else {
    echo "   ✗ Shopify fulfillment command not found\n";
}

// Test 7: Environment check
echo "\n7. Environment Check...\n";

$envFile = '.env';
if (file_exists($envFile)) {
    echo "   ✓ .env file found\n";
    
    // Check for required environment variables
    $envContent = file_get_contents($envFile);
    $requiredVars = [
        'SHOPIFY_ACCESS_TOKEN',
        'SHOPIFY_SHOP_DOMAIN',
        'QUEUE_CONNECTION'
    ];
    
    foreach ($requiredVars as $var) {
        if (strpos($envContent, $var) !== false) {
            echo "     ✓ {$var} found in .env\n";
        } else {
            echo "     ✗ {$var} missing from .env\n";
        }
    }
} else {
    echo "   ✗ .env file not found\n";
}

echo "\n=== Test Summary ===\n";
echo "This test script has verified the basic structure of your Shopify fulfillment system.\n";
echo "To complete the setup:\n\n";

echo "1. Run migrations:\n";
echo "   php artisan migrate\n\n";

echo "2. Configure your .env file with Shopify credentials\n\n";

echo "3. Start the queue worker:\n";
echo "   php artisan queue:work --queue=shopify-fulfillment\n\n";

echo "4. Test with a dry run:\n";
echo "   php artisan shopify:dispatch-fulfillment-jobs --dry-run\n\n";

echo "5. Monitor logs for activity:\n";
echo "   tail -f storage/logs/laravel.log\n\n";

echo "The system will automatically dispatch Shopify fulfillment jobs when:\n";
echo "- Shipment source is 'shopify'\n";
echo "- Status changes to a shipped status (manifest, manifested, scheduled, etc.)\n";
echo "- AWB number is present\n";
echo "- Shopify order number is present\n\n";

echo "For more details, see SHOPIFY_FULFILLMENT_README.md\n";
