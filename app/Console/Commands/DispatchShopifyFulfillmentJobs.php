<?php

namespace App\Console\Commands;

use App\Models\Shipment;
use App\Services\ShopifyFulfillmentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class DispatchShopifyFulfillmentJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shopify:dispatch-fulfillment-jobs 
                            {--status=shipped : Filter by shipment status (shipped, in_transit, or all)}
                            {--source=shopify : Filter by source (default: shopify)}
                            {--dry-run : Show what would be processed without actually dispatching jobs}
                            {--limit=100 : Maximum number of shipments to process}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dispatch Shopify fulfillment update jobs for existing shipments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $status = $this->option('status');
        $source = $this->option('source');
        $dryRun = $this->option('dry-run');
        $limit = (int) $this->option('limit');

        $this->info("Starting Shopify fulfillment job dispatch...");
        $this->info("Status filter: {$status}");
        $this->info("Source filter: {$source}");
        $this->info("Dry run: " . ($dryRun ? 'Yes' : 'No'));
        $this->info("Limit: {$limit}");

        // Build query
        $query = Shipment::query();
        
        if ($source !== 'all') {
            $query->where('source', $source);
        }
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $query->whereNotNull('awb')
              ->whereNotNull('source_order_no')
              ->limit($limit);

        $shipments = $query->get();
        
        $this->info("Found {$shipments->count()} eligible shipments");

        if ($shipments->isEmpty()) {
            $this->warn('No eligible shipments found');
            return 0;
        }

        $eligibleCount = 0;
        $processedCount = 0;
        $failedCount = 0;

        $progressBar = $this->output->createProgressBar($shipments->count());
        $progressBar->start();

        foreach ($shipments as $shipment) {
            $progressBar->advance();
            
            if (ShopifyFulfillmentService::isEligibleForFulfillment($shipment)) {
                $eligibleCount++;
                
                if (!$dryRun) {
                    if (ShopifyFulfillmentService::dispatchFulfillmentUpdate($shipment->_id)) {
                        $processedCount++;
                    } else {
                        $failedCount++;
                    }
                } else {
                    $processedCount++;
                }
            }
        }

        $progressBar->finish();
        $this->newLine(2);

        // Display results
        $this->info("Processing completed!");
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total shipments found', $shipments->count()],
                ['Eligible for fulfillment', $eligibleCount],
                ['Jobs dispatched', $dryRun ? 'N/A (dry run)' : $processedCount],
                ['Failed dispatches', $dryRun ? 'N/A (dry run)' : $failedCount],
            ]
        );

        if ($dryRun) {
            $this->warn('This was a dry run. No actual jobs were dispatched.');
        }

        Log::info('Shopify fulfillment job dispatch command completed', [
            'total_found' => $shipments->count(),
            'eligible' => $eligibleCount,
            'processed' => $processedCount,
            'failed' => $failedCount,
            'dry_run' => $dryRun
        ]);

        return 0;
    }
}
