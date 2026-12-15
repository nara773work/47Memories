<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class FetchMunicipalities extends Command
{
    protected $signature = 'app:fetch-municipalities';

    protected $description = '全国の市区町村データをAPIから取得する';

    public function handle(): int
    {
        // APIからデータを取得
        $response = Http::get(
            'https://japanese-addresses-v2.geoloniamaps.com/api/ja.json'
        );

        // API取得に失敗した場合
        if ($response->failed()) {
            $this->error('APIの取得に失敗しました。');

            return self::FAILURE;
        }

        // JSONをPHPの配列に変換
        $data = $response->json();

        $this->info('APIの取得に成功しました！');

        // 静岡県のデータを取得
        $shizuoka = collect($data['data'])
            ->firstWhere('pref', '静岡県');

        // 市区町村一覧を取得
        $cities = $shizuoka['cities'] ?? [];

        // 件数を表示
        $this->info('静岡県の市区町村データ：' . count($cities) . '件');

        // 市区町村名を表示
        foreach ($cities as $city) {
            $name = $city['city'];
            dd($city);

            if (isset($city['ward'])) {
                $name .= ' ' . $city['ward'];
            }

            $this->line($name);
        }

        return self::SUCCESS;
    }
}
