<?php

namespace App\Console\Commands;

use App\Services\SubscriptionService;
use Illuminate\Console\Command;

class ProcessSubscriptionExpirations extends Command
{
    protected $signature = 'subscriptions:process-expirations';

    protected $description = 'Move expired subscriptions into a grace period and eventually expire them';

    public function handle(SubscriptionService $subscriptions): int
    {
        $processed = $subscriptions->processExpirations();

        $this->info("Processed {$processed} expired subscription(s).");

        return self::SUCCESS;
    }
}
