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
            // 既存データ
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

            // 追加15件
            [
                'prefecture' => '北海道',
                'title' => '北海道絶景旅行',
                'start_date' => '2026-11-05',
                'end_date' => '2026-11-08',
                'diary' => '北海道の雄大な自然と美しい景色を満喫。',
            ],
            [
                'prefecture' => '青森県',
                'title' => '青森紅葉旅行',
                'start_date' => '2026-11-10',
                'end_date' => '2026-11-11',
                'diary' => '紅葉に染まる青森の自然を散策。',
            ],
            [
                'prefecture' => '宮城県',
                'title' => '仙台グルメ旅行',
                'start_date' => '2026-11-15',
                'end_date' => '2026-11-16',
                'diary' => '仙台名物を食べ歩き。',
            ],
            [
                'prefecture' => '東京都',
                'title' => '東京カフェ巡り',
                'start_date' => '2026-11-20',
                'end_date' => '2026-11-21',
                'diary' => 'おしゃれなカフェや街並みを楽しんだ。',
            ],
            [
                'prefecture' => '長野県',
                'title' => '長野自然満喫旅行',
                'start_date' => '2026-11-25',
                'end_date' => '2026-11-27',
                'diary' => '山々に囲まれた自然の中でリフレッシュ。',
            ],
            [
                'prefecture' => '京都府',
                'title' => '京都寺社巡り',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-03',
                'diary' => '歴史ある寺社や街並みを巡った。',
            ],

            // 大阪府 2件
            [
                'prefecture' => '大阪府',
                'title' => '大阪食い倒れ旅行',
                'start_date' => '2026-12-05',
                'end_date' => '2026-12-06',
                'diary' => 'たこ焼きやお好み焼きなど大阪グルメを満喫。',
            ],
            [
                'prefecture' => '大阪府',
                'title' => '大阪観光旅行',
                'start_date' => '2026-12-10',
                'end_date' => '2026-12-11',
                'diary' => '大阪城や道頓堀など人気スポットを観光。',
            ],

            [
                'prefecture' => '兵庫県',
                'title' => '神戸夜景旅行',
                'start_date' => '2026-12-15',
                'end_date' => '2026-12-16',
                'diary' => '神戸の街並みと美しい夜景を楽しんだ。',
            ],

            // 大分県 5件
            [
                'prefecture' => '大分県',
                'title' => '別府温泉旅行',
                'start_date' => '2026-12-20',
                'end_date' => '2026-12-21',
                'diary' => '別府温泉でゆっくりと癒やされた。',
            ],
            [
                'prefecture' => '大分県',
                'title' => '由布院散策旅行',
                'start_date' => '2026-12-22',
                'end_date' => '2026-12-23',
                'diary' => '由布院の街並みや金鱗湖を散策。',
            ],
            [
                'prefecture' => '大分県',
                'title' => '大分グルメ旅行',
                'start_date' => '2026-12-24',
                'end_date' => '2026-12-25',
                'diary' => 'とり天や郷土料理など大分の味覚を堪能。',
            ],
            [
                'prefecture' => '大分県',
                'title' => '大分絶景ドライブ',
                'start_date' => '2026-12-26',
                'end_date' => '2026-12-27',
                'diary' => '大分の自然豊かな景色をドライブで巡った。',
            ],
            [
                'prefecture' => '大分県',
                'title' => '九重高原旅行',
                'start_date' => '2026-12-28',
                'end_date' => '2026-12-29',
                'diary' => '九重の高原や自然の中で過ごした。',
            ],

            [
                'prefecture' => '沖縄県',
                'title' => '沖縄ビーチ旅行',
                'start_date' => '2026-12-30',
                'end_date' => '2026-12-31',
                'diary' => '青い海と白い砂浜で南国気分を満喫。',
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
