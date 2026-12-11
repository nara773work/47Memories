<?php

namespace App\UseCases\Trip;

use App\Models\Trip;
use Illuminate\Support\Facades\Storage;

class DeleteTripMediaAction
{
    public function __invoke(Trip $trip): void
    {
        $trip->load(['photos', 'memorabilia']);

        foreach ($trip->photos as $photo) {
            // Storageはファイル操作機能
            // disk('public')は保存先としてpublicを選ぶ
            // 指定したファイルを削除する
            Storage::disk('public')->delete($photo->path);
        }

        foreach ($trip->memorabilia as $item) {
            Storage::disk('public')->delete($item->path);
        }

        $trip->delete();
    }
}
