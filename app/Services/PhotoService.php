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

    // Make a 400px wide thumbnail for a photo. Returns the thumb URL, or
    // null when no image driver is available (GD and Imagick both missing,
    // as on the dev VM). The caller then falls back to the original file.
    public function makeThumbnail(\App\Models\ListingPhoto $photo): ?string
    {
        $path = ltrim(str_replace('/storage/', '', $photo->url), '/');
        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            return null;
        }
        if (! extension_loaded('gd') && ! extension_loaded('imagick')) {
            return null;
        }
        try {
            $driver = extension_loaded('gd')
                ? new \Intervention\Image\Drivers\Gd\Driver
                : new \Intervention\Image\Drivers\Imagick\Driver;
            $manager = new \Intervention\Image\ImageManager($driver);
            $image = $manager->read($disk->path($path));
            $image->scaleDown(width: 400);
            $thumbPath = 'thumbs/' . $photo->listing_id . '_' . $photo->id . '.jpg';
            $disk->put($thumbPath, (string) $image->toJpeg(82));
            return '/storage/' . $thumbPath;
        } catch (\Throwable) {
            return null;
        }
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
