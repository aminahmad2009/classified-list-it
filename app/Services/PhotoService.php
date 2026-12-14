<?php

namespace App\Services;

use App\Jobs\ProcessPhoto;
use App\Models\Listing;
use Illuminate\Support\Facades\Storage;

class PhotoService
{
    public function storeForListing(Listing $listing, array $files): array
    {
        $existing = $listing->photos()->count();
        $allowed = max(0, 10 - $existing);
        $stored = [];

        foreach (array_slice($files, 0, $allowed) as $index => $file) {
            // Accept both Illuminate UploadedFile (classic form) and Livewire
            // TemporaryUploadedFile (Symfony UploadedFile) from the wizard.
            if (! is_object($file) || ! method_exists($file, 'isValid') || ! $file->isValid()) {
                continue;
            }
            if (method_exists($file, 'store')) {
                $path = $file->store('photos/' . $listing->id, 'public');
            } else {
                $path = Storage::disk('public')->putFile('photos/' . $listing->id, $file);
            }
            if (! $path) {
                continue;
            }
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

    public function setCover(Listing $listing, int $photoId): void
    {
        // Use query-builder updates for both steps. Updating through a model
        // fetched before the mass update would silently no-op: the model
        // still holds is_cover=true in memory, so Eloquent sees no dirty
        // attribute and skips the UPDATE, leaving no cover at all.
        $listing->photos()->where('id', $photoId)->firstOrFail();
        $listing->photos()->update(['is_cover' => false]);
        $listing->photos()->where('id', $photoId)->update(['is_cover' => true]);
    }

    public function deletePhoto(Listing $listing, int $photoId): void
    {
        $photo = $listing->photos()->where('id', $photoId)->firstOrFail();
        $wasCover = (bool) $photo->is_cover;
        $photo->delete();
        if ($wasCover) {
            $first = $listing->photos()->orderBy('sort_order')->first();
            if ($first) {
                $first->update(['is_cover' => true]);
            }
        }
    }

    public function reorder(Listing $listing, array $photoIds): void
    {
        foreach ($photoIds as $index => $photoId) {
            $listing->photos()->where('id', (int) $photoId)->update(['sort_order' => $index]);
        }
    }
}
