<?php

namespace App\UseCases\Trip;

use App\Models\Trip;

class SaveTripMediaAction
{
    public function __invoke(
        Trip $trip,
        array $photos = [],
        array $memorabilia = [],
    ): void {
        $photoSort = ($trip->photos()->max('sort') ?? -1) + 1;

        foreach ($photos as $photo) {
            $path = $photo['file']->store(
                "trips/{$trip->id}/photos",
                'public'
            );

            $trip->photos()->create([
                'path' => $path,
                'caption' => $photo['caption'],
                'sort' => $photoSort++,
            ]);
        }

        $memorabiliaSort = ($trip->memorabilia()->max('sort') ?? -1) + 1;

        foreach ($memorabilia as $item) {
            $path = $item['file']->store(
                "trips/{$trip->id}/memorabilia",
                'public'
            );

            $trip->memorabilia()->create([
                'path' => $path,
                'caption' => $item['caption'],
                'sort' => $memorabiliaSort++,
            ]);
        }
    }
}