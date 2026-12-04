<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TripController extends Controller
{
    /**
     * 都道府県ごとの旅行一覧表示画面
     */
    public function index(Prefecture $prefecture)
    {
        $trips = $prefecture->trips()
            ->ordedBy('start_date','desc')
            ->get();

        return view('trip.index',compact('prefecture','trips'));
    }

    /**
     * 旅行ごとの詳細画面
     * 
     */
    public function show(Trip $trip)
    {
        $trip->load([
            'photos',
            'memorabilia',
            'visitedPlaces',
            'todos',
        ]);

        return view('trip.show',compact('trip'));
    }

    /**
     * 旅行新規作成画面
     * ToDoはTripToDoControllerに実装
     */
    public function create()
    {
        return view('create');
    }

    /**
     * 
     */
    public function store()
    {
        return redirect()->route('trips.index')
            ->with('message','旅行記録を作成しました📚');
    }

    /**
     * 旅行編集画面
     * ToDoはTripToDoControllerに実装
     */
    public function edit(Trip $trip)
    {
        return view('edit');
    }

    /**
     * 旅行更新処理
     */
    public function update()
    {
        return redirect()->route('trips.index')
            ->with('message','旅行記録を更新しました📚');
    }

    /**
     * 旅行削除処理
     */
    public function delete(Trip $trip)
    {
        return redirect()->route('trips.index')
            ->with('message','旅行記録を削除しました📚');
    }
}
