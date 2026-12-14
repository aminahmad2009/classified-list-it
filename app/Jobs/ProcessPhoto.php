<?php

namespace App\Jobs;

use App\Models\ListingPhoto;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessPhoto implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public ListingPhoto $photo)
    {
    }

    public function handle(): void
    {
        // Phase 0: thumbnail generation is a placeholder.
        // In Phase 1 this will create a resized thumb with Intervention Image
        // and store it on the photos disk, then update thumb_url.
    }
}
