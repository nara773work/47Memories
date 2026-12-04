<?php

namespace App\UseCases\Trip;

use App\Models\Trip;

class SaveTripMediaAction
{
    /**
     * 新規保存、更新時の写真・チケット保存処理
     */

    // _invoke()はこのクラスのインスタンスを関数のように呼び出せるメソッド
    public function __invoke(
        Trip $trip,
        array $photos = [],
        array $memorabilia = [],
    ): void {
        // その旅行に既に保存されている写真のうち、最大のsort値を調べる。
        // まだ写真がなければnullなので-1+1より0になる。
        $photoSort = ($trip->photos()->max('sort') ?? -1) + 1;

        foreach ($photos as $photo) {
            $path = $photo['file']->store( // 自動でランダムなファイル名を割り当てるメソッド
                "trips/{$trip->id}/photos",
                'public' // storage/app/public以下に保存される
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
