<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrefectureController extends Controller
{
    /**
     * 都道府県一覧画面
     */
    public function index()
    {
        $prefectures = Prefecture::withCount('trip_id')->get();

        return view('prefectures.index',compact('prefectures',));
    }
}
