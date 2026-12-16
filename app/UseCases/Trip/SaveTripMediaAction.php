<?php

namespace App\UseCases\Trip;

use App\Models\Trip;
use Illuminate\Http\UploadedFile;

class SaveTripMediaAction
{
    public function __invoke(
        Trip $trip,
        array $photos = [],
        array $memorabilia = [],
    ): void {
        // 写真のsort番号
        $photoSort = ($trip->photos()->max('sort') ?? -1) + 1;

        foreach ($photos as $item) {
            $file = $item instanceof UploadedFile
                ? $item
                : (is_array($item) ? ($item['file'] ?? null) : null);

            if (! $file instanceof UploadedFile) {
                continue;
            }

            $caption = is_array($item)
                ? ($item['caption'] ?? now()->format('Y:m:d'))
                : now()->format('Y:m:d');

            $path = $file->store(
                "trips/{$trip->id}/photos",
                'public'
            );

            $trip->photos()->create([
                'path' => $path,
                'caption' => $caption,
                'sort' => $photoSort++,
            ]);
        }

        // 記念品のsort番号
        $memorabiliaSort = ($trip->memorabilia()->max('sort') ?? -1) + 1;

        foreach ($memorabilia as $item) {
            $file = $item instanceof UploadedFile
                ? $item
                : (is_array($item) ? ($item['file'] ?? null) : null);

            if (! $file instanceof UploadedFile) {
                continue;
            }

            $caption = is_array($item)
                ? ($item['caption'] ?? $file->getClientOriginalName())
                : $file->getClientOriginalName();

            $path = $file->store(
                "trips/{$trip->id}/memorabilia",
                'public'
            );

            $trip->memorabilia()->create([
                'path' => $path,
                'caption' => $caption,
                'sort' => $memorabiliaSort++,
            ]);
        }
    }
}
