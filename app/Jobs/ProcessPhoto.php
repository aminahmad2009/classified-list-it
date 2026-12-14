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
        // Phase 1: no image library is installed, so the uploaded file is
        // used as its own thumbnail. When Intervention Image is added, this
        // job should create a resized thumb on the photos disk and update
        // thumb_url to point at it.
        if (! $this->photo->thumb_url) {
            $this->photo->update(['thumb_url' => $this->photo->url]);
        }
    }
}
