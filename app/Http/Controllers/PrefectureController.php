<?php

namespace App\Http\Controllers;

use App\Models\Prefecture;
use App\Models\PrefectureWish;
use Illuminate\Http\Request;

class PrefectureController extends Controller
{
    /**
     * 都道府県一覧画面を表示する
     */
    public function index()
    {
        $prefectures = Prefecture::withCount('trips')
            ->with([
                'trips.photos' => function ($query) {
                    $query->where('index', '1')
                        ->orderBy('sort');
                },
            ])
            ->get();

        return view('prefectures.index', compact('prefectures'));
    }

    /**
     * 都道府県ごとのWishリストを表示する
     */
    public function wishindex(Prefecture $prefecture)
    {
        $wishes = $prefecture->prefecturewishes()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('prefectures.wish', compact('prefecture', 'wishes'));
    }

    /**
     * Wishを作成する
     */
    public function wishstore(Request $request, Prefecture $prefecture)
    {
        $prefecture->prefecturewishes()->create([
            'prefecture_id' => $prefecture->id,
            'body' => $request->input('body'),
        ]);

        return redirect()
            ->route('prefecture.wish', $prefecture)
            ->with('message', '旅行Wishリストを作成しました📚');
    }

    /**
     * Wishを更新する
     */
    public function wishupdate(Request $request, Prefecture $prefecture, PrefectureWish $wish)
    {
        $wish = $prefecture->prefecturewishes()
            ->findOrFail($wish->id);

        $wish->update([
            'body' => $request->input('body'),
        ]);

        return redirect()
            ->route('prefecture.wish', $prefecture)
            ->with('message', '旅行Wishリストを更新しました📚');
    }

    /**
     * Wishを削除する
     */
    public function wishdelete(Prefecture $prefecture, PrefectureWish $wish)
    {
        $wish = $prefecture->prefecturewishes()
            ->findOrFail($wish->id);

        $wish->delete();

        return redirect()
            ->route('prefecture.wish', $prefecture)
            ->with('message', '旅行Wishリストを削除しました📚');
    }

    /**
     * Wishの完了・未完了を切り替える
     */
    public function wishdone(Prefecture $prefecture, PrefectureWish $wish)
    {
        $wish = $prefecture->prefecturewishes()
            ->findOrFail($wish->id);

        $wish->update([
            'isdone' => ! $wish->isdone,
        ]);

        return back();
    }
}
