# Shopify Fulfillment Job Queue System

This system automatically updates Shopify fulfillment status when shipments are marked as shipped in your Laravel application.

## Features

- **Automatic Job Dispatch**: Jobs are automatically dispatched when shipment status changes to "shipped" or equivalent courier statuses
- **Retry Mechanism**: Failed jobs are automatically retried with exponential backoff
- **Dedicated Queue**: Uses a dedicated queue (`shopify-fulfillment`) for Shopify operations
- **Comprehensive Logging**: Detailed logging for debugging and monitoring
- **Manual Commands**: Artisan commands for manual job dispatch and bulk operations
- **Observer Pattern**: Automatically triggers jobs when shipment data changes
- **Status Mapping Support**: Works with your system's courier status mapping configuration

## Prerequisites

- Laravel 8+ with MongoDB support
- Shopify API access token and shop domain
- Queue driver configured (database, redis, or sqs recommended)

## Installation

### 1. Run Migrations

```bash
php artisan migrate
```

This will create the `jobs` table needed for the queue system.

### 2. Environment Variables

Add these variables to your `.env` file:

```env
# Shopify Configuration
SHOPIFY_ACCESS_TOKEN=your_shopify_access_token
SHOPIFY_SHOP_DOMAIN=your-store.myshopify.com
SHOPIFY_API_VERSION=2025-01

# Queue Configuration
QUEUE_CONNECTION=database
SHOPIFY_QUEUE_NAME=shopify-fulfillment
SHOPIFY_RETRY_ATTEMPTS=3
SHOPIFY_RETRY_DELAY=60
SHOPIFY_JOB_TIMEOUT=120

# Shopify Fulfillment Settings
SHOPIFY_AUTO_FULFILLMENT=true
SHOPIFY_NOTIFY_CUSTOMER=true
SHOPIFY_DEFAULT_MESSAGE=Your order has been shipped
```

### 3. Queue Worker

Start the queue worker to process jobs:

```bash
# Process all queues
php artisan queue:work

# Process only Shopify fulfillment queue
php artisan queue:work --queue=shopify-fulfillment

# Process with specific connection
php artisan queue:work --connection=database
```

For production, use a process manager like Supervisor or run as a daemon:

```bash
php artisan queue:work --daemon --sleep=3 --tries=3
```

## How It Works

### 1. Workflow Overview

Your system follows this workflow:

1. **Shipment Created**: Shipment is created with initial status (e.g., "accepted", "pending")
2. **Courier Selection**: Later, you manually select a courier and ship the order
3. **Status Update**: Shipment status is updated to a "shipped" status (e.g., "manifest", "manifested", "scheduled")
4. **AWB Assignment**: Tracking number (AWB) is assigned during shipping
5. **Automatic Trigger**: The observer detects the status change and dispatches Shopify fulfillment job
6. **Job Processing**: Job updates Shopify fulfillment status with tracking information

### 2. Automatic Trigger

When a shipment's status changes to any of these "shipped" statuses:

- `shipped` (direct)
- `in_transit`
- `manifest` (maps to shipped in your config)
- `manifested` (maps to shipped in your config)
- `scheduled` (maps to shipped in your config)
- `in_scan_at_facility` (maps to shipped in your config)
- `arrived` (maps to shipped in your config)
- `booked` (maps to shipped in your config)

The `ShipmentObserver` detects the status change and automatically dispatches the `UpdateShopifyFulfillmentStatus` job.

### 3. Job Processing

The job:

1. Validates the shipment data
2. Calls the appropriate Shopify API method
3. Updates the fulfillment status
4. Logs the results
5. Retries on failure (up to 3 times)

### 4. Eligibility Criteria

A shipment is eligible for Shopify fulfillment if:

- `source` is "shopify"
- `status` is one of the shipped statuses listed above
- `awb` (tracking number) exists
- `source_order_no` (Shopify order number) exists

## Usage

### Automatic Operation

Once set up, the system works automatically. No manual intervention required.

### Manual Job Dispatch

#### Single Shipment

```php
use App\Services\ShopifyFulfillmentService;

// Dispatch immediately
ShopifyFulfillmentService::dispatchFulfillmentUpdate($shipmentId);

// Dispatch with delay (5 seconds)
ShopifyFulfillmentService::dispatchFulfillmentUpdate($shipmentId, 5);
```

#### Multiple Shipments

```php
use App\Services\ShopifyFulfillmentService;

$shipmentIds = ['id1', 'id2', 'id3'];

// Dispatch all immediately
$results = ShopifyFulfillmentService::dispatchBulkFulfillmentUpdate($shipmentIds);

// Dispatch with delay
$results = ShopifyFulfillmentService::dispatchBulkFulfillmentUpdate($shipmentIds, 10);
```

