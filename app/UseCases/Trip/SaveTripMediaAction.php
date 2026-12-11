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
        $photoSort = ($trip->photos()->max('sort') ?? -1) + 1;

        foreach ($photos as $photo) {
            // photos[] で送信されたファイル
            if (! $photo instanceof UploadedFile) {
                continue;
            }

            $path = $photo->store(
                "trips/{$trip->id}/photos",
                'public'
            );

            $trip->photos()->create([
                'path' => $path,
                'caption' => now()->format('Y:m:d'),
                'sort' => $photoSort++,
            ]);

        }

        $memorabiliaSort = ($trip->memorabilia()->max('sort') ?? -1) + 1;

        foreach ($memorabilia as $item) {
            // memorabilia[][file] 形式にも対応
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
                'caption' => now()->format('Y:m:d'),
                'sort' => $memorabiliaSort++,
            ]);

        }
    }
}
