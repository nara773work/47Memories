<?php

namespace App\Http\Controllers;

use App\Models\Prefecture;

class PrefectureController extends Controller
{
    /**
     * 都道府県一覧画面を表示する
     *
     * 都道府県の初期データはPrefectureSeederに登録済み
     */
    public function index()
    {
        $prefectures = Prefecture::withCount('trips')->get();

        return view('prefectures.index', compact('prefectures'));
    }

    public function wish(Prefecture $prefecture)
    {
        $prefectureWish = $prefecture->prefectureWish()->get();

        return view('prefectures.index', compact('prefectureWish'));
    }
}
