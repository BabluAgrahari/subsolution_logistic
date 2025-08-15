<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shopify Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for Shopify integration
    | including API credentials, webhook settings, and fulfillment options.
    |
    */

    // Shopify API Configuration
    'api' => [
        'version' => env('SHOPIFY_API_VERSION', '2025-01'),
        'access_token' => env('SHOPIFY_ACCESS_TOKEN'),
        'shop_domain' => env('SHOPIFY_SHOP_DOMAIN'),
        'webhook_secret' => env('SHOPIFY_WEBHOOK_SECRET'),
    ],

    // Fulfillment Configuration
    'fulfillment' => [
        'auto_update' => env('SHOPIFY_AUTO_FULFILLMENT', true),
        'notify_customer' => env('SHOPIFY_NOTIFY_CUSTOMER', true),
        'default_message' => env('SHOPIFY_DEFAULT_MESSAGE', 'Your order has been shipped'),
        'tracking_company_map' => [
            'delhivery' => 'Delhivery',
            'bluedart' => 'BlueDart',
            'shiprocket' => 'ShipRocket',
            'smartr' => 'Smartr',
            'intargos' => 'InTargos',
        ],
    ],

    // Queue Configuration
    'queue' => [
        'name' => env('SHOPIFY_QUEUE_NAME', 'shopify-fulfillment'),
        'retry_attempts' => env('SHOPIFY_RETRY_ATTEMPTS', 3),
        'retry_delay' => env('SHOPIFY_RETRY_DELAY', 60), // seconds
        'timeout' => env('SHOPIFY_JOB_TIMEOUT', 120), // seconds
    ],

    // Webhook Configuration
    'webhooks' => [
        'enabled' => env('SHOPIFY_WEBHOOKS_ENABLED', true),
        'topics' => [
            'orders/create',
            'orders/updated',
            'fulfillments/create',
            'fulfillments/update',
        ],
        'endpoint_base' => env('SHOPIFY_WEBHOOK_ENDPOINT', '/api/shopify/webhooks'),
    ],

    // Logging Configuration
    'logging' => [
        'enabled' => env('SHOPIFY_LOGGING_ENABLED', true),
        'level' => env('SHOPIFY_LOG_LEVEL', 'info'),
        'channel' => env('SHOPIFY_LOG_CHANNEL', 'daily'),
    ],
];
