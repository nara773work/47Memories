<?php

namespace App\Http\Controllers;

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
}
