<?php

namespace App\Http\Controllers;

use App\Models\Prefecture;
use App\Models\PrefectureWish;
use App\Models\Wish;
use Illuminate\Http\Request;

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

    /**
     * 都道府県ごとのwishリストの一覧表示
     */
    public function wishindex()
    {
        $wish = PrefectureWish::orderBy('created_at','desc')->get();

        return view('prefectures.wish', compact('wish'));
    }

        public function wishstore(Request $request,Prefecture $prefecture)
    {
        $prefecture->prefecturewish()->create([
            'body' => $request->input('body'),
        ]);

        return redirect()
            ->route('prefecture.showindex',$prefecture)
            ->with('message', '旅行wishリストを作成しました📚');
    }

        public function wishupdate(Prefecture $prefecture)
    {
        $wish = $prefecture->prefecturewish;

        $wish->update([
            'body' => $request->input('body'),
        ]);

        return redirect()
            ->route('prefecture.showindex',$prefecture)
            ->with('message', '旅行wishリストを更新しました📚');
    }

        public function wishdelete(Prefecture $prefecture, Wish $wish)
    {
        $wish->delete();

        return redirect()
            ->route('prefecture.showindex',$prefecture)
            ->with('message', '旅行wishリストの項目を更新しました📚');
    }

        public function wishdone(Prefecture $prefecture, Wish $wish)
    {
        $wish->update([
            'isdone' => !$wish->isdone,
        ]);

        return back();
    }

}
