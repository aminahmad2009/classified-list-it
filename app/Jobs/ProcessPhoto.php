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
        // Phase 2: real thumbnails with Intervention Image when a driver
        // (GD or Imagick) is available. Without one, the uploaded file
        // stays its own thumbnail instead of failing the job.
        $thumb = app(\App\Services\PhotoService::class)->makeThumbnail($this->photo);
        if ($thumb && $thumb !== $this->photo->thumb_url) {
            $this->photo->update(['thumb_url' => $thumb]);
        } elseif (! $this->photo->thumb_url) {
            $this->photo->update(['thumb_url' => $this->photo->url]);
        }
    }
}
