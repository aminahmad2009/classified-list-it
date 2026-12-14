<?php

namespace App\Console\Commands;

use App\Models\Listing;
use Illuminate\Console\Command;

class ExpireListings extends Command
{
    protected $signature = 'listings:expire';
    protected $description = 'Expire live listings past their expiry date.';

    public function handle(): int
    {
        $count = Listing::where('status', Listing::STATUS_LIVE)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->update(['status' => Listing::STATUS_EXPIRED]);
        $this->info("Expired {$count} listings.");
        return self::SUCCESS;
    }
}
