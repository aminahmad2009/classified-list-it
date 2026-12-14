<?php

namespace App\Services;

use App\Jobs\ProcessPhoto;
use App\Models\Listing;
use Illuminate\Http\UploadedFile;

class PhotoService
{
    public function storeForListing(Listing $listing, array $files): array
    {
        $existing = $listing->photos()->count();
        $allowed = max(0, 10 - $existing);
        $stored = [];

        foreach (array_slice($files, 0, $allowed) as $index => $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                continue;
            }
            $path = $file->store('photos/' . $listing->id, 'public');
            $photo = $listing->photos()->create([
                'url' => '/storage/' . $path,
                'thumb_url' => '/storage/' . $path,
                'sort_order' => $existing + $index,
                'is_cover' => $existing === 0 && $index === 0,
            ]);
            $stored[] = $photo;
            ProcessPhoto::dispatch($photo);
        }

        return $stored;
    }
}
