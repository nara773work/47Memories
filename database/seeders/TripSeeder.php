<?php

namespace Database\Seeders;

use App\Models\Prefecture;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    /**
     * 旅行の初期データを登録する
     */
    public function run(): void
    {
        $trips = [
            [
                'prefecture' => '静岡県',
                'title' => '熱海旅行',
                'start_date' => '2026-10-10',
                'end_date' => '2026-10-11',
                'diary' => '熱海の街並みや温泉を楽しんだ旅行。',
            ],
            [
                'prefecture' => '岐阜県',
                'title' => '下呂温泉旅行',
                'start_date' => '2026-10-15',
                'end_date' => '2026-10-16',
                'diary' => '日本三名泉のひとつ、下呂温泉を満喫。',
            ],
            [
                'prefecture' => '愛知県',
                'title' => '岡崎ラーメン旅行',
                'start_date' => '2026-11-01',
                'end_date' => null,
                'diary' => '岡崎でラーメン巡りを楽しんだ。',
            ],
        ];

        foreach ($trips as $trip) {
            $prefecture = Prefecture::where(
                'name',
                $trip['prefecture']
            )->firstOrFail();

            $prefecture->trips()->updateOrCreate(
                ['title' => $trip['title']],
                [
                    'start_date' => $trip['start_date'],
                    'end_date' => $trip['end_date'],
                    'diary' => $trip['diary'],
                ]
            );
        }
    }
}
