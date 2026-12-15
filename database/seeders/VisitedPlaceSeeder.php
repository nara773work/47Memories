<?php

namespace Database\Seeders;

use App\Models\Prefecture;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class VisitedPlaceSeeder extends Seeder
{
    /**
     * 47都道府県の市区町村データを登録する
     */
    public function run(): void
    {
        // 市区町村データAPIから取得
        $response = Http::timeout(60)
            ->get('https://japanese-addresses-v2.geoloniamaps.com/api/ja.json');

        // API取得失敗時
        if ($response->failed()) {
            $this->command->error('市区町村データの取得に失敗しました。');

            return;
        }

        $data = $response->json();
        // APIデータを取得
        $prefectures = $data['data'] ?? [];

        $municipalities = [];

        foreach ($prefectures as $prefectureData) {

            // 都道府県名からDBの都道府県を取得
            $prefecture = Prefecture::where(
                'name',
                $prefectureData['pref']
            )->first();

            // DBに存在しない都道府県はスキップ
            if (!$prefecture) {
                $this->command->warn(
                    $prefectureData['pref'] . ' はDBに存在しません。'
                );

                continue;
            }

            // 市区町村データを取得
            foreach ($prefectureData['cities'] ?? [] as $city) {

                // 市区町村名
                $name = $city['city'];

                // 政令指定都市などの区名があれば追加
                if (!empty($city['ward'])) {
                    $name .= ' ' . $city['ward'];
                }

                // 緯度・経度
                $point = $city['point'] ?? null;

                // 座標がないデータはスキップ
                if (
                    !is_array($point) ||
                    !isset($point[0], $point[1])
                ) {
                    $this->command->warn(
                        $name . ' は座標がないためスキップしました。'
                    );

                    continue;
                }

                $municipalities[] = [
                    'prefecture_id' => $prefecture->id,
                    'name' => $name,
                    'code' => $city['code'],
                    'longitude' => $point[0],
                    'latitude' => $point[1],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // データを登録・更新
        if (!empty($municipalities)) {
            DB::table('visited_places')->upsert(
                $municipalities,
                ['prefecture_id', 'name'],
                ['longitude', 'latitude', 'updated_at']
            );
        }

        $this->command->info(
            count($municipalities) . '件の市区町村データを登録しました。'
        );
    }
}