### Artisan Commands

#### Dispatch Jobs for Existing Shipments

```bash
# Process shipped Shopify shipments (default)
php artisan shopify:dispatch-fulfillment-jobs

# Process in-transit shipments
php artisan shopify:dispatch-fulfillment-jobs --status=in_transit

# Process all statuses
php artisan shopify:dispatch-fulfillment-jobs --status=all

# Dry run (show what would be processed)
php artisan shopify:dispatch-fulfillment-jobs --dry-run

# Limit number of shipments
php artisan shopify:dispatch-fulfillment-jobs --limit=50

# Process all sources
php artisan shopify:dispatch-fulfillment-jobs --source=all
```

#### Queue Management

```bash
# Check queue status
php artisan queue:monitor

# Clear failed jobs
php artisan queue:flush

# Retry failed jobs
php artisan queue:retry all

# Check specific queue
php artisan queue:work --queue=shopify-fulfillment --once
```

## Configuration

### Shopify Settings

Edit `config/shopify.php` to customize:

- API version and endpoints
- Fulfillment message and customer notification
- Courier name mapping
- Queue settings
- Logging configuration

### Queue Settings

Edit `config/queue.php` to configure:

- Default queue driver
- Connection settings
- Failed job handling

### Status Mapping

The system automatically works with your existing status mapping in `config/global.php`:

```php
'b2cStatus' => [
    'manifest' => 'shipped',
    'manifested' => 'shipped',
    'scheduled' => 'shipped',
    'in_scan_at_facility' => 'shipped',
    'arrived' => 'shipped',
    'booked' => 'shipped',
    // ... other mappings
]
```

## Monitoring and Debugging

### Logs

Check these log files for Shopify fulfillment activity:

- `storage/logs/laravel.log` (default)
- `storage/logs/shopify-fulfillment.log` (if configured)

### Job Status

Monitor job processing:

```bash
# Check failed jobs
php artisan queue:failed

# Check job table
php artisan tinker
>>> DB::table('jobs')->get();
```

### Queue Performance

```bash
# Monitor queue performance
php artisan queue:monitor

# Check queue sizes
php artisan queue:work --once --queue=shopify-fulfillment
```

### Eligibility Debugging

```php
use App\Services\ShopifyFulfillmentService;

$shipment = Shipment::find($shipmentId);
$details = ShopifyFulfillmentService::getEligibilityDetails($shipment);
dd($details);
```

## Troubleshooting

### Common Issues

1. **Jobs not processing**
   - Check if queue worker is running
   - Verify queue connection configuration
   - Check for failed jobs

2. **Shopify API errors**
   - Verify API credentials
   - Check API rate limits
   - Validate shipment data

3. **Jobs failing repeatedly**
   - Check job logs for specific errors
   - Verify Shopify API connectivity
   - Check shipment eligibility

4. **Jobs not being dispatched**
   - Verify shipment source is "shopify"
   - Check if status is in the shipped status list
   - Ensure AWB and order number are present

### Debug Mode

Enable detailed logging:

```env
SHOPIFY_LOGGING_ENABLED=true
SHOPIFY_LOG_LEVEL=debug
```

### Testing

Test the system with a dry run:

```bash
php artisan shopify:dispatch-fulfillment-jobs --dry-run --limit=5
```

## API Integration

The system integrates with your existing Shopify library:

- `App\Libraries\Channel\Shopify::createFullFillment()`
- `App\Libraries\Channel\Shopify::updateFullFillment()`

Ensure these methods are properly implemented and return the expected response format.

## Security

- API tokens are stored in environment variables
- Webhook verification is supported
- Queue jobs are processed securely
- Failed jobs are logged for audit purposes

## Performance

- Jobs are processed asynchronously
- Dedicated queue prevents blocking other operations
- Configurable retry delays and timeouts
- Bulk processing support for large datasets

## Support

For issues or questions:

1. Check the logs for error details
2. Verify configuration settings
3. Test with dry-run commands
4. Review Shopify API documentation
5. Use eligibility debugging to check shipment status

## Changelog

### v1.1.0
- Updated to match your specific workflow
- Enhanced status mapping support
- Improved eligibility checking
- Better debugging capabilities
- Support for courier status mapping

### v1.0.0
- Initial release
- Automatic job dispatch
- Retry mechanism
- Comprehensive logging
- Artisan commands
- Observer pattern integration
