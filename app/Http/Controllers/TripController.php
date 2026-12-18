<?php

namespace App\Http\Controllers;

use App\Http\Requests\TripRequest;
use App\Models\Memorabilia;
use App\Models\Photo;
use App\Models\PhotoCategory;
use App\Models\Prefecture;
use App\Models\Trip;
use App\Models\VisitedPlace;
use App\UseCases\Trip\DeleteTripMediaAction;
use App\UseCases\Trip\SaveTripMediaAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * 旅行記録に関するCRUD
 * 以下の操作を実装済み
 *
 * 旅行日にち、旅行タイトル、日記の追加
 * 写真・チケット類のアップロード（Actionに分離）
 * 旅行記録の削除
 * 写真・チケット類の削除
 */
class TripController extends Controller
{
    /**
     * 都道府県ごとの旅行一覧表示画面
     */
    public function index(Prefecture $prefecture)
    {
        $trips = $prefecture->trips()
            ->orderBy('start_date', 'asc')
            ->get();

        return view('trips.index', compact('prefecture', 'trips'));
    }

    /**
     * 旅行ごとの詳細画面
     */
    public function show(Prefecture $prefecture, Trip $trip)
    {
        $trip->load([
            'photos',
            'memorabilia',
            'visitedPlaces',
        ]);

        $photos = $trip->photos()
            ->orderBy('sort', 'asc')
            ->get();

        $tripTodos = $trip->tripTodos()->get();

        $photoCategories = PhotoCategory::orderBy('id')->get();

        return view('trips.show', compact('prefecture', 'trip', 'photos', 'tripTodos', 'photoCategories'));
    }

    /**
     * 旅行新規作成画面
     * ToDoはTripToDoControllerに実装
     */
    public function create(Prefecture $prefecture)
    {
        $photoCategories = PhotoCategory::orderBy('id')->get();

        return view('trips.create', compact('prefecture', 'photoCategories'));
    }

    /**
     * 新規作成保存処理
     *
     * 写真やチケットの保存処理をActionに分離
     */
    public function store(
        TripRequest $request,
        Prefecture $prefecture,
        SaveTripMediaAction $action
    ) {
        $data = $request->validated();

        $photos = $data['photos'] ?? [];
        $memorabilia = $data['memorabilia'] ?? [];

        unset($data['photos'], $data['memorabilia']);

        // 新規登録なら旅行を作成
        $trip = $prefecture->trips()->create($data);

        // このActionに写真とチケットを渡して保存
        $action($trip, $photos, $memorabilia);

        return redirect()
            ->route('trip.show', [
                'prefecture' => $prefecture,
                'trip' => $trip,
            ]
            )
            ->with('message', '旅行記録を作成しました📚');
    }

    /**
     * 旅行編集画面
     * ToDoはTripToDoControllerに実装
     */
    public function edit(Prefecture $prefecture, Trip $trip)
    {
        $trip->load(['prefecture', 'photos', 'memorabilia']);
        $photoCategories = PhotoCategory::orderBy('id')->get();
        $visitedPlace = VisitedPlace::orderBy('id')->get();

        return view('trips.edit', compact('trip', 'photoCategories', 'visitedPlace'));
    }

    /**
     * 旅行更新処理
     *
     * 写真やチケットの保存処理をActionに分離
     */
    public function update(
        TripRequest $request,
        Trip $trip,
        SaveTripMediaAction $action
    ) {
        $data = $request->validated();

        $photos = $data['photos'] ?? [];
        $memorabilia = $data['memorabilia'] ?? [];
        $photoUpdates = $request->input('photo_updates', []);

        unset(
            $data['photos'],
            $data['memorabilia'],
            $data['photo_updates']
        );

        $trip->update($data);

        // 既存写真の代表写真設定を更新
        foreach ($photoUpdates as $photoId => $photoData) {
            $photo = $trip->photos()->find($photoId);

            if ($photo) {
                $photo->update([
                    'sort' => $photoData['sort'],
                    'index' => filter_var(
                        $photoData['index'] ?? false,
                        FILTER_VALIDATE_BOOLEAN
                    ) ? '1' : '0',
                ]);
            }
        }

        $action($trip, $photos, $memorabilia);

        return redirect()
            ->route('trip.show', [
                'prefecture' => $trip->prefecture_id,
                'trip' => $trip->id,
            ])
            ->with('message', '旅行記録を更新しました📚');
    }

    /**
     * キャプションの保存処理
     */
    public function photoCaptionUpdate(
        Request $request,
        Trip $trip,
        Photo $photo
    ) {
        // URLで指定された写真が、この旅行の写真か確認して更新
        $trip->photos()
            ->whereKey($photo->id)
            ->firstOrFail()
            ->update([
                'caption' => $request->input('caption'),
            ]);

        return back()->with('message', 'キャプションを保存しました。');
    }

    /**
     * 写真削除処理
     */
    public function photoDestroy(Trip $trip, Photo $photo)
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return redirect()->route('trip.show', [
            'prefecture' => $trip->prefecture_id,
            'trip' => $trip->id,
        ])
            ->with('message', '写真を削除しました📷');
    }

    /**
     * チケット削除処理
     */
    public function memorabiliaDestroy(Trip $trip, Memorabilia $memorabilia)
    {

        Storage::disk('public')->delete($memorabilia->path);
        $memorabilia->delete();

        return redirect()->route('trip.show', [
            'prefecture' => $trip->prefecture_id,
            'trip' => $trip->id,
        ])
            ->with('message', 'チケット類を削除しました🎫');
    }

    /**
     * 旅行削除処理
     */
    public function destroy(
        Trip $trip,
        DeleteTripMediaAction $action)
    {
        $prefecture = $trip->prefecture;
        $action($trip);

        return redirect()
            ->route('trip.index', $prefecture)
            ->with('message', '旅行記録を削除しました📚');
    }
}
