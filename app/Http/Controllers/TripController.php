<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\UseCases\Trip\DeleteTripMediaAction;
use App\UseCases\Trip\SaveTripMediaAction;
use App\Http\Requests\TripRequest;
use App\Models\Memorabilia;
use App\Models\Photo;
use App\Models\Prefecture;
use App\Models\Trip;

/**
 * 旅行記録に関するCRUD
 * 以下の操作を実装済み
 * 
 * 旅行日にち、旅行タイトル、日記の追加
 * 写真・チケット類のアップロード（Actionに分離）
 * 旅行記録の削除
 * 写真・チケット類の削除
 * 
 */
class TripController extends Controller
{
    /**
     * 都道府県ごとの旅行一覧表示画面
     */
    public function index(Prefecture $prefecture)
    {
        $trips = $prefecture->trips()
            ->orderBy('start_date', 'desc')
            ->get();

        return view('trips.index', compact('prefecture','trips'));
    }

    /**
     * 旅行ごとの詳細画面
     */
    public function show(Prefecture $prefecture, Trip $trip)
    {
        $trip->load([
            'photos',
            'memorabilia',
        ]);

        
        $photos = $trip->photos()
            ->paginate(4)
            ->withQueryString();

        $tripTodos = $trip->tripTodos()->get();

        return view('trips.show', compact('prefecture','trip','photos','tripTodos'));

        dd($trips);
    }

    /**
     * 旅行新規作成画面
     * ToDoはTripToDoControllerに実装
     */
    public function create(Prefecture $prefecture)
    {
        return view('trips.create', compact('prefecture'));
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
            ->route('trip.show',[
                'prefecture' => $prefecture, 
                'trip' => $trip 
                ]
                )
            ->with('message', '旅行記録を作成しました📚');
    }

    /**
     * 旅行編集画面
     * ToDoはTripToDoControllerに実装
     */
    public function edit(Trip $trip)
    {
        return view('trips.edit', compact('trip'));
    }

    /**
     * 旅行更新処理
     *
     * 写真やチケットの保存処理をActionに分離
     */
    public function update(
        TripRequest $request,
        Trip $trip,
        SaveTripMediaAction $action)
    {
        $data = $request->validated();

        $photos = $data['photos'] ?? [];
        $memorabilia = $data['memorabilia'] ?? [];

        unset($data['photos'], $data['memorabilia']);

        $trip->update($data);

        $action($trip, $photos, $memorabilia);

        return redirect()
            ->route('trip.show', $trip)
            ->with('message', '旅行記録を更新しました📚');
    }

    /**
     * 写真削除処理
     */
    public function photoDestroy(Trip $trip, Photo $photo)
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return redirect()
            ->route('trip.show', $trip)
            ->with('message', '写真を削除しました📷');
    }

    /**
     * チケット削除処理
     */
    public function memorabiliaDestroy(Trip $trip, Memorabilia $memorabilia)
    {
        Storage::disk('public')->delete($memorabilia->path);
        $memorabilia->delete();

        return redirect()
            ->route('trip.show', $trip)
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
