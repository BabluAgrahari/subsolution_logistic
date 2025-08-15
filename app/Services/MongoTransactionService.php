<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use MongoDB\Driver\Session;
use Closure;

class MongoTransactionService
{
    /**
     * Handle a MongoDB transaction with automatic start, commit, and rollback.
     *
     * @param Closure $callback
     * @return mixed
     * @throws \Throwable
     */
    public function run(Closure $callback)
    {
        $client = DB::connection('mongodb')->getMongoClient();
        $session = $client->startSession();

        $session->startTransaction();

        try {
            // Pass the session into your callback to use in MongoDB operations
            $result = $callback($session);

            $session->commitTransaction();

            return $result;
        } catch (\Throwable $e) {
            if ($session->isInTransaction()) {
                $session->abortTransaction();
            }

            throw $e;
        }
    }
}